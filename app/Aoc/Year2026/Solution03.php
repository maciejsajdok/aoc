<?php

declare(strict_types=1);

namespace App\Aoc\Year2026;

use App\Services\Aoc\SolutionInterface;
use App\Utilities\Grid;
use function dd;
use function dump;
use function explode;
use function str_split;

class Solution03 implements SolutionInterface
{
    public function p1(string $input): mixed
    {
        $maps = explode("\n\n",trim($input));
        foreach ($maps as $map) {
            $rows = explode("\n",$map);
            $grid = [];
            foreach ($rows as $i => $row) {
                $grid[$i] = str_split($row);
            }
            $squares = 0;
            $height = count($grid);
            $width = count($grid[0]);

            for ($r = 0; $r < $height; $r++) {
                for ($c = 0; $c < $width; $c++) {
                    if ($grid[$r][$c] !== '#') {
                        continue;
                    }
                    for($d = 1; $r+$d < $height && $c + $d < $width; $d++) {
                        if (
                            $grid[$r][$c + $d] === '#'
                            && $grid[$r + $d][$c] === '#'
                            && $grid[$r + $d][$c + $d] === '#'
                        ) {
                            $squares++;
                        }
                    }
                }
            }
            dump($squares);
        }

        return 0;
    }

    public function p2(string $input): mixed
    {

        $maps = explode("\n\n",trim($input));
        foreach ($maps as $map) {
            $rows = explode("\n",$map);
            $grid = [];
            foreach ($rows as $i => $row) {
                $grid[$i] = str_split($row);
            }
            $squares = 0;
            $height = count($grid);
            $width = count($grid[0]);

            for ($r = 0; $r < $height; $r++) {
                for ($c = 0; $c < $width; $c++) {
                    if ($grid[$r][$c] !== '#') {
                        continue;
                    }
                    for ($d = 1; $r + $d < $height && $c + $d < $width; $d++) {
                        for ($t = 0; $r + $d + $t < $height && $c - $t >= 0; $t++) {
                            if (
                                $grid[$r + $t][$c + $d] === '#'
                                && $grid[$r + $d][$c - $t] === '#'
                                && $grid[$r + $d + $t][$c + $d - $t] === '#'
                            ) {
                                $squares++;
                            }
                        }
                    }
                }
            }
            dump($squares);
        }

        return 0;
    }
}
