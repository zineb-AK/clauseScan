<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $stats = [
            'contracts' => $user->contracts()->count(),
            'analyses_pending' => $user->analyses()
                ->whereIn('status', ['pending', 'processing'])
                ->count(),
            'analyses_done' => $user->analyses()
                ->where('status', 'completed')
                ->count(),
            'risks_high' => $user->analyses()
                ->where('status', 'completed')
                ->withCount(['clauses as high_risks' => fn ($query) => $query->where('niveau_risque', 'élevé')])
                ->get()
                ->sum('high_risks'),
        ];

        $recentAnalyses = $user->analyses()
            ->with('contract:id,title')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentAnalyses'));
    }
}
