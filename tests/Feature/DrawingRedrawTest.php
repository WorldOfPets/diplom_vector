<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Module;
use App\Models\Trainer;
use App\Models\TrainerAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DrawingRedrawTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_completed_drawing_can_start_a_new_attempt_with_other_answers_kept(): void
    {
        $module = Module::query()->create([
            'slug' => 'redraw-test',
            'title' => 'Понимаю себя',
            'subtitle' => 'Тестовый модуль',
            'sort' => 1,
            'is_published' => true,
        ]);

        $trainer = Trainer::query()->create([
            'module_id' => $module->id,
            'slug' => 'redraw-test-trainer',
            'title' => 'Рисунок состояния',
            'subtitle' => 'Тестовый тренажёр',
            'engine' => 'reflection',
            'config' => [
                'title' => 'Нарисуйте состояние',
                'drawing' => [
                    'title' => 'Нарисуйте состояние',
                    'palette' => ['#c05a3a', '#a33f22'],
                    'min_strokes' => 1,
                ],
                'texts' => [
                    ['key' => 'note', 'label' => 'Что заметили?'],
                ],
            ],
            'settings' => ['threshold' => 0],
            'points' => 15,
            'duration_min' => 5,
            'sort' => 1,
            'version' => 1,
            'is_published' => true,
        ]);

        $user = User::factory()->create([
            'role' => UserRole::Student,
            'consent_at' => now(),
            'consent_version' => '1.0',
        ]);

        $completed = TrainerAttempt::query()->create([
            'user_id' => $user->id,
            'trainer_id' => $trainer->id,
            'trainer_version' => $trainer->version,
            'status' => 'completed',
            'response' => [
                'strokes' => [[
                    'color' => '#a33f22',
                    'width' => 6,
                    'points' => [['x' => 0.1, 'y' => 0.2]],
                ]],
                'texts' => ['note' => 'Было тревожно'],
            ],
            'config_snapshot' => $trainer->config,
            'metrics' => ['strokes' => 1],
            'score' => 100,
            'max_score' => 100,
            'percent' => 100,
            'passed' => true,
            'feedback' => 'Готово',
            'started_at' => now()->subMinutes(5),
            'completed_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(
            route('trainers.show', $trainer).'?redraw='.$completed->id,
        );

        $response->assertOk()
            ->assertSee('Вы перерисовываете рисунок')
            ->assertSee('прошлый результат останется');

        $inProgress = TrainerAttempt::query()
            ->where('user_id', $user->id)
            ->where('trainer_id', $trainer->id)
            ->where('status', 'in_progress')
            ->first();

        $this->assertNotNull($inProgress);
        $this->assertSame('Было тревожно', $inProgress->response['texts']['note']);
        $this->assertArrayNotHasKey('strokes', $inProgress->response);

        $completed->refresh();
        $this->assertSame('completed', $completed->status);
        $this->assertCount(1, $completed->response['strokes']);

        $result = $this->actingAs($user)->get(route('trainers.result', $completed));

        $result->assertOk()
            ->assertSee('Перерисовать')
            ->assertSee('redraw='.$completed->id, false);
    }
}
