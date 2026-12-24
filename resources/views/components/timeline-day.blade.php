@php
    $previousDate = $selectedDate->copy()->subDay();
    $nextDate = $selectedDate->copy()->addDay();
    $navigationQuery = [
        'view' => $filters['view'],
        'type' => $filters['type'],
        'sort' => $filters['sort'],
        'direction' => $filters['direction'],
    ];
    $typeColors = ['todo' => 'border-emerald-200 bg-emerald-50 text-emerald-900', 'event' => 'border-orange-200 bg-orange-50 text-orange-950', 'reminder' => 'border-sky-200 bg-sky-50 text-sky-950'];
@endphp
<section id="mobile-day-timeline" class="mb-5 overflow-hidden rounded-3xl border border-slate-200/70 bg-white shadow-sm md:hidden">
    <header class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-4">
        <div class="min-w-0">
            <p class="text-[10px] font-bold uppercase tracking-[.16em] text-violet-600">Agenda harian</p>
            <h2 class="truncate font-display text-base font-bold text-slate-900">{{ $selectedDate->translatedFormat('D, d M Y') }}</h2>
            <p class="mt-0.5 text-[11px] text-slate-400">{{ count($dayItems) }} jadwal</p>
        </div>
        <nav class="flex shrink-0 items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 p-1" aria-label="Pilih hari">
            <a data-calendar-navigation href="{{ route('schedules.index', array_merge($navigationQuery, ['date' => $previousDate->toDateString()])) }}" class="grid size-9 place-items-center rounded-lg text-slate-500 transition hover:bg-white hover:text-violet-700" aria-label="Hari sebelumnya">
                <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="m12.5 4.5-5 5.5 5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a data-calendar-navigation href="{{ route('schedules.index', array_merge($navigationQuery, ['date' => now()->toDateString()])) }}" class="rounded-lg px-2 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-white hover:text-violet-700">Hari ini</a>
            <a data-calendar-navigation href="{{ route('schedules.index', array_merge($navigationQuery, ['date' => $nextDate->toDateString()])) }}" class="grid size-9 place-items-center rounded-lg text-slate-500 transition hover:bg-white hover:text-violet-700" aria-label="Hari berikutnya">
                <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="m7.5 4.5 5 5.5-5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </nav>
    </header>

    <div class="px-3 pb-4 sm:px-4">
        <div class="grid grid-cols-[48px_minmax(0,1fr)]">
            <div>
                @foreach ($hours as $hour)
                    <div class="h-[68px] border-b border-transparent pr-2 text-[10px] font-medium leading-none text-slate-400">{{ str_pad((string) $hour, 2, '0', STR_PAD_LEFT) }}:00</div>
                @endforeach
            </div>
            <div class="relative min-w-0 border-l border-slate-100">
                @foreach ($hours as $hour)
                    <div class="h-[68px] border-b border-slate-100/90"></div>
                @endforeach
                @foreach ($dayItems as $item)
                    @php($schedule = $item['schedule'])
                    <article
                        class="group absolute z-10 flex min-w-0 flex-col overflow-hidden rounded-xl border {{ $item['height'] < 58 ? 'px-1 py-0' : 'p-1.5' }} {{ $typeColors[$schedule->type] }} {{ $schedule->is_completed ? 'opacity-60' : '' }}"
                        style="top: {{ $item['top'] }}px; height: {{ max(18, $item['height']) }}px; left: calc({{ 100 * $item['lane'] / $item['laneCount'] }}% + 4px); width: calc({{ 100 / $item['laneCount'] }}% - 8px);"
                    >
                        <button type="button" class="flex h-full w-full min-w-0 flex-col items-stretch justify-center overflow-hidden text-left" @click="$dispatch('edit-schedule', {{ Illuminate\Support\Js::from($schedule) }})" aria-label="Edit {{ $schedule->title }}">
                            <span class="flex min-w-0 items-center gap-1">
                                @if ($schedule->is_completed)
                                    <span role="img" aria-label="Selesai" class="grid size-4 shrink-0 place-items-center rounded bg-emerald-500 text-[10px] font-bold text-white">✓</span>
                                @endif
                                <span class="min-w-0 flex-1 truncate text-[11px] font-bold {{ $schedule->is_completed ? 'line-through' : '' }}">{{ $schedule->title }}</span>
                                <span class="shrink-0 text-[9px] font-medium opacity-70">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</span>
                            </span>
                            @if ($item['height'] >= 100 && filled($schedule->notes))
                                <span class="mt-1 line-clamp-2 break-words text-[10px] leading-snug opacity-80">{{ $schedule->notes }}</span>
                            @endif
                        </button>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
