<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use App\Utilities\Grid;
use SplQueue;
use function array_keys;
use function str_split;

class Solution09 implements SolutionInterface
{
    const array DIRS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

       const array SHAPES = [
        '|' => [1, 0, 1, 0],
        '-' => [0, 1, 0, 1],
        'F' => [0, 1, 1, 0],
        '7' => [0, 0, 1, 1],
        'L' => [1, 1, 0, 0],
        'J' => [1, 0, 0, 1],
    ];

    const array COST = ['|' => 2, '-' => 3, 'F' => 5, '7' => 7, 'L' => 11, 'J' => 13];

    public function p1(string $input): mixed
    {
        $lines = explode("\n", trim($input));
        $grid = [];
        foreach ($lines as $line) {
            $grid[] = str_split(trim($line));
        }
        $repairedGrid = $this->solve($grid);

        return $this->score($repairedGrid);
    }

    public function p2(string $input): mixed
    {
        $grid = [];
        foreach (explode("\n", trim($input)) as $line) {
            $grid[] = str_split(trim($line));
        }
        $height = count($grid);
        $width = count($grid[0]);

        $links = [];
        $traceCount = 0;
        $tilesToCheck = [];
        $isQueued = [];
        foreach ($grid as $row => $rowTiles) {
            foreach ($rowTiles as $col => $tile) {
                if ($tile === '#') {
                    continue;
                }
                $traceCount++;
                $tilesToCheck[] = [$row, $col];
                $isQueued["$row,$col"] = true;
                foreach (self::DIRS as $direction => [$rowStep, $colStep]) {
                    $neighbour = $grid[$row + $rowStep][$col + $colStep] ?? '#';
                    $links[$row][$col][$direction] = $neighbour === '#' ? false : null;
                }
            }
        }

        $otherEnd = [];
        $linkCount = 0;

        $decide = function (int $row, int $col, int $direction, bool $linked) use (
            &$decide, &$links, &$otherEnd, &$linkCount, &$tilesToCheck, &$isQueued, $traceCount
        ): void {
            if ($links[$row][$col][$direction] !== null) {
                return;
            }
            [$rowStep, $colStep] = self::DIRS[$direction];
            $nextRow = $row + $rowStep;
            $nextCol = $col + $colStep;

            $endA = $otherEnd["$row,$col"] ?? [$row, $col];
            $endB = $otherEnd["$nextRow,$nextCol"] ?? [$nextRow, $nextCol];

            $links[$row][$col][$direction] = $linked;
            $links[$nextRow][$nextCol][$direction ^ 2] = $linked;
            foreach ([[$row, $col], [$nextRow, $nextCol]] as [$r, $c]) {
                if (!isset($isQueued["$r,$c"])) {
                    $tilesToCheck[] = [$r, $c];
                    $isQueued["$r,$c"] = true;
                }
            }
            if (!$linked) {
                return;
            }

            $linkCount++;
            $otherEnd["$endA[0],$endA[1]"] = $endB;
            $otherEnd["$endB[0],$endB[1]"] = $endA;

            if ($linkCount + 1 < $traceCount) {
                foreach (self::DIRS as $towardsB => [$rowStep, $colStep]) {
                    if ($endA[0] + $rowStep === $endB[0] && $endA[1] + $colStep === $endB[1]) {
                        $decide($endA[0], $endA[1], $towardsB, false);
                    }
                }
            }
        };

        foreach ($grid as $row => $rowTiles) {
            foreach ($rowTiles as $col => $tile) {
                if (isset(self::SHAPES[$tile])) {
                    foreach (self::SHAPES[$tile] as $direction => $connects) {
                        $decide($row, $col, $direction, $connects === 1);
                    }
                }
            }
        }

        while ($tilesToCheck) {
            [$row, $col] = array_pop($tilesToCheck);
            unset($isQueued["$row,$col"]);
            $sides = $links[$row][$col];
            $linked = count(array_filter($sides, fn($side) => $side === true));
            $undecided = count(array_filter($sides, fn($side) => $side === null));

            if ($undecided > 0 && ($linked === 2 || $linked + $undecided === 2)) {
                foreach ($sides as $direction => $side) {
                    if ($side === null) {
                        $decide($row, $col, $direction, $linked < 2);
                    }
                }
            }
        }

        $repairedGrid = [];
        foreach ($grid as $row => $rowTiles) {
            $rowText = '';
            foreach ($rowTiles as $col => $tile) {
                $sides = array_map(fn($side) => $side ? 1 : 0, $links[$row][$col] ?? []);
                $rowText .= $tile === '#' ? '#' : array_search($sides, self::SHAPES, true);
            }
            $repairedGrid[] = $rowText;
        }

        return $this->score($repairedGrid);
    }

    function score(array $grid): int
    {
        $totalTime = 0;
        foreach ($grid as $rowIndex => $rowText) {
            for ($colIndex = 0, $width = strlen($rowText); $colIndex < $width; $colIndex++) {
                $tile = $rowText[$colIndex];
                if (isset(self::COST[$tile])) {
                    $totalTime += self::COST[$tile] * (1 + $rowIndex + 1000 * $colIndex);
                }
            }
        }
        return $totalTime;
    }

    public function solve(array $grid): array
    {
        $height = count($grid);
        $width = count($grid[0]);
        $allShapes = array_keys(self::SHAPES);

        $possibleShapes = [];
        foreach ($grid as $row => $rowTiles) {
            for ($col = 0; $col < $width; $col++) {
                $tile = $rowTiles[$col];
                $possibleShapes[$row][$col] = $tile === '#' ? null : ($tile === '.' ? $allShapes : [$tile]);
            }
        }

        $connectionOptions = function (int $row, int $col, int $side) use (&$possibleShapes, $height, $width): array {
            if ($row < 0 || $row >= $height || $col < 0 || $col >= $width || $possibleShapes[$row][$col] === null) {
                return [0 => true];
            }
            $options = [];
            foreach ($possibleShapes[$row][$col] as $shape) {
                $options[self::SHAPES[$shape][$side]] = true;
            }
            return $options;
        };

        $tilesToCheck = new SplQueue();
        $isQueued = [];
        for ($row = 0; $row < $height; $row++) {
            for ($col = 0; $col < $width; $col++) {
                if ($grid[$row][$col] === '.') {
                    $tilesToCheck->enqueue([$row, $col]);
                    $isQueued["$row,$col"] = true;
                }
            }
        }

        while (!$tilesToCheck->isEmpty()) {
            [$row, $col] = $tilesToCheck->dequeue();
            unset($isQueued["$row,$col"]);
            $countBefore = count($possibleShapes[$row][$col]);

            foreach (self::DIRS as $direction => [$rowStep, $colStep]) {
                $sideFacingUs = $direction ^ 2;
                $neighbourOptions = $connectionOptions($row + $rowStep, $col + $colStep, $sideFacingUs);
                $possibleShapes[$row][$col] = array_values(array_filter(
                    $possibleShapes[$row][$col],
                    fn($shape) => isset($neighbourOptions[self::SHAPES[$shape][$direction]])
                ));
            }

            if (count($possibleShapes[$row][$col]) !== $countBefore) {
                foreach (self::DIRS as [$rowStep, $colStep]) {
                    $neighbourRow = $row + $rowStep;
                    $neighbourCol = $col + $colStep;
                    if ($neighbourRow >= 0 && $neighbourRow < $height && $neighbourCol >= 0 && $neighbourCol < $width
                        && $grid[$neighbourRow][$neighbourCol] === '.' && !isset($isQueued["$neighbourRow,$neighbourCol"])) {
                        $tilesToCheck->enqueue([$neighbourRow, $neighbourCol]);
                        $isQueued["$neighbourRow,$neighbourCol"] = true;
                    }
                }
            }
        }

        $repairedGrid = [];
        foreach ($grid as $row => $rowTiles) {
            $rowText = '';
            for ($col = 0; $col < $width; $col++) {
                $shapesLeft = $possibleShapes[$row][$col];
                $rowText .= ($shapesLeft !== null && count($shapesLeft) === 1) ? $shapesLeft[0] : $rowTiles[$col];
            }
            $repairedGrid[] = $rowText;
        }
        return $repairedGrid;
    }
}
