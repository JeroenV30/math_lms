<?php

namespace App\Http\Controllers;

use App\Models\LessonNote;
use App\Services\CourseRegistry;
use App\Services\MistakeService;
use App\Services\StudyService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyController extends Controller
{
    public function index(StudyService $study, MistakeService $mistakes): View
    {
        $visible = $study->visible();
        $ids = $visible->keys();
        $reviews = $study->reviews($visible);
        $pending = $mistakes->outstanding($ids->all())->groupBy('course')->map->count();
        $overview = $study->overview($visible);

        return view('study.index', [
            'overview' => $overview, 'reviews' => $reviews, 'mistakes' => $pending,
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
