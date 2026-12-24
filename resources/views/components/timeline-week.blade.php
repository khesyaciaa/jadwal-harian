@php
    $typeColors = ['todo' => 'border-emerald-200 bg-emerald-50 text-emerald-900', 'event' => 'border-orange-200 bg-orange-50 text-orange-950', 'reminder' => 'border-sky-200 bg-sky-50 text-sky-950'];
    $typeIcons = ['event' => '◷', 'reminder' => '♧'];
@endphp
@include('components.timeline-day', ['dayItems' => $timelineSchedulesByDay->get($selectedDate->toDateString(), [])])
<section class="hidden overflow-hidden rounded-3xl border border-slate-200/70 bg-white shadow-sm md:block">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-7">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[.16em] text-slate-400">Rencana minggu ini</p>
            <h2 class="mt-1 font-display text-xl font-bold text-slate-900">{{ $weekStart->translatedFormat('d M') }} <span class="font-medium text-slate-300">—</span> {{ $weekStart->copy()->endOfWeek(Carbon\Carbon::SATURDAY)->translatedFormat('d M Y') }}</h2>
        </div>
        <div class="flex items-center gap-3">
            <a data-calendar-navigation href="{{ route('schedules.index', ['date' => $selectedDate->toDateString(), 'view' => 'week', 'type' => $filters['type'], 'sort' => $filters['sort'], 'direction' => $filters['direction']]) }}" class="rounded-xl px-3 py-2 text-xs font-semibold {{ $filters['view'] === 'week' ? 'bg-violet-50 text-violet-700' : 'text-slate-400 hover:text-slate-700' }}">Minggu</a>
            <a data-calendar-navigation href="{{ route('schedules.index', ['date' => $selectedDate->toDateString(), 'view' => 'month', 'type' => $filters['type'], 'sort' => $filters['sort'], 'direction' => $filters['direction']]) }}" class="rounded-xl px-3 py-2 text-xs font-semibold {{ $filters['view'] === 'month' ? 'bg-violet-50 text-violet-700' : 'text-slate-400 hover:text-slate-700' }}">Bulan</a>
            <button type="button" @click="$dispatch('open-schedule', { date: '{{ $selectedDate->toDateString() }}' })" class="hidden rounded-xl bg-slate-900 px-3.5 py-2.5 text-xs font-semibold text-white transition hover:bg-violet-700 sm:inline-flex">+ Tambah</button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <div class="min-w-[760px]">
            <div class="grid grid-cols-[52px_repeat(7,minmax(0,1fr))] border-b border-slate-100 bg-white px-3 py-3 sm:px-5">
                <span></span>
                @foreach ($days as $day)
                    <a data-calendar-navigation href="{{ route('schedules.index', ['date' => $day->toDateString(), 'view' => $filters['view'], 'type' => $filters['type'], 'sort' => $filters['sort'], 'direction' => $filters['direction']]) }}" class="mx-auto flex min-w-14 flex-col items-center gap-1 rounded-2xl px-2 py-1.5 transition {{ $day->isSameDay($selectedDate) ? 'bg-slate-900 text-white shadow-md shadow-slate-300' : 'text-slate-400 hover:bg-slate-50' }}">
                        <span class="text-[10px] font-bold uppercase tracking-wide">{{ $day->translatedFormat('D') }}</span>
                        <span class="text-sm font-bold {{ $day->isSameDay($selectedDate) ? 'text-white' : 'text-slate-800' }}">{{ $day->format('d') }}</span>
                    </a>
                @endforeach
            </div>
            <div class="px-3 pb-4 sm:px-5">
                <div class="grid grid-cols-[52px_repeat(7,minmax(0,1fr))]">
                    <div>
                        @foreach ($hours as $hour)
                            <div class="h-[68px] border-b border-transparent pr-2 text-[10px] font-medium leading-none text-slate-400">{{ $hour % 12 ?: 12 }} {{ $hour >= 12 ? 'PM' : 'AM' }}</div>
                        @endforeach
                    </div>
                    @foreach ($days as $day)
                        <div class="relative border-l border-slate-100">
                            @foreach ($hours as $hour)
                                <div class="h-[68px] border-b border-slate-100/90"></div>
                            @endforeach
                            @foreach ($timelineSchedulesByDay->get($day->toDateString(), []) as $item)
                                @php($schedule = $item['schedule'])
                                <article
                                    class="group absolute z-10 flex flex-col overflow-hidden rounded-xl border {{ $item['height'] < 58 ? 'px-1 py-0' : 'p-1.5' }} {{ $typeColors[$schedule->type] }} {{ $schedule->is_completed ? 'opacity-60' : '' }}"
                                    style="top: {{ $item['top'] }}px; height: {{ max(18, $item['height']) }}px; left: calc({{ 100 * $item['lane'] / $item['laneCount'] }}% + 4px); width: calc({{ 100 / $item['laneCount'] }}% - 8px);"
                                >
                                    @if ($item['height'] >= 58)
                                        <div class="flex items-center justify-between gap-1">
                                            <div class="flex items-center gap-1">
                                                @if ($schedule->is_completed)
                                                    <span role="img" aria-label="Selesai" class="grid size-5 shrink-0 place-items-center rounded-md bg-emerald-500 text-[11px] font-bold text-white">✓</span>
                                                @endif
                                                @if (isset($typeIcons[$schedule->type]))
                                                    <span class="grid size-5 shrink-0 place-items-center rounded-md bg-white/80 text-[11px] font-bold">{{ $typeIcons[$schedule->type] }}</span>
                                                @endif
                                            </div>
                                            <button type="button" class="text-[10px] font-bold opacity-0 transition group-hover:opacity-100" @click="$dispatch('edit-schedule', {{ Illuminate\Support\Js::from($schedule) }})" aria-label="Edit {{ $schedule->title }}">···</button>
                                        </div>
                                        <div class="flex min-h-0 flex-1 flex-col justify-center">
                                            <h3 class="mt-1 break-words text-[10px] font-bold leading-tight sm:text-[11px] {{ $schedule->is_completed ? 'line-through' : '' }}">{{ $schedule->title }}</h3>
                                            <p class="mt-1 text-[9px] font-medium opacity-70">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</p>
                                            @if ($item['height'] >= 100 && filled($schedule->notes))
                                                <p class="mt-1.5 line-clamp-3 whitespace-pre-line break-words rounded-lg bg-white/70 px-1.5 py-1 text-[9px] leading-snug opacity-80">{{ $schedule->notes }}</p>
                                            @endif
                                            @if ($item['height'] >= 100 && count($schedule->participants ?? []))
                                                <div class="mt-1.5 flex -space-x-1.5">
                                                    @foreach (array_slice($schedule->participants, 0, 2) as $participant)
                                                        <span title="{{ $participant }}" class="grid size-5 place-items-center rounded-full border border-white bg-white text-[8px] font-bold uppercase text-slate-600">{{ mb_substr($participant, 0, 1) }}</span>
                                                    @endforeach
                                                    @if (count($schedule->participants) > 2)
                                                        <span class="grid size-5 place-items-center rounded-full border border-white bg-slate-200 text-[8px] font-bold text-slate-600">+{{ count($schedule->participants) - 2 }}</span>
                                                    @endif
                                            </div>
                                            @endif
                                        </div>
                                    @else
                                        <button type="button" class="flex h-full w-full min-w-0 flex-col items-start justify-center overflow-hidden text-left leading-none" title="{{ $schedule->title }} · {{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}" @click="$dispatch('edit-schedule', {{ Illuminate\Support\Js::from($schedule) }})">
                                            <span class="flex w-full min-w-0 items-center gap-1 text-[8px] font-bold leading-none">
                                                @if ($schedule->is_completed)
                                                    <span role="img" aria-label="Selesai" class="shrink-0 rounded-full bg-emerald-500 px-0.5 py-px text-white">✓</span>
                                                @endif
                                                <span class="min-w-0 flex-1 truncate {{ $schedule->is_completed ? 'line-through' : '' }}">{{ $schedule->title }}</span>
                                            </span>
                                            <span class="text-[7px] font-medium leading-none opacity-70">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</span>
                                        </button>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-slate-100 px-5 py-4 sm:px-7">
        @foreach (['todo' => ['To Do', 'bg-emerald-400'], 'event' => ['Event', 'bg-orange-400'], 'reminder' => ['Reminder', 'bg-sky-400']] as $type => [$label, $dot])
            <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-500"><span class="size-2 rounded-full {{ $dot }}"></span>{{ $label }}</span>
        @endforeach
        <span class="ml-auto text-[11px] text-slate-400">{{ $weekSchedules->count() }} jadwal</span>
    </div>
</section>
