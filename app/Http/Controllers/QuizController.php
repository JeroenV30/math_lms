<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use App\Services\ContentService;
use App\Services\ExerciseService;
use App\Services\MistakeService;
use App\Services\ProgressService;
use App\Services\QuizService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(string $module, ContentService $content, ProgressService $progress, QuizService $quizzes): View
    {
        $module = $this->availableModule($module);
        $quiz = $content->quiz($module) ?? abort(404, 'Deze module heeft (nog) geen toets.');

        return view('quiz.show', [
            'module' => $module,
            'quiz' => $quiz,
            ...$quizzes->selection($module),
            'progress' => $progress->forModule($module->id),
        ]);
    }

    public function submit(string $module, Request $request, QuizService $quizzes): RedirectResponse
    {
        $module = $this->availableModule($module);

        $validated = $request->validate([
            'revision' => ['required', 'string', 'size:64'],
            'answers' => ['array'],
            'answers.*' => ['nullable'],
            'answers.*.*' => ['nullable', 'string', 'max:255'],
        ]);

        $attempt = $quizzes->grade($module, $validated['answers'] ?? [], $validated['revision']);

        return redirect()->route('quiz.result', [$module->slug, $attempt->id])->with([
            'submitted_revision' => $validated['revision'], 'submitted_attempt' => $attempt->id,
        ]);
    }

    public function result(string $module, int $attempt, ContentService $content, ProgressService $progress, ExerciseService $exercises, QuizService $quizzes, MistakeService $mistakes): View
    {
        $module = $this->availableModule($module);
        $attempt = QuizAttempt::query()->where('module_id', $module->id)->findOrFail($attempt);
        $quiz = $content->quiz($module) ?? abort(404);

        return view('quiz.result', [
            'module' => $module,
            'quiz' => $quiz,
            'questions' => $quizzes->questionsOf($attempt),
            'attempt' => $attempt,
            'results' => collect($attempt->answers)->keyBy('id'),
            'progress' => $progress->forModule($module->id),
            'next' => $content->nextModule($module),
            'exercises' => $exercises,
            'mistakes' => $mistakes,
            'hasMistakes' => $mistakes->outstanding([$attempt->course], $module->id)->isNotEmpty(),
        ]);
    }
}
