<?php

namespace Tests\Unit;

use App\Services\AnswerCheckers\ChoiceChecker;
use App\Services\AnswerCheckers\OrderChecker;
use App\Services\AnswerCheckers\DecimalChecker;
use App\Services\AnswerCheckers\FractionChecker;
use App\Services\AnswerCheckers\NumberParser;
use App\Services\AnswerCheckers\NumericChecker;
use App\ValueObjects\AnswerResult;
use App\ValueObjects\Fraction;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AnswerCheckerTest extends TestCase
{
    private NumberParser $parser;

    protected function setUp(): void
    {
        $this->parser = new NumberParser;
    }

    public static function numbers(): array
    {
        return [
            'geheel' => ['518', 518.0, true],
            'duizendtal met punt' => ['1.000', 1000.0, true],
            'nul komma met punt' => ['0.045', 0.045, true],
            'duizendtal met spatie' => ['1 000', 1000.0, true],
            'miljoen' => ['1.000.000', 1000000.0, false],
            'negatief' => ['-12', -12.0, false],
            'unicode-minteken' => ['−12', -12.0, false],
            'komma' => ['3,1416', 3.1416, false],
            'punt als decimaal' => ['3.1416', 3.1416, false],
            'punt en komma' => ['1.234,5', 1234.5, false],
            'euro' => ['€ 4,50', 4.5, false],
        ];
    }

    #[DataProvider('numbers')]
    public function test_parser_reads_how_people_type_numbers(string $input, float $expected, bool $integerContext): void
    {
        $this->assertEqualsWithDelta($expected, $this->parser->parse($input, integerContext: $integerContext), 1e-9);
    }

    public function test_parser_rejects_non_numbers(): void
    {
        foreach (['', 'abc', '3,1,4', '12a', '1 00'] as $input) {
            $this->assertNull($this->parser->parse($input), "'{$input}' zou geen getal moeten zijn");
        }
    }

    public function test_parser_strips_unit(): void
    {
        $this->assertSame(25.0, $this->parser->parse('25 cm', 'cm'));
    }

    public function test_parser_formats_dutch_notation(): void
    {
        $this->assertSame('1.234,5', $this->parser->format(1234.5));
        $this->assertSame('518', $this->parser->format(518));
        $this->assertSame('0,25', $this->parser->format(0.25));
    }

    public function test_numeric_checker(): void
    {
        $checker = new NumericChecker($this->parser);

        $this->assertTrue($checker->check('518', 518)->correct);
        $this->assertTrue($checker->check(' 518 ', 518)->correct);
        $this->assertFalse($checker->check('407', 518)->correct);
        $this->assertTrue($checker->check('407', 518)->valid);

        $invalid = $checker->check('vijfhonderd', 518);
        $this->assertFalse($invalid->valid);
        $this->assertSame(AnswerResult::INVALID, $invalid->code);
    }

    public function test_decimal_checker_uses_tolerance(): void
    {
        $checker = new DecimalChecker($this->parser);

        $this->assertTrue($checker->check('3,1416', 3.1416)->correct);
        $this->assertTrue($checker->check('3,14', 3.1416, ['tolerance' => 0.01])->correct);
        $this->assertFalse($checker->check('3,14', 3.1416)->correct);
        $this->assertTrue($checker->check('2.5', 2.5)->correct);
        $this->assertTrue($checker->check('€ 2,50', 2.5, ['unit' => '€'])->correct);
    }

    public function test_fraction_checker_accepts_equivalent_fractions(): void
    {
        $checker = new FractionChecker($this->parser);

        $this->assertTrue($checker->check('3/4', '3/4')->correct);
        $this->assertTrue($checker->check('6/8', '3/4')->correct);
        $this->assertTrue($checker->check('1 1/2', '3/2')->correct);
        $this->assertTrue($checker->check('½', '1/2')->correct);
        $this->assertTrue($checker->check('2', '4/2')->correct);
        $this->assertFalse($checker->check('5/7', '17/12')->correct);
        $this->assertFalse($checker->check('3/0', '3/4')->valid);
        $this->assertFalse($checker->check('0,75', '3/4')->valid);
        $this->assertTrue($checker->check('0,75', '3/4', ['allow_decimal' => true])->correct);
    }

    public function test_fraction_checker_can_require_simplified_form(): void
    {
        $checker = new FractionChecker($this->parser);
        $result = $checker->check('6/8', '3/4', ['require_simplified' => true]);

        $this->assertTrue($result->valid);
        $this->assertFalse($result->correct);
        $this->assertSame(AnswerResult::NOT_SIMPLIFIED, $result->code);
        $this->assertTrue($checker->check('3/4', '3/4', ['require_simplified' => true])->correct);
    }

    public function test_fraction_value_object(): void
    {
        $this->assertSame('3/4', (string) (new Fraction(6, 8))->simplified());
        $this->assertSame('-1/2', (string) new Fraction(1, -2));
        $this->assertTrue((new Fraction(2, 4))->equals(new Fraction(1, 2)));
        $this->assertSame('1/3', (string) Fraction::fromFloat(0.333333333));
        $this->assertSame('3/4', (string) Fraction::fromFloat(0.75));
    }

    public function test_choice_checker_compares_the_chosen_alternative(): void
    {
        $checker = new ChoiceChecker;

        $this->assertTrue($checker->check('Een brief uit 1574', 'Een brief uit 1574')->correct);
        $this->assertTrue($checker->check('  een brief  uit 1574 ', 'Een brief uit 1574')->correct);
        $this->assertFalse($checker->check('Een recente website', 'Een brief uit 1574')->correct);
        $this->assertTrue($checker->check('Een recente website', 'Een brief uit 1574')->valid);
        $this->assertFalse($checker->check('', 'Een brief uit 1574')->valid);
    }

    public function test_order_checker_requires_the_exact_order_of_the_same_items(): void
    {
        $checker = new OrderChecker;
        $right = ['Romeinen', 'Karel de Grote', 'Reformatie'];

        $this->assertTrue($checker->check($right, $right)->correct);
        $this->assertTrue($checker->check([' romeinen', 'karel  de grote', 'Reformatie '], $right)->correct);
        $wrong = $checker->check(['Karel de Grote', 'Romeinen', 'Reformatie'], $right);
        $this->assertTrue($wrong->valid);
        $this->assertFalse($wrong->correct);
        $this->assertStringContainsString('1 van de 3', $wrong->message);
        $this->assertFalse($checker->check(['Romeinen', 'Karel de Grote'], $right)->valid);
        $this->assertFalse($checker->check(['Romeinen', 'Karel de Grote', 'Napoleon'], $right)->valid);
        $this->assertFalse($checker->check('', $right)->valid);
    }

    public function test_order_items_are_shown_shuffled_but_stable(): void
    {
        $exercise = \App\ValueObjects\Exercise::fromArray(1, [
            'id' => '01-009', 'type' => 'order', 'question' => 'Volgorde?', 'answer' => ['a', 'b', 'c', 'd'],
        ]);

        $shown = $exercise->shuffledItems();
        $this->assertNotSame(['a', 'b', 'c', 'd'], $shown);
        $this->assertEqualsCanonicalizing(['a', 'b', 'c', 'd'], $shown);
        $this->assertSame($shown, $exercise->shuffledItems());
    }

    public function test_choices_are_shown_in_a_stable_order_that_does_not_reveal_the_answer(): void
    {
        $choices = ['goed', 'fout 1', 'fout 2', 'fout 3'];
        $positions = [];

        foreach (range(1, 60) as $number) {
            $exercise = \App\ValueObjects\Exercise::fromArray(1, [
                'id' => '01-'.$number, 'type' => 'choice', 'question' => 'Welke?', 'answer' => 'goed', 'choices' => $choices,
            ]);

            $shown = $exercise->shuffledChoices();
            $this->assertEqualsCanonicalizing($choices, $shown);
            $this->assertSame($shown, $exercise->shuffledChoices());
            $positions[] = array_search('goed', $shown, true);
        }

        $this->assertEqualsCanonicalizing([0, 1, 2, 3], array_values(array_unique($positions)));
    }
}
