<?php

namespace App\Http\Controllers;

use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Services\ConnectionService;
use App\Services\ContentService;
use App\Services\CourseRegistry;
use App\Services\ProgressService;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function show(string $module, ContentService $content, ProgressService $progress, ConnectionService $connections, CourseRegistry $courses): View
    {
        $module = $this->module($module);
        $exercises = $module->isAvailable() ? $content->exercises($module) : collect();
        $states = $progress->exerciseStates($exercises->keys());

        return view('course.module', [
            'module' => $module,
            'part' => $content->part($module->part),
            'progress' => $progress->studiedProgress()->get($module->id) ?? new ModuleProgress(['status' => ModuleProgress::NOT_STARTED]),
            'completedLessons' => $progress->completedLessons($module->id),
            'quiz' => $module->isAvailable() ? $content->quiz($module) : null,
            'quizAttempts' => QuizAttempt::query()->where('module_id', $module->id)->latest()->limit(5)->get(),
            'exerciseCount' => $exercises->count(),
            'solvedCount' => collect($states)->filter(fn ($s) => $s === 'solved')->count(),
            'previous' => $content->previousModule($module),
            'next' => $content->nextModule($module),
            'prerequisites' => collect($module->prerequisites)->map(fn ($id) => $content->getModule($id))->filter(),
            'events' => collect($module->timeline)->map(fn ($id) => $content->timelineEvent($id))->filter(),
            'people' => collect($module->people)->map(fn ($id) => $content->person($id))->filter(),
            'related' => $connections->relatedModules($module, $courses->currentId()),
            'content' => $content,
        ]);
    }
}
