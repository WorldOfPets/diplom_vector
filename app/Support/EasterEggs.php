<?php

namespace App\Support;

use App\Models\EasterEggFind;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class EasterEggs
{
    public const GROUP = '1ВР-2-26';

    /**
     * @var array<int, array{file: string, title: string, subtitle: string, description: string, kind: string, threshold: int|null, clue: string}>
     */
    public const EGGS = [
        1 => [
            'file' => 'page1.png',
            'title' => 'OnlineTranslator',
            'subtitle' => 'Диаграмма вариантов использования',
            'description' => 'Абстрактный Translate, наследники TranslateText и TranslateWebPage, расширение SetLanguages. Классика проектирования.',
            'kind' => 'hidden',
            'threshold' => null,
            'clue' => 'Там, где заканчивается главная страница.',
        ],
        2 => [
            'file' => 'page2.png',
            'title' => 'Редакция журнала',
            'subtitle' => 'Отправка и подготовка статьи',
            'description' => 'Автор, редактор, рецензент и корректор. Review включается в SendPaper, а PrepareForPublishing расширяет отправку.',
            'kind' => 'hidden',
            'threshold' => null,
            'clue' => 'Рядом с планом на неделю.',
        ],
        3 => [
            'file' => 'page3.png',
            'title' => 'Модуль морфологии OCR',
            'subtitle' => 'Распознавание и поиск слов',
            'description' => 'Проверка языка, приведение формы и поиск по словарю. FindSimilarWords расширяет SearchWord.',
            'kind' => 'hidden',
            'threshold' => null,
            'clue' => 'У шкалы прогресса.',
        ],
        4 => [
            'file' => 'page4.png',
            'title' => 'Система документов',
            'subtitle' => 'Прикрепление и роли',
            'description' => 'Абстрактный AttachDocument, специализации AttachToIssue и AttachToResolution, роли автора, председателя и оператора.',
            'kind' => 'hidden',
            'threshold' => null,
            'clue' => 'Среди материалов теории.',
        ],
        5 => [
            'file' => 'page5.png',
            'title' => 'AudioPlayer',
            'subtitle' => 'Плагины и обновления',
            'description' => 'ConfigurePlugins, SelectPlugin, ChangeSettings и обновление списка модулей с внешнего PluginsServer.',
            'kind' => 'hidden',
            'threshold' => null,
            'clue' => 'В личном профиле.',
        ],
        6 => [
            'file' => 'page6.png',
            'title' => 'Электронная библиотека',
            'subtitle' => 'Награда за 20% курса',
            'description' => 'Читатель, исследователь, бизнес-партнёр и аналитик. FindPapers, AdvancedSearch, UploadPaper и IndexPapers.',
            'kind' => 'course',
            'threshold' => 20,
            'clue' => 'Откроется, когда пройдёте 20% курса.',
        ],
        7 => [
            'file' => 'page7.png',
            'title' => 'Банкомат',
            'subtitle' => 'Награда за 40% курса',
            'description' => 'Снятие наличных, оплата услуг и подтверждение списания. Bank и PaymentSystem как внешние акторы.',
            'kind' => 'course',
            'threshold' => 40,
            'clue' => 'Откроется, когда пройдёте 40% курса.',
        ],
        8 => [
            'file' => 'page8.png',
            'title' => 'MorphoDPS',
            'subtitle' => 'Награда за 60% курса',
            'description' => 'Лингвист и программист, проверка целостности, компиляция и экспорт морфологических данных.',
            'kind' => 'course',
            'threshold' => 60,
            'clue' => 'Откроется, когда пройдёте 60% курса.',
        ],
        9 => [
            'file' => 'page9.png',
            'title' => 'Автомат с газировкой',
            'subtitle' => 'Награда за 80% курса',
            'description' => 'Обслуживание автомата, авторизация, пополнение воды, газа и сиропа, камера по сигналу датчика присутствия.',
            'kind' => 'course',
            'threshold' => 80,
            'clue' => 'Откроется, когда пройдёте 80% курса.',
        ],
        10 => [
            'file' => 'page10.png',
            'title' => 'Учебное заведение',
            'subtitle' => 'Награда за 95% курса',
            'description' => 'Профессор, преподаватель, ассистент и студент. Создание курса, проверка документов и зачисление.',
            'kind' => 'course',
            'threshold' => 95,
            'clue' => 'Откроется вместе с сертификатом — на 95% курса.',
        ],
    ];

    public static function isEligible(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $group = self::normalize((string) $user->group?->name);

        return $group !== '' && $group === self::normalize(self::GROUP);
    }

    public static function normalize(string $value): string
    {
        return (string) preg_replace('/[\s\-–—]+/u', '', Str::lower(trim($value)));
    }

    /**
     * @return array<int, array{file: string, title: string, subtitle: string, description: string, kind: string, threshold: int|null, clue: string}>
     */
    public static function all(): array
    {
        return self::EGGS;
    }

    /**
     * @return array<int, array{file: string, title: string, subtitle: string, description: string, kind: string, threshold: int|null, clue: string}>
     */
    public static function hidden(): array
    {
        return array_filter(self::EGGS, static fn (array $egg): bool => $egg['kind'] === 'hidden');
    }

    /**
     * @return array<int, array{file: string, title: string, subtitle: string, description: string, kind: string, threshold: int|null, clue: string}>
     */
    public static function course(): array
    {
        return array_filter(self::EGGS, static fn (array $egg): bool => $egg['kind'] === 'course');
    }

    public static function exists(int $egg): bool
    {
        return array_key_exists($egg, self::EGGS);
    }

    public static function isHidden(int $egg): bool
    {
        return (self::EGGS[$egg]['kind'] ?? null) === 'hidden';
    }

    public static function image(int $egg): string
    {
        return 'media/easter-eggs/'.self::EGGS[$egg]['file'];
    }

    public static function downloadName(int $egg): string
    {
        return 'vektor-easter-egg-'.str_pad((string) $egg, 2, '0', STR_PAD_LEFT).'.png';
    }

    /**
     * @param  array{done: int, total: int, percent: float}  $summary
     * @return Collection<int, EasterEggFind>
     */
    public static function syncCourse(User $user, array $summary): Collection
    {
        $unlocked = collect();

        foreach (self::course() as $egg => $meta) {
            if ((float) $summary['percent'] < (float) $meta['threshold']) {
                continue;
            }

            $unlocked->push(EasterEggFind::query()->firstOrCreate(
                ['user_id' => $user->id, 'egg' => $egg],
                ['source' => 'course', 'found_at' => now()],
            ));
        }

        return $unlocked;
    }

    public static function find(User $user, int $egg): ?EasterEggFind
    {
        return EasterEggFind::query()
            ->where('user_id', $user->id)
            ->where('egg', $egg)
            ->first();
    }

    public static function unlockHidden(User $user, int $egg): EasterEggFind
    {
        return EasterEggFind::query()->firstOrCreate(
            ['user_id' => $user->id, 'egg' => $egg],
            ['source' => 'hidden', 'found_at' => now()],
        );
    }

    /**
     * @param  array{done: int, total: int, percent: float}  $summary
     * @return list<array{number: int, title: string, subtitle: string, description: string, kind: string, image: string, found: bool, found_at: string|null, clue: string, threshold: int|null}>
     */
    public static function collection(User $user, array $summary): array
    {
        self::syncCourse($user, $summary);

        $finds = EasterEggFind::query()
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('egg');

        $items = [];

        foreach (self::EGGS as $egg => $meta) {
            $find = $finds->get($egg);

            $items[] = [
                'number' => $egg,
                'title' => $meta['title'],
                'subtitle' => $meta['subtitle'],
                'description' => $meta['description'],
                'kind' => $meta['kind'],
                'image' => self::image($egg),
                'found' => $find !== null,
                'found_at' => $find?->found_at?->translatedFormat('j F Y'),
                'clue' => $meta['clue'],
                'threshold' => $meta['threshold'],
            ];
        }

        return $items;
    }

    /**
     * @param  array{done: int, total: int, percent: float}  $summary
     */
    public static function foundCount(User $user, array $summary): int
    {
        self::syncCourse($user, $summary);

        return EasterEggFind::query()->where('user_id', $user->id)->count();
    }
}
