<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use Exception;
use function array_map;
use function decoct;
use function intdiv;
use function preg_match_all;
use function preg_split;
use function substr;

class Solution05 implements SolutionInterface
{
    private int $maxPresses=3;

    function press(int $v, string $b, int $limit = PHP_INT_MAX): ?int
    {
        if ($b === 'oct') {
            return $this->toInt(decoct($v), $limit);
        }
        if ($b === 'bksp') {
            return intdiv($v, 10);
        }
        if ($b[0] === '*') {
            $a = (int) substr($b, 1);
            return ($a !== 0 && $v > intdiv($limit, $a)) ? null : $v * $a;
        }
        if ($b[0] === '/') {
            return intdiv($v, (int) substr($b, 1));
        }
        if (str_contains($b, '->')) {
            [$from, $to] = explode('->', $b, 2);
            return $this->toInt(str_replace($from, $to, (string) $v), $limit);
        }

        return $v === 0 ? $this->toInt($b, $limit) : $this->toInt($v . $b, $limit);
    }
    private function toInt(string $s, int $limit = PHP_INT_MAX): ?int
    {
        $s = ltrim($s, '0');
        if ($s === '') {
            return 0;
        }
        $max = (string) $limit;
        if (strlen($s) > strlen($max) || (strlen($s) === strlen($max) && strcmp($s, $max) > 0)) {
            return null;
        }
        return (int) $s;
    }
    public function p1(string $input): mixed
    {
        preg_match_all('/\[([^\]]+)\]/', $input, $m);
        $buttons = array_map('trim', $m[1]);

        $seen = [0 => true];
        $frontier = [0];

        for ($i = 1; $i <= $this->maxPresses; $i++) {
            $next = [];
            foreach ($frontier as $v) {
                foreach ($buttons as $b) {
                    $r = $this->press($v, $b);
                    if (!isset($seen[$r])) {
                        $seen[$r] = true;
                        $next[]   = $r;
                    }
                }
            }
            $frontier = $next;
        }

        return array_sum(array_keys($seen));
    }

    public function p2(string $input): mixed
    {
        preg_match_all('/\[([^\]]+)\]/', $input, $m);
        $buttons = array_map('trim', $m[1]);

        $seen = [0 => true];
        $frontier = [0];

        while ($frontier) {
            $next = [];
            foreach ($frontier as $v) {
                foreach ($buttons as $b) {
                    $r = $this->press($v, $b, 9999);
                    if ($r === null) {
                        continue;
                    }
                    if (!isset($seen[$r])) {
                        $seen[$r] = true;
                        $next[]   = $r;
                    }
                }
            }
            $frontier = $next;
        }

        return array_sum(array_keys($seen));
    }
}
