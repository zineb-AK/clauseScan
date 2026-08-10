<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Analysis;
use Illuminate\View\View;

class AnalysisController extends Controller
{
    public function show(Analysis $analysis): View
    {
        $this->authorize('view', $analysis);

        $analysis->load('contract:id,title', 'clauses');

        return view('analyses.show', compact('analysis'));
    }
}
