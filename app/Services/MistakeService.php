<?php

namespace App\Services;

use App\Models\ExerciseAttempt;
use App\ValueObjects\Exercise;
use App\ValueObjects\Lesson;
use Illuminate\Support\Collection;

class MistakeService
{
    private array $lessonMap = [];

    public function __construct(private CourseRegistry $courses, private LessonRenderer $renderer) {}

    /** De laatste poging per vraag bepaalt of die nog openstaat, ook na een herkansing. */
    public function outstanding(array $courses, ?int $module = null): Collection
    {
        $latest = ExerciseAttempt::whereIn('course', $courses)
            ->when($module, fn ($query) => $query->where('module_id', $module))
            ->groupBy('course', 'exercise_id')->selectRaw('MAX(id)');

        return ExerciseAttempt::whereIn('id', $latest)->where('is_correct', false)->latest('id')->get()
            ->filter(function ($row) {
                $content = $this->courses->for($row->course);
                $exercise = $content->getExercise($row->exercise_id);

                return $exercise && $exercise->type !== 'text' && $content->getModule($exercise->moduleId)?->isAvailable();
            });
    }

    /** Gebruik de oorspronkelijke les of de theorieles met de meeste gedeelde onderwerpen. */
    public function lessonFor(Exercise $question): ?Lesson
    {
        $course = $this->courses->current();
        $module = $course->getModule($question->moduleId);
        if (! $module) {
            return null;
        }
        if (! isset($this->lessonMap[$module->id])) {
            $exercises = $course->exercises($module);
            $this->lessonMap[$module->id] = $module->lessons->map(function ($lesson) use ($exercises, $course, $module) {
                $ids = $this->renderer->exerciseIds($course->lessonMarkdown($module, $lesson));
                $topics = $exercises->only($ids)->flatMap(fn ($e) => $e->topics)->unique()->all();

                return compact('lesson', 'ids', 'topics');
            });
        }

        $best = null;
        $bestScore = -1;
        foreach ($this->lessonMap[$module->id] as $entry) {
            if (in_array($question->id, $entry['ids'], true)) {
                return $entry['lesson'];
            }
            $score = 2 * count(array_intersect($question->topics, $entry['topics'])) + (int) ($entry['lesson']->kind === 'theory');
            if ($score > $bestScore) {
                $best = $entry['lesson'];
                $bestScore = $score;
            }
        }

        return $best;
    }
}
