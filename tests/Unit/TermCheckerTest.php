<?php

namespace Tests\Unit;

use App\Services\AnswerCheckers\TermChecker;
use PHPUnit\Framework\TestCase;

class TermCheckerTest extends TestCase
{
    public function test_term_requires_an_explicit_match(): void
    {
        $checker = new TermChecker;
        $this->assertTrue($checker->check(' Het Ostrakon ', 'ostrakon')->correct);
        $this->assertTrue($checker->check('ostraka', 'ostrakon', ['accept' => ['ostraka']])->correct);
        $this->assertTrue($checker->check('Bashō', 'basho')->correct);
        $this->assertTrue($checker->check('Horizon-Europe', 'Horizon Europe')->correct);
        $this->assertFalse($checker->check('adsorptie', 'absorptie')->correct);
        $this->assertFalse($checker->check('   ', 'polis')->valid);
        $this->assertFalse($checker->check('polïs!', 'polis')->correct);
    }
}
