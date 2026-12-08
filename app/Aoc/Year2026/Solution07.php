<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use MathPHP\LinearAlgebra\MatrixFactory;
use function array_push;
use function dd;
use function explode;
use function intval;
use function str_contains;

class Solution07 implements SolutionInterface
{
    public function locate(array $instructions, string $target): array
    {
        $temp = $instructions;
        $stuck = 0;
        $coordinates = [];
        while (!empty($temp) && $stuck < count($temp)) {
            $instruction = array_shift($temp);
            $parts = explode(' ', $instruction);
            $name = $parts[0];
            $resolved = null;

            if ($parts[2] === 'at') {
                [$x, $y] = explode(',', $parts[3]);
                $resolved = [(int) $x, (int) $y];
            } elseif ($parts[2] === 'between') {
                $a = $parts[3];
                $b = $parts[5];
                if (isset($coordinates[$a], $coordinates[$b])) {
                    $resolved = [
                        ($coordinates[$a][0] + $coordinates[$b][0]) / 2,
                        ($coordinates[$a][1] + $coordinates[$b][1]) / 2,
                    ];
                }
            } elseif ($parts[3] === 'from') {
                $from = $parts[4];
                if (isset($coordinates[$from])) {
                    [$dx, $dy] = explode(',', $parts[2]);
                    $resolved = [
                        $coordinates[$from][0] + (int) $dx,
                        $coordinates[$from][1] + (int) $dy,
                    ];
                }
            }

            if ($resolved === null) {
                $temp[] = $instruction;
                $stuck++;
                continue;
            }

            $coordinates[$name] = $resolved;
            $stuck = 0;

            if ($name === $target) {
                break;
            }
        }
        return $coordinates;
    }
    public function p1(string $input): mixed
    {
        $instructions = explode("\n", $input)
                |> (fn($x) => array_map('trim', $x))
                |> array_filter(...)
                |> array_values(...);

        return implode(',', $this->locate($instructions, 'SHOVEL')['SHOVEL']);
    }

    public function p2(string $input): mixed
    {
        $instructions = explode("\n", $input)
                |> (fn($x) => array_map('trim', $x))
                |> array_filter(...)
                |> array_values(...);

        //Do we have an x solved?
//        $coordinates = $this->locate($instructions, 'X');
//        if (isset($coordinates['X'])) {
//            return implode(',', $coordinates['X']);
//        }

        //Maybe its some bullshitery with literal big X on the map
//        $width = 100;
//        $height = 50;
//        $xs = array_column($coordinates, 0);
//        $ys = array_column($coordinates, 1);
//        [$minX, $maxX, $minY, $maxY] = [min($xs), max($xs), min($ys), max($ys)];
//
//        $grid = array_fill(0, $height, str_repeat('.', $width));
//        foreach ($coordinates as [$x, $y]) {
//            $col = (int) round(($x - $minX) / max(1, $maxX - $minX) * ($width - 1));
//            $row = (int) round(($y - $minY) / max(1, $maxY - $minY) * ($height - 1));
//            $grid[$row][$col] = '#';
//        }
//
//        echo implode("\n", $grid), "\n";
//        echo "x: $minX..$maxX, y: $minY..$maxY\n";
        $known = $this->solve($instructions);
        return isset($known['X']) ? implode(',', $known['X']) : null;
    }

    private function solve(array $instructions): array
    {
        $equations = [];
        foreach ($instructions as $line) {
            $p = explode(' ', $line);
            $equations[] = [$this->equation($p, 0), $this->equation($p, 1)['=']];
        }

        $columns = [];
        foreach ($equations as [$eq]) {
            foreach (array_keys($eq) as $name) {
                if ($name !== '=') {
                    $columns[$name] ??= count($columns);
                }
            }
        }
        $last = count($columns);

        $rows = [];
        foreach ($equations as [$eq, $y]) {
            $row = array_fill(0, $last + 2, 0);
            foreach ($eq as $name => $count) {
                $row[$name === '=' ? $last : $columns[$name]] = $count;
            }
            $row[$last + 1] = $y;
            $rows[] = $row;
        }

        $rref = MatrixFactory::create($rows)->rref()->getMatrix();

        $names = array_flip($columns);
        $known = [];
        foreach ($rref as $row) {
            $left = array_filter(array_slice($row, 0, $last), fn($v) => abs($v) > 1e-9);
            if (count($left) === 1) {
                $c = reset($left);
                $known[$names[array_key_first($left)]] = [(int) round($row[$last] / $c), (int) round($row[$last + 1] / $c)];
            }
        }

        return $known;
    }

    private function equation(array $p, int $axis): array
    {
        return match ($p[2]) {
            'at'      => [$p[0] => 1, '=' => (int) explode(',', $p[3])[$axis]],
            'between' => [$p[0] => 2, $p[3] => -1, $p[5] => -1, '=' => 0],
            default   => [$p[0] => 1, $p[4] => -1, '=' => (int) explode(',', $p[2])[$axis]],
        };
    }
}
