<?php

namespace App\Services;

use App\Models\ExerciseAttempt;
use App\Models\LessonProgress;
use App\Models\TopicMastery;
use App\ValueObjects\Exercise;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Selecteert herhalingsvragen (spaced repetition).
 *
 * Begin bij het zwakste onderwerp en geef elk onderwerp eerst één beurt.
 * Een korte sessie bevat alleen vragen die echt aan de beurt zijn.
 */
class ReviewService
{
    public function __construct(
        private readonly ContentService $content,
        private readonly ProgressService $progress,
        private readonly CourseRegistry $courses,
    ) {}

    /**
     * @return Collection<string, TopicMastery>
     */
    public function dueTopics(): Collection
    {
        return TopicMastery::query()
            ->whereNotNull('next_review_at')
            ->where('next_review_at', '<=', Carbon::now())
            ->orderBy('score')
            ->get()
            ->keyBy('topic');
    }

    public function sessionSize(int $dueTopics): int
    {
        return min(config('course.review_session_size'), max(0, $dueTopics) * config('course.review_per_topic'));
    }

    /** @return Collection<int, array{exercise: Exercise, reason: string, topic: string}> */
    public function session(?int $size = null): Collection
    {
        $due = $this->dueTopics();
        $limit = min($size ?? PHP_INT_MAX, $this->sessionSize($due->count()));
        if ($limit < 1) {
            return collect();
        }

        $random = new Randomizer(new Mt19937(crc32(Carbon::today()->toDateString())));
        $queues = [];
        foreach ($random->shuffleArray($this->pool()->values()->all()) as $exercise) {
            foreach ($exercise->topics as $topic) {
                if ($due->has($topic)) {
                    $queues[$topic][] = $exercise;
                }
            }
        }

        $selected = collect();
        for ($round = 0; $round < config('course.review_per_topic'); $round++) {
            foreach ($due as $topic => $mastery) {
                while (! empty($queues[$topic])) {
                    $exercise = array_pop($queues[$topic]);
                    if ($selected->has($exercise->id)) {
                        continue;
                    }
                    $reason = $mastery->score < config('course.weak_threshold') ? 'weak' : 'normal';
                    $selected->put($exercise->id, compact('exercise', 'reason', 'topic'));
                    if ($selected->count() === $limit) {
                        return $selected->values();
                    }
                    break;
                }
            }
        }

        return $selected->values();
    }

    /**
     * Het aantal voor de teller in de menubalk, die op elke pagina staat. De sessie
     * samenstellen leest alle oefeningen; de uitkomst verandert pas als er een
     * onderwerp aan de beurt komt, een poging bijkomt of een les wordt afgerond.
     */
    public function dueCount(): int
    {
        return $this->summary()['count'];
    }

    public function summary(): array
    {
        $key = implode(':', [
            'review-due-2',
            $this->courses->currentId() ?? CourseRegistry::DEFAULT,
            Carbon::today()->toDateString(),
            md5(json_encode($this->dueTopics()->pluck('score', 'topic'))),
            ExerciseAttempt::query()->max('id') ?? 0,
            LessonProgress::query()->count(),
        ]);

        return Cache::remember($key, Carbon::now()->addHour(), function () {
            $items = $this->session();

            return ['count' => $items->count(), 'topics' => $items->pluck('topic')->unique()->count()];
        });
    }

    /**
     * Oefeningen uit modules die de gebruiker bestudeerd heeft (zie
     * ProgressService::studiedModuleIds), behalve wat vandaag al goed is herhaald.
     *
     * @return Collection<string, Exercise>
     */
    private function pool(): Collection
    {
        $studiedModules = $this->progress->studiedModuleIds();

        $doneToday = ExerciseAttempt::query()
            ->where('context', 'review')
            ->where('is_correct', true)
            ->where('created_at', '>=', Carbon::today())
            ->pluck('exercise_id')
            ->flip();

        return $this->content->allExercises()
            ->filter(fn (Exercise $e) => $e->type !== 'text' && ! $e->leansOnLesson() && in_array($e->moduleId, $studiedModules, true))
            ->reject(fn (Exercise $e) => $doneToday->has($e->id));
    }
}
