<?php

namespace App\Support;

final class SeededShuffle
{
    /**
     * Deterministically shuffle a list from a string seed.
     *
     * The same seed always produces the same order, which keeps answer options
     * stable for one attempt while different attempts get different orders.
     *
     * @template T
     *
     * @param  array<int, T>  $items
     * @return array<int, T>
     */
    public static function shuffle(array $items, string $seed): array
    {
        $items = array_values($items);
        $original = $items;
        $count = count($items);

        if ($count < 2) {
            return $items;
        }

        $state = crc32($seed) & 0x7FFFFFFF;

        for ($index = $count - 1; $index > 0; $index--) {
            $state = (int) (($state * 1103515245 + 12345) & 0x7FFFFFFF);
            $swap = $state % ($index + 1);

            [$items[$index], $items[$swap]] = [$items[$swap], $items[$index]];
        }

        if ($items === $original) {
            $items[] = array_shift($items);
        }

        return $items;
    }
}
