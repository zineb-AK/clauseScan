<?php

namespace App\ValueObjects;

class AnalysisResult
{
    /** @param ClauseItem[] $clauses */
    public function __construct(
        public readonly string $resume_global,
        public readonly int $score_risque_global,
        public readonly array $clauses,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            resume_global: $data['resume_global'],
            score_risque_global: $data['score_risque_global'],
            clauses: array_map(fn (array $clause) => ClauseItem::fromArray($clause), $data['clauses']),
        );
    }

    public function toArray(): array
    {
        return [
            'resume_global' => $this->resume_global,
            'score_risque_global' => $this->score_risque_global,
            'clauses' => array_map(fn (ClauseItem $clause) => $clause->toArray(), $this->clauses),
        ];
    }
}
