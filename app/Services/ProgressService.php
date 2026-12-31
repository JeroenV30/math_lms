<?php

namespace App\Services;

use App\Models\ExerciseAttempt;
use App\Models\LessonProgress;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\TopicMastery;
use App\ValueObjects\Lesson;
use App\ValueObjects\Module;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Voortgang berekenen, modules afronden, scores bijhouden en
 * dashboardgegevens leveren.
 */
class ProgressService
{
    public function __construct(
        private readonly ContentService $content,
        private readonly MasteryService $mastery,
    ) {}

    /**
     * @return Collection<int, ModuleProgress>
     */
    public function all(): Collection
    {
        return ModuleProgress::query()->get()->keyBy('module_id');
    }

    /** Alleen voor weergave. Bezoeken blijven bewaard om de laatste les te kunnen hervatten. */
    public function studiedProgress(): Collection
    {
        $records = $this->all();
        $result = $records->filter(fn ($row) => $row->isAtLeast(ModuleProgress::COMPLETED))->toBase();
        foreach ($this->studiedModuleIds() as $id) {
            if (! $result->has($id)) {
                $row = $records->get($id) ?? new ModuleProgress(['module_id' => $id]);
                $row->status = ModuleProgress::STARTED;
                $result->put($id, $row);
            }
        }

        return $result;
    }

    public function forModule(int $moduleId): ModuleProgress
    {
        return ModuleProgress::query()->firstOrNew(
            ['module_id' => $moduleId],
            ['status' => ModuleProgress::NOT_STARTED, 'attempts' => 0],
        );
    }

    public function status(int $moduleId): string
    {
        return ModuleProgress::query()->where('module_id', $moduleId)->value('status') ?? ModuleProgress::NOT_STARTED;
    }

    /**
     * Markeer een module als bezocht; een nog niet gestarte module wordt 'started'.
     */
    public function touchModule(int $moduleId, ?string $lessonSlug = null): ModuleProgress
    {
        $progress = $this->forModule($moduleId);

        if ($progress->status === ModuleProgress::NOT_STARTED) {
            $progress->status = ModuleProgress::STARTED;
            $progress->started_at = Carbon::now();
        }

        if ($lessonSlug !== null) {
            $progress->last_lesson = $lessonSlug;
        }

        $progress->last_visited_at = Carbon::now();
        $progress->save();

        return $progress;
    }

    public function completeLesson(Module $module, Lesson $lesson): void
    {
        $this->touchModule($module->id, $lesson->slug);

        LessonProgress::query()->updateOrCreate(
            ['module_id' => $module->id, 'lesson_slug' => $lesson->slug],
            ['completed_at' => Carbon::now()],
        );
    }

    /**
     * @return list<string>
     */
    public function completedLessons(int $moduleId): array
    {
        return LessonProgress::query()
            ->where('module_id', $moduleId)
            ->whereNotNull('completed_at')
            ->pluck('lesson_slug')
            ->all();
    }

    /**
     * Verwerk een toetsscore. Vanaf 70% afgerond, vanaf 85% beheerst.
     * Een status gaat nooit achteruit; de beste score telt.
     */
    public function recordQuizScore(Module $module, int $score): ModuleProgress
    {
        $progress = $this->touchModule($module->id);
        $progress->attempts++;
        $progress->score = max($progress->score ?? 0, $score);

        $earned = match (true) {
            $score >= config('course.mastered_score') => ModuleProgress::MASTERED,
            $score >= config('course.completed_score') => ModuleProgress::COMPLETED,
            default => ModuleProgress::STARTED,
        };

        if (! $progress->isAtLeast($earned)) {
            $progress->status = $earned;
        }

        if ($progress->isAtLeast(ModuleProgress::COMPLETED) && $progress->completed_at === null) {
            $progress->completed_at = Carbon::now();
        }

        $progress->save();

        return $progress;
    }

    /**
     * Modules waarin je echt aan de slag bent gegaan: een les afgerond of een opgave gemaakt.
     * Een les alleen openen telt niet; wie vooruit bladert, heeft die stof nog niet bestudeerd.
     *
     * @return list<int>
     */
    public function studiedModuleIds(): array
    {
        return LessonProgress::query()->whereNotNull('completed_at')->distinct()->pluck('module_id')
            ->merge(ExerciseAttempt::query()->distinct()->pluck('module_id'))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Status per oefening: 'solved' (ooit goed) of 'attempted' (alleen fout).
     *
     * @param  iterable<string>  $exerciseIds
     * @return array<string, string>
     */
    public function exerciseStates(iterable $exerciseIds): array
    {
        $ids = collect($exerciseIds)->values()->all();

        if ($ids === []) {
            return [];
        }

        return ExerciseAttempt::query()
            ->whereIn('exercise_id', $ids)
            ->where('context', '!=', 'quiz')
            ->selectRaw('exercise_id, max(is_correct) as solved')
            ->groupBy('exercise_id')
            ->pluck('solved', 'exercise_id')
            ->map(fn ($solved) => $solved ? 'solved' : 'attempted')
            ->all();
    }

    /**
     * De module waar de gebruiker verder kan gaan, met de les.
     *
     * @return array{module: Module, lesson: ?Lesson, read: int}|null
     */
    public function continueTarget(): ?array
    {
        $progress = ModuleProgress::query()
            ->where('status', ModuleProgress::STARTED)
            ->orderByDesc('last_visited_at')
            ->first();

        $module = $progress ? $this->content->getModule($progress->module_id) : null;

        if ($module === null) {
            $done = $this->all()->filter(fn (ModuleProgress $p) => $p->isAtLeast(ModuleProgress::COMPLETED))->keys();
            $module = $this->content->availableModules()->first(fn (Module $m) => ! $done->contains($m->id));
        }

        if ($module === null || ! $module->isAvailable()) {
            return null;
        }

        $completed = $this->completedLessons($module->id);
        $unread = $module->lessons->reject(fn (Lesson $lesson) => in_array($lesson->slug, $completed, true));
        $lesson = $unread->firstWhere('slug', $progress?->last_lesson) ?? $unread->first();

        return ['module' => $module, 'lesson' => $lesson, 'read' => $module->lessons->count() - $unread->count()];
    }

    public function courseProgress(): array
    {
        $modules = $this->content->availableModules();
        $readByModule = LessonProgress::whereNotNull('completed_at')->get()->groupBy('module_id');
        $passedIds = ModuleProgress::whereIn('status', [ModuleProgress::COMPLETED, ModuleProgress::MASTERED])->pluck('module_id');
        $read = $lessons = $passed = $quizzes = 0;
        foreach ($modules as $module) {
            $lessons += $module->lessons->count();
            $read += $module->lessons->pluck('slug')->intersect($readByModule->get($module->id, collect())->pluck('lesson_slug'))->count();
            if ($this->content->hasQuiz($module)) {
                $quizzes++;
                $passed += (int) $passedIds->contains($module->id);
            }
        }
        $percentage = 100 * ($read + $passed) / max(1, $lessons + $quizzes);

        return compact('read', 'lessons', 'passed', 'quizzes', 'percentage');
    }

    public function dashboard(): array
    {
        $progress = $this->studiedProgress()->only($this->content->modules()->keys()->all());
        $total = $this->content->modules()->count();
        $started = $progress->count();
        $completed = $progress->filter(fn (ModuleProgress $p) => $p->isAtLeast(ModuleProgress::COMPLETED))->count();
        $mastery = $this->mastery->all();

        return [
            'modules' => $progress,
            'total_modules' => $total,
            'started' => $started,
            'completed' => $completed,
            ...$this->courseProgress(),
            'continue' => $this->continueTarget(),
            'mastery' => $mastery,
            'strongest' => $mastery->sortByDesc('score')->first(),
            'weakest' => $mastery->count() > 1 ? $mastery->sortBy('score')->first() : null,
            'attempts_today' => ExerciseAttempt::query()->where('created_at', '>=', Carbon::today())->count(),
        ];
    }

    /**
     * Persoonlijke leerstatistiek (bouwplan §42).
     */
    public function statistics(): array
    {
        $attempts = ExerciseAttempt::query()->orderBy('id')->get();
        $perExercise = $attempts->groupBy('exercise_id');
        // De opgeslagen vlag bij open antwoorden betekent 'ingeleverd'.
        $scored = $perExercise->filter(function (Collection $tries) {
            $exercise = $this->content->getExercise($tries->first()->exercise_id);

            return $exercise !== null && $exercise->type !== 'text';
        });
        $firstTry = $scored->filter(function (Collection $tries) {
            $first = $tries->first();

            return $first->is_correct && $first->hints_used === 0 && ! $first->solution_viewed;
        })->count();

        $eventually = $scored->filter(fn (Collection $tries) => $tries->contains('is_correct', true))->count();
        $scoredCount = $scored->count();
        $scoredAttempts = $scored->collapse();
        $percent = fn (int $n) => $scoredCount > 0 ? (int) round($n / $scoredCount * 100) : 0;

        $today = Carbon::today();
        $start = $today->copy()->subDays(13);
        $recent = $attempts->whereBetween('created_at', [$start, $today->copy()->endOfDay()])
            ->countBy(fn (ExerciseAttempt $attempt) => $attempt->created_at->toDateString());
        $byDay = $recent->isEmpty() ? $recent : collect(CarbonPeriod::create($start, $today))
            ->mapWithKeys(fn (CarbonInterface $date) => [$date->toDateString() => $recent->get($date->toDateString(), 0)]);

        return [
            'total_attempts' => $attempts->count(),
            'exercises' => $perExercise->count(),
            'scored_exercises' => $scoredCount,
            'first_try' => $percent($firstTry),
            'after_help' => $percent($eventually - $firstTry),
            'not_yet' => $percent($scoredCount - $eventually),
            'correct_rate' => $scoredAttempts->isNotEmpty()
                ? (int) round($scoredAttempts->where('is_correct', true)->count() / $scoredAttempts->count() * 100)
                : 0,
            'hints_used' => $attempts->sum('hints_used'),
            'average_response' => $attempts->whereNotNull('response_time')->avg('response_time'),
            'by_context' => $attempts->groupBy('context')->map->count(),
            'by_day' => $byDay,
        ];
    }

    /**
     * Wis de voortgang van één cursus, of met null van alle cursussen.
     */
    public function reset(?string $course = null): void
    {
        foreach ([ExerciseAttempt::class, LessonProgress::class, ModuleProgress::class, QuizAttempt::class, TopicMastery::class] as $model) {
            $model::query()
                ->withoutGlobalScope('course')
                ->when($course !== null, fn ($query) => $query->where('course', $course))
                ->delete();
        }
    }

    /**
     * Aantal pogingen en gelezen lessen per cursus, voor de instellingenpagina.
     *
     * @return array<string, array{attempts: int, lessons: int}>
     */
    public function totalsPerCourse(): array
    {
        $count = fn (string $model) => $model::query()->withoutGlobalScope('course')
            ->selectRaw('course, count(*) as n')->groupBy('course')->pluck('n', 'course');

        $attempts = $count(ExerciseAttempt::class);
        $lessons = $count(LessonProgress::class);

        return $attempts->keys()->merge($lessons->keys())->unique()
            ->mapWithKeys(fn (string $course) => [$course => [
                'attempts' => (int) ($attempts[$course] ?? 0),
                'lessons' => (int) ($lessons[$course] ?? 0),
            ]])->all();
    }
}
