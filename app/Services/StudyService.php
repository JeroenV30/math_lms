<?php

namespace App\Services;

use App\Models\ExerciseAttempt;
use App\Models\LessonProgress;
use App\Models\ModuleProgress;
use App\Models\TopicMastery;
use App\Models\UserSetting;
use Illuminate\Support\Collection;

class StudyService
{
    public function __construct(private CourseRegistry $courses, private DomainService $domains) {}

    /** Echte studieactiviteit gaat voor, met behoud van de volgorde binnen beide groepen. */
    public function switcher(): Collection
    {
        $started = LessonProgress::withoutGlobalScope('course')->whereNotNull('completed_at')->distinct()->pluck('course')
            ->merge(ExerciseAttempt::withoutGlobalScope('course')->distinct()->pluck('course'));

        return $this->domains->visible()->sortByDesc(fn ($domain) => $started->contains($domain['id']));
    }

    public function visible(): Collection
    {
        return $this->domains->visible()->whereIn('id', $this->courses->ids())->keyBy('id');
    }

    /** Laatst geopende, nog niet gelezen les, anders de volgende les of toets. */
    public function resume(Collection $visible): ?array
    {
        $recent = ModuleProgress::whereIn('course', $visible->keys())
            ->whereNotNull('last_visited_at')->orderByDesc('last_visited_at')->orderByDesc('id')->get();
        foreach ($recent as $progress) {
            $id = $progress->course;
            $course = $this->courses->for($id);
            $module = $course->getModule($progress->module_id);
            if (! $module?->isAvailable()) {
                continue;
            }

            if ($progress->isAtLeast(ModuleProgress::COMPLETED)) {
                $done = $recent->where('course', $id)->filter(fn ($row) => $row->isAtLeast(ModuleProgress::COMPLETED))->pluck('module_id');
                $module = $course->availableModules()->first(fn ($candidate) => ! $done->contains($candidate->id));
                if (! $module) {
                    continue;
                }
                $progress = $recent->where('course', $id)->firstWhere('module_id', $module->id);
            }

            $read = LessonProgress::where('course', $id)->where('module_id', $module->id)
                ->whereNotNull('completed_at')->pluck('lesson_slug');
            $unread = $module->lessons->reject(fn ($lesson) => $read->contains($lesson->slug));
            $lesson = $unread->firstWhere('slug', $progress?->last_lesson) ?? $unread->first();
            $args = ['domain' => $id, 'module' => $module->slug];
            $quiz = ! $lesson && $course->quiz($module);
            if (! $lesson && ! $quiz) {
                continue;
            }

            return [
                'domain' => $visible[$id], 'module' => $module,
                'title' => $lesson?->title ?? 'Hoofdstuktoets',
                'url' => $quiz ? route('quiz.show', $args) : route('lesson.show', [...$args, 'lesson' => $lesson->slug]),
            ];
        }

        return null;
    }

    public function overview(Collection $visible): Collection
    {
        return $visible->map(fn ($domain, $id) => $this->courses->within($id, function ($content) use ($domain) {
            $progress = app(ProgressService::class)->courseProgress();

            return $progress + ['domain' => $domain, 'total' => $content->availableModules()->count(), 'done' => $progress['passed']];
        }))->sortByDesc('read');
    }

    public function reviewSummary(Collection $visible): Collection
    {
        $due = TopicMastery::whereIn('course', $visible->keys())->where('next_review_at', '<=', now())
            ->orderBy('next_review_at')->pluck('course')->unique();

        return $due->mapWithKeys(fn ($id) => [$id => $this->courses->within($id, fn () => app(ReviewService::class)->summary())])
            ->where('count', '>', 0);
    }

    public function reviews(Collection $visible): Collection
    {
        return $this->reviewSummary($visible)->map(fn ($summary) => $summary['count']);
    }

    public function program(Collection $visible, int $minutes): array
    {
        $summary = $this->reviewSummary($visible);
        $reviews = $summary->map(fn ($row) => $row['count']);
        $pending = app(MistakeService::class)->outstanding($visible->keys()->all())->groupBy('course')->map->count();
        $resume = $this->resume($visible);
        $thisWeek = LessonProgress::whereIn('course', $visible->keys())->whereNotNull('completed_at')
            ->where('created_at', '>=', now()->startOfWeek())->count();
        $goal = (int) UserSetting::get('weekly_goal', 0);
        $reviewTopics = $summary->sum('topics');
        $steps = [];
        foreach (['practice.mistakes' => $pending, 'review.index' => $reviews] as $route => $counts) {
            if ($counts->isEmpty()) {
                continue;
            }
            $id = $counts->sortDesc()->keys()->first();
            // Reserveer minimaal de helft van de tijd voor de les of toets.
            $limit = min($counts[$id], intdiv($minutes, 8), (int) config('course.review_session_size'));
            $steps[] = [
                'url' => route($route, ['domain' => $id, 'aantal' => $limit]),
                'label' => ($route === 'practice.mistakes' ? 'Fouten oefenen' : 'Herhalen').' voor '.$visible[$id]['name'],
                'minutes' => $limit * 2,
            ];
        }
        $steps[] = [
            'label' => $resume ? 'Verder met '.$resume['title'] : 'Kies een les op de kaart',
            'url' => $resume['url'] ?? route('domains.index'),
            'minutes' => $minutes - array_sum(array_column($steps, 'minutes')),
        ];

        if (! $resume && $pending->isEmpty() && $reviews->isEmpty() && ! ModuleProgress::whereIn('course', $visible->keys())->exists()) {
            $steps = [];
        }

        return compact('minutes', 'steps', 'thisWeek', 'goal', 'reviews', 'reviewTopics');
    }
}
