<?php

namespace Tests\Unit;

use App\Support\SeededShuffle;
use PHPUnit\Framework\TestCase;

class SeededShuffleTest extends TestCase
{
    public function test_the_same_seed_keeps_the_same_order(): void
    {
        $items = ['a', 'b', 'c', 'd', 'e'];

        $first = SeededShuffle::shuffle($items, 'attempt-7|item-3|options');
        $second = SeededShuffle::shuffle($items, 'attempt-7|item-3|options');

        $this->assertSame($first, $second);
        $this->assertCount(5, $first);
        $this->assertEqualsCanonicalizing($items, $first);
        $this->assertNotSame($items, $first);
    }

    public function test_different_seeds_produce_different_orders(): void
    {
        $items = ['a', 'b', 'c', 'd', 'e', 'f'];
        $orders = [];

        for ($attempt = 1; $attempt <= 8; $attempt++) {
            $orders[$attempt] = SeededShuffle::shuffle($items, 'attempt-'.$attempt.'|item-1|options');
        }

        $this->assertGreaterThan(1, count(array_unique(array_map('serialize', $orders))));
    }

    public function test_a_single_item_or_empty_list_is_untouched(): void
    {
        $this->assertSame([], SeededShuffle::shuffle([], 'seed'));
        $this->assertSame(['only'], SeededShuffle::shuffle(['only'], 'seed'));
    }
}
