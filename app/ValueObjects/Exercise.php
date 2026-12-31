<?php

namespace App\ValueObjects;

use Random\Engine\Mt19937;
use Random\Randomizer;

final readonly class Exercise
{
    public function __construct(
        public string $id,
        public int $moduleId,
        public string $type,
        public string $mode,
        public int $difficulty,
        public string $question,
        public ?string $context,
        public mixed $answer,
        public ?string $unit,
        public array $options,
        public array $hints,
        public array $solution,
        public array $feedback,
        public array $topics,
        public bool $isQuizQuestion,
        public array $choices = [],
    ) {}

    public static function fromArray(int $moduleId, array $data, bool $isQuizQuestion = false): self
    {
        return new self(
            id: (string) $data['id'],
            moduleId: $moduleId,
            type: $data['type'] ?? 'numeric',
            mode: $data['mode'] ?? ($isQuizQuestion ? 'quiz' : 'guided'),
            difficulty: (int) ($data['difficulty'] ?? 1),
            question: $data['question'],
            context: $data['context'] ?? null,
            // Bij meerdere invoervelden bestaat het antwoord uit de delen; bij ordenen
            // is het de lijst items in de juiste volgorde.
            answer: match ($data['type'] ?? null) {
                'multiple' => array_values($data['parts'] ?? []),
                'order' => array_values(array_map('strval', (array) $data['answer'])),
                default => $data['answer'],
            },
            unit: $data['unit'] ?? null,
            options: array_filter([
                'tolerance' => $data['tolerance'] ?? null,
                'require_simplified' => $data['require_simplified'] ?? null,
                'allow_decimal' => $data['allow_decimal'] ?? null,
                'form' => $data['form'] ?? null,
                'accept' => $data['accept'] ?? null,
                'min_length' => $data['min_length'] ?? null,
                'unit' => $data['unit'] ?? null,
            ], fn ($value) => $value !== null),
            hints: $data['hints'] ?? [],
            solution: $data['solution'] ?? [],
            feedback: $data['feedback'] ?? [],
            topics: $data['topics'] ?? [],
            isQuizQuestion: $isQuizQuestion,
            // Meerkeuze: de alternatieven, in de volgorde waarin ze getoond worden.
            choices: array_values(array_map('strval', $data['choices'] ?? [])),
        );
    }

    public function modeLabel(): string
    {
        return match ($this->mode) {
            'independent' => 'Zelfstandig',
            'challenge' => 'Uitdaging',
            'quiz' => 'Toetsvraag',
            default => 'Begeleid',
        };
    }

    public function difficultyLabel(): string
    {
        return match ($this->difficulty) {
            1 => 'directe toepassing',
            2 => 'kleine denkstap',
            3 => 'combinatie van kennis',
            4 => 'complex probleem',
            default => 'echte uitdaging',
        };
    }

    /**
     * Leunt de vraag op de les of op een vorige vraag ("hierboven", "Dezelfde zak, …")? Dan is ze los,
     * zoals in een herkansing die de vragen mengt, niet te maken. "Hieronder" mag als de vraag
     * zelf een bronfragment of afbeelding heeft (context): dan wijst het daarheen.
     */
    public function leansOnLesson(): bool
    {
        $text = $this->question.' '.$this->context;

        return (bool) preg_match('/^\s*(dezelfde|hetzelfde|zelfde)\b|\b(hierboven|bovenstaande?|vorige (opgave|oefening|vraag)|in de widget|in de les)\b/iu', $text)
            || (trim((string) $this->context) === '' && preg_match('/\bhieronder\b/iu', $text));
    }

    public function isMultiple(): bool
    {
        return $this->type === 'multiple';
    }

    public function isChoice(): bool
    {
        return $this->type === 'choice';
    }

    public function isOrder(): bool
    {
        return $this->type === 'order';
    }

    /**
     * Antwoord dat uit een lijst bestaat (meerdere invoervelden of ordenen).
     */
    public function hasListAnswer(): bool
    {
        return $this->isMultiple() || $this->isOrder();
    }

    /**
     * Ordenen: de items in de volgorde waarin ze getoond worden. Die volgorde is
     * per oefening vast (geen verspringen bij herladen) en nooit al de goede.
     *
     * @return list<string>
     */
    public function shuffledItems(): array
    {
        if (! $this->isOrder()) {
            return [];
        }

        $items = $this->shuffleById($this->answer);

        if ($items === $this->answer && count($items) > 1) {
            $items = [...array_slice($items, 1), $items[0]];
        }

        return $items;
    }

    /**
     * Meerkeuze: de alternatieven in de volgorde waarin ze getoond worden. In de JSON staat het
     * goede antwoord vaak vooraan; de getoonde volgorde is per vraag vast, maar verraadt dat niet.
     *
     * @return list<string>
     */
    public function shuffledChoices(): array
    {
        return $this->shuffleById($this->choices);
    }

    /**
     * @param  list<string>  $items
     * @return list<string>
     */
    private function shuffleById(array $items): array
    {
        return (new Randomizer(new Mt19937(crc32($this->id.'|'.$this->question))))->shuffleArray($items);
    }

    /**
     * @return list<array{label: string, type: string, unit?: string}>
     */
    public function parts(): array
    {
        return $this->isMultiple() ? $this->answer : [];
    }

    public function inputMode(?string $type = null): string
    {
        return in_array($type ?? $this->type, ['numeric', 'decimal'], true) ? 'decimal' : 'text';
    }

    public function placeholder(?string $type = null): string
    {
        return match ($type ?? $this->type) {
            'fraction' => 'bijv. 3/4',
            'decimal' => 'bijv. 3,25',
            'expression' => 'bijv. 2x + 4',
            'coordinate' => 'bijv. (3; 7)',
            'interval' => 'bijv. [2; 8]',
            default => 'jouw antwoord',
        };
    }

    public function inputWidth(?string $type = null): string
    {
        return in_array($type ?? $this->type, ['expression', 'interval', 'coordinate', 'term'], true) ? 'w-56' : 'w-40';
    }
}
