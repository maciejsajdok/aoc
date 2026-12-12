<?php

declare(strict_types=1);

namespace App\Aoc\Year2016;

use App\Services\Aoc\SolutionInterface;
use App\Utilities\Grid;
use function array_fill;
use function dd;
use function explode;
use function intval;
use function str_split;

class Solution08 implements SolutionInterface
{
    public function p1(string $input): mixed
    {
        $instructions = explode("\n", trim($input));
        $width = 50;
        $height = 6;

//        $width = 7;
//        $height = 3;

        $grid = array_fill(0, $height, array_fill(0, $width, null));

        foreach ($instructions as $instruction) {
            $newGrid = $grid;
            $parts = explode(' ', $instruction);
            if ($parts[0] === 'rect'){
                [$w, $h] = explode('x', $parts[1]);

                for ($r = 0; $r < $h; $r++) {
                    for ($c = 0; $c < $w; $c++) {
                        $newGrid[$r][$c] = '#';
                    }
                }
            } else if ($parts[0] === 'rotate'){
                [$what, $byWhat] = [$parts[2], $parts[4]];
                [$item, $itemIndex] = explode('=', $what);

                if ($item === 'x'){
                    for ($r = 0; $r < $height; $r++) {
                        $newGrid[($r + intval($byWhat))%$height][$itemIndex] = $grid[$r][$itemIndex];
                    }
                } else {
                    for ($r = 0; $r < $width; $r++) {
                        $newGrid[$itemIndex][($r + intval($byWhat))%$width] = $grid[$itemIndex][$r];
                    }
                }
            }
            $grid = $newGrid;
            Grid::prettyPrintGrid($grid);
        }
        $total = 0;
        for($r = 0; $r < $height; $r++){
            for ($c = 0; $c < $width; $c++) {
                if ($grid[$r][$c] === '#'){
                    $total += 1;
                }
            }
        }
        return $total;
    }

    public function p2(string $input): mixed
    {
        //Last grid print from p1 gave this
//        0 1 2 3 4 5 6 7 8 9 10111213141516171819202122232425262728293031323334353637383940414243444546474849
//    ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
//    0     | # # # #     # #       # #     # # #       # #     # # #     #     #   #       #   # #       # #
//    1     | #         #     #   #     #   #     #   #     #   #     #   #     #   #       # #     #   #     #
//    2     | # # #     #     #   #     #   #     #   #         #     #   # # # #     #   #   #     #   #     #
//    3     | #         #     #   # # # #   # # #     #   # #   # # #     #     #       #     # # # #   #     #
//    4     | #         #     #   #     #   #   #     #     #   #         #     #       #     #     #   #     #
//    5     | # # # #     # #     #     #   #     #     # # #   #         #     #       #     #     #     # #
        return null;
    }
}
