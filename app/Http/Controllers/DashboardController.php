<?php

namespace App\Http\Controllers;

use App\Models\UserSetting;
use App\Services\ContentService;
use App\Services\DomainService;
use App\Services\ProgressService;
use App\Services\ReviewService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(ContentService $content, ProgressService $progress, ReviewService $review, DomainService $domains): View
    {
        $domain = $domains->active();
        $people = $content->people();
        $portraits = collect($domain['portraits'] ?? [])->map(fn ($id) => $content->person($id))
            ->filter(fn ($person) => ! empty($person['image']));

        return view('dashboard.index', [
            'domain' => $domain,
            'name' => UserSetting::get('name'),
            'people' => $portraits->isNotEmpty() ? $portraits : $people->take(4),
            'stats' => $progress->dashboard(),
            'reviewCount' => $review->dueCount(),
            'parts' => $content->parts(),
            'content' => $content,
        ]);
    }
}
