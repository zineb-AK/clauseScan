<?php

namespace App\Jobs;

use App\Ai\Agents\ContractAnalyzer;
use App\Models\Analysis;
use App\Models\Clause;
use App\ValueObjects\AnalysisResult;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AnalyzeContractJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(
        public Analysis $analysis,
    ) {}

    public function handle(): void
    {
        $this->analysis->update(['status' => 'processing']);

        try {
            $contract = $this->analysis->contract;

            if (blank($contract->raw_text)) {
                throw new \RuntimeException('Le contrat ne contient pas de texte à analyser.');
            }

            $response = (new ContractAnalyzer)->prompt($contract->raw_text);
            $data = $response->toArray();

            $result = AnalysisResult::fromArray($data);

            DB::transaction(function () use ($data, $result) {
                $clauseData = array_map(fn (array $clause) => [
                    'analysis_id' => $this->analysis->id,
                    'type_clause' => $clause['type_clause'],
                    'contenu_original' => $clause['contenu_original'],
                    'explication' => $clause['explication'],
                    'niveau_risque' => $clause['niveau_risque'],
                    'recommandation' => $clause['recommandation'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ], $data['clauses']);

                if (! empty($clauseData)) {
                    Clause::insert($clauseData);
                }

                $this->analysis->update([
                    'status' => 'completed',
                    'results' => $result,
                ]);
            });
        } catch (\Throwable $e) {
            Log::error('Analyse IA échouée', [
                'analysis_id' => $this->analysis->id,
                'error' => $e->getMessage(),
            ]);

            $this->analysis->update(['status' => 'failed']);
        }
    }
}
