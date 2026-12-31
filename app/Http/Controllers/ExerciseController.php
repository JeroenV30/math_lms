<?php

namespace App\Http\Controllers;

use App\Models\ExerciseAttempt;
use App\Services\ContentService;
use App\Services\ExerciseService;
use App\ValueObjects\Exercise;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExerciseController extends Controller
{
    public function check(string $exercise, Request $request, ExerciseService $exercises): JsonResponse
    {
        $found = $exercises->find($exercise) ?? abort(404, 'Deze oefening bestaat niet.');

        abort_if($found->isQuizQuestion, 403, 'Toetsvragen worden via de toets ingeleverd.');

        return $this->submit($found, $request, $exercises);
    }

    public function retry(string $exercise, Request $request, ExerciseService $exercises): JsonResponse
    {
        $found = $exercises->find($exercise) ?? abort(404);
        $last = ExerciseAttempt::where('exercise_id', $exercise)->latest('id')->first();
        abort_unless($last && ! $last->is_correct && $found->type !== 'text', 403);

        return $this->submit($found, $request, $exercises, true);
    }

    private function submit(Exercise $found, Request $request, ExerciseService $exercises, bool $retry = false): JsonResponse
    {
        $validated = $request->validate([
            // Eén tekstveld, bij meerdere invoervelden een array label => antwoord,
            // bij ordenen de items in de gekozen volgorde.
            'answer' => ['present', 'nullable', $found->hasListAnswer() ? 'array' : 'string', 'max:255'],
            'answer.*' => ['nullable', 'string', 'max:255'],
            'hints_used' => ['nullable', 'integer', 'min:0', 'max:50'],
            'solution_viewed' => ['nullable', 'boolean'],
            'lesson' => ['nullable', 'string', 'max:255'],
            'context' => ['nullable', Rule::in(['lesson', 'practice', 'review'])],
            'response_time' => ['nullable', 'integer', 'min:0'],
        ]);

        $answer = $found->hasListAnswer()
            ? array_map(fn ($v) => (string) $v, (array) ($validated['answer'] ?? []))
            : (string) ($validated['answer'] ?? '');

        if (isset($validated['lesson'])) {
            $module = app(ContentService::class)->getModule($found->moduleId);
            abort_unless($module?->lesson($validated['lesson']), 422);
        }

        if ($retry) {
            $validated['context'] = 'practice';
        }

        return response()->json($exercises->submit($found, $answer, $validated));
    }
}
