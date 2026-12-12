<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use Remorhaz\IntRangeSets\Range;
use Remorhaz\IntRangeSets\RangeSet;
use function intval;
use function str_contains;
use function str_replace;

class Solution11 implements SolutionInterface
{
    public function p1(string $input): mixed
    {
        $instructions = explode("\n", trim($input));
        $acc = 2026;

        foreach ($instructions as $instruction) {
            $operation = $condition = null;
            $passesCondition = true;
            if(str_contains($instruction, 'if')) {
                [$_, $equation] = explode(' = ', trim($instruction));
                [$operation, $condition] = explode(' if ', trim($equation));
            } else {
                [$_, $operation] = explode(' = ', trim($instruction));
            }
            if ($condition !== null) {
                $parts = explode(' ', trim($condition));
                if ($parts[1] === '<'){
                    $passesCondition = $acc < intval($parts[2]);
                } else if ($parts[1] === '>'){
                    $passesCondition = $acc > intval($parts[2]);
                }
            }

            if ($passesCondition) {
                $newOperation = str_replace('acc', (string)$acc, $operation);
                $parts = explode(' ', trim($newOperation));

                $acc = match($parts[1]) {
                    '+' => intval($parts[0]) + intval($parts[2]),
                    '-' => intval($parts[0]) - intval($parts[2]),
                };
            }
        }
        return $acc;
    }

    public function p2(string $input): mixed
    {
        $instructions = array_reverse(explode("\n", trim($input)));
        $values = RangeSet::create(new Range(2026));

        $min = -1_000_000_000_000_000;
        $max = 1_000_000_000_000_000;

        foreach ($instructions as $instruction) {
            $operation = $condition = null;
            if (str_contains($instruction, 'if')) {
                [$_, $equation] = explode(' = ', trim($instruction));
                [$operation, $condition] = explode(' if ', trim($equation));
            } else {
                [$_, $operation] = explode(' = ', trim($instruction));
            }

            $runs = RangeSet::create(new Range($min, $max));
            $skips = RangeSet::create();
            if ($condition !== null) {
                $parts = explode(' ', trim($condition));
                $limit = intval($parts[2]);
                if ($parts[1] === '<') {
                    $runs = RangeSet::create(new Range($min, $limit - 1));
                    $skips = RangeSet::create(new Range($limit, $max));
                } else if ($parts[1] === '>') {
                    $runs = RangeSet::create(new Range($limit + 1, $max));
                    $skips = RangeSet::create(new Range($min, $limit));
                }
            }

            $parts = explode(' ', trim($operation));
            $undone = [];
            foreach ($values->getRanges() as $range) {
                $undone[] = match ($parts[1]) {
                    '+' => new Range($range->getStart() - intval($parts[2]), $range->getFinish() - intval($parts[2])),
                    '-' => new Range(intval($parts[0]) - $range->getFinish(), intval($parts[0]) - $range->getStart()),
                };
            }
            $ran = RangeSet::create(...$undone)->createIntersection($runs);

            $skipped = $values->createIntersection($skips);

            $values = $ran->createUnion($skipped);
        }

        $totalLocations = 0;
        foreach ($values->getRanges() as $range) {
            $totalLocations += $range->getFinish() - $range->getStart() + 1;
        }
        return $totalLocations;
    }
}
