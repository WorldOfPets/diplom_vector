<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Module;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DrawingPaletteTest extends TestCase
{
    use RefreshDatabase;

    public function test_drawing_shows_base_colors_and_an_optional_extended_palette(): void
    {
        $module = Module::query()->create([
            'slug' => 'understand-self-test',
            'title' => 'Понимаю себя',
            'subtitle' => 'Тестовый модуль',
            'sort' => 1,
            'is_published' => true,
        ]);

        $trainer = Trainer::query()->create([
            'module_id' => $module->id,
            'slug' => 'drawing-palette-test',
            'title' => 'Рисунок состояния',
            'subtitle' => 'Тестовый тренажёр',
            'engine' => 'reflection',
            'config' => [
                'title' => 'Нарисуйте состояние',
                'drawing' => [
                    'title' => 'Нарисуйте состояние',
                    'prompt' => 'Рисуйте пальцем или мышью.',
                    'palette' => ['#c05a3a', '#a33f22'],
                    'palette_extra' => ['#8f3b24', '#3f6249'],
                    'min_strokes' => 1,
                ],
            ],
            'settings' => ['threshold' => 0],
            'points' => 15,
            'duration_min' => 5,
            'sort' => 1,
            'is_published' => true,
        ]);

        $user = User::factory()->create([
            'role' => UserRole::Student,
            'consent_at' => now(),
            'consent_version' => '1.0',
        ]);

        $response = $this->actingAs($user)->get(route('trainers.show', $trainer));

        $response->assertOk()
            ->assertSee('Палитра')
            ->assertSee('Дополнительные цвета')
            ->assertSee('Свой цвет')
            ->assertSee('type="color"', false)
            ->assertSee('#8f3b24', false)
            ->assertSee('extraPalette', false);
    }
}
