@extends('layouts.app')

@section('title', 'Прогресс')

@php
    $percent = (int) round($summary['percent']);
    $stageMeta = [
        'initial' => ['label' => 'Старт', 'hint' => 'Первый замер', 'target' => null],
        'fifty' => ['label' => '50%', 'hint' => 'Первый рубеж', 'target' => 50],
        'ninety' => ['label' => '90%', 'hint' => 'Перед сертификатом', 'target' => 90],
    ];
@endphp

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="section-eyebrow">Ваш маршрут</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ tone('progress.index.title') }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-muted">
                {{ tone('progress.index.lead') }}
            </p>
        </div>
        <a href="{{ route('modules.index') }}" class="btn-secondary shrink-0 px-4 py-2.5 text-xs">К модулям</a>
    </div>

    <section class="card mt-6 overflow-hidden p-5 sm:p-7">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
            <div class="flex justify-center sm:justify-start">
                <x-progress-ring :value="$summary['percent']" :size="124" :stroke="10" color="#2D5BFF" />
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <p class="section-eyebrow">Общий прогресс</p>
                        <p class="mt-1 text-2xl font-extrabold tracking-tight">{{ $summary['done'] }} из {{ $summary['total'] }} единиц</p>
                    </div>
                    <span class="chip {{ $summary['certificate_ready'] ? 'border-mint/20 bg-mint-soft text-mint-ink' : '' }}">
                        {{ $summary['certificate_ready'] ? 'порог сертификата достигнут' : 'до сертификата: '.$summary['remaining'].' ед.' }}
                    </span>
                </div>
                <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-paper-deep">
                    <div class="h-full rounded-full bg-brand transition-all" style="width: {{ $summary['percent'] }}%;"></div>
                </div>
                <div class="mt-2 flex justify-between text-[10px] font-semibold text-muted">
                    <span>0%</span>
                    <span>50%</span>
                    <span>90%</span>
                    <span>95% — сертификат</span>
                    <span>100%</span>
                </div>
                <p class="mt-3 text-xs leading-relaxed text-muted">
                    {{ tone('progress.index.scale_hint') }}
                </p>
            </div>
        </div>
    </section>

    <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @foreach($summary['categories'] as $category)
            <div class="card p-4">
                <div class="flex items-start justify-between gap-2">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl" style="background: color-mix(in srgb, {{ $category['color'] }} 12%, transparent); color: {{ $category['color'] }};">
                        <x-icon :name="$category['icon']" class="h-4 w-4" />
                    </span>
                    <span class="text-lg font-extrabold" style="color: {{ $category['color'] }};">{{ (int) round($category['percent']) }}%</span>
                </div>
                <p class="mt-3 text-sm font-extrabold">{{ $category['label'] }}</p>
                <p class="mt-0.5 text-[11px] text-muted">{{ $category['hint'] }}</p>
                <p class="mt-2 text-xs font-bold text-ink-soft">{{ $category['done'] }} / {{ $category['total'] }}</p>
                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-paper-deep">
                    <div class="h-full rounded-full" style="width: {{ $category['percent'] }}%; background: {{ $category['color'] }};"></div>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mt-7">
        <div class="flex items-end justify-between gap-3">
            <div>
                <p class="section-eyebrow">Градация</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight">{{ tone('progress.index.snapshots_title') }}</h2>
            </div>
            <span class="text-[10px] font-semibold text-muted">для динамики и статистики</span>
            <x-easter-star :egg="3" />
        </div>

        <div class="mt-3 grid gap-3 sm:grid-cols-3">
            @foreach($stageMeta as $stage => $meta)
                @php $snapshot = $snapshots->get($stage); @endphp
                <div class="card relative overflow-hidden p-4">
                    <div class="absolute -right-4 -top-4 h-16 w-16 rounded-full {{ $snapshot ? 'bg-mint-soft' : 'bg-paper-deep' }}"></div>
                    <div class="relative">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-muted">{{ $meta['hint'] }}</p>
                        <p class="mt-1 text-xl font-extrabold">{{ $meta['label'] }}</p>
                        @if($snapshot)
                            <p class="mt-2 text-2xl font-extrabold text-mint-ink">{{ (int) round($snapshot->percent) }}%</p>
                            <p class="mt-1 text-[11px] text-muted">{{ $snapshot->captured_at?->translatedFormat('j F Y, H:i') }}</p>
                        @else
                            <p class="mt-2 text-sm font-bold text-muted">Ещё не достигнут</p>
                            <p class="mt-1 text-[11px] text-muted">
                                @if($meta['target'])
                                    Зафиксируется, когда прогресс дойдёт до {{ $meta['target'] }}%.
                                @else
                                    Срез создаётся при первом открытии прогресса.
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mt-7 grid gap-5 lg:grid-cols-[1.25fr_0.75fr]">
        <div class="card p-5 sm:p-6">
            @if($certificate)
                <p class="section-eyebrow">Сертификат</p>
                <h2 class="mt-1 text-xl font-extrabold">Сертификат уже выпущен</h2>
                <p class="mt-2 text-sm leading-relaxed text-muted">Номер {{ $certificate->number }} · {{ $certificate->issued_at?->translatedFormat('j F Y') }}. Его можно открыть и распечатать в любое время.</p>
                <a href="{{ route('certificate.show') }}" class="btn-primary mt-4">Открыть сертификат</a>
            @elseif($summary['certificate_ready'])
                @if($feedback)
                    <p class="section-eyebrow">Обратная связь</p>
                    <h2 class="mt-1 text-xl font-extrabold">Спасибо, форма заполнена</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Осталось открыть сертификат. Если он ещё не появился, обновите страницу или обратитесь к администратору.</p>
                    <a href="{{ route('certificate.show') }}" class="btn-primary mt-4">Открыть сертификат</a>
                @else
                    <p class="section-eyebrow">Сертификат</p>
                    <h2 class="mt-1 text-xl font-extrabold">Порог 95% достигнут</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Осталась форма обратной связи — она ниже. После отправки сертификат выпустится автоматически.</p>
                    <a href="#feedback" class="btn-ghost mt-3 px-0 text-xs text-brand hover:bg-transparent">К форме ↓</a>
                @endif
            @else
                <p class="section-eyebrow">Сертификат</p>
                <h2 class="mt-1 text-xl font-extrabold">Пока закрыт</h2>
                <p class="mt-2 text-sm leading-relaxed text-muted">До порога 95% осталось {{ $summary['remaining'] }} единиц контента. Сертификат выдаётся после достижения порога и заполнения формы обратной связи.</p>
                <div class="mt-4 rounded-2xl border border-line/70 bg-paper/60 p-4">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span>Текущий прогресс</span>
                        <span>{{ $percent }}%</span>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-paper-deep">
                        <div class="h-full rounded-full bg-brand" style="width: {{ $summary['percent'] }}%;"></div>
                    </div>
                </div>
            @endif
        </div>

        <div class="card p-5 sm:p-6">
            <p class="section-eyebrow">Что дальше</p>
            <h2 class="mt-1 text-lg font-extrabold">Закрыть пробелы</h2>
            <div class="mt-4 space-y-2">
                @foreach($summary['categories'] as $category)
                    @if($category['done'] < $category['total'])
                        <div class="flex items-center justify-between rounded-2xl bg-paper/60 px-3.5 py-2.5">
                            <span class="text-xs font-semibold text-ink-soft">{{ $category['label'] }}</span>
                            <span class="text-[11px] font-extrabold text-muted">+{{ $category['total'] - $category['done'] }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
            <a href="{{ route('dashboard') }}" class="btn-secondary mt-4 w-full py-2.5 text-xs">На главную</a>
        </div>
    </section>

    @if($summary['certificate_ready'] && ! $feedback)
        <section id="feedback" class="mt-5 scroll-mt-24 overflow-hidden rounded-[1.75rem] border border-line bg-surface">
            <div class="grid lg:grid-cols-[0.78fr_1.22fr]">
                <div class="relative overflow-hidden bg-ink p-6 text-paper sm:p-8">
                    <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full border border-white/10"></div>
                    <div class="pointer-events-none absolute -bottom-20 -left-12 h-48 w-48 rounded-full border border-white/10"></div>
                    <p class="relative font-mono text-[10px] uppercase tracking-[0.2em] text-white/45">Финальный шаг</p>
                    <h2 class="relative mt-3 text-3xl font-extrabold leading-[1.02] tracking-[-0.04em]">Сертификат<br>почти ваш</h2>
                    <p class="relative mt-4 max-w-sm text-sm leading-relaxed text-white/60">
                        Четыре вопроса — и сертификат выпустится автоматически. Ответы помогают улучшать тренажёр для следующих студентов.
                    </p>

                    <div class="relative mt-6 rounded-2xl border border-white/15 bg-white/[0.03] p-4">
                        <div class="flex items-center justify-between font-mono text-[9px] uppercase tracking-[0.14em] text-white/45">
                            <span>Прогресс курса</span>
                            <span>{{ $percent }}%</span>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/15">
                            <div class="h-full rounded-full bg-mint" style="width: {{ $summary['percent'] }}%;"></div>
                        </div>
                        <p class="mt-3 text-[11px] leading-relaxed text-white/55">Порог 95% пройден. Осталась только обратная связь.</p>
                    </div>

                    <ol class="relative mt-6 space-y-3">
                        @foreach(['Форма обратной связи', 'Автоматическая выдача сертификата', 'Печать или сохранение в PDF'] as $index => $step)
                            <li class="flex items-center gap-3 text-xs font-semibold {{ $index === 0 ? 'text-white' : 'text-white/45' }}">
                                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full border {{ $index === 0 ? 'border-mint/40 bg-mint/15 text-mint' : 'border-white/15' }} font-mono text-[9px]">0{{ $index + 1 }}</span>
                                {{ $step }}
                            </li>
                        @endforeach
                    </ol>
                </div>

                <form method="POST" action="{{ route('progress.feedback') }}" class="p-6 sm:p-8" x-data="{ rating: {{ (int) old('rating', 5) }} }">
                    @csrf

                    <div>
                        <div class="flex items-end justify-between gap-3">
                            <label class="label mb-0">Общая оценка</label>
                            <span class="font-mono text-[9px] uppercase tracking-[0.14em] text-muted" x-text="rating + ' / 5'"></span>
                        </div>
                        <input type="hidden" name="rating" :value="rating">
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <button
                                    type="button"
                                    @click="rating = {{ $i }}"
                                    :aria-pressed="rating === {{ $i }}"
                                    aria-label="Оценка {{ $i }} из 5"
                                    class="grid h-12 w-12 place-items-center rounded-xl border text-2xl leading-none transition"
                                    :class="rating >= {{ $i }} ? 'border-amber/30 bg-amber-soft text-amber' : 'border-line text-line hover:border-amber/30 hover:text-amber/50'"
                                >★</button>
                            @endfor
                            <span class="ml-1 hidden text-xs font-semibold text-muted sm:block" x-text="rating >= 5 ? 'Очень полезно' : (rating === 4 ? 'Полезно' : (rating === 3 ? 'Нормально' : (rating === 2 ? 'Слабо' : 'Совсем не полезно')))"></span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="label">Что оказалось самым полезным?</label>
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                            @foreach(['trainers' => 'Тренажёры', 'theory' => 'Теория', 'shorts' => 'Шортсы', 'diagnostics' => 'Диагностика'] as $value => $label)
                                <label class="cursor-pointer">
                                    <input type="radio" name="useful" value="{{ $value }}" class="peer sr-only" @checked(old('useful') === $value)>
                                    <span class="flex h-11 items-center justify-center rounded-xl border border-line bg-paper/40 px-2 text-center text-[11px] font-bold text-ink-soft transition peer-checked:border-ink peer-checked:bg-ink peer-checked:text-paper">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="label" for="liked">Что понравилось или помогло?</label>
                        <textarea id="liked" name="liked" rows="3" class="textarea" placeholder="Например: упражнение на паузу перед реакцией" required>{{ old('liked') }}</textarea>
                    </div>

                    <div class="mt-4">
                        <label class="label" for="improve">Что стоит улучшить?</label>
                        <textarea id="improve" name="improve" rows="3" class="textarea" placeholder="Необязательно">{{ old('improve') }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary mt-6 w-full py-3.5">
                        Отправить и получить сертификат
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                    <p class="mt-3 text-center text-[10px] leading-relaxed text-muted">Сертификат — педагогический документ о прохождении тренажёра, а не психологическая диагностика.</p>
                </form>
            </div>
        </section>
    @endif
@endsection
