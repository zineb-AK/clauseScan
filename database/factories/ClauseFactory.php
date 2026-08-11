<?php

namespace Database\Factories;

use App\Models\Analysis;
use App\Models\Clause;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClauseFactory extends Factory
{
    protected $model = Clause::class;

    public function definition(): array
    {
        return [
            'analysis_id' => Analysis::factory(),
            'type_clause' => fake()->word(),
            'contenu_original' => fake()->sentence(),
            'explication' => fake()->sentence(),
            'niveau_risque' => 'faible',
            'recommandation' => fake()->sentence(),
        ];
    }

    public function lowRisk(): static
    {
        return $this->state(fn (array $attrs) => [
            'niveau_risque' => 'faible',
        ]);
    }

    public function mediumRisk(): static
    {
        return $this->state(fn (array $attrs) => [
            'niveau_risque' => 'moyen',
        ]);
    }

    public function highRisk(): static
    {
        return $this->state(fn (array $attrs) => [
            'niveau_risque' => 'élevé',
        ]);
    }
}
