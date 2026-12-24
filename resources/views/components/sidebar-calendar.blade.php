@php
    $calendarNavigation = ['view' => $filters['view'], 'type' => $filters['type'], 'sort' => $filters['sort'], 'direction' => $filters['direction']];
    $previousMonth = $selectedDate->copy()->subMonthNoOverflow();
    $nextMonth = $selectedDate->copy()->addMonthNoOverflow();
    $previousYear = $selectedDate->copy()->subYearNoOverflow();
    $nextYear = $selectedDate->copy()->addYearNoOverflow();
@endphp
<section class="rounded-3xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
    <div class="mb-5">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-[.16em] text-slate-400">Kalender</p>
            <div class="flex rounded-xl bg-slate-50 p-1">
                @foreach (['month' => 'Bulan', 'week' => 'Minggu'] as $view => $label)
                    <a data-calendar-navigation href="{{ route('schedules.index', array_merge($calendarNavigation, ['date' => $selectedDate->toDateString(), 'view' => $view])) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold transition {{ $filters['view'] === $view ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-400 hover:text-slate-700' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
        <div class="mt-2 flex items-center justify-between gap-2">
            <h2 class="font-display text-lg font-bold text-slate-900">{{ $filters['view'] === 'week' ? $weekStart->translatedFormat('d M') . ' – ' . $weekStart->copy()->endOfWeek(Carbon\Carbon::SATURDAY)->translatedFormat('d M Y') : $calendarMonth->translatedFormat('F Y') }}</h2>
            <div class="flex shrink-0 items-center gap-0.5">
                <a data-calendar-navigation href="{{ route('schedules.index', array_merge($calendarNavigation, ['date' => $previousYear->toDateString()])) }}" class="grid size-7 place-items-center rounded-lg text-slate-500 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Tahun sebelumnya" title="Tahun sebelumnya">«</a>
                <a data-calendar-navigation href="{{ route('schedules.index', array_merge($calendarNavigation, ['date' => $previousMonth->toDateString()])) }}" class="grid size-7 place-items-center rounded-lg text-slate-500 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Bulan sebelumnya" title="Bulan sebelumnya">‹</a>
                <a data-calendar-navigation href="{{ route('schedules.index', array_merge($calendarNavigation, ['date' => $nextMonth->toDateString()])) }}" class="grid size-7 place-items-center rounded-lg text-slate-500 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Bulan berikutnya" title="Bulan berikutnya">›</a>
                <a data-calendar-navigation href="{{ route('schedules.index', array_merge($calendarNavigation, ['date' => $nextYear->toDateString()])) }}" class="grid size-7 place-items-center rounded-lg text-slate-500 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Tahun berikutnya" title="Tahun berikutnya">»</a>
            </div>
        </div>
    </div>

    @if ($filters['view'] === 'week')
        <div class="grid grid-cols-7 gap-1 text-center">
            @foreach ($days as $date)
                @php
                    $key = $date->toDateString();
                    $types = $calendarMarkers->get($key, collect());
                @endphp
                <a data-calendar-navigation href="{{ route('schedules.index', ['date' => $key, 'view' => 'week', 'type' => $filters['type'], 'sort' => $filters['sort'], 'direction' => $filters['direction']]) }}" class="group relative flex flex-col items-center gap-2 rounded-2xl px-1 py-3 transition {{ $date->isSameDay($selectedDate) ? 'bg-slate-900 text-white shadow-md shadow-slate-300' : 'text-slate-500 hover:bg-violet-50 hover:text-violet-700' }}">
                    <span class="text-[9px] font-bold uppercase tracking-wide">{{ $date->translatedFormat('D') }}</span>
                    <span class="text-sm font-bold {{ $date->isSameDay($selectedDate) ? 'text-white' : 'text-slate-800' }}">{{ $date->format('d') }}</span>
                    <span class="flex h-1 gap-0.5">
                        @foreach ($types->take(3) as $type)
                            <span class="size-1 rounded-full {{ ['todo' => 'bg-emerald-400', 'event' => 'bg-orange-400', 'reminder' => 'bg-sky-400'][$type] }}"></span>
                        @endforeach
                    </span>
                </a>
            @endforeach
        </div>
    @else
        <div class="grid grid-cols-7 gap-y-1 text-center">
            @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $weekday)
                <span class="pb-2 text-[10px] font-bold uppercase tracking-wide text-slate-400">{{ $weekday }}</span>
            @endforeach
            @foreach ($calendarDays as $date)
                @php
                    $key = $date->toDateString();
                    $types = $calendarMarkers->get($key, collect());
                    $isSelected = $date->isSameDay($selectedDate);
                    $isCurrentMonth = $date->month === $calendarMonth->month;
                @endphp
                <a data-calendar-navigation data-calendar-date="{{ $key }}" data-calendar-outside-month="{{ $isCurrentMonth ? 'false' : 'true' }}" href="{{ route('schedules.index', ['date' => $key, 'view' => 'month', 'type' => $filters['type'], 'sort' => $filters['sort'], 'direction' => $filters['direction']]) }}" aria-label="{{ $date->translatedFormat('l, d F Y') }}" class="group relative mx-auto grid size-9 place-items-center rounded-full text-sm transition {{ $isSelected ? 'bg-slate-900 font-bold text-white shadow-md shadow-slate-300' : ($isCurrentMonth ? 'font-medium text-slate-600 hover:bg-violet-50 hover:text-violet-700' : 'font-medium text-slate-300 hover:bg-violet-50 hover:text-violet-500') }}">
                    {{ $date->day }}
                    @if ($types->isNotEmpty())
                        <span class="absolute -bottom-0.5 flex gap-0.5 {{ $isCurrentMonth ? '' : 'opacity-50' }}">
                            @foreach ($types->take(3) as $type)
                                <span class="size-1 rounded-full {{ ['todo' => 'bg-emerald-400', 'event' => 'bg-orange-400', 'reminder' => 'bg-sky-400'][$type] }}"></span>
                            @endforeach
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    @endif

    <div class="mt-5 flex flex-wrap gap-x-4 gap-y-2 border-t border-slate-100 pt-4">
        @foreach (['todo' => ['To Do', 'bg-emerald-400'], 'event' => ['Event', 'bg-orange-400'], 'reminder' => ['Reminder', 'bg-sky-400']] as [$label, $dot])
            <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-500"><span class="size-1.5 rounded-full {{ $dot }}"></span>{{ $label }}</span>
        @endforeach
    </div>
</section>
