<?php

namespace Tests\Feature;

use App\Services\KnowledgeMap;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KnowledgeMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_periods_meet_at_their_boundaries_and_events_stay_in_order(): void
    {
        $map = app(KnowledgeMap::class);
        $data = $map->build();
        $axis = $data['periods'];
        $this->assertSame(0.0, $map->position($axis, -20000000));
        foreach ($axis as $period) {
            $this->assertSame((float) $period['x'], $map->position($axis, $period['from']));
            $this->assertSame((float) ($period['x'] + $period['width']), $map->position($axis, $period['until']));
        }
        foreach ($data['events'] as $events) {
            $positions = array_column($events, 'x');
            $ordered = $positions;
            sort($ordered);
            $this->assertSame($ordered, $positions);
        }
        $ids = array_column(array_merge(...array_values($data['events'])), 'id');
        $this->assertCount($data['total'], array_unique($ids));
        $this->assertCount(10, $data['lanes']);
        $this->assertGreaterThan($data['total'], count($ids));
        $this->assertCount(5, $data['threads']['aristoteles']['rows']);
        $this->assertArrayNotHasKey('wo2', $data['events']);
        $this->assertNotContains('wo2', array_merge(...array_column($data['threads'], 'subjects')));
    }

    public function test_shared_events_use_the_text_and_people_of_the_selected_subject(): void
    {
        $events = app(KnowledgeMap::class)->build()['events'];
        $history = collect($events['geschiedenis'])->firstWhere('id', 'proces-socrates-399');
        $philosophy = collect($events['filosofie'])->firstWhere('id', 'proces-socrates-399');

        $this->assertSame($history['x'], $philosophy['x']);
        $this->assertSame('Het proces tegen Socrates', $history['title']);
        $this->assertSame('Proces en veroordeling van Socrates', $philosophy['title']);
        $this->assertNotSame($history['summary'], $philosophy['summary']);
        $this->assertNotContains('plato', $history['people']);
        $this->assertContains('plato', $philosophy['people']);
    }

    public function test_every_period_has_readable_years_within_its_boundaries(): void
    {
        $periods = app(KnowledgeMap::class)->build()['periods'];
        foreach ($periods as $period) {
            $this->assertGreaterThan(1, count($period['ticks']), $period['label']);
            $this->assertLessThan(9, count($period['ticks']), $period['label']);
            $positions = array_column($period['ticks'], 'x');
            $this->assertSame($positions, array_values(array_unique($positions)));
            foreach ($positions as $x) {
                $this->assertGreaterThanOrEqual($period['x'], $x);
                $this->assertLessThan($period['x'] + $period['width'], $x);
            }
        }
        $this->assertSame('', $periods[0]['start']);
        $this->assertSame('3000 v.Chr.', $periods[1]['start']);
        $this->assertSame(['1900', '1920', '1940', '1960', '1980'], array_column($periods[5]['ticks'], 'label'));
    }

    public function test_the_page_names_every_shared_thinker(): void
    {
        $threads = app(KnowledgeMap::class)->build()['threads'];
        $page = $this->get('/kaart')->assertOk();
        foreach ($threads as $id => $thread) {
            $page->assertSee('<option value="'.$id.'"', false);
        }
    }

    public function test_a_domain_without_events_or_course_is_still_on_the_map(): void
    {
        $this->useFixtureContent();
        $map = app(KnowledgeMap::class)->build();
        $this->assertSame([], $map['events']['biologie']);
        $this->assertSame('ishango-been', $map['events']['wiskunde'][0]['id']);
        $this->get('/kaart')->assertOk()->assertSee('Biologie')->assertSee('Het Ishango-been');
    }
}
