<section class="rounded-3xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6" x-data="{ expanded: true }">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[.16em] text-slate-400">Fokus harian</p>
            <h2 class="mt-1 font-display text-lg font-bold text-slate-900">Today's Task <span class="ml-1 text-sm font-semibold text-slate-400">({{ $agendaSchedules->count() }})</span></h2>
        </div>
        <button type="button" class="grid size-9 place-items-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" @click="expanded = !expanded" :aria-expanded="expanded.toString()" aria-label="Tampilkan atau sembunyikan agenda">
            <svg viewBox="0 0 20 20" class="size-4 transition-transform" :class="expanded ? '' : '-rotate-90'" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </div>

    <div x-show="expanded" x-transition class="mt-4 space-y-2.5">
        @forelse ($agendaSchedules as $schedule)
            @php
                $styles = ['todo' => ['bg-emerald-50 text-emerald-700', 'bg-emerald-400'], 'event' => ['bg-orange-50 text-orange-700', 'bg-orange-400'], 'reminder' => ['bg-sky-50 text-sky-700', 'bg-sky-400']];
                [$badge, $dot] = $styles[$schedule->type];
            @endphp
            <article class="group flex items-start gap-3 rounded-2xl border border-slate-100 p-3 transition hover:border-slate-200 hover:bg-slate-50/70">
                <form method="POST" action="{{ route('schedules.toggle-complete', $schedule) }}" class="pt-0.5">
                    @csrf
                    @method('PATCH')
                    <button class="grid size-5 place-items-center rounded-full border-2 {{ $schedule->is_completed ? 'border-violet-600 bg-violet-600 text-white' : 'border-slate-300 text-transparent hover:border-violet-500' }}" aria-label="{{ $schedule->is_completed ? 'Tandai belum selesai' : 'Tandai selesai' }}">
                        @if ($schedule->is_completed)<span class="text-[10px] font-bold">✓</span>@endif
                    </button>
                </form>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center justify-between gap-1">
                        <h3 class="truncate text-sm font-semibold {{ $schedule->is_completed ? 'text-slate-400 line-through' : 'text-slate-800' }}">{{ $schedule->title }}</h3>
                        <button type="button" class="text-xs font-semibold text-slate-400 opacity-0 transition hover:text-violet-600 group-hover:opacity-100" @click="$dispatch('edit-schedule', {{ Illuminate\Support\Js::from($schedule) }})" aria-label="Edit {{ $schedule->title }}">Edit</button>
                    </div>
                    <div class="mt-1.5 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-bold {{ $badge }}"><span class="size-1 rounded-full {{ $dot }}"></span>{{ ['todo' => 'To Do', 'event' => 'Event', 'reminder' => 'Reminder'][$schedule->type] }}</span>
                        <span class="text-[11px] font-medium text-slate-400">{{ substr($schedule->start_time, 0, 5) }} – {{ substr($schedule->end_time, 0, 5) }}</span>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-200 px-4 py-7 text-center">
                <span class="mx-auto mb-2 grid size-9 place-items-center rounded-xl bg-violet-50 text-lg text-violet-600">✦</span>
                <p class="text-sm font-semibold text-slate-700">Hari ini masih lapang</p>
                <p class="mt-1 text-xs text-slate-400">Tambahkan jadwal agar rencana tetap teratur.</p>
            </div>
        @endforelse
    </div>
</section>
