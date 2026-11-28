<?php

namespace Database\Seeders;

use App\Models\TheoryArticle;
use App\Support\SlideImages;
use Illuminate\Database\Seeder;

class TheorySlidesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SlideImages::DECKS as $slug => $deck) {
            $slides = [];

            for ($number = 1; $number <= $deck['slides']; $number++) {
                $slides[] = 'media/slides/'.$deck['deck'].'/slide-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT).'.jpg';
            }

            TheoryArticle::query()
                ->where('slug', $slug)
                ->update(['slides' => $slides]);
        }
    }
}
