<?php

namespace App\Services;

use App\Http\Requests\StoreContractRequest;
use App\Models\Contract;
use DomainException;
use Illuminate\Support\Facades\Storage;
use Spatie\PdfToText\Pdf;

class ContractImporter
{
    public function import(StoreContractRequest $request): Contract
    {
        if ($request->hasFile('contract')) {
            return $this->fromPdf($request);
        }

        return $this->fromText($request);
    }

    private function fromText(StoreContractRequest $request): Contract
    {
        $content = $request->input('content');

        return Contract::create([
            'user_id' => $request->user()->id,
            'title' => $this->deriveTitle($content),
            'source_type' => 'text',
            'file_path' => null,
            'raw_text' => $content,
            'status' => 'pending',
        ]);
    }

    private function fromPdf(StoreContractRequest $request): Contract
    {
        $file = $request->file('contract');
        $filePath = $file->store('contracts');
        $fullPath = str_replace('/', DIRECTORY_SEPARATOR, Storage::disk('local')->path($filePath));

        try {
            $binaryPath = config('pdf-to-text.binary');
            $text = $binaryPath
                ? Pdf::getText($fullPath, $binaryPath)
                : Pdf::getText($fullPath);
        } catch (\Exception $e) {
            throw new DomainException('Impossible de lire le fichier PDF. Le fichier est peut-être corrompu.');
        }

        $text = trim($text);
        $text = iconv('UTF-8', 'UTF-8//IGNORE', $text);

        if (empty($text)) {
            throw new DomainException('Le PDF semble être scanné (aucun texte exploitable). Veuillez fournir un PDF contenant du texte sélectionnable.');
        }

        return Contract::create([
            'user_id' => $request->user()->id,
            'title' => $file->getClientOriginalName(),
            'source_type' => 'pdf',
            'file_path' => $filePath,
            'raw_text' => $text,
            'status' => 'pending',
        ]);
    }

    private function deriveTitle(string $content): string
    {
        $lines = explode("\n", $content);

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if (! empty($trimmed)) {
                return mb_substr($trimmed, 0, 255);
            }
        }

        return 'Contrat sans titre';
    }
}
