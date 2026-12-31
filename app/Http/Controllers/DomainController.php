<?php

namespace App\Http\Controllers;

use App\Services\ContentService;
use App\Services\CourseRegistry;
use App\Services\DomainService;
use App\Services\KnowledgeMap;
use App\Services\StudyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class DomainController extends Controller
{
    /**
     * Startpagina: kies de kennisdomeinen of een toepassing. Herhalingen van vandaag staan hier voor alle domeinen samen.
     */
    public function home(DomainService $domains, StudyService $study): View
    {
        $visible = $study->visible();
        $minutes = request()->integer('minuten');
        $minutes = in_array($minutes, [15, 30, 60], true) ? $minutes : 30;

        return view('domains.home', [
            'page' => $domains->overview()['home'] ?? [],
            'sections' => $domains->sections()->map(fn (array $section) => [
                ...$section,
                'domains' => $domains->inSection($section['id']),
            ])->filter(fn (array $section) => $section['domains']->isNotEmpty())->values(),
            'domains' => $domains->all(),
            ...$study->program($visible, $minutes),
        ]);
    }

    /**
     * Kaart van menselijke kennis: alle kennisdomeinen.
     */
    public function index(DomainService $domains, StudyService $study, KnowledgeMap $map): View
    {
        $data = $map->build();

        return view('domains.index', [
            'section' => $domains->section('kennis'),
            'overview' => $study->overview($study->visible()->filter(fn ($domain) => $domains->sectionOf($domain) === 'kennis')),
            ...$data,
            // Voor het script op de kaart, in de volgorde van de kerven per rij.
            'mapData' => [
                'periods' => array_map(fn ($period) => ['x' => $period['x'], 'width' => $period['width']], $data['periods']),
                'subjects' => $data['lanes']->mapWithKeys(fn ($domain) => [$domain['id'] => [
                    'name' => $domain['name'],
                    'timeline' => route('history.index', ['domain' => $domain['id']]),
                    'people' => route('people.index', ['domain' => $domain['id']]),
                    'events' => $data['events'][$domain['id']],
                ]]),
                'people' => array_map(fn ($person) => Arr::only($person, ['name', 'lived', 'known_for', 'subjects', 'x']), $data['threads']),
            ],
        ]);
    }

    /**
     * De toepassingen, per groep (SubCode, Persoonlijk).
     */
    public function applications(DomainService $domains, StudyService $study): View
    {
        return view('domains.applications', [
            'section' => $domains->section('toepassingen'),
            'overview' => $study->overview($study->visible()->where('section', 'toepassingen')),
            'groups' => $domains->groups('toepassingen'),
        ]);
    }

    /**
     * Startpagina van een domein: het dashboard als het domein een cursus heeft, anders de opzet.
     */
    public function show(DomainService $domains, CourseRegistry $courses): View
    {
        if ($courses->currentId() !== null) {
            return app()->call(DashboardController::class);
        }

        return view('domains.show', ['domain' => $domains->active()]);
    }

    /**
     * Oud adres van de startles (/kennis/{domein}/les/{les}): die les is nu les 1 van module 1.
     */
    public function legacyLesson(ContentService $content): RedirectResponse
    {
        $module = $content->availableModules()->first() ?? abort(404, 'Dit domein heeft nog geen lessen.');

        return redirect()->route('lesson.show', [$module->slug, $module->firstLesson()->slug], 301);
    }
}
