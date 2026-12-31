<?php

namespace App\Services;

use App\Services\AnswerCheckers\AnswerCheckerFactory;
use App\Services\AnswerCheckers\ChoiceChecker;
use App\Services\AnswerCheckers\TermChecker;
use App\ValueObjects\Exercise;
use App\ValueObjects\Module;
use Throwable;

/**
 * Controleert de cursusinhoud: kloppen de bestanden, id's, onderwerpen,
 * verwijzingen en antwoorden met het contentformaat (docs/CONTENT_GUIDE.md)?
 */
class ContentValidator
{
    private const MODES = ['guided', 'independent', 'challenge'];

    private const LESSON_KINDS = ['intro', 'theory', 'history', 'practice', 'summary'];

    /** @var list<string> */
    private array $errors = [];

    /** @var list<string> */
    private array $warnings = [];

    /** De cursus die nu gecontroleerd wordt. */
    private ContentService $content;

    public function __construct(
        private readonly CourseRegistry $courses,
        private readonly DomainService $domains,
        private readonly AnswerCheckerFactory $checkers,
        private readonly LanguageChecker $language,
        private readonly DuplicateChecker $duplicates,
    ) {}

    /**
     * @return array{errors: list<string>, warnings: list<string>}
     */
    public function validate(): array
    {
        $this->errors = [];
        $this->warnings = [];

        $this->checkLanguageInJson(config('course.content_path').'/domains.json', 'domains.json');
        $this->validateSections();

        foreach ($this->courses->ids() as $course) {
            $this->validateCourse($course);
        }

        array_push($this->errors, ...$this->duplicates->check());

        return ['errors' => $this->errors, 'warnings' => $this->warnings];
    }

    /**
     * Elk domein hoort bij een bestaande sectie (kennis, toepassingen) en, als die sectie groepen heeft, bij een bestaande groep.
     */
    private function validateSections(): void
    {
        $families = array_column($this->domains->overview()['families'] ?? [], 'id');
        $sections = $this->domains->sections();
        if ($sections->isEmpty()) {
            return;
        }

        foreach ($this->domains->all() as $domain) {
            $where = "domains.json · {$domain['id']}";
            $this->expect(in_array($domain['family'] ?? null, $families, true), "{$where}: onbekende kleurgroep.");
            $section = $this->domains->sectionOf($domain);

            if (! $sections->has($section)) {
                $this->errors[] = "{$where}: onbekende sectie '{$section}'.";

                continue;
            }

            $groups = array_column($sections[$section]['groups'] ?? [], 'id');
            if ($groups !== []) {
                $this->expect(in_array($domain['group'] ?? null, $groups, true), "{$where}: hoort bij geen (bekende) groep van sectie '{$section}'.");
            } else {
                $this->expect(! isset($domain['group']), "{$where}: sectie '{$section}' heeft geen groepen.");
            }
        }
    }

    /**
     * Eén cursus (content/domains/<id>/). Meldingen beginnen met de cursus, behalve bij wiskunde.
     */
    private function validateCourse(string $course): void
    {
        $this->content = $this->courses->for($course);
        $prefix = $course === CourseRegistry::DEFAULT ? '' : "{$course} · ";

        try {
            $modules = $this->content->modules();
        } catch (Throwable $e) {
            $this->errors[] = $prefix.$e->getMessage();

            return;
        }

        $topics = array_keys($this->content->topics());
        $timeline = $this->content->timeline()->pluck('id')->all();
        $people = $this->content->people()->pluck('id')->all();
        $seenIds = [];

        foreach (['course.json', 'history/timeline.json', 'history/people.json'] as $file) {
            $this->checkLanguageInJson($this->content->path().'/'.$file, $prefix.$file);
        }

        foreach ($this->content->timeline() as $event) {
            $where = "{$prefix}tijdlijn '".($event['id'] ?? '?')."'";

            foreach ($event['people'] ?? [] as $id) {
                $this->warnUnless(in_array($id, $people, true), "{$where}: persoon '{$id}' bestaat (nog) niet.");
            }

            foreach ($event['modules'] ?? [] as $id) {
                $this->warnUnless($modules->has($id), "{$where}: verwijst naar onbekende module {$id}.");
            }
        }

        foreach ($modules as $module) {
            $where = "{$prefix}Module {$module->id}";

            // Aanvullingen van een content-agent die nog niet zijn samengevoegd gelden
            // voor deze module al als bekend; er blijft één waarschuwing staan.
            $additionsPath = $this->content->modulePath($module).'/additions.json';
            $additions = is_file($additionsPath) ? (json_decode(file_get_contents($additionsPath), true) ?? []) : [];
            if (is_file($additionsPath)) {
                $this->warnings[] = "{$where}: additions.json is nog niet samengevoegd (python scripts/merge_additions.py ".basename($this->content->path()).").";
                $this->checkLanguageInJson($additionsPath, "{$where}/additions.json");
            }
            $moduleTopics = [...$topics, ...array_keys($additions['topics'] ?? [])];
            $moduleTimeline = [...$timeline, ...array_column($additions['events'] ?? [], 'id')];
            $modulePeople = [...$people, ...array_column($additions['people'] ?? [], 'id')];

            foreach ($module->topics as $topic) {
                $this->expect(in_array($topic, $moduleTopics, true), "{$where}: onbekend onderwerp '{$topic}' in module.json.");
            }

            foreach ($module->prerequisites as $id) {
                $this->expect($modules->has($id), "{$where}: voorkennis verwijst naar onbekende module {$id}.");
            }

            if (! $module->isAvailable()) {
                continue;
            }

            foreach ($module->timeline as $id) {
                $this->warnUnless($timeline === [] || in_array($id, $moduleTimeline, true), "{$where}: tijdlijn-id '{$id}' bestaat (nog) niet.");
            }

            foreach ($module->people as $id) {
                $this->warnUnless($people === [] || in_array($id, $modulePeople, true), "{$where}: persoon '{$id}' bestaat (nog) niet.");
            }

            $placed = $this->validateLessons($module, $where);

            foreach (['module.json', 'exercises.json', 'quiz.json'] as $file) {
                $this->checkLanguageInJson($this->content->modulePath($module).'/'.$file, "{$where}/{$file}");
            }

            try {
                $exercises = $this->content->exercises($module);
                $quiz = $this->content->quiz($module);
            } catch (Throwable $e) {
                $this->errors[] = $e->getMessage();

                continue;
            }

            $this->warnUnless($exercises->isNotEmpty(), "{$where}: geen exercises.json of geen oefeningen.");
            $this->warnUnless($quiz !== null, "{$where}: geen quiz.json.");

            $all = $exercises->values()->concat($quiz['questions'] ?? collect());

            foreach ($all as $exercise) {
                $this->expect(! isset($seenIds[$exercise->id]), "{$exercise->id}: dubbel id.");
                $seenIds[$exercise->id] = true;
                $this->validateExercise($exercise, $module, $moduleTopics);
            }

            foreach ($exercises->keys() as $id) {
                $this->warnUnless(in_array($id, $placed, true), "{$id}: oefening staat in geen enkele les.");
            }

            foreach (array_unique($placed) as $id) {
                $this->expect($exercises->has($id) || $this->content->getExercise($id) !== null, "{$where}: les verwijst naar onbekende oefening {$id}.");
            }
        }
    }

    /**
     * @return list<string> geplaatste oefening-id's
     */
    private function validateLessons(Module $module, string $where): array
    {
        $placed = [];

        foreach ($module->lessons as $lesson) {
            $this->expect(in_array($lesson->kind, self::LESSON_KINDS, true), "{$where}: les '{$lesson->slug}' heeft onbekend soort '{$lesson->kind}'.");

            $file = $this->content->modulePath($module).'/'.$lesson->file;

            if (! is_file($file)) {
                $this->errors[] = "{$where}: lesbestand {$lesson->file} ontbreekt.";

                continue;
            }

            $markdown = preg_replace(MarkdownRenderer::CODE_FENCE, '', file_get_contents($file));
            $this->expect(! preg_match('/^ {0,3}```/m', $markdown), "{$where}/{$lesson->file}: controleer de afbakening van het codeblok.");
            $this->validateCallouts($markdown, "{$where}/{$lesson->file}");

            preg_match_all('/\{\{\s*exercises?\s*:\s*([^}]*)\}\}/', $markdown, $m);
            foreach ($m[1] as $list) {
                array_push($placed, ...array_filter(array_map('trim', explode(',', $list))));
            }

            preg_match_all('/\{\{\s*widget\s*:\s*([a-z-]+)/', $markdown, $w);
            foreach ($w[1] as $widget) {
                $this->expect(view()->exists("widgets.{$widget}"), "{$where}/{$lesson->file}: onbekende widget '{$widget}'.");
            }

            preg_match_all('/!\[[^\]]*\]\((\/images\/[^)\s"]+)/', $markdown, $images);
            foreach ($images[1] as $image) {
                $this->expect(is_file(public_path($image)), "{$where}/{$lesson->file}: afbeelding {$image} ontbreekt.");
            }

            foreach ($this->language->check($markdown) as $issue) {
                $this->errors[] = "{$where}/{$lesson->file}: {$issue}";
            }

            $dollars = substr_count(preg_replace('/\\\\\$/', '', $markdown), '$');
            $this->expect($dollars % 2 === 0, "{$where}/{$lesson->file}: oneven aantal \$-tekens (formule niet gesloten?).");
        }

        return $placed;
    }

    private function validateCallouts(string $markdown, string $where): void
    {
        $open = null;
        foreach (explode("\n", $markdown) as $index => $line) {
            if (! str_starts_with($line, ':::')) {
                continue;
            }

            $number = $index + 1;
            if (rtrim($line) === ':::') {
                $this->expect($open !== null, "{$where}: afsluiting zonder kader op regel {$number}.");
                $open = null;
            } elseif (preg_match('/^:::([a-z]+)(?:\s|$)/', $line, $match) && isset(MarkdownRenderer::CALLOUTS[$match[1]])) {
                $this->expect($open === null, "{$where}: kader op regel {$open} niet afgesloten voor regel {$number}.");
                $open = $number;
            } else {
                $this->errors[] = "{$where}: onbekend kader op regel {$number}.";
            }
        }
        $this->expect($open === null, "{$where}: kader op regel {$open} niet afgesloten.");
    }

    private function validateExercise(Exercise $exercise, Module $module, array $topics): void
    {
        $id = $exercise->id;
        $pattern = $exercise->isQuizQuestion ? '/^\d{2}-T\d{2}$/' : '/^\d{2}-\d{3}$/';

        $this->expect((bool) preg_match($pattern, $id), "{$id}: id heeft niet het formaat ".($exercise->isQuizQuestion ? 'MM-Txx' : 'MM-NNN').'.');
        $this->expect(str_starts_with($id, $module->number().'-'), "{$id}: id hoort bij een andere module.");
        $this->expect($exercise->difficulty >= 1 && $exercise->difficulty <= 5, "{$id}: difficulty moet 1–5 zijn.");
        $this->expect($exercise->isQuizQuestion || in_array($exercise->mode, self::MODES, true), "{$id}: onbekende mode '{$exercise->mode}'.");
        $this->expect($exercise->topics !== [], "{$id}: geen topics.");
        $this->expect($exercise->solution !== [], "{$id}: geen uitgewerkte oplossing.");
        $this->expect(! ($exercise->isQuizQuestion && $exercise->leansOnLesson()), "{$id}: toetsvraag verwijst naar de les of een eerdere vraag; herkansingen mengen de vragen, dus noem de gegevens opnieuw.");
        $this->expect(! ($exercise->isQuizQuestion && $exercise->type === 'text'), "{$id}: open vragen (text) horen niet in een toets; die wordt automatisch gescoord.");

        foreach ($exercise->topics as $topic) {
            $this->expect(in_array($topic, $topics, true), "{$id}: onbekend onderwerp '{$topic}'.");
        }

        if (! $this->checkers->supports($exercise->type)) {
            $this->errors[] = "{$id}: onbekend antwoordtype '{$exercise->type}'.";

            return;
        }

        if ($exercise->type === 'term') {
            $accept = $exercise->options['accept'] ?? [];
            if (! is_array($accept) || ! array_is_list($accept) || ! is_string($exercise->answer)) {
                $this->errors[] = "{$id}: verwacht een begrip en een lijst met schrijfwijzen.";

                return;
            }
            $seen = [];
            foreach ([$exercise->answer, ...$accept] as $variant) {
                $term = is_string($variant) ? TermChecker::normalize($variant) : '';
                $this->expect(preg_match('/\p{L}/u', $term) && substr_count($term, ' ') < 4, "{$id}: gebruik een begrip of naam van één tot vier woorden.");
                $this->expect(! isset($seen[$term]), "{$id}: dubbele schrijfwijze bij term.");
                $seen[$term] = true;
            }
        }

        // Het opgegeven antwoord moet door zijn eigen checker als goed worden herkend.
        $checker = $this->checkers->for($exercise->type);
        $answer = match (true) {
            $exercise->isMultiple() => array_map(fn (array $part) => (string) ($part['answer'] ?? ''), $exercise->parts()),
            $exercise->isOrder() => $exercise->answer,
            is_float($exercise->answer) => str_replace('.', ',', (string) $exercise->answer),
            default => (string) $exercise->answer,
        };

        if ($exercise->isChoice()) {
            $choices = array_map(ChoiceChecker::normalize(...), $exercise->choices);
            $this->expect(count($choices) >= 2, "{$id}: meerkeuze heeft minstens twee keuzes nodig.");
            $this->expect(! in_array('', $choices, true), "{$id}: lege keuze.");
            $this->expect(count($choices) === count(array_unique($choices)), "{$id}: dubbele keuzes.");
            $this->expect(in_array(ChoiceChecker::normalize((string) $exercise->answer), $choices, true), "{$id}: het antwoord staat niet tussen de keuzes.");
        }

        if ($exercise->isOrder()) {
            $items = array_map(fn (string $item) => mb_strtolower(trim($item)), $exercise->answer);
            $this->expect(count($items) >= 3, "{$id}: ordenen heeft minstens drie items nodig.");
            $this->expect(count($items) === count(array_unique($items)), "{$id}: dubbele items.");
        }

        if ($exercise->isMultiple()) {
            foreach ($exercise->parts() as $i => $part) {
                $this->expect(isset($part['label'], $part['answer']), "{$id}: deel ".($i + 1).' mist label of answer.');
                $this->expect($this->checkers->supports($part['type'] ?? 'numeric') && ($part['type'] ?? '') !== 'multiple', "{$id}: deel ".($i + 1).' heeft een onbekend type.');
            }
        }

        try {
            $ok = $checker->check($answer, $exercise->answer, $exercise->options)->correct;
        } catch (Throwable) {
            $ok = false;
        }
        $shown = is_array($answer) ? implode('; ', $answer) : $answer;
        $this->expect($ok, "{$id}: het antwoord '{$shown}' wordt door de checker niet als goed herkend.");

        foreach ($exercise->isMultiple() ? [] : $exercise->feedback as $rule) {
            if (! isset($rule['answer'], $rule['message'])) {
                $this->errors[] = "{$id}: feedback-regel zonder answer of message.";

                continue;
            }

            $ruleAnswer = $exercise->isOrder() ? (array) $rule['answer'] : (string) $rule['answer'];
            $shownRule = is_array($ruleAnswer) ? implode(' → ', $ruleAnswer) : $ruleAnswer;
            $this->expect(
                ! $checker->check($ruleAnswer, $exercise->answer, [...$exercise->options, 'require_simplified' => false])->correct,
                "{$id}: feedback-antwoord '{$shownRule}' is eigenlijk goed.",
            );

            if ($exercise->isChoice()) {
                $reachable = array_any($exercise->choices, fn (string $choice) => $checker->check($choice, $ruleAnswer)->correct);
                $this->expect($reachable, "{$id}: feedback-antwoord '{$shownRule}' staat niet tussen de keuzes.");
            }

            if ($exercise->isOrder()) {
                $this->expect($checker->check($ruleAnswer, $exercise->answer)->valid, "{$id}: feedback-antwoord '{$shownRule}' is geen herschikking van de items.");
            }
        }
    }

    private function checkLanguageInJson(string $path, string $where): void
    {
        if (! is_file($path)) {
            return;
        }

        $data = json_decode(file_get_contents($path), true);

        foreach ($this->language->checkData($data) as $issue) {
            $this->errors[] = "{$where}: {$issue}";
        }
    }

    private function expect(bool $condition, string $message): void
    {
        if (! $condition) {
            $this->errors[] = $message;
        }
    }

    private function warnUnless(bool $condition, string $message): void
    {
        if (! $condition) {
            $this->warnings[] = $message;
        }
    }
}
