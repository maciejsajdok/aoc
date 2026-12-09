<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use function count;
use function dd;
use function dump;
use function explode;
use function str_contains;
use function strlen;
use function strpos;
use function strrev;
use function substr;
use function substr_count;

class Solution08 implements SolutionInterface
{
    public function p1(string $input): mixed
    {
        $data = explode("\n", $input);

        $seed = explode(" ", $data[0])[1];
        $start = (int)explode(" ", $data[1])[2];
        $length = (int)explode(" ", $data[2])[2];

        $neededStringLength = $start + $length;
        $index = 0;
        while(strlen($seed) <= $neededStringLength) {
            $chunk = substr($seed, $index, $index + 1);
            $index ++;
            $seed .= strrev($chunk);
        }

        return substr($seed, $start-1, $length);

    }

    public function p2(string $input): mixed
    {
        $data = explode("\n", $input);
        $seed = explode(" ", $data[0])[1];
        $start  = (int)explode(" ", $data[1])[2] + 100000000000000;
        $length = (int)explode(" ", $data[2])[2];

        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $this->letterAt($seed, $start + $i);
        }
        return $password;
    }

    private function letterAt(string $seed, int $pos): string
    {
        $l = strlen($seed);
        while ($pos > $l) {
            $k = $pos - $l;
            $step = 1;
            while ($k > $step) {
                $k -= $step;
                $step++;
            }
            $pos = 2 * $step - $k;
        }
        return $seed[$pos - 1];
    }
}
