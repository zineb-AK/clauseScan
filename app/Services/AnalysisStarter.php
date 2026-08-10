<?php

namespace App\Services;

use App\Jobs\AnalyzeContractJob;
use App\Models\Analysis;
use App\Models\Contract;

class AnalysisStarter
{
    public function start(Contract $contract): ?Analysis
    {
        if ($contract->analyses()
            ->whereIn('status', ['pending', 'processing'])
            ->exists()) {
            return null;
        }

        $analysis = Analysis::create([
            'contract_id' => $contract->id,
            'user_id' => $contract->user_id,
            'status' => 'pending',
        ]);

        AnalyzeContractJob::dispatch($analysis);

        return $analysis;
    }
}
