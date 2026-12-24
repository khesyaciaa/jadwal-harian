<nav class="fixed inset-x-4 bottom-4 z-30 mx-auto flex max-w-sm items-center justify-around rounded-3xl border border-white/80 bg-white/90 px-4 py-3 shadow-[0_12px_40px_-12px_rgba(15,23,42,.28)] backdrop-blur-xl sm:hidden" aria-label="Navigasi bawah">
    <a data-calendar-navigation href="{{ route('schedules.index', ['date' => $selectedDate->toDateString(), 'view' => 'week']) }}" @click="localStorage.setItem('daylight-mobile-tab', 'timeline')" class="flex flex-col items-center gap-1 text-violet-700">
        <svg viewBox="0 0 24 24" class="size-5" fill="none" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 3.5v3M16.5 3.5v3M4 9.5h16M8 13h2m4 0h2m-8 4h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
        <span class="text-[10px] font-semibold">Jadwal</span>
    </a>
    <button type="button" @click="$dispatch('open-schedule', { date: '{{ $selectedDate->toDateString() }}' })" class="-mt-8 grid size-14 place-items-center rounded-2xl bg-violet-600 text-3xl font-light text-white shadow-lg shadow-violet-300/80 transition hover:bg-violet-700" aria-label="Tambah jadwal">+</button>
    <a data-calendar-navigation href="{{ route('schedules.index', ['date' => now()->toDateString(), 'view' => 'week']) }}" @click="localStorage.setItem('daylight-mobile-tab', 'calendar')" class="flex flex-col items-center gap-1 text-slate-400 hover:text-slate-700">
        <svg viewBox="0 0 24 24" class="size-5" fill="none" aria-hidden="true"><path d="M12 3.5v17m-8.5-8.5h17M5.99 5.99l12.02 12.02m0-12.02L5.99 18.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
        <span class="text-[10px] font-semibold">Hari ini</span>
    </a>
</nav>
