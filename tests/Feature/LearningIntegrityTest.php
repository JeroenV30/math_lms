<?php

namespace Tests\Feature;

use App\Models\TopicMastery;
use App\Services\DomainService;
use App\Services\ReviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Scores en herhalingen moeten iets zeggen over wat je beheerst: niet op te drijven
 * door te herladen, en niet gevuld met stof die je alleen hebt opengeslagen.
 */
class LearningIntegrityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useFixtureContent();
    }

    public function test_repeating_a_solved_exercise_on_the_same_day_adds_no_mastery(): void
    {
        $this->postJson('/kennis/wiskunde/oefening/01-001/controleer', ['answer' => '518'])->assertJson(['correct' => true]);
        $score = TopicMastery::query()->value('score');

        // Herladen en hetzelfde antwoord opnieuw insturen: de poging telt, de score niet.
        $this->postJson('/kennis/wiskunde/oefening/01-001/controleer', ['answer' => '518'])
            ->assertJson(['correct' => true, 'mastery' => []]);

        $this->assertSame($score, TopicMastery::query()->value('score'));
        $this->assertDatabaseCount('exercise_attempts', 2);

        // Een dag later telt een goed antwoord weer mee.
        Carbon::setTestNow(Carbon::tomorrow()->addHours(10));
        $this->postJson('/kennis/wiskunde/oefening/01-001/controleer', ['answer' => '518']);
        $this->assertGreaterThan($score, TopicMastery::query()->value('score'));
    }

    public function test_open_answers_count_as_activity_without_affecting_correctness_statistics(): void
    {
        $this->postJson('/kennis/wiskunde/oefening/01-006/controleer', [
            'answer' => 'Acht is het aantal voorwerpen, ongeacht of je appels of schapen telt.',
        ])->assertOk()->assertJson(['code' => 'submitted']);

        $this->get('/kennis/wiskunde/voortgang')->assertOk()->assertSee('0 automatisch beoordeeld');

        $this->postJson('/kennis/wiskunde/oefening/01-001/controleer', ['answer' => '1'])->assertJson(['correct' => false]);
        $this->postJson('/kennis/wiskunde/oefening/01-001/controleer', ['answer' => '518'])->assertJson(['correct' => true]);

        $stats = $this->get('/kennis/wiskunde/voortgang')->assertOk()->viewData('stats');
        $this->assertSame(3, $stats['total_attempts']);
        $this->assertSame(2, $stats['exercises']);
        $this->assertSame(1, $stats['scored_exercises']);
        $this->assertSame(0, $stats['first_try']);
        $this->assertSame(100, $stats['after_help']);
        $this->assertSame(0, $stats['not_yet']);
        $this->assertSame(50, $stats['correct_rate']);
    }

    public function test_activity_chart_uses_the_last_fourteen_calendar_days(): void
    {
        $exercise = '/kennis/wiskunde/oefening/01-001/controleer';
        $this->travelTo(Carbon::parse('2026-10-01 10:00'), fn () => $this->postJson($exercise, ['answer' => '1'])->assertOk());
        $this->travelTo(Carbon::parse('2026-10-02 00:00'), fn () => $this->postJson($exercise, ['answer' => '1'])->assertOk());

        $this->travelTo(Carbon::parse('2026-10-15 12:00'), function () use ($exercise) {
            $this->postJson($exercise, ['answer' => '518'])->assertOk();
            $stats = $this->get('/kennis/wiskunde/voortgang')->assertOk()->viewData('stats');
            $byDay = $stats['by_day'];

            $this->assertSame(3, $stats['total_attempts']);
            $this->assertCount(14, $byDay);
            $this->assertSame('2026-10-02', $byDay->keys()->first());
            $this->assertSame('2026-10-15', $byDay->keys()->last());
            $this->assertSame(1, $byDay->get('2026-10-02'));
            $this->assertSame(0, $byDay->get('2026-10-03'));
            $this->assertSame(1, $byDay->get('2026-10-15'));
        });
    }

    public function test_the_strong_topics_use_the_configured_mastery_threshold(): void
    {
        config(['course.mastered_score' => 90]);
        TopicMastery::query()->create(['topic' => 'multiplication', 'score' => 89]);
        TopicMastery::query()->create(['topic' => 'counting', 'score' => 90]);

        $strong = $this->get('/kennis/wiskunde/voortgang')->assertOk()->viewData('strong');
        $this->assertSame(['counting'], $strong->pluck('topic')->all());
    }

    public function test_only_studied_modules_count_as_started_and_feed_the_review(): void
    {
        Carbon::setTestNow('2026-10-02 10:00:00');

        // Een les alleen openen is nog geen studie.
        $this->get('/kennis/wiskunde/cursus/tellen/les/theorie')->assertOk();
        $this->get('/kennis/wiskunde')->assertSee('0 van 2 modules');

        // Een onderwerp dat aan de beurt is zonder bestudeerde module: geen herhaalvragen.
        TopicMastery::query()->create(['topic' => 'counting', 'score' => 40, 'correct_answers' => 0, 'wrong_answers' => 1, 'review_streak' => 0, 'next_review_at' => Carbon::now()->subHour()]);
        $this->assertSame(0, app(ReviewService::class)->dueCount());

        // Na een gelezen les wel.
        $this->post('/kennis/wiskunde/cursus/tellen/les/theorie/gelezen');
        $this->assertGreaterThan(0, app(ReviewService::class)->dueCount());
        $this->get('/kennis/wiskunde')->assertSee('1 van 2 modules');
    }

    public function test_the_map_collects_todays_reviews_from_every_domain(): void
    {
        Carbon::setTestNow('2026-10-02 10:00:00');
        $this->get('/')->assertOk()->assertDontSee('Vandaag herhalen');

        $this->postJson('/kennis/wiskunde/oefening/01-001/controleer', ['answer' => '1']);
        Carbon::setTestNow('2026-10-02 16:00:00');

        $this->get('/')
            ->assertOk()
            ->assertSee('Vandaag herhalen')
            ->assertSee('href="'.route('review.index', ['domain' => 'wiskunde']).'"', false);
    }

    public function test_search_ranks_titles_first_and_needs_every_word(): void
    {
        $response = $this->get('/kennis/wiskunde/zoeken?q=tellen')->assertOk();
        $results = $response->viewData('results');

        $this->assertSame('Module', $results->first()['type']);
        $this->assertStringContainsString('Tellen', $results->first()['title']);
        $this->assertSame($results->sortByDesc('score')->pluck('score')->all(), $results->pluck('score')->all());

        $this->assertCount(0, $this->get('/kennis/wiskunde/zoeken?q=tellen+qwxyz')->viewData('results'));
    }

    public function test_search_from_the_map_covers_every_domain(): void
    {
        $results = $this->get('/zoeken?q=bronnen')->assertOk()->assertSee('Zoeken in alle domeinen')->viewData('results');

        $this->assertContains('geschiedenis', $results->pluck('domain')->all());
        $this->assertStringStartsWith(url('/kennis/geschiedenis/'), $results->firstWhere('domain', 'geschiedenis')['url']);

        $this->get('/')->assertSee('action="'.route('search.all').'"', false);
    }

    public function test_a_growing_domain_shows_how_many_modules_are_ready(): void
    {
        $domains = app(DomainService::class);
        // De vaste testcursus bevat één beschikbare en één geplande module.
        $inProgress = [...$domains->find('wiskunde'), 'status' => 'planned'];

        $this->assertSame('1 van 2 modules', $domains->progressLabel($inProgress));
        $this->assertNull($domains->progressLabel($domains->find('biologie')));
        $this->assertNull($domains->progressLabel($domains->find('wiskunde')));
        $this->assertNull($domains->progressLabel($domains->find('geschiedenis')));
    }
}
