<?php

namespace App\Services;

use App\Models\LessonProgress;
use App\Models\ModuleProgress;
use App\Models\TopicMastery;
use Illuminate\Support\Collection;

class StudyService
{
    public function __construct(private CourseRegistry $courses, private DomainService $domains) {}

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

    public function reviews(Collection $visible): Collection
    {
        // Alleen een herhalingssessie samenstellen voor cursussen die aan de beurt zijn.
        $due = TopicMastery::whereIn('course', $visible->keys())->where('next_review_at', '<=', now())
            ->orderBy('next_review_at')->pluck('course')->unique();

        return $due->mapWithKeys(fn ($id) => [$id => $this->courses->within($id, fn () => app(ReviewService::class)->dueCount())])->filter();
    }
}
