<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use App\Services\ContentService;
use App\Services\ProgressService;
use Illuminate\View\View;

class ProgressController extends Controller
{
    public function index(ContentService $content, ProgressService $progress): View
    {
        $dashboard = $progress->dashboard();
        $mastery = $dashboard['mastery'];
        $strongThreshold = (int) config('course.mastered_score');
        $weakThreshold = (int) config('course.weak_threshold');

        return view('progress.index', [
            'dashboard' => $dashboard,
            'stats' => $progress->statistics(),
            'mastery' => $mastery,
            'strong' => $mastery->filter(fn ($m) => $m->score >= $strongThreshold)->sortByDesc('score')->take(5),
            'weak' => $mastery->filter(fn ($m) => $m->score < $weakThreshold)->sortBy('score')->take(5),
            'parts' => $content->parts(),
            'moduleProgress' => $dashboard['modules'],
            'quizAttempts' => QuizAttempt::query()->latest()->limit(10)->get(),
            'content' => $content,
        ]);
    }
}
