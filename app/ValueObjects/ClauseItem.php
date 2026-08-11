<?php

namespace App\ValueObjects;

class ClauseItem
{
    public function __construct(
        public readonly string $type_clause,
        public readonly string $contenu_original,
        public readonly string $explication,
        public readonly string $niveau_risque,
        public readonly string $recommandation,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            type_clause: $data['type_clause'],
            contenu_original: $data['contenu_original'],
            explication: $data['explication'],
            niveau_risque: $data['niveau_risque'],
            recommandation: $data['recommandation'],
        );
    }

    public function toArray(): array
    {
        return [
            'type_clause' => $this->type_clause,
            'contenu_original' => $this->contenu_original,
            'explication' => $this->explication,
            'niveau_risque' => $this->niveau_risque,
            'recommandation' => $this->recommandation,
        ];
    }
}
