<?php

namespace Tests\Feature;

use App\Models\LessonNote;
use App\Models\QuizAttempt;
use App\Models\TopicMastery;
use App\Models\UserSetting;
use App\Services\CourseRegistry;
use App\Services\ProgressTransfer;
use App\Services\QuizService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyTest extends TestCase
{
    use RefreshDatabase;

    private const LESSON = '/kennis/wiskunde/cursus/tellen/les/introductie';

    public function test_resume_tracks_the_actual_lesson_and_week_goal(): void
    {
        $this->useFixtureContent();
        $this->get('/')->assertOk()->assertDontSee('Vandaag leren');
        $this->post('/instellingen', ['weekly_goal' => 3])->assertRedirect();
        $this->get(self::LESSON)->assertOk();
        $this->get('/kennis/wiskunde/cursus/tellen/toets')->assertOk();
        $this->assertDatabaseCount('module_progress', 0);
        $this->post(self::LESSON.'/bezocht')->assertNoContent();
        $this->get('/')->assertSee('Acht schapen');
        $this->post(self::LESSON.'/gelezen')->assertRedirect();
        $this->get('/')->assertSee('Vermenigvuldigen');
        $this->get('/?minuten=15')->assertOk()->assertViewHas('goal', 3)
            ->assertViewHas('thisWeek', 1)->assertViewHas('steps', fn ($steps) => array_sum(array_column($steps, 'minutes')) === 15);
        $this->post('/kennis/wiskunde/cursus/tellen/les/theorie/gelezen');
        $this->get('/')->assertSee('Hoofdstuktoets');
        $this->post('/instellingen', ['weekly_goal' => 0])->assertSessionHasErrors('weekly_goal');
    }

    public function test_prune_preserves_activity_and_new_visits(): void
    {
        $this->useFixtureContent();
        $date = now()->toDateString();
        $this->travel(-2)->days();
        $this->post(self::LESSON.'/bezocht')->assertNoContent();
        $this->post('/kennis/geschiedenis/cursus/bronnen/les/introductie/gelezen');
        $this->travelBack();
        $this->artisan('progress:prune-visits')->assertSuccessful();
        $this->artisan('progress:prune-visits --force')->assertFailed();
        $this->assertDatabaseCount('module_progress', 2);
        $this->artisan("progress:prune-visits --before=$date --force")->assertSuccessful();
        $this->assertDatabaseCount('module_progress', 1);
        $this->assertDatabaseHas('module_progress', ['course' => 'geschiedenis']);
        $this->post(self::LESSON.'/bezocht')->assertNoContent();
        $this->artisan("progress:prune-visits --before=$date --force")->assertSuccessful();
        $this->assertDatabaseCount('module_progress', 2);
    }

    public function test_notes_are_scoped_escaped_and_preserved_by_progress_reset_and_old_backups(): void
    {
        $this->useFixtureContent();
        $first = self::LESSON.'/notitie';
        $other = '/kennis/geschiedenis/cursus/bronnen/les/introductie/notitie';
        $this->postJson($first, ['body' => '<b>Breuken</b>', 'bookmarked' => true])->assertOk();
        $this->postJson($other, ['body' => 'Bronnen'])->assertOk();
        $this->assertDatabaseCount('lesson_notes', 2);
        $this->get(self::LESSON)->assertSee('&lt;b&gt;Breuken&lt;/b&gt;', false)->assertDontSee('Bronnen');
        $this->get('/mijn-leerhuis/bewaard?bladwijzers=1')->assertSee('Breuken')->assertDontSee('Een brief uit Leiden');
        $this->get('/mijn-leerhuis/bewaard?q=bronnen')->assertSee('Een brief uit Leiden')->assertDontSee('Breuken');
        $this->postJson($first, ['body' => str_repeat('x', 10001)])->assertUnprocessable();
        $this->postJson($first, [])->assertUnprocessable();
        $this->postJson($first, ['body' => null, 'bookmarked' => true])->assertOk();
        $this->assertDatabaseHas('lesson_notes', ['course' => 'wiskunde', 'body' => null, 'bookmarked' => true]);
        $transfer = app(ProgressTransfer::class);
        $saved = $transfer->export();
        $this->post('/instellingen/wissen', ['confirm' => 'WISSEN']);
        $this->assertDatabaseCount('lesson_notes', 2);
        $this->postJson($first, ['body' => ''])->assertOk();
        $this->assertDatabaseCount('lesson_notes', 1);
        $legacy = $saved;
        unset($legacy['tables']['lesson_notes']);
        $legacy['version'] = 1;
        $transfer->import(json_encode($legacy));
        $this->assertSame('Bronnen', LessonNote::withoutGlobalScope('course')->sole()->body);
        $transfer->import(json_encode($saved));
        $this->assertDatabaseCount('lesson_notes', 2);
    }

    public function test_program_combines_mistakes_and_due_reviews_and_does_not_count_rereading(): void
    {
        $this->useFixtureContent();
        $this->travelTo(now()->startOfWeek()->subDay());
        $this->post(self::LESSON.'/gelezen')->assertRedirect();
        $this->travelBack();
        $this->post(self::LESSON.'/gelezen')->assertRedirect();
        $this->postJson('/kennis/wiskunde/oefening/01-001/controleer', ['answer' => '407'])->assertOk();
        TopicMastery::where('topic', 'multiplication')->update(['next_review_at' => now()->subMinute()]);
        foreach ([15, 30, 60] as $minutes) {
            $view = $this->get('/?minuten='.$minutes)->assertOk()->assertViewHas('thisWeek', 0);
            $steps = $view->viewData('steps');
            $this->assertCount(3, $steps);
            $this->assertSame($minutes, array_sum(array_column($steps, 'minutes')));
            $this->assertStringContainsString('/wiskunde/fouten?', $steps[0]['url']);
            $this->assertStringContainsString('/wiskunde/herhalen?', $steps[1]['url']);
            $this->get($steps[1]['url'])->assertOk()->assertViewHas('items', fn ($items) => $items->count() === $steps[1]['minutes'] / 2);
        }
    }

    public function test_only_unresolved_errors_are_repeated_in_the_right_course(): void
    {
        $this->useFixtureContent();
        $this->postJson('/kennis/wiskunde/oefening/01-001/controleer', ['answer' => '407'])->assertOk();
        $this->get('/kennis/wiskunde/fouten?onderwerp=multiplication')->assertOk()->assertSee('01-001')->assertSee('Vermenigvuldigen')
            ->assertSee('Je hebt 37 × 11 berekend.');
        $this->get('/kennis/geschiedenis/fouten')->assertDontSee('01-001');
        $this->get('/mijn-leerhuis')->assertSee('Fouten oefenen');
        $this->postJson('/kennis/wiskunde/fouten/01-001', ['answer' => '518'])->assertJsonPath('correct', true);
        $this->get('/kennis/wiskunde/fouten')->assertDontSee('01-001');
        $this->get('/mijn-leerhuis')->assertDontSee('Fouten oefenen');
    }

    public function test_result_shows_figures_and_prioritises_open_mistakes(): void
    {
        $url = '/kennis/wiskunde/cursus/wat-is-een-getal/toets';
        $this->submitQuiz($url, ['answers' => ['01-T01' => '999']])->assertRedirect();
        $result = $url.'/'.QuizAttempt::firstOrFail()->id;
        $this->get($result)->assertOk()
            ->assertSee('m01-turven-29.svg')
            ->assertSee('m01-egyptisch-getal-b.svg')
            ->assertSee('class="btn btn-primary">Oefen je fouten', false)
            ->assertSee('class="btn btn-secondary">Verder naar module', false);

        $this->postJson('/kennis/wiskunde/fouten/01-T01', ['answer' => '29'])->assertJsonPath('correct', true);
        $this->get($result)->assertDontSee('Oefen je fouten uit deze module')
            ->assertSee('class="btn btn-primary">Herkansing', false);
    }

    public function test_retry_requires_a_previous_error_and_does_not_change_the_quiz_score(): void
    {
        $this->useFixtureContent();
        $retry = '/kennis/wiskunde/fouten/01-T01';
        $this->postJson($retry, ['answer' => '8'])->assertForbidden();
        $this->submitQuiz('/kennis/wiskunde/cursus/tellen/toets', ['answers' => ['01-T01' => '7']])->assertRedirect();
        $attempt = QuizAttempt::first();
        $this->get('/kennis/wiskunde/cursus/tellen/toets/'.$attempt->id)->assertOk()->assertSee('Lees terug');
        $this->get('/kennis/wiskunde/fouten?module=1')->assertSee('01-T01');
        $this->postJson('/kennis/wiskunde/oefening/01-T01/controleer', ['answer' => '8'])->assertForbidden();
        $this->postJson($retry, ['answer' => '8'])->assertJsonPath('correct', true);
        $this->postJson($retry, ['answer' => '8'])->assertForbidden();
        $this->assertSame(0, $attempt->refresh()->score);
        $this->get('/kennis/wiskunde/fouten')->assertDontSee('01-T01');
    }

    public function test_hidden_courses_are_absent_from_aggregates_and_filters(): void
    {
        $this->get('/kennis/kleuren/cursus/kleuren-combineren/les/een-kleur-is-nooit-alleen')->assertOk();
        $this->postJson('/kennis/kleuren/cursus/kleuren-combineren/les/een-kleur-is-nooit-alleen/notitie', ['body' => 'Privépalet'])->assertOk();
        UserSetting::put('hide_personal', '1');
        $this->get('/')->assertDontSee('Een kleur is nooit alleen');
        $this->get('/mijn-leerhuis')->assertDontSee('Kleur & kleding');
        $this->get('/mijn-leerhuis/bewaard')->assertDontSee('Privépalet');
        $this->get('/tijdlijn')->assertDontSee('/kennis/filmhistorie/tijdlijn', false);
        $this->get('/zoeken?q=kleding&domein=kleuren&type=module')->assertOk()->assertDontSee('/kennis/kleuren/', false);
    }

    public function test_search_pages_preserve_filters_and_expose_results_beyond_the_first_hundred(): void
    {
        $this->get('/zoeken?q=energie&pagina=6')->assertOk()->assertViewHas('results', fn ($r) => $r->firstItem() === 101);
        $this->get('/zoeken?q=energie&domein=natuurkunde-en-chemie&type=lesson&pagina=2')
            ->assertOk()->assertViewHas('results', fn ($r) => $r->firstItem() === 21
                && $r->every(fn ($hit) => $hit['type'] === 'Les' && $hit['domain'] === 'natuurkunde-en-chemie')
                && str_contains($r->nextPageUrl(), 'type=lesson') && str_contains($r->nextPageUrl(), 'domein=natuurkunde-en-chemie'));
        $this->get('/kennis/wiskunde/zoeken?q=kans&type=lesson&pagina=9999')->assertOk()
            ->assertViewHas('results', fn ($r) => $r->currentPage() === $r->lastPage() && $r->count() > 0);
    }

    public function test_pilot_terms_work_in_lessons_and_quizzes_and_old_answers_stay_readable(): void
    {
        $this->postJson('/kennis/economie/oefening/04-013/controleer', ['answer' => 'horizon europa'])->assertJson(['correct' => true]);
        $url = '/kennis/geschiedenis/cursus/de-griekse-wereld/toets';
        $selection = $this->get($url)->viewData('questions');
        $this->post($url, ['answers' => []])->assertSessionHasErrors('revision');
        $this->assertDatabaseCount('quiz_attempts', 0);
        $this->submitQuiz($url, ['answers' => ['06-T16' => 'De POLIS', '06-T02' => $selection['06-T02']->shuffledItems()]])->assertRedirect();
        $attempt = QuizAttempt::sole();
        $this->assertSame(1, $attempt->correct);
        $this->assertSame(7, $attempt->score);
        $this->assertDatabaseMissing('exercise_attempts', ['exercise_id' => '06-T02']);
        $this->get($url.'/'.$attempt->id)->assertOk()->assertSee('polis')->assertSee('niet beantwoord');
        $old = QuizAttempt::create(['course' => 'geschiedenis', 'module_id' => 6, 'score' => 0, 'correct' => 0, 'total' => 1,
            'answers' => [['id' => '06-T01', 'answer' => 'Een soort wet', 'correct' => false]]]);
        $this->get($url.'/'.$old->id)->assertOk()->assertSee('Wat was een polis?')->assertSee('Een soort wet')->assertDontSee('niet beantwoord');
    }

    public function test_every_module_has_enough_independent_questions_for_a_fresh_retake(): void
    {
        $courses = app(CourseRegistry::class);
        foreach ($courses->ids() as $id) {
            $courses->within($id, function ($content) use ($id) {
                foreach ($content->availableModules() as $module) {
                    $initial = $content->quiz($module)['questions'];
                    QuizAttempt::create(['module_id' => $module->id, 'score' => 0, 'correct' => 0, 'total' => $initial->count(),
                        'answers' => $initial->map(fn ($q) => ['id' => $q->id])->values()->all()]);
                    $retake = app(QuizService::class)->questions($module);
                    $this->assertLessThanOrEqual(
                        intdiv(3 * $initial->count(), 5),
                        $retake->where('type', 'choice')->count(),
                        $id.' '.$module->slug
                    );
                    $this->assertCount($initial->count(), $retake);
                    $this->assertEmpty($initial->keys()->intersect($retake->keys()), $id.' '.$module->slug);
                }
            });
        }
    }
}
