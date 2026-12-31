<?php

namespace App\Http\Controllers;

use App\Models\LessonNote;
use App\Services\ContentService;
use App\Services\LessonRenderer;
use App\Services\ProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(string $module, string $lesson, ContentService $content, LessonRenderer $renderer, ProgressService $progress): View
    {
        $module = $this->availableModule($module);
        $lesson = $this->lesson($module, $lesson);

        return view('lesson.show', [
            'module' => $module,
            'lesson' => $lesson,
            'note' => LessonNote::where('module_id', $module->id)->where('lesson_slug', $lesson->slug)->first(),
            'rendered' => $renderer->render($module, $content->lessonMarkdown($module, $lesson), title: $lesson->title),
            'completedLessons' => $progress->completedLessons($module->id),
            'previous' => $module->lessonBefore($lesson),
            'next' => $module->lessonAfter($lesson),
            'hasQuiz' => $content->quiz($module) !== null,
            'part' => $content->part($module->part),
        ]);
    }

    public function visit(string $module, string $lesson, ProgressService $progress): Response
    {
        $module = $this->availableModule($module);
        $progress->touchModule($module->id, $this->lesson($module, $lesson)->slug);

        return response()->noContent();
    }

    public function saveNote(string $module, string $lesson, Request $request): JsonResponse|RedirectResponse
    {
        $module = $this->availableModule($module);
        $lesson = $this->lesson($module, $lesson);
        $data = $request->validate(['body' => ['present', 'nullable', 'string', 'max:10000'], 'bookmarked' => ['sometimes', 'boolean']]);
        $key = ['module_id' => $module->id, 'lesson_slug' => $lesson->slug];
        $bookmarked = $request->boolean('bookmarked');
        if ($bookmarked || filled($data['body'])) {
            LessonNote::updateOrCreate($key, ['body' => $data['body'], 'bookmarked' => $bookmarked]);
        } else {
            LessonNote::where($key)->delete();
        }

        return $request->expectsJson()
            ? response()->json(['saved' => true])
            : redirect()->route('lesson.show', [$module->slug, $lesson->slug])->with('note_saved', true);
    }

    public function complete(string $module, string $lesson, ContentService $content, ProgressService $progress): RedirectResponse
    {
        $module = $this->availableModule($module);
        $lesson = $this->lesson($module, $lesson);

        $progress->completeLesson($module, $lesson);

        if ($next = $module->lessonAfter($lesson)) {
            return redirect()->route('lesson.show', [$module->slug, $next->slug]);
        }

        return $content->quiz($module) !== null
            ? redirect()->route('quiz.show', $module->slug)
            : redirect()->route('module.show', $module->slug);
    }
}
