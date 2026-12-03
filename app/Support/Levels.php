<?php

namespace App\Support;

class Levels
{
    /**
     * @return array{label: string, color: string, description: string}
     */
    public static function info(string $level): array
    {
        return match ($level) {
            'high' => [
                'label' => 'Сильный результат',
                'color' => '#55745c',
                'description' => 'В этих заданиях навык проявился уверенно. Опирайтесь на него и проверяйте в реальных ситуациях.',
            ],
            'above_average' => [
                'label' => 'Уверенный результат',
                'color' => '#a33f22',
                'description' => 'Хорошая база по заданиям. Есть что усилить точечно.',
            ],
            'average' => [
                'label' => 'Базовый уровень',
                'color' => '#a8731f',
                'description' => 'База есть. Регулярная практика даст заметный сдвиг.',
            ],
            'below_average' => [
                'label' => 'Начальный уровень',
                'color' => '#c05a3a',
                'description' => 'Зона роста. Начните с одного тренажёра, не со всего сразу.',
            ],
            default => [
                'label' => 'Стартовый уровень',
                'color' => '#a83a3a',
                'description' => 'Пока трудно. Это не приговор: навык развивается.',
            ],
        };
    }

    public static function label(string $level): string
    {
        return self::info($level)['label'];
    }

    public static function color(string $level): string
    {
        return self::info($level)['color'];
    }
}
