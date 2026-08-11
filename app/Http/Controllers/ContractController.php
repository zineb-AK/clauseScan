<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContractRequest;
use App\Http\Resources\AnalysisResource;
use App\Http\Resources\ContractResource;
use App\Models\Contract;
use App\Services\AnalysisStarter;
use App\Services\ContractImporter;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContractController extends Controller
{
    public function __construct(
        private readonly ContractImporter $contractImporter,
        private readonly AnalysisStarter $analysisStarter,
    ) {}

    public function index(Request $request): JsonResponse|View
    {
        $contracts = $request->user()
            ->contracts()
            ->orderBy('created_at', 'desc');

        if ($request->expectsJson()) {
            return ContractResource::collection($contracts->paginate())->response();
        }

        $contracts = $contracts
            ->with(['analyses' => fn ($query) => $query->select('id', 'contract_id', 'status', 'created_at')])
            ->paginate(10);

        return view('contracts.index', compact('contracts'));
    }

    public function create(): View
    {
        return view('contracts.create');
    }

    public function store(StoreContractRequest $request): JsonResponse|RedirectResponse
    {
        try {
            $contract = $this->contractImporter->import($request);
        } catch (DomainException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            return back()
                ->withInput()
                ->withErrors(['contract' => $e->getMessage()]);
        }

        if ($request->expectsJson()) {
            return (new ContractResource($contract))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);
        }

        return redirect()
            ->route('contracts.show', $contract)
            ->with('success', 'Contrat importé avec succès.');
    }

    public function show(Request $request, Contract $contract): JsonResponse|View
    {
        $this->authorize('view', $contract);

        if ($request->expectsJson()) {
            return (new ContractResource($contract))->response();
        }

        $analyses = $contract->analyses()
            ->with('clauses')
            ->latest()
            ->get();

        return view('contracts.show', compact('contract', 'analyses'));
    }

    public function analyze(Request $request, Contract $contract): JsonResponse|RedirectResponse
    {
        $this->authorize('analyze', $contract);

        $analysis = $this->analysisStarter->start($contract);

        if ($analysis === null) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Une analyse est déjà en cours pour ce contrat.',
                ], Response::HTTP_CONFLICT);
            }

            return back()->with('error', 'Une analyse est déjà en cours pour ce contrat.');
        }

        if ($request->expectsJson()) {
            return (new AnalysisResource($analysis))
                ->response()
                ->setStatusCode(Response::HTTP_ACCEPTED);
        }

        return redirect()
            ->route('analyses.show', $analysis)
            ->with('success', 'L\'analyse du contrat a été lancée.');
    }

    public function destroy(Request $request, Contract $contract): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $contract);

        if ($contract->source_type === 'pdf' && $contract->file_path) {
            Storage::delete($contract->file_path);
        }

        $contract->delete();

        if ($request->expectsJson()) {
            return response()->json(null, Response::HTTP_NO_CONTENT);
        }

        return redirect()
            ->route('contracts.index')
            ->with('success', 'Contrat supprimé.');
    }
}
