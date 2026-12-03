@extends('layouts.app')

@section('title', 'Секретная коллекция')

@section('content')
    @php $percent = (int) round($found / max(1, count($eggs)) * 100); @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="section-eyebrow">Только для группы 1ВР-2-26</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-[-0.035em] sm:text-4xl">Секретная коллекция</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-muted">
                Десять диаграмм, спрятанных в «Векторе». Пять звёзд ждут на страницах сайта, ещё пять открываются по мере прохождения курса.
            </p>
        </div>
        <div class="text-left sm:text-right">
            <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-muted">Найдено</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight">{{ $found }}<span class="text-muted">/{{ count($eggs) }}</span></p>
        </div>
    </div>

    <div class="mt-6 h-1.5 overflow-hidden rounded-full bg-paper-deep">
        <div class="h-full rounded-full bg-amber transition-all" style="width: {{ $percent }}%;"></div>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach($eggs as $egg)
            <article class="group relative overflow-hidden rounded-[1.35rem] border {{ $egg['found'] ? 'border-line bg-surface' : 'border-dashed border-line bg-paper-deep/30' }}">
                <div class="relative aspect-[16/10] overflow-hidden">
                    @if($egg['found'])
                        <img src="{{ asset($egg['image']) }}" alt="{{ $egg['title'] }}" class="h-full w-full object-cover object-top transition duration-700 group-hover:scale-[1.03]" loading="lazy">
                        <span class="absolute left-3 top-3 rounded-full bg-inverse/85 px-2.5 py-1 font-mono text-[9px] uppercase tracking-[0.14em] text-white backdrop-blur">
                            №{{ str_pad((string) $egg['number'], 2, '0', STR_PAD_LEFT) }} · {{ $egg['kind'] === 'hidden' ? 'найдена' : 'за курс' }}
                        </span>
                    @else
                        <div class="grid h-full place-items-center bg-[radial-gradient(circle_at_center,rgba(168,115,31,0.12),transparent_65%)]">
                            <div class="text-center">
                                <span class="mx-auto grid h-14 w-14 place-items-center rounded-full border border-amber/25 text-2xl text-amber/60">★</span>
                                <p class="mt-3 font-mono text-[9px] uppercase tracking-[0.18em] text-muted">Закрыто</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="p-5">
                    @if($egg['found'])
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-extrabold leading-tight">{{ $egg['title'] }}</h2>
                                <p class="mt-0.5 text-[11px] font-semibold text-muted">{{ $egg['subtitle'] }}</p>
                            </div>
                            @if($egg['found_at'])
                                <span class="shrink-0 font-mono text-[9px] uppercase tracking-[0.12em] text-muted">{{ $egg['found_at'] }}</span>
                            @endif
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-ink-soft">{{ $egg['description'] }}</p>
                        <a href="{{ route('easter-eggs.download', $egg['number']) }}" class="btn-secondary mt-4 w-full py-2.5 text-xs" download>
                            Скачать PNG
                        </a>
                    @else
                        <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-amber-ink">Пасхалка {{ str_pad((string) $egg['number'], 2, '0', STR_PAD_LEFT) }}</p>
                        <h2 class="mt-2 text-lg font-extrabold leading-tight text-ink-soft">Ещё не найдена</h2>
                        <p class="mt-2 text-xs leading-relaxed text-muted">{{ $egg['clue'] }}</p>
                        <div class="mt-4 h-9 rounded-full border border-dashed border-line bg-surface/40"></div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-8 flex flex-col gap-3 rounded-[1.35rem] border border-line bg-surface p-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-extrabold">Как найти скрытые звёзды</p>
            <p class="mt-1 text-xs leading-relaxed text-muted">Смотрите на маленькие звёзды в конце секций. Они почти незаметны — пока не наведёте курсор или не коснётесь их.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-secondary shrink-0 px-4 py-2.5 text-xs">На главную</a>
    </div>
@endsection
