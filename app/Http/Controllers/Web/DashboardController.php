<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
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
                ->where('status', 'done')
                ->count(),
            'risks_high' => $user->analyses()
                ->where('status', 'done')
                ->withCount(['clauses as high_risks' => fn ($query) => $query->where('risk_level', 'high')])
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
