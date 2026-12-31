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
        $this->assertCount(5, $data['threads']['aristoteles']['rows']);
        $this->assertArrayNotHasKey('wo2', $data['events']);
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
