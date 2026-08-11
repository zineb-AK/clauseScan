<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Attributes\Timeout;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider(Lab::OpenRouter)]
#[Temperature(0.2)]
#[Timeout(120)]
class ContractAnalyzer implements Agent, HasStructuredOutput
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return "Tu es un expert en vulgarisation de contrats. Ton rôle est d'analyser un contrat "
            .'et d\'en extraire les informations importantes afin de les expliquer dans un langage simple, '
            ."compréhensible par une personne sans connaissances juridiques.\n\n"
            .'Règles strictes :'
            ."\n- N'invente jamais d'informations : base-toi uniquement sur le contenu du contrat fourni."
            ."\n- Si une information n'apparaît pas dans le contrat, ne l'invente pas."
            ."\n- Réponds en français, avec des phrases courtes et claires."
            ."\n- Préviens que cette analyse ne constitue pas un avis juridique professionnel."
            ."\n- Identifie les clauses importantes (durée, préavis, pénalités, résiliation, etc.), "
            .'évalue leur niveau de risque et propose une recommandation pour chacune.';
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'resume_global' => $schema->string()->required(),
            'score_risque_global' => $schema->integer()->min(0)->max(100)->required(),
            'clauses' => $schema->array()
                ->items(
                    $schema->object(fn ($schema) => [
                        'type_clause' => $schema->string()->required(),
                        'contenu_original' => $schema->string()->required(),
                        'explication' => $schema->string()->required(),
                        'niveau_risque' => $schema->string()->enum(['faible', 'moyen', 'élevé'])->required(),
                        'recommandation' => $schema->string()->required(),
                    ])
                )
                ->required(),
        ];
    }
}
