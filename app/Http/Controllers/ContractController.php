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
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ContractController extends Controller
{
    public function __construct(
        private readonly ContractImporter $contractImporter,
        private readonly AnalysisStarter $analysisStarter,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $contracts = $request->user()
            ->contracts()
            ->orderBy('created_at', 'desc')
            ->paginate();

        return ContractResource::collection($contracts)->response();
    }

    public function store(StoreContractRequest $request): JsonResponse
    {
        try {
            $contract = $this->contractImporter->import($request);
        } catch (DomainException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return (new ContractResource($contract))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function destroy(Contract $contract): JsonResponse
    {
        $this->authorize('delete', $contract);

        if ($contract->source_type === 'pdf' && $contract->file_path) {
            Storage::delete($contract->file_path);
        }

        $contract->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function analyze(Contract $contract): JsonResponse
    {
        $this->authorize('analyze', $contract);

        $analysis = $this->analysisStarter->start($contract);

        if ($analysis === null) {
            return response()->json([
                'message' => 'Une analyse est déjà en cours pour ce contrat.',
            ], Response::HTTP_CONFLICT);
        }

        return (new AnalysisResource($analysis))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }
}
