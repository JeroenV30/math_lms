<?php

namespace App\Services\AnswerCheckers;

use App\ValueObjects\AnswerResult;
use Normalizer;

final class TermChecker implements AnswerChecker
{
    public static function normalize(string $text): string
    {
        $text = Normalizer::normalize(mb_strtolower($text), Normalizer::FORM_D);
        $text = preg_replace('/\p{Mn}+/u', '', $text);
        $text = trim(preg_replace('/[\s\p{Pd}]+/u', ' ', $text));

        return preg_replace('/^(de|het|een) /u', '', $text);
    }

    public function check(mixed $givenAnswer, mixed $expectedAnswer, array $options = []): AnswerResult
    {
        $term = is_string($givenAnswer) ? self::normalize($givenAnswer) : '';
        if ($term === '') {
            return AnswerResult::invalid('Vul een begrip of naam in.');
        }
        foreach ([$expectedAnswer, ...($options['accept'] ?? [])] as $answer) {
            if (is_string($answer) && self::normalize($answer) === $term) {
                return AnswerResult::correct($expectedAnswer);
            }
        }

        return AnswerResult::incorrect(trim($givenAnswer));
    }
}
