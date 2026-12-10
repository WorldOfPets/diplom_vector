<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\TestItem;
use App\Models\User;
use App\Support\SeededShuffle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestOptionShuffleTest extends TestCase
{
    use RefreshDatabase;

    public function test_single_choice_options_are_shuffled_stably_for_an_attempt(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::Student,
            'consent_at' => now(),
            'consent_version' => '1.0',
        ]);

        $test = Test::query()->create([
            'slug' => 'shuffle-test',
            'title' => 'Тест с перемешиванием',
            'kind' => 'ei_express',
            'is_active' => true,
            'version' => 1,
        ]);

        $options = [
            ['id' => 'o1', 'label' => 'Первый'],
            ['id' => 'o2', 'label' => 'Второй'],
            ['id' => 'o3', 'label' => 'Третий'],
            ['id' => 'o4', 'label' => 'Четвёртый'],
            ['id' => 'o5', 'label' => 'Пятый'],
        ];

        $item = TestItem::query()->create([
            'test_id' => $test->id,
            'branch' => 'perception',
            'type' => 'single',
            'prompt' => 'Выберите вариант',
            'config' => ['options' => $options],
            'key_data' => ['weights' => ['o1' => 1.0]],
            'sort' => 1,
            'is_active' => true,
        ]);

        $attempt = TestAttempt::query()->create([
            'test_id' => $test->id,
            'user_id' => $user->id,
            'form' => 'A',
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $first = $this->actingAs($user)->get(route('tests.take', $attempt));
        $second = $this->actingAs($user)->get(route('tests.take', $attempt));

        $first->assertOk();
        $second->assertOk();

        $firstOptions = collect($first->viewData('items'))->firstWhere('id', $item->id)['config']['options'];
        $secondOptions = collect($second->viewData('items'))->firstWhere('id', $item->id)['config']['options'];

        $this->assertSame($firstOptions, $secondOptions);
        $this->assertEqualsCanonicalizing(array_column($options, 'id'), array_column($firstOptions, 'id'));
        $this->assertNotSame(array_column($options, 'id'), array_column($firstOptions, 'id'));

        $expected = SeededShuffle::shuffle($options, $attempt->id.'|'.$item->id.'|options');
        $this->assertSame(array_column($expected, 'id'), array_column($firstOptions, 'id'));
    }
}
