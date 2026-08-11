<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClauseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type_clause' => $this->type_clause,
            'contenu_original' => $this->contenu_original,
            'explication' => $this->explication,
            'niveau_risque' => $this->niveau_risque,
            'recommandation' => $this->recommandation,
        ];
    }
}
