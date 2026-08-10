<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContractRequest;
use App\Models\Contract;
use App\Services\AnalysisStarter;
use App\Services\ContractImporter;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContractController extends Controller
{
    public function __construct(
        private readonly ContractImporter $contractImporter,
        private readonly AnalysisStarter $analysisStarter,
    ) {}

    public function index(): View
    {
        $contracts = auth()->user()->contracts()
            ->with(['analyses' => fn ($query) => $query->select('id', 'contract_id', 'status', 'created_at')])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('contracts.index', compact('contracts'));
    }

    public function create(): View
    {
        return view('contracts.create');
    }

    public function store(StoreContractRequest $request): RedirectResponse
    {
        try {
            $contract = $this->contractImporter->import($request);
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->withErrors(['contract' => $e->getMessage()]);
        }

        return redirect()
            ->route('contracts.show', $contract)
            ->with('success', 'Contrat importé avec succès.');
    }

    public function show(Contract $contract): View
    {
        $this->authorize('view', $contract);

        $analyses = $contract->analyses()
            ->with('clauses')
            ->latest()
            ->get();

        return view('contracts.show', compact('contract', 'analyses'));
    }

    public function analyze(Contract $contract): RedirectResponse
    {
        $this->authorize('analyze', $contract);

        $analysis = $this->analysisStarter->start($contract);

        if ($analysis === null) {
            return back()->with('error', 'Une analyse est déjà en cours pour ce contrat.');
        }

        return redirect()
            ->route('analyses.show', $analysis)
            ->with('success', 'L\'analyse du contrat a été lancée.');
    }

    public function destroy(Contract $contract): RedirectResponse
    {
        $this->authorize('delete', $contract);

        if ($contract->source_type === 'pdf' && $contract->file_path) {
            Storage::delete($contract->file_path);
        }

        $contract->delete();

        return redirect()
            ->route('contracts.index')
            ->with('success', 'Contrat supprimé.');
    }
}
