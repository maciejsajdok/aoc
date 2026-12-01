<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use function array_keys;
use function array_product;
use function array_slice;
use function asort;
use function ksort;

class Solution01 implements SolutionInterface
{
    public function p1(string $input): mixed
    {
        $data = explode("\n", trim($input));
        $bucket = [];
        foreach ($data as $number) {
            isset($bucket[$number])===true ?$bucket[$number]++ : $bucket[$number] = 1;
        }

        asort($bucket);
        return $bucket
                |> array_keys(...)
                |> (fn($x) => array_slice($x, -3))
                |> array_product(...);
    }

    public function p2(string $input): mixed
    {
        $data = explode("\n", trim($input));
        $bucket = [];
        foreach ($data as $number) {
            isset($bucket[$number])===true ?$bucket[$number]++ : $bucket[$number] = 1;
        }

        asort($bucket);
        return $bucket
                |> array_keys(...)
                |> (fn($x) => array_slice($x, 0,3))
                |> array_product(...);
    }
}
