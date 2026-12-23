<?php

namespace App\Http\Controllers;

use App\Models\LessonNote;
use App\Models\LessonProgress;
use App\Models\ModuleProgress;
use App\Models\UserSetting;
use App\Services\CourseRegistry;
use App\Services\MistakeService;
use App\Services\StudyService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyController extends Controller
{
    public function index(Request $request, StudyService $study, CourseRegistry $courses, MistakeService $mistakes): View
    {
        $visible = $study->visible();
        $ids = $visible->keys();
        $reviews = $study->reviews($visible);
        $resume = $study->resume($visible);
        $pending = $mistakes->outstanding($ids->all())->groupBy('course')->map->count();
        $finished = ModuleProgress::whereIn('course', $ids)->whereIn('status', [ModuleProgress::COMPLETED, ModuleProgress::MASTERED])
            ->get()->groupBy('course');
        $read = LessonProgress::whereIn('course', $ids)->whereNotNull('completed_at');
        $thisWeek = (clone $read)->where('created_at', '>=', now()->startOfWeek())->count();
        $lessons = $read->selectRaw('course, count(*) as n')->groupBy('course')->pluck('n', 'course');
        $overview = $visible->map(function ($domain, $id) use ($courses, $finished, $lessons) {
            $modules = $courses->for($id)->availableModules();

            return [
                'domain' => $domain, 'total' => $modules->count(),
                'done' => $finished->get($id, collect())->whereIn('module_id', $modules->keys())->count(),
                'read' => $lessons->get($id, 0),
            ];
        })->sortByDesc('read');

        $minutes = in_array($request->integer('minuten'), [15, 30, 60], true) ? $request->integer('minuten') : 30;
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
                'label' => ($route === 'practice.mistakes' ? 'Fouten oefenen' : 'Herhalen').' · '.$visible[$id]['name'],
                'minutes' => $limit * 2,
            ];
        }
        $steps[] = [
            'label' => $resume ? 'Verder met '.$resume['title'] : 'Kies een les op de kaart',
            'url' => $resume['url'] ?? route('domains.index'),
            'minutes' => $minutes - array_sum(array_column($steps, 'minutes')),
        ];

        return view('study.index', [
            'overview' => $overview, 'reviews' => $reviews, 'mistakes' => $pending,
            'minutes' => $minutes, 'steps' => $steps, 'thisWeek' => $thisWeek,
            'goal' => (int) UserSetting::get('weekly_goal', 0),
            'saved' => LessonNote::whereIn('course', $ids)->count(),
        ]);
    }

    public function saved(Request $request, StudyService $study, CourseRegistry $courses): View
    {
        $visible = $study->visible();
        $query = trim($request->string('q')->limit(100, '')->toString());
        $bookmarks = $request->boolean('bladwijzers');
        $notes = LessonNote::whereIn('course', $visible->keys())
            ->when($bookmarks, fn ($q) => $q->where('bookmarked', true))
            ->latest('updated_at')->latest('id')->get()->map(function ($note) use ($courses, $visible, $query) {
                $module = $courses->for($note->course)->getModule($note->module_id);
                $lesson = $module?->lesson($note->lesson_slug);
                $name = $visible[$note->course]['name'];
                if ($query !== '' && mb_stripos(implode(' ', [$name, $module?->title, $lesson?->title, $note->body]), $query) === false) {
                    return null;
                }

                return [
                    'name' => $name, 'note' => $note, 'lesson' => $lesson,
                    'url' => $lesson && $module->isAvailable() ? route('lesson.show', [
                        'domain' => $note->course, 'module' => $module->slug, 'lesson' => $lesson->slug,
                    ]) : null,
                ];
            })->filter();

        return view('study.saved', compact('notes', 'query', 'bookmarks'));
    }
}
