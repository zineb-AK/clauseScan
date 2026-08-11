<?php

namespace Tests\Feature\Web;

use App\Jobs\AnalyzeContractJob;
use App\Models\Analysis;
use App\Models\Clause;
use App\Models\Contract;
use App\Models\User;
use App\ValueObjects\AnalysisResult;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContractWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_contracts_list(): void
    {
        $user = User::factory()->create();
        Contract::factory()->count(2)->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get('/contracts')
            ->assertStatus(200)
            ->assertSee('Mes contrats');
    }

    public function test_user_can_view_create_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/contracts/create')
            ->assertStatus(200)
            ->assertSee('Importer un contrat');
    }

    public function test_user_can_import_contract_as_text(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from('/contracts/create')
            ->post('/contracts', ['content' => "Bail de location\n\nArticle 1..."]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contracts', [
            'user_id' => $user->id,
            'title' => 'Bail de location',
            'source_type' => 'text',
        ]);
    }

    public function test_import_rejects_empty_submission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/contracts/create')
            ->post('/contracts', [])
            ->assertRedirect('/contracts/create')
            ->assertSessionHasErrors(['contract', 'content']);
    }

    public function test_user_can_view_contract_details(): void
    {
        $user = User::factory()->create();
        $contract = Contract::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get("/contracts/{$contract->id}")
            ->assertStatus(200)
            ->assertSee($contract->title);
    }

    public function test_contract_details_are_forbidden_for_other_users(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $contract = Contract::factory()->create(['user_id' => $otherUser->id]);

        $this->actingAs($user)
            ->get("/contracts/{$contract->id}")
            ->assertStatus(403);
    }

    public function test_user_can_launch_analysis_from_web(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $contract = Contract::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)
            ->post("/contracts/{$contract->id}/analyze");

        $response->assertRedirect();
        $response->assertSessionHas('success');

        Queue::assertPushed(AnalyzeContractJob::class);
        $this->assertDatabaseHas('analyses', [
            'contract_id' => $contract->id,
            'status' => 'pending',
        ]);
    }

    public function test_cannot_launch_analysis_when_already_in_progress(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $contract = Contract::factory()->create(['user_id' => $user->id]);

        Analysis::create([
            'contract_id' => $contract->id,
            'user_id' => $user->id,
            'status' => 'processing',
        ]);

        $this->actingAs($user)
            ->post("/contracts/{$contract->id}/analyze")
            ->assertSessionHas('error');

        Queue::assertNothingPushed();
    }

    public function test_analysis_results_are_displayed(): void
    {
        $user = User::factory()->create();
        $contract = Contract::factory()->create(['user_id' => $user->id]);

        $analysis = Analysis::create([
            'contract_id' => $contract->id,
            'user_id' => $user->id,
            'status' => 'completed',
            'results' => AnalysisResult::fromArray([
                'resume_global' => 'Ce bail est globalement équilibré.',
                'score_risque_global' => 70,
                'clauses' => [
                    [
                        'type_clause' => 'clause_resiliation',
                        'contenu_original' => 'Résiliation unilatérale au bout de 6 mois.',
                        'explication' => 'Cette clause permet au bailleur de résilier rapidement.',
                        'niveau_risque' => 'élevé',
                        'recommandation' => 'Négocier un préavis de résiliation.',
                    ],
                ],
            ]),
        ]);

        Clause::create([
            'analysis_id' => $analysis->id,
            'type_clause' => 'clause_resiliation',
            'contenu_original' => 'Résiliation unilatérale au bout de 6 mois.',
            'explication' => 'Cette clause permet au bailleur de résilier rapidement.',
            'niveau_risque' => 'élevé',
            'recommandation' => 'Négocier un préavis de résiliation.',
        ]);

        $this->actingAs($user)
            ->get("/analyses/{$analysis->id}")
            ->assertStatus(200)
            ->assertSee('Ce bail est globalement équilibré')
            ->assertSee('70')
            ->assertSee('Risque élevé')
            ->assertSee('Télécharger le rapport PDF');
    }

    public function test_user_can_delete_contract_from_web(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $contract = Contract::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->delete("/contracts/{$contract->id}")
            ->assertRedirect(route('contracts.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('contracts', ['id' => $contract->id]);
    }

    public function test_delete_is_forbidden_for_other_users(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $contract = Contract::factory()->create(['user_id' => $otherUser->id]);

        $this->actingAs($user)
            ->delete("/contracts/{$contract->id}")
            ->assertStatus(403);

        $this->assertDatabaseHas('contracts', ['id' => $contract->id]);
    }
}
