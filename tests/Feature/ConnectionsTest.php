<?php

namespace Tests\Feature;

use App\Services\ConnectionService;
use App\Services\CourseRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verbindingen tussen domeinen, op de echte content: dezelfde persoon-id in twee domeinen
 * koppelt profielen en modules, en /tijdlijn toont de gebeurtenissen van alle domeinen.
 */
class ConnectionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_single_reference_connects_person_and_event_in_both_directions(): void
    {
        $courses = app(CourseRegistry::class);
        foreach ([
            ['filosofie', 'plato', 'proces-socrates-399'],
            ['aarde-en-ruimte', 'james-hall', 'hutton-siccar-point'],
            ['taal-en-communicatie', 'aristoteles', 'aristoteles-retorica'],
        ] as [$domain, $id, $event]) {
            $content = $courses->for($domain);
            $events = $content->eventsForPerson($content->person($id));
            $people = $content->peopleForEvent($content->timelineEvent($event));
            $this->assertCount(1, $events->where('id', $event));
            $this->assertCount(1, $people->where('id', $id));
            $this->get("/kennis/{$domain}/personen/{$id}")->assertOk()
                ->assertSee('href="'.route('history.index', ['domain' => $domain]).'#'.$event.'"', false);
            $this->get("/kennis/{$domain}/tijdlijn")->assertOk()
                ->assertSee('href="'.route('people.show', ['domain' => $domain, 'person' => $id]).'"', false);
        }
    }

    public function test_a_person_links_to_the_same_person_in_other_domains(): void
    {
        $this->get('/kennis/wiskunde/personen/eratosthenes')
            ->assertOk()
            ->assertSee('Ook in andere domeinen')
            ->assertSee('href="'.route('people.show', ['domain' => 'aarde-en-ruimte', 'person' => 'eratosthenes']).'"', false);
    }

    public function test_related_modules_work_in_both_directions(): void
    {
        $courses = app(CourseRegistry::class);
        $connections = app(ConnectionService::class);

        $fromMath = $connections->relatedModules($courses->for('wiskunde')->getModule(11), 'wiskunde');
        $this->assertTrue($fromMath->contains(fn (array $r) => $r['domain']['id'] === 'aarde-en-ruimte' && $r['module']->id === 1));

        $fromEarth = $connections->relatedModules($courses->for('aarde-en-ruimte')->getModule(1), 'aarde-en-ruimte');
        $this->assertTrue($fromEarth->contains(fn (array $r) => $r['domain']['id'] === 'wiskunde' && $r['module']->id === 11));

        $this->get('/kennis/wiskunde/cursus/11')->assertOk()->assertSee('Verwant in andere domeinen')->assertSee('Via Eratosthenes');
    }

    public function test_the_shared_timeline_shows_every_domain_in_time_order(): void
    {
        $events = app(ConnectionService::class)->timeline();

        $this->assertSame($events->pluck('sort_year')->sort()->values()->all(), $events->pluck('sort_year')->all());
        $this->assertGreaterThan(5, $events->pluck('domain.id')->unique()->count());
        $this->assertNotContains('', $events->pluck('period')->all());

        $this->get('/tijdlijn')->assertOk()->assertSee('Oudheid')->assertSee('Geschiedenis')->assertSee('Biologie');
        $this->get('/')->assertSee('href="'.route('history.all').'"', false);
    }

    public function test_an_event_shared_by_two_domains_appears_once(): void
    {
        $shared = app(ConnectionService::class)->timeline()->where('id', 'shang-orakelbotten');

        $this->assertCount(1, $shared);
        $this->assertSame(['geschiedenis', 'taal-en-communicatie'], array_column($shared->first()['domains'], 'id'));

        $this->get('/tijdlijn')
            ->assertOk()
            ->assertSee('href="'.route('history.index', ['domain' => 'taal-en-communicatie']).'#shang-orakelbotten"', false);
    }

    public function test_large_pages_are_compressed_only_when_the_browser_accepts_it(): void
    {
        $plain = $this->get('/tijdlijn', ['Accept-Encoding' => ''])->assertOk()->assertHeaderMissing('Content-Encoding');
        $this->assertStringContainsString('</html>', $plain->getContent());

        $packed = $this->get('/tijdlijn', ['Accept-Encoding' => 'gzip'])->assertOk()->assertHeader('Content-Encoding', 'gzip');
        $html = gzdecode($packed->getContent());

        $this->assertStringContainsString('</html>', $html);
        $this->assertLessThan(strlen($html) / 3, strlen($packed->getContent()));
        $packed->assertHeader('Content-Length', (string) strlen($packed->getContent()));
    }
}
