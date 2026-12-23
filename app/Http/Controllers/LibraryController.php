<?php

namespace App\Http\Controllers;

use App\Services\ContentService;
use App\Services\CourseRegistry;
use App\Services\SearchService;
use App\Services\StudyService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function glossary(ContentService $content): View
    {
        return view('library.glossary', [
            'groups' => $content->glossary()->groupBy(fn (array $entry) => Str::upper(Str::substr(Str::ascii($entry['term']), 0, 1))),
        ]);
    }

    public function formulas(ContentService $content): View
    {
        return view('library.formulas', [
            'formulas' => $content->formulas()->groupBy(fn (array $formula) => $formula['module']->id),
            'content' => $content,
        ]);
    }

    /**
     * Zoeken binnen de cursus van dit domein.
     */
    public function search(Request $request, ContentService $content, CourseRegistry $courses, SearchService $search): View
    {
        return $this->results($request, $search, $content->page('search'), $courses->currentId());
    }

    /**
     * Zoeken in alle domeinen tegelijk, vanaf de kaart van kennis.
     */
    public function searchAll(Request $request, SearchService $search, StudyService $study): View
    {
        return $this->results($request, $search, [
            'eyebrow' => 'Bibliotheek', 'title' => 'Zoeken in alle domeinen', 'placeholder' => 'Zoek in lessen, begrippen en personen van elk domein…',
        ], domains: $study->visible());
    }

    private function results(Request $request, SearchService $search, array $page, ?string $course = null, ?Collection $domains = null): View
    {
        $query = is_string($request->query('q')) ? Str::substr(trim($request->query('q')), 0, 120) : '';
        $type = is_string($request->query('type')) && isset(SearchService::TYPES[$request->query('type')]) ? $request->query('type') : '';
        $selected = is_string($request->query('domein')) && $domains?->has($request->query('domein')) ? $request->query('domein') : '';
        $matches = $course
            ? $search->search($course, $query, $type)
            : $search->searchAll($query, $selected ? [$selected] : $domains->keys()->all(), $type);
        $perPage = 20;
        $number = max(1, min((int) ceil($matches->count() / $perPage), $request->integer('pagina', 1)));
        $action = $course ? route('search') : route('search.all');
        $results = new LengthAwarePaginator($matches->forPage($number, $perPage)->values(), $matches->count(), $perPage, $number, [
            'path' => $action, 'pageName' => 'pagina', 'query' => array_filter(['q' => $query, 'type' => $type, 'domein' => $selected], fn ($value) => $value !== ''),
        ]);

        return view('library.search', [
            ...compact('query', 'page', 'action', 'results', 'domains', 'type', 'selected'),
            'types' => SearchService::TYPES,
        ]);
    }
}
