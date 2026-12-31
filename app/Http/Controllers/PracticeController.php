<?php

namespace App\Http\Controllers;

use App\Models\ExerciseAttempt;
use App\Services\ContentService;
use App\Services\CourseRegistry;
use App\Services\ExerciseService;
use App\Services\MasteryService;
use App\Services\MistakeService;
use App\Services\ProgressService;
use App\ValueObjects\Exercise;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PracticeController extends Controller
{
    public function mistakes(Request $request, CourseRegistry $courses, MistakeService $mistakes, ContentService $content, ExerciseService $exercises): View
    {
        $module = $request->filled('module') ? $this->availableModule((string) $request->integer('module')) : null;
        $pending = $mistakes->outstanding([$courses->currentId()], $module?->id);
        $topics = $pending->flatMap(fn ($row) => $content->getExercise($row->exercise_id)->topics)->countBy()->sortDesc();
        $topic = $request->string('onderwerp')->toString();
        if ($topic !== '') {
            $pending = $pending->filter(fn ($row) => in_array($topic, $content->getExercise($row->exercise_id)->topics, true));
        }
        $size = max(1, min(12, $request->integer('aantal', 8)));
        $lastPage = max(1, (int) ceil($pending->count() / $size));
        $page = max(1, min($lastPage, $request->integer('pagina', 1)));
        $batch = $pending->forPage($page, $size);
        $wrong = ExerciseAttempt::whereIn('exercise_id', $batch->pluck('exercise_id'))->where('is_correct', false)
            ->groupBy('exercise_id')->selectRaw('exercise_id, count(*) as n')->pluck('n', 'exercise_id');
        $items = $batch->map(function ($row) use ($content, $mistakes, $wrong, $exercises) {
            $exercise = $content->getExercise($row->exercise_id);
            $feedback = $exercise->hasListAnswer() || blank($row->answer) ? null : $exercises->evaluate($exercise, $row->answer)['feedback'];

            return [
                'exercise' => $exercise, 'attempt' => $row, 'lesson' => $mistakes->lessonFor($exercise),
                'module' => $content->getModule($exercise->moduleId), 'wrong' => $wrong[$exercise->id], 'feedback' => $feedback,
            ];
        });

        return view('practice.mistakes', [
            'items' => $items, 'total' => $pending->count(), 'topics' => $topics, 'topic' => $topic,
            'content' => $content, 'module' => $module,
            'page' => $page, 'lastPage' => $lastPage,
        ]);
    }

    public function index(ContentService $content, MasteryService $mastery): View
    {
        $scores = $mastery->all();

        $byTopic = [];
        foreach ($content->allExercises() as $exercise) {
            foreach (array_unique($exercise->topics) as $key) {
                $byTopic[$key][] = $exercise->moduleId;
            }
        }

        // Elk onderwerp staat eenmaal in het deel waar je het voor het eerst tegenkomt.
        $topics = collect($content->topics())
            ->filter(fn (string $label, string $key) => isset($byTopic[$key]))
            ->map(fn (string $label, string $key) => [
                'key' => $key,
                'label' => $label,
                'count' => count($byTopic[$key]),
                'mastery' => $scores->get($key),
                'part' => $content->getModule(min($byTopic[$key]))->part,
            ])->groupBy('part')->sortKeys();

        return view('practice.index', [
            'topics' => $topics,
            'parts' => $content->parts()->keyBy('number'),
        ]);
    }

    /**
     * Vrij oefenen per onderwerp: eerst wat nog niet lukte, dan nieuw, dan herhaling.
     */
    public function show(string $topic, Request $request, ContentService $content, ProgressService $progress, MasteryService $mastery): View
    {
        abort_unless(array_key_exists($topic, $content->topics()), 404);

        $moduleFilter = $request->integer('module') ?: null;
        $exercises = $content->allExercises()
            ->filter(fn (Exercise $e) => in_array($topic, $e->topics, true))
            ->when($moduleFilter, fn ($c) => $c->where('moduleId', $moduleFilter));

        $states = $progress->exerciseStates($exercises->keys());
        $order = ['attempted' => 0, 'new' => 1, 'solved' => 2];

        $selection = $exercises
            ->sortBy(fn (Exercise $e) => [$order[$states[$e->id] ?? 'new'], $e->difficulty, $e->id])
            ->take(12)
            ->values();

        return view('practice.show', [
            'topic' => $topic,
            'label' => $content->topicLabel($topic),
            'exercises' => $selection,
            'states' => $states,
            'total' => $exercises->count(),
            'mastery' => $mastery->all()->get($topic),
            'content' => $content,
        ]);
    }
}
