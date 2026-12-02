<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use function str_split;
use function trim;

class Solution02 implements SolutionInterface
{
    public function p1(string $input): mixed
    {
        $order = ['r'=> 0,'o' => 1,'y' => 2,'g' => 3,'b'=> 4,'v'=>5];
        $current = $order['r'];
        $total = 0;
        foreach (str_split(trim($input)) as $letter) {
            $target = $order[$letter];
            $distance = ($target - $current + 6) % 6 ?: 6;
            $total += $distance;
            $current = $target;
        }



        return $total;
    }

    public function p2(string $input): mixed
    {
        $order = ['r' => 0, 'o' => 1, 'y' => 2, 'g' => 3, 'b' => 4, 'v' => 5];

        $counts = array_fill(0, 6, 0);
        foreach (str_split(trim($input)) as $letter) {
            $counts[$order[$letter]]++;
        }

        $current = $order['r'];
        $total = 0;
        $left = array_sum($counts);

        while ($left > 0) {
            for ($distance = 6; $distance >= 1; $distance--) {
                $target = ($current + $distance) % 6;
                if ($counts[$target] > 0) {
                    $counts[$target]--;
                    $left--;
                    $total += $distance;
                    $current = $target;
                    break;
                }
            }
        }

        return $total;
    }
}
