@extends('layouts.guest')

@section('title', 'Вход')
@section('robots', 'noindex,follow')
@section('width', 'max-w-4xl')

@section('content')
    <div class="overflow-hidden rounded-[1.75rem] border border-line bg-surface">
        <div class="grid lg:grid-cols-[1.02fr_0.98fr]">
            <div class="relative hidden min-h-[540px] overflow-hidden bg-[#08090b] lg:block">
                <div class="pointer-events-none absolute inset-0 opacity-[0.16] [background-image:linear-gradient(to_right,rgba(255,255,255,0.16)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.16)_1px,transparent_1px)] [background-size:72px_72px]"></div>
                <div class="pointer-events-none absolute -right-24 top-20 h-72 w-72 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-28 -left-20 h-80 w-80 rounded-full border border-white/10"></div>
                <div class="relative flex h-full flex-col justify-between p-8 text-white">
                    <div class="flex items-center gap-2 font-mono text-[9px] uppercase tracking-[0.18em] text-white/65">
                        <span class="h-1.5 w-1.5 rounded-full bg-mint"></span>
                        Вектор / пространство
                    </div>

                    <div>
                        <p class="font-serif-display text-4xl italic leading-[1.05] text-white">Эмоции —<br>это информация.</p>
                        <p class="mt-4 max-w-xs text-sm leading-relaxed text-white/65">Учимся её замечать, проверять и выбирать действие — без ярлыков и «держать лицо».</p>
                    </div>

                    <div class="flex items-center gap-3 font-mono text-[9px] uppercase tracking-[0.14em] text-white/60">
                        <span>Яндекс ID · без пароля</span>
                        <span class="h-px flex-1 bg-white/15"></span>
                        <span>01 / 02</span>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <p class="font-mono text-[9px] uppercase tracking-[0.18em] text-muted">Вектор / вход</p>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">Вход в «Вектор»</h1>
                <p class="mt-2 text-sm leading-relaxed text-muted">Один вход — через Яндекс ID. Пароль не нужен.</p>

                <div class="mt-6 space-y-4">
                    <a href="{{ route('auth.yandex') }}"
                       class="group flex w-full items-center justify-between gap-3 rounded-xl border border-line bg-paper/40 px-4 py-3.5 text-sm font-bold text-ink transition hover:border-ink/25 hover:bg-paper">
                        <span class="flex items-center gap-3">
                            <span class="grid h-7 w-7 place-items-center rounded-lg bg-[#FC3F1D] text-[15px] font-extrabold text-white">Я</span>
                            Войти с Яндексом
                        </span>
                        <x-icon name="arrow-right" class="h-4 w-4 text-muted transition group-hover:translate-x-0.5 group-hover:text-ink" />
                    </a>

                    <div class="flex items-start gap-2.5 rounded-xl bg-paper px-4 py-3 text-xs leading-relaxed text-muted">
                        <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                        <p>Мы получаем только имя, email и аватар. Данные используются для обучения и статистики — без передачи третьим лицам.</p>
                    </div>

                    <div class="text-xs leading-relaxed text-muted">
                        <p>Продолжая, вы соглашаетесь с <a href="{{ route('privacy') }}" class="font-bold underline decoration-line underline-offset-4">обработкой персональных данных</a>.</p>
                        <p class="mt-1">Это педагогический инструмент, а не психологическая диагностика.</p>
                    </div>

                    @if(app()->isLocal() && config('app.dev_login'))
                        <div class="border-t border-dashed border-line pt-4 text-center">
                            <a href="{{ route('dev.login') }}" class="text-xs font-bold text-muted underline decoration-line underline-offset-4 hover:text-ink">
                                Локальный вход для разработки
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
