<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use App\Utilities\Grid;
use SplPriorityQueue;
use SplQueue;
use function array_pop;
use function array_shift;
use function array_unshift;
use function dump;
use function explode;
use function in_array;
use function str_split;
use function trim;

class Solution10 implements SolutionInterface
{
    public function p1(string $input): mixed
    {
        $dirs = [[-1, 0], [0, 1], [1, 0], [0, -1]];
        $result = 1;
        foreach (explode("\n\n", trim($input)) as $map) {
            [$grid, $robots] = $this->parse($map);

            $total = 0;
            foreach ($robots as $robot) {
                $total += $this->bfs($dirs, $robot, $grid);
            }
            $result *= $total;
        }

        return $result;
    }

    public function p2(string $input): mixed
    {
        $dirs = [[-1, 0], [0, 1], [1, 0], [0, -1]];
        $maps = explode("\n\n", trim($input));
        $result = 1;
        foreach ($maps as $map) {
            [$grid, $robots] = $this->parse($map);
            $steps = $this->broadcastBfs($dirs, $robots, $grid);
            $result *= $steps;
        }

        return $result;
    }
    private function parse(string $map): array
    {
        $grid = [];
        $robots = [];
        foreach (explode("\n", $map) as $x => $row) {
            foreach (str_split($row) as $y => $cell) {
                if ($cell === '@') {
                    $robots[] = [$x, $y];
                    $cell = '.';
                }
                $grid[$x][$y] = $cell;
            }
        }

        return [$grid, $robots];
    }
    private function bfs(array $adjacency, array $start, array $map): ?int
    {
        [$sx, $sy] = $start;

        $queue = new SplQueue();
        $queue->enqueue([$sx, $sy, 0]);
        $seen = [$sx => [$sy => true]];

        while (!$queue->isEmpty()) {
            [$x, $y, $dist] = $queue->dequeue();

            foreach ($adjacency as [$dx, $dy]) {
                $nx = $x + $dx;
                $ny = $y + $dy;

                if ($nx < 0 || $ny < 0 || !isset($map[$nx][$ny]) || isset($seen[$nx][$ny])) {
                    continue;
                }

                $cell = $map[$nx][$ny];
                if ($cell === '#') {
                    continue;
                }
                if ($cell === 'S') {
                    return $dist + 1;
                }

                $seen[$nx][$ny] = true;
                $queue->enqueue([$nx, $ny, $dist + 1]);
            }
        }

        return null;
    }

    private function broadcastBfs(array $adjacency, array $robots, array $grid): ?int
    {
        $toShelter = [];
        foreach ($grid as $x => $row) {
            foreach ($row as $y => $cell) {
                if ($cell === 'S') {
                    $toShelter["$x,$y"] = 0;
                } elseif ($cell === '.') {
                    $toShelter["$x,$y"] = $this->bfs($adjacency, [$x, $y], $grid);
                }
            }
        }

        $start = implode('|', array_map(fn(array $p): string => "$p[0],$p[1]", $robots));
        $dist = [$start => 0];
        $queue = new SplPriorityQueue();
        $queue->insert($start, 0);

        while (!$queue->isEmpty()) {
            $state = $queue->extract();
            $positions = explode('|', $state);

            $allInShelter = true;
            foreach ($positions as $pos) {
                [$x, $y] = explode(',', $pos);
                if ($grid[$x][$y] !== 'S') {
                    $allInShelter = false;
                    break;
                }
            }
            if ($allInShelter) {
                return $dist[$state];
            }

            foreach ($adjacency as [$dx, $dy]) {
                $moved = [];
                $farthest = 0;
                foreach ($positions as $pos) {
                    [$x, $y] = explode(',', $pos);
                    $nx = $x + $dx;
                    $ny = $y + $dy;
                    $newPos = ($grid[$nx][$ny] ?? '#') === '#' ? $pos : "$nx,$ny";
                    $moved[] = $newPos;
                    $farthest = max($farthest, $toShelter[$newPos]);
                }

                $key = implode('|', $moved);
                $newDist = $dist[$state] + 1;
                if (!isset($dist[$key]) || $newDist < $dist[$key]) {
                    $dist[$key] = $newDist;
                    $queue->insert($key, -($newDist + $farthest));
                }
            }
        }

        return null;
    }
}
