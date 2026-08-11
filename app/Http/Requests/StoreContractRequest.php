<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->hasFile('contract')) {
            return [
                'contract' => ['required', 'file', 'mimes:pdf', 'max:10240'],
                'content' => ['nullable', 'max:100000', Rule::prohibitedIf(fn () => trim((string) $this->input('content')) !== '')],
            ];
        }

        return [
            'contract' => ['required_without:content'],
            'content' => ['required', 'string', 'min:1', 'max:100000'],
        ];
    }

    public function messages(): array
    {
        return [
            'contract.required' => 'Le fichier du contrat est requis.',
            'contract.prohibited' => 'Le fichier du contrat est requis.',
            'contract.file' => 'Le contrat doit être un fichier.',
            'contract.mimes' => 'Le contrat doit être au format PDF.',
            'contract.max' => 'Le contrat ne doit pas dépasser 10 Mo.',
            'content.required' => 'Le contenu du contrat est requis.',
            'content.string' => 'Le contenu doit être une chaîne de caractères.',
            'content.min' => 'Le contenu ne doit pas être vide.',
            'content.max' => 'Le contenu ne doit pas dépasser 100 000 caractères.',
        ];
    }
}
