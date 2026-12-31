<?php

namespace Tests\Feature;

use App\Services\ContentService;
use App\Services\ContentValidator;
use App\Services\CourseRegistry;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * Controleert de echte cursusinhoud in content/ (niet de testcursus).
 */
class ContentIntegrityTest extends TestCase
{
    public function test_course_content_is_valid(): void
    {
        $result = app(ContentValidator::class)->validate();

        $this->assertSame([], $result['errors'], implode("\n", $result['errors']));
    }

    public function test_quiz_has_at_most_sixty_percent_choice(): void
    {
        $courses = app(CourseRegistry::class);
        foreach ($courses->ids() as $id) {
            $content = $courses->for($id);
            foreach ($content->availableModules() as $module) {
                $questions = $content->quiz($module)['questions'];
                $this->assertLessThanOrEqual(
                    intdiv(3 * $questions->count(), 5),
                    $questions->where('type', 'choice')->count(),
                    $id.' '.$module->slug
                );
            }
        }
    }

    public function test_archived_questions_remain_readable_outside_the_active_pool(): void
    {
        $courses = app(CourseRegistry::class);
        foreach ($courses->ids() as $id) {
            $content = $courses->for($id);
            foreach ($content->availableModules() as $module) {
                $file = $content->modulePath($module).'/question-archive.json';
                if (! is_file($file)) {
                    continue;
                }

                $active = $content->exercises($module)->union($content->quiz($module)['questions']);
                foreach (File::json($file, JSON_THROW_ON_ERROR) as $key => $original) {
                    $this->assertSame($original['id'], $key, $file);
                    $this->assertFalse($active->has($key), $id.' '.$key);
                    $this->assertSame($original['question'], $content->getExercise($key)?->question, $file);
                }
            }
        }
    }

    public function test_course_has_42_modules_in_seven_parts(): void
    {
        $content = app(ContentService::class);

        $this->assertCount(42, $content->modules());
        $this->assertCount(7, $content->parts());
        $this->assertSame(range(1, 42), $content->modules()->keys()->all());
    }

    public function test_fixture_content_is_valid_too(): void
    {
        $this->useFixtureContent();

        $this->assertSame([], app(ContentValidator::class)->validate()['errors']);
    }

    public function test_broken_callout_markers_are_reported_with_their_line_numbers(): void
    {
        $copy = sys_get_temp_dir().'/lms-callouts-'.uniqid();
        File::copyDirectory(__DIR__.'/../Fixtures/content', $copy);

        try {
            $file = $copy.'/domains/wiskunde/modules/01-tellen/02-theorie.md';
            $markers = ":::example Titel\r\nTekst\r\n:::tip Tip\r\n:::  \r\n:::\r\n:::fout\r\n";
            File::put($file, $markers.File::get($file)."\n:::example Zonder einde\n");
            config(['course.content_path' => $copy]);
            $this->app->forgetInstance(CourseRegistry::class);

            $errors = implode("\n", app(ContentValidator::class)->validate()['errors']);
            $this->assertStringContainsString('02-theorie.md: kader op regel 1 niet afgesloten voor regel 3.', $errors);
            $this->assertStringContainsString('afsluiting zonder kader op regel 5.', $errors);
            $this->assertStringContainsString('onbekend kader op regel 6.', $errors);
            $this->assertMatchesRegularExpression('/kader op regel \d+ niet afgesloten\./', $errors);
        } finally {
            File::deleteDirectory($copy);
        }
    }

    public function test_choices_and_feedback_are_validated_as_the_checker_reads_them(): void
    {
        $copy = sys_get_temp_dir().'/lms-feedback-'.uniqid();
        File::copyDirectory(__DIR__.'/../Fixtures/content', $copy);

        try {
            $path = $copy.'/domains/geschiedenis/modules/01-bronnen/exercises.json';
            $data = json_decode(File::get($path), true);
            $data['exercises'][1]['choices'][] = "Een\tRECENTE website";
            $data['exercises'][1]['choices'][] = " \t ";
            $data['exercises'][1]['feedback'] = [
                ['answer' => 'EEN RECENTE WEBSITE', 'message' => 'Kijk naar de datum.'],
                ['answer' => 'Een vervallen optie', 'message' => 'Deze uitleg krijgt niemand.'],
            ];
            File::put($path, json_encode($data));
            config(['course.content_path' => $copy]);
            $this->app->forgetInstance(CourseRegistry::class);

            $this->assertSame(
                [
                    '01-002: lege keuze.',
                    '01-002: dubbele keuzes.',
                    "01-002: feedback-antwoord 'Een vervallen optie' staat niet tussen de keuzes.",
                ],
                app(ContentValidator::class)->validate()['errors'],
            );
        } finally {
            File::deleteDirectory($copy);
        }
    }

    public function test_unmerged_additions_count_as_known_with_a_warning(): void
    {
        // Kopie van de testcursus, waarin een agent een nieuw onderwerp gebruikt dat
        // alleen in additions.json van de module staat.
        $copy = sys_get_temp_dir().'/lms-additions-'.uniqid();
        File::copyDirectory(__DIR__.'/../Fixtures/content', $copy);
        $module = $copy.'/domains/geschiedenis/modules/01-bronnen';

        try {
            $exercises = json_decode(file_get_contents($module.'/exercises.json'), true);
            $exercises['exercises'][0]['topics'][] = 'nieuw-onderwerp';
            file_put_contents($module.'/exercises.json', json_encode($exercises));
            config(['course.content_path' => $copy]);
            $this->app->forgetInstance(CourseRegistry::class);

            $this->assertContains("01-001: onbekend onderwerp 'nieuw-onderwerp'.", app(ContentValidator::class)->validate()['errors']);

            file_put_contents($module.'/additions.json', json_encode(['topics' => ['nieuw-onderwerp' => 'Nieuw onderwerp']]));
            $result = app(ContentValidator::class)->validate();

            $this->assertSame([], $result['errors']);
            $this->assertContains('geschiedenis · Module 1: additions.json is nog niet samengevoegd (python scripts/merge_additions.py geschiedenis).', $result['warnings']);
        } finally {
            File::deleteDirectory($copy);
        }
    }
}
