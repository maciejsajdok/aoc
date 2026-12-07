<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use function dd;
use function dump;
use function explode;
use function in_array;

class Solution06 implements SolutionInterface
{
    public function p1(string $input): mixed
    {
        $instructions = explode("\n", trim($input));
        $adjacency = [];
        foreach ($instructions as $instruction) {
            [$from, $list] = explode('-', $instruction);
            foreach (explode(',', $list) as $to){
                $adjacency[$from][$to] = true;
                $adjacency[$to][$from] = true;
            }
        }

        $dist = [];
        $queue = [];
        foreach ($adjacency as $id => $neighbors) {
            if(count($neighbors) < 4){
                $dist[$id] = 0;
                $queue[] = $id;
            }
        }

        $last = null;

        for ($i = 0; $i < count($queue); $i++) {
            $last = $queue[$i];
            foreach ($adjacency[$last] as $n => $_) {
                if (!isset($dist[$n])) {
                    $dist[$n] = $dist[$last] + 1;
                    $queue[] = $n;
                }
            }
        }

        return $last;
    }

    public function p2(string $input): mixed
    {
        $instructions = explode("\n", trim($input));
        $adjacency = [];
        foreach ($instructions as $instruction) {
            [$from, $list] = explode('-', $instruction);
            foreach (explode(',', $list) as $to){
                $adjacency[$from][$to] = true;
                $adjacency[$to][$from] = true;
            }
        }

        $corners = [];
        foreach ($adjacency as $id => $neighbors) {
            if(count($neighbors) === 2){
                $corners[] = $id;
            }
        }

        $cornerA = $corners[0];
        $cornerB = null;
        $distA = $this->bfs($adjacency, $cornerA);

        foreach ($corners as $corner) {
            if($corner === $cornerA){
                continue;
            }

            if($cornerB === null || $distA[$corner] < $distA[$cornerB]){
                $cornerB = $corner;
            }
        }

        $side = $distA[$cornerB];
        $distB = $this->bfs($adjacency, $cornerB);

        $row = [];
        $col = [];
        foreach ([1,2,3,2026] as $id){
            $row[$id] = ($distA[$id] + $distB[$id] - $side) / 2;
            $col[$id] = ($distA[$id] - $distB[$id] + $side) / 2;
        }

        $real = [
            1 => [47, 30],
            2 => [29, 59],
            3 => [56, 35],
        ];

        $moveA = [$row[2] - $row[1], $col[2] - $col[1]];
        $moveB = [$row[3] - $row[1], $col[3] - $col[1]];
        $trip = [$row[2026] - $row[1], $col[2026] - $col[1]];

        $det = $moveA[0] * $moveB[1] - $moveA[1] * $moveB[0];
        $howManyA = $trip[0] * $moveB[1] - $trip[1] * $moveB[0];
        $howManyB = $moveA[0] * $trip[1] - $moveA[1] * $trip[0];

        $x = $real[1][0] + ($howManyA * ($real[2][0] - $real[1][0]) + $howManyB * ($real[3][0] - $real[1][0])) / $det;
        $y = $real[1][1] + ($howManyA * ($real[2][1] - $real[1][1]) + $howManyB * ($real[3][1] - $real[1][1])) / $det;

        return $x . ',' . $y;
    }

    private function bfs(array $adjacency, $start): array
    {
        $dist = [$start => 0];
        $queue = [$start];

        for ($i = 0; $i < count($queue); $i++) {
            $current = $queue[$i];
            foreach ($adjacency[$current] as $n => $_) {
                if (!isset($dist[$n])) {
                    $dist[$n] = $dist[$current] + 1;
                    $queue[] = $n;
                }
            }
        }

        return $dist;
    }
}
