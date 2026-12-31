<?php

namespace Tests\Feature;

use App\Models\ModuleProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_shortest_and_longest_course_have_one_link_per_module(): void
    {
        foreach (['kleuren' => 1, 'wiskunde' => 42] as $domain => $count) {
            $html = $this->get('/kennis/'.$domain)->assertOk()->getContent();
            $this->assertSame($count, substr_count($html, 'class="route-mark"'));
            $this->assertSame(1, substr_count($html, 'aria-current="step"'));
        }
    }

    public function test_marks_distinguish_all_states_and_ignore_visits_without_erasing_them(): void
    {
        $this->useFixtureContent();
        $this->post('/kennis/wiskunde/cursus/tellen/les/introductie/bezocht')->assertNoContent();
        $url = '/kennis/wiskunde';
        $this->get($url)->assertSee('0 van 2 modules')->assertSee('Tellen (Niet begonnen)');
        $this->get($url.'/cursus')->assertOk()->assertViewHas('moduleProgress', fn ($rows) => ! $rows->has(1));
        $this->get($url.'/voortgang')->assertOk()->assertViewHas('moduleProgress', fn ($rows) => ! $rows->has(1));
        $this->assertSame('introductie', ModuleProgress::sole()->last_lesson);
        $this->post($url.'/cursus/tellen/les/introductie/gelezen');
        $this->get($url)->assertSee('Tellen (Begonnen)')->assertSee('1 van 2 modules');
        foreach (['completed' => 'Afgerond', 'mastered' => 'Beheerst'] as $status => $label) {
            ModuleProgress::sole()->update(['status' => $status]);
            $this->get($url)->assertSee("Tellen ({$label})")->assertSee('data-status="'.$status.'"', false);
        }
    }

    public function test_active_course_comes_first_in_switcher(): void
    {
        $this->useFixtureContent();
        $this->post('/kennis/geschiedenis/cursus/bronnen/les/introductie/gelezen')->assertRedirect();
        $this->get('/kennis/wiskunde')->assertSeeInOrder(['id="switcher"', 'Geschiedenis', 'Wiskunde'], false);
    }
}
