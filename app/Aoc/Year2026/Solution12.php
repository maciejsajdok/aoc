<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use function array_slice;
use function count;
use function explode;
use function intdiv;
use function preg_match;
use function strlen;
use function trim;

class Solution12 implements SolutionInterface
{
    private array $templates = [];
    private array $shapes = [];
    private int $templateSize = 0;
    private int $shapeSize = 0;

    public function p1(string $input): mixed
    {
        $this->parse($input);

        $distances = [];
        foreach ($this->shapes as $room => $shape) {
            $distances[$room] = $this->doorDistancesInRoom($shape);
        }

        for ($level = 1; $level <= 9; $level++) {
            $bigger = [];
            foreach ($this->templates as $room => $template) {
                $bigger[$room] = $this->doorDistancesInBlock($template, $distances);
            }
            $distances = $bigger;
        }
        return $distances['T']['left']['right'];
    }

    public function p2(string $input): mixed
    {
        return null;
    }

    private function doorDistancesInRoom(array $shape): array
    {
        $size = $this->shapeSize;
        $middle = intdiv($size, 2);
        $doors = [
            'top' => [0, $middle],
            'right' => [$middle, $size - 1],
            'bottom' => [$size - 1, $middle],
            'left' => [$middle, 0],
        ];

        $table = [];
        foreach ($doors as $from => [$startY, $startX]) {
            $steps = ["$startY,$startX" => 0];
            $queue = [[$startY, $startX]];
            for ($i = 0; $i < count($queue); $i++) {
                [$y, $x] = $queue[$i];
                foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dy, $dx]) {
                    $ny = $y + $dy;
                    $nx = $x + $dx;
                    if ($ny < 0 || $nx < 0 || $ny >= $size || $nx >= $size) {
                        continue;
                    }
                    if ($shape[$ny][$nx] !== '.' || isset($steps["$ny,$nx"])) {
                        continue;
                    }
                    $steps["$ny,$nx"] = $steps["$y,$x"] + 1;
                    $queue[] = [$ny, $nx];
                }
            }
            foreach ($doors as $to => [$y, $x]) {
                $table[$from][$to] = $steps["$y,$x"] ?? null;
            }
        }

        return $table;
    }

    private function doorDistancesInBlock(array $template, array $smaller): array
    {
        $n = $this->templateSize;
        $middle = intdiv($n, 2);
        $doors = [
            'top' => [0, $middle, 'top'],
            'right' => [$middle, $n - 1, 'right'],
            'bottom' => [$n - 1, $middle, 'bottom'],
            'left' => [$middle, 0, 'left'],
        ];

        $table = [];
        foreach ($doors as $from => $start) {
            $steps = $this->dijkstra($template, $smaller, $start);
            foreach ($doors as $to => $end) {
                $table[$from][$to] = $steps[$this->key($end)] ?? null;
            }
        }

        return $table;
    }

    private function dijkstra(array $template, array $smaller, array $start): array
    {
        $n = $this->templateSize;
        $steps = [$this->key($start) => 0];
        $queue = new \SplPriorityQueue();
        $queue->insert([$start, 0], 0);

        while (!$queue->isEmpty()) {
            [[$r, $c, $side], $soFar] = $queue->extract();
            if ($soFar > $steps[$this->key([$r, $c, $side])]) {
                continue;
            }

            $next = [];

            $room = $template[$r][$c];
            foreach ($smaller[$room][$side] as $otherSide => $inside) {
                if ($otherSide !== $side && $inside !== null) {
                    $next[] = [[$r, $c, $otherSide], $inside];
                }
            }

            [$nr, $nc, $facing] = match ($side) {
                'top' => [$r - 1, $c, 'bottom'],
                'right' => [$r, $c + 1, 'left'],
                'bottom' => [$r + 1, $c, 'top'],
                'left' => [$r, $c - 1, 'right'],
            };
            if ($nr >= 0 && $nc >= 0 && $nr < $n && $nc < $n) {
                $next[] = [[$nr, $nc, $facing], 1];
            }

            foreach ($next as [$node, $cost]) {
                $key = $this->key($node);
                $total = $soFar + $cost;
                if (!isset($steps[$key]) || $total < $steps[$key]) {
                    $steps[$key] = $total;
                    $queue->insert([$node, $total], -$total);
                }
            }
        }

        return $steps;
    }

    private function key(array $node): string
    {
        [$r, $c, $side] = $node;

        return "$r,$c,$side";
    }

    private function parse(string $input): void
    {
        $lines = [];
        $name = null;
        foreach (explode("\n", $input) as $line) {
            $line = trim($line);
            if (preg_match('/^Room "(.)":$/', $line, $match)) {
                $name = $match[1];
                $lines[$name] = [];
            } elseif ($line !== '' && $name !== null) {
                $lines[$name][] = $line;
            }
        }

        $this->templateSize = strlen($lines['T'][0]);
        $this->shapeSize = count($lines['T']) - $this->templateSize;
        $this->templates = $this->shapes = [];
        foreach ($lines as $room => $roomLines) {
            $this->templates[$room] = array_slice($roomLines, 0, $this->templateSize);
            $this->shapes[$room] = array_slice($roomLines, $this->templateSize);
        }
    }
}
