<?php

use App\Ai\Agents\ContractAnalyzer;
use App\Jobs\AnalyzeContractJob;
use App\Models\Analysis;
use App\Models\Clause;
use App\Models\Contract;
use App\Models\User;
use App\ValueObjects\AnalysisResult;
use App\ValueObjects\ClauseItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Ai\Prompts\AgentPrompt;
use Tests\TestCase;

class AnalyzeContractJobTest extends TestCase
{
    use RefreshDatabase;

    private function fakeAnalysis(): Analysis
    {
        $user = User::factory()->create();
        $contract = Contract::factory()->create([
            'user_id' => $user->id,
            'raw_text' => "Bail de location\n\nArticle 1 : Durée : 12 mois\nArticle 2 : Préavis : 3 mois\nArticle 3 : Pénalités : 10%",
        ]);

        return Analysis::factory()->create([
            'contract_id' => $contract->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }

    private function fakeStructuredResponse(array $overrides = []): array
    {
        return array_merge([
            'resume_global' => 'Ce bail est globalement équilibré.',
            'score_risque_global' => 45,
            'clauses' => [],
        ], $overrides);
    }

    public function test_successful_extraction_with_risk_levels(): void
    {
        ContractAnalyzer::fake([
            $this->fakeStructuredResponse([
                'clauses' => [
                    [
                        'type_clause' => 'durée',
                        'contenu_original' => 'Le contrat est conclu pour une durée de 12 mois.',
                        'explication' => 'La durée est standard pour ce type de contrat.',
                        'niveau_risque' => 'faible',
                        'recommandation' => 'Aucune action nécessaire.',
                    ],
                    [
                        'type_clause' => 'préavis',
                        'contenu_original' => 'Le préavis de résiliation est de 3 mois.',
                        'explication' => 'Un préavis de 3 mois est relativement long.',
                        'niveau_risque' => 'moyen',
                        'recommandation' => 'Vérifiez si ce préavis est adapté à votre situation.',
                    ],
                ],
            ]),
        ]);

        $analysis = $this->fakeAnalysis();
        $job = new AnalyzeContractJob($analysis);
        $job->handle();

        $analysis->refresh();

        $this->assertEquals('completed', $analysis->status);
        $this->assertNotNull($analysis->results);
        $this->assertInstanceOf(AnalysisResult::class, $analysis->results);
        $this->assertEquals('Ce bail est globalement équilibré.', $analysis->results->resume_global);
        $this->assertEquals(45, $analysis->results->score_risque_global);
        $this->assertCount(2, $analysis->results->clauses);

        $this->assertInstanceOf(ClauseItem::class, $analysis->results->clauses[0]);
        $this->assertEquals('durée', $analysis->results->clauses[0]->type_clause);
        $this->assertEquals('faible', $analysis->results->clauses[0]->niveau_risque);
        $this->assertNotNull($analysis->results->clauses[0]->explication);
        $this->assertNotNull($analysis->results->clauses[0]->recommandation);

        $this->assertEquals('préavis', $analysis->results->clauses[1]->type_clause);
        $this->assertEquals('moyen', $analysis->results->clauses[1]->niveau_risque);
        $this->assertNotNull($analysis->results->clauses[1]->explication);

        $this->assertDatabaseCount('clauses', 2);
        $this->assertDatabaseHas('clauses', [
            'analysis_id' => $analysis->id,
            'type_clause' => 'durée',
            'niveau_risque' => 'faible',
        ]);
        $this->assertDatabaseHas('clauses', [
            'analysis_id' => $analysis->id,
            'type_clause' => 'préavis',
            'niveau_risque' => 'moyen',
        ]);
    }

    public function test_contract_text_is_sent_to_agent(): void
    {
        ContractAnalyzer::fake([
            $this->fakeStructuredResponse(),
        ]);

        $analysis = $this->fakeAnalysis();
        $job = new AnalyzeContractJob($analysis);
        $job->handle();

        ContractAnalyzer::assertPrompted(function (AgentPrompt $prompt) {
            return $prompt->contains('Bail de location') && $prompt->contains('Préavis : 3 mois');
        });
    }

    public function test_multiple_risk_levels_are_parsed(): void
    {
        ContractAnalyzer::fake([
            $this->fakeStructuredResponse([
                'clauses' => [
                    [
                        'type_clause' => 'durée',
                        'contenu_original' => 'Durée déterminée de 12 mois.',
                        'explication' => 'Clause standard.',
                        'niveau_risque' => 'faible',
                        'recommandation' => 'Aucune action nécessaire.',
                    ],
                    [
                        'type_clause' => 'indexation',
                        'contenu_original' => 'Indexation sur l\'indice INSEE.',
                        'explication' => 'Vérifiez le plafonnement.',
                        'niveau_risque' => 'moyen',
                        'recommandation' => 'Vérifier le plafonnement légal.',
                    ],
                    [
                        'type_clause' => 'résiliation abusive',
                        'contenu_original' => 'Le bailleur peut résilier sans motif.',
                        'explication' => 'Cette clause est abusive car elle ne respecte pas l\'équilibre contractuel.',
                        'niveau_risque' => 'élevé',
                        'recommandation' => 'Demander le retrait de cette clause.',
                    ],
                ],
            ]),
        ]);

        $analysis = $this->fakeAnalysis();
        $job = new AnalyzeContractJob($analysis);
        $job->handle();

        $analysis->refresh();

        $this->assertEquals('completed', $analysis->status);
        $this->assertCount(3, $analysis->results->clauses);
        $this->assertEquals('faible', $analysis->results->clauses[0]->niveau_risque);
        $this->assertEquals('moyen', $analysis->results->clauses[1]->niveau_risque);
        $this->assertEquals('élevé', $analysis->results->clauses[2]->niveau_risque);

        $this->assertDatabaseCount('clauses', 3);
        $this->assertDatabaseHas('clauses', ['analysis_id' => $analysis->id, 'niveau_risque' => 'faible']);
        $this->assertDatabaseHas('clauses', ['analysis_id' => $analysis->id, 'niveau_risque' => 'moyen']);
        $this->assertDatabaseHas('clauses', ['analysis_id' => $analysis->id, 'niveau_risque' => 'élevé']);
    }

    public function test_job_fails_when_required_field_missing_on_clause(): void
    {
        ContractAnalyzer::fake([
            [
                'resume_global' => 'Résumé.',
                'score_risque_global' => 50,
                'clauses' => [
                    [
                        'type_clause' => 'durée',
                        'contenu_original' => 'Durée de 12 mois.',
                        // niveau_risque manquant
                        'explication' => 'Clause standard.',
                        'recommandation' => 'Aucune action.',
                    ],
                ],
            ],
        ]);

        $analysis = $this->fakeAnalysis();
        $job = new AnalyzeContractJob($analysis);
        $job->handle();

        $analysis->refresh();

        $this->assertEquals('failed', $analysis->status);
        $this->assertNull($analysis->results);
    }

    public function test_job_sets_processing_at_start(): void
    {
        ContractAnalyzer::fake([
            $this->fakeStructuredResponse(),
        ]);

        $analysis = $this->fakeAnalysis();
        $job = new AnalyzeContractJob($analysis);

        $this->assertEquals('pending', $analysis->status);

        $job->handle();

        $this->assertDatabaseHas('analyses', [
            'id' => $analysis->id,
            'status' => 'completed',
        ]);
    }

    public function test_job_sets_status_failed_on_invalid_response(): void
    {
        ContractAnalyzer::fake([
            [
                'resume_global' => 'Résumé incomplet.',
                // score_risque_global manquant
                'clauses' => [],
            ],
        ]);

        $analysis = $this->fakeAnalysis();
        $job = new AnalyzeContractJob($analysis);
        $job->handle();

        $analysis->refresh();

        $this->assertEquals('failed', $analysis->status);
        $this->assertNull($analysis->results);
    }

    public function test_clauses_are_persisted_with_correct_values(): void
    {
        ContractAnalyzer::fake([
            $this->fakeStructuredResponse([
                'clauses' => [
                    [
                        'type_clause' => 'durée',
                        'contenu_original' => 'Durée de 24 mois.',
                        'explication' => 'Clause standard.',
                        'niveau_risque' => 'faible',
                        'recommandation' => 'Aucune action nécessaire.',
                    ],
                    [
                        'type_clause' => 'résiliation',
                        'contenu_original' => 'Résiliation unilatérale possible.',
                        'explication' => 'Clause déséquilibrée.',
                        'niveau_risque' => 'élevé',
                        'recommandation' => 'Négocier un préavis de résiliation.',
                    ],
                ],
            ]),
        ]);

        $analysis = $this->fakeAnalysis();
        $job = new AnalyzeContractJob($analysis);
        $job->handle();

        $analysis->refresh();

        $this->assertDatabaseCount('clauses', 2);
        $clause = Clause::where('analysis_id', $analysis->id)
            ->where('type_clause', 'durée')
            ->first();

        $this->assertNotNull($clause);
        $this->assertEquals('Durée de 24 mois.', $clause->contenu_original);
        $this->assertEquals('faible', $clause->niveau_risque);
        $this->assertNotNull($clause->explication);
        $this->assertNotNull($clause->recommandation);
    }

    public function test_no_clauses_persisted_when_analysis_fails(): void
    {
        ContractAnalyzer::fake([
            [
                'resume_global' => 'Résumé.',
                'score_risque_global' => 50,
                'clauses' => [
                    [
                        'type_clause' => 'durée',
                        'contenu_original' => 'Durée de 12 mois.',
                        'explication' => 'Clause standard.',
                        'niveau_risque' => 'faible',
                        // recommandation manquante
                    ],
                ],
            ],
        ]);

        $analysis = $this->fakeAnalysis();
        $job = new AnalyzeContractJob($analysis);
        $job->handle();

        $analysis->refresh();

        $this->assertEquals('failed', $analysis->status);
        $this->assertDatabaseCount('clauses', 0);
    }

    public function test_job_sets_status_completed_with_empty_clauses_array(): void
    {
        ContractAnalyzer::fake([
            $this->fakeStructuredResponse(),
        ]);

        $analysis = $this->fakeAnalysis();
        $job = new AnalyzeContractJob($analysis);
        $job->handle();

        $analysis->refresh();

        $this->assertEquals('completed', $analysis->status);
        $this->assertNotNull($analysis->results);
        $this->assertCount(0, $analysis->results->clauses);
        $this->assertDatabaseCount('clauses', 0);
    }

    public function test_job_sets_failed_on_empty_raw_text(): void
    {
        $user = User::factory()->create();
        $contract = Contract::factory()->create([
            'user_id' => $user->id,
            'raw_text' => '',
        ]);

        $analysis = Analysis::factory()->create([
            'contract_id' => $contract->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $job = new AnalyzeContractJob($analysis);
        $job->handle();

        $analysis->refresh();

        $this->assertEquals('failed', $analysis->status);
        $this->assertNull($analysis->results);
        ContractAnalyzer::assertNeverPrompted();
    }
}
