@php
    $calendarOffset = $calendarMonth->dayOfWeek;
    $calendarDays = range(1, $calendarMonth->daysInMonth);
@endphp
<section class="rounded-3xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
    <div class="mb-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[.16em] text-slate-400">Kalender</p>
            <h2 class="mt-1 font-display text-lg font-bold text-slate-900">{{ $filters['view'] === 'week' ? $weekStart->translatedFormat('d M') . ' – ' . $weekStart->copy()->endOfWeek(Carbon\Carbon::SATURDAY)->translatedFormat('d M Y') : $calendarMonth->translatedFormat('F Y') }}</h2>
        </div>
        <div class="flex rounded-xl bg-slate-50 p-1">
            @foreach (['month' => 'Bulan', 'week' => 'Minggu'] as $view => $label)
                <a href="{{ route('schedules.index', ['date' => $selectedDate->toDateString(), 'view' => $view, 'type' => $filters['type'], 'sort' => $filters['sort'], 'direction' => $filters['direction']]) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold transition {{ $filters['view'] === $view ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-400 hover:text-slate-700' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    @if ($filters['view'] === 'week')
        <div class="grid grid-cols-7 gap-1 text-center">
            @foreach ($days as $date)
                @php
                    $key = $date->toDateString();
                    $types = $calendarMarkers->get($key, collect());
                @endphp
                <a href="{{ route('schedules.index', ['date' => $key, 'view' => 'week', 'type' => $filters['type'], 'sort' => $filters['sort'], 'direction' => $filters['direction']]) }}" class="group relative flex flex-col items-center gap-2 rounded-2xl px-1 py-3 transition {{ $date->isSameDay($selectedDate) ? 'bg-slate-900 text-white shadow-md shadow-slate-300' : 'text-slate-500 hover:bg-violet-50 hover:text-violet-700' }}">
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
            @for ($blank = 0; $blank < $calendarOffset; $blank++)
                <span class="h-10"></span>
            @endfor
            @foreach ($calendarDays as $day)
                @php
                    $date = $calendarMonth->copy()->day($day);
                    $key = $date->toDateString();
                    $types = $calendarMarkers->get($key, collect());
                @endphp
                <a href="{{ route('schedules.index', ['date' => $key, 'view' => 'month', 'type' => $filters['type'], 'sort' => $filters['sort'], 'direction' => $filters['direction']]) }}" class="group relative mx-auto grid size-9 place-items-center rounded-full text-sm transition {{ $date->isSameDay($selectedDate) ? 'bg-slate-900 font-bold text-white shadow-md shadow-slate-300' : 'font-medium text-slate-600 hover:bg-violet-50 hover:text-violet-700' }}">
                    {{ $day }}
                    @if ($types->isNotEmpty())
                        <span class="absolute -bottom-0.5 flex gap-0.5">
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
