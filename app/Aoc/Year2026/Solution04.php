<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use function dd;
use function implode;

class Solution04 implements SolutionInterface
{
    function minPeriod(string $s): int
    {
        $n = strlen($s);

        $pos = [];
        $col = [];
        for ($i = 0; $i < $n; $i++) {
            if ($s[$i] !== '?') {
                $pos[] = $i;
                $col[] = $s[$i];
            }
        }
        $k = count($pos);

        for ($p = 1; $p < $n; $p++) {
            $seen = str_repeat('?', $p);
            for ($j = 0; $j < $k; $j++) {
                $r = $pos[$j] % $p;
                if ($seen[$r] === '?') {
                    $seen[$r] = $col[$j];
                } elseif ($seen[$r] !== $col[$j]) {
                    continue 2;
                }
            }
            return $p;
        }
        return max($n, 1);
    }
    public function p1(string $input): mixed
    {
        $barcodes = explode("\n", trim($input));
        $total = 0;
        foreach ($barcodes as $barcode) {
            $total += $this->minPeriod($barcode);
        }

        return $total;
    }

    public function p2(string $input): mixed
    {
        $barcodes = explode("\n", trim($input));

        $longBarcode = implode('', $barcodes);
        $total = $this->minPeriod($longBarcode);

        return $total;
    }
}
