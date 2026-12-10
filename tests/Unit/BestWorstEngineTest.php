<?php

namespace Tests\Unit;

use App\Services\Trainers\Engines\BestWorstEngine;
use PHPUnit\Framework\TestCase;

class BestWorstEngineTest extends TestCase
{
    public function test_profile_mode_scores_the_chosen_strategy_as_complete(): void
    {
        $result = (new BestWorstEngine)->score($this->profileConfig(), ['choice' => 'o2']);

        $this->assertSame(100.0, $result->percent);
        $this->assertSame(100.0, $result->metrics['strategy_competition']);
        $this->assertSame('Соперничество', $result->summary);
        $this->assertStringContainsString('Соперничество', $result->feedback[0]);
    }

    public function test_profile_mode_without_a_choice_returns_zero(): void
    {
        $result = (new BestWorstEngine)->score($this->profileConfig(), []);

        $this->assertSame(0.0, $result->percent);
        $this->assertSame(['Выберите один вариант, чтобы построить профиль.'], $result->feedback);
    }

    /**
     * @return array<string, mixed>
     */
    private function profileConfig(): array
    {
        return [
            'mode' => 'profile',
            'options' => [
                ['id' => 'o1', 'label' => 'Откажетесь разрезать', 'scores' => ['avoidance' => 1]],
                ['id' => 'o2', 'label' => 'Возьмёте лучший кусок', 'scores' => ['competition' => 1]],
            ],
            'categories' => [
                ['key' => 'avoidance', 'label' => 'Избегание'],
                ['key' => 'competition', 'label' => 'Соперничество'],
            ],
        ];
    }
}
