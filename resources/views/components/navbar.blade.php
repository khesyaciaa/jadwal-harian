@php
    $previousDate = $filters['view'] === 'month' ? $selectedDate->copy()->subMonthNoOverflow() : $selectedDate->copy()->subWeek();
    $nextDate = $filters['view'] === 'month' ? $selectedDate->copy()->addMonthNoOverflow() : $selectedDate->copy()->addWeek();
    $navigationQuery = ['type' => $filters['type'], 'sort' => $filters['sort'], 'direction' => $filters['direction'], 'view' => $filters['view']];
@endphp
<header class="mb-7 flex flex-wrap items-center justify-between gap-4 sm:mb-8">
    <a data-calendar-navigation href="{{ route('schedules.index') }}" class="flex items-center gap-3" aria-label="Daylight — beranda">
        <span class="grid size-11 place-items-center rounded-2xl bg-violet-600 text-white shadow-lg shadow-violet-200/70">
            <svg viewBox="0 0 24 24" class="size-6" fill="none" aria-hidden="true"><path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42m0-12.72-1.42 1.42m-9.88 9.88-1.42 1.42" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/></svg>
        </span>
        <span>
            <span class="block font-display text-xl font-extrabold tracking-tight text-slate-900">daylight<span class="text-violet-600">.</span></span>
            <span class="hidden text-xs font-medium text-slate-400 sm:block">Make room for what matters</span>
        </span>
    </a>

    <div class="flex items-center gap-2 sm:gap-3">
        <a href="{{ route('notes.index') }}" class="inline-flex h-11 items-center gap-2 rounded-2xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-violet-200 hover:text-violet-700 sm:text-sm" aria-label="Buka halaman catatan">
            <svg viewBox="0 0 20 20" class="size-5" fill="none" aria-hidden="true"><path d="M6 3.5h8l2.5 2.5v10H5.5v-11A1.5 1.5 0 0 1 7 3.5ZM13.5 4v3h3M8 10h6m-6 3h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Catatan</span>
        </a>
        <div class="hidden items-center gap-1 rounded-2xl border border-slate-200/80 bg-white p-1 shadow-sm sm:flex">
            <a data-calendar-navigation href="{{ route('schedules.index', array_merge($navigationQuery, ['date' => $previousDate->toDateString()])) }}" class="grid size-9 place-items-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-slate-900" aria-label="Periode sebelumnya">
                <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="m12.5 4.5-5 5.5 5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <span class="min-w-32 px-1 text-center text-sm font-semibold text-slate-700">{{ $filters['view'] === 'month' ? $selectedDate->translatedFormat('F Y') : $selectedDate->translatedFormat('d M Y') }}</span>
            <a data-calendar-navigation href="{{ route('schedules.index', array_merge($navigationQuery, ['date' => $nextDate->toDateString()])) }}" class="grid size-9 place-items-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-slate-900" aria-label="Periode berikutnya">
                <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="m7.5 4.5 5 5.5-5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
        <button type="button" @click="$dispatch('open-schedule', { date: '{{ $selectedDate->toDateString() }}' })" class="hidden items-center gap-2 rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-300/50 transition hover:bg-violet-700 sm:flex">
            <span class="text-lg leading-none">+</span> Jadwal baru
        </button>
        <button type="button" @click="$dispatch('open-schedule', { date: '{{ $selectedDate->toDateString() }}' })" class="grid size-11 place-items-center rounded-2xl bg-violet-600 text-2xl font-light text-white shadow-lg shadow-violet-200/80 transition hover:bg-violet-700 sm:hidden" aria-label="Tambah jadwal">+</button>
    </div>

    <div class="w-full border-t border-slate-200/80 pt-5 sm:flex sm:items-end sm:justify-between">
        <div>
            <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-violet-600">{{ $selectedDate->isToday() ? 'Hari ini' : 'Agenda terpilih' }}</p>
            <h1 class="font-display text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ $selectedDate->translatedFormat('l, d F Y') }}</h1>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-2 sm:mt-0">
            <form data-calendar-navigation method="GET" action="{{ route('schedules.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="date" value="{{ $selectedDate->toDateString() }}">
                <input type="hidden" name="view" value="{{ $filters['view'] }}">
                <input type="hidden" name="direction" value="{{ $filters['direction'] }}">
                <label for="type-filter" class="sr-only">Filter tipe jadwal</label>
                <select id="type-filter" name="type" onchange="this.form.requestSubmit()" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-600 shadow-sm outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                    <option value="">Semua tipe</option>
                    <option value="todo" @selected($filters['type'] === 'todo')>To Do</option>
                    <option value="event" @selected($filters['type'] === 'event')>Event</option>
                    <option value="reminder" @selected($filters['type'] === 'reminder')>Reminder</option>
                </select>
                <label for="sort-filter" class="sr-only">Urutkan jadwal</label>
                <select id="sort-filter" name="sort" onchange="this.form.requestSubmit()" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-600 shadow-sm outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100">
                    <option value="start_time" @selected($filters['sort'] === 'start_time')>Urut jam</option>
                    <option value="status" @selected($filters['sort'] === 'status')>Urut status</option>
                </select>
            </form>
            <form data-calendar-navigation method="GET" action="{{ route('schedules.index') }}">
                <input type="hidden" name="date" value="{{ $selectedDate->toDateString() }}">
                <input type="hidden" name="view" value="{{ $filters['view'] }}">
                <input type="hidden" name="type" value="{{ $filters['type'] }}">
                <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                <input type="hidden" name="direction" value="{{ $filters['direction'] === 'asc' ? 'desc' : 'asc' }}">
                <button class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-50" title="Balik urutan" aria-label="Balik urutan">{{ $filters['direction'] === 'asc' ? '↑' : '↓' }}</button>
            </form>
        </div>
    </div>
</header>
