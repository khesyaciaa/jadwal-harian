@extends('layouts.app')

@section('content')
<main class="mx-auto min-h-screen max-w-6xl px-4 pb-28 pt-5 sm:px-6 lg:px-10 lg:py-8">
    <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('schedules.index') }}" class="flex items-center gap-3" aria-label="Daylight — beranda">
            <span class="grid size-11 place-items-center rounded-2xl bg-violet-600 text-white shadow-lg shadow-violet-200/70">
                <svg viewBox="0 0 24 24" class="size-6" fill="none" aria-hidden="true"><path d="M7 3.75h7l5 5v11.5H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M14 4v5h5M9 13h6m-6 3.5h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            </span>
            <span>
                <span class="block font-display text-xl font-extrabold tracking-tight text-slate-900">daylight<span class="text-violet-600">.</span></span>
                <span class="hidden text-xs font-medium text-slate-400 sm:block">Catatan yang tersimpan rapi</span>
            </span>
        </a>
        <div class="flex items-center gap-2">
            <nav class="inline-flex items-center gap-1 rounded-2xl border border-slate-200/80 bg-white p-1 shadow-sm" aria-label="Navigasi utama">
                <a href="{{ route('schedules.index') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-slate-800">Jadwal</a>
                <a href="{{ route('notes.index') }}" aria-current="page" class="rounded-xl bg-violet-50 px-3 py-2 text-sm font-semibold text-violet-700">Catatan</a>
            </nav>
            <a href="{{ route('notes.create') }}" class="inline-flex h-11 items-center gap-2 rounded-2xl bg-violet-600 px-3.5 text-sm font-bold text-white shadow-md shadow-violet-200/70 transition hover:bg-violet-700 sm:px-4">
                <span class="grid size-5 place-items-center rounded-lg bg-white/15 text-base leading-none">+</span><span>Catatan baru</span>
            </a>
        </div>
    </header>

    @if (session('status'))
        <div class="mb-5 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">{{ session('status') }}</div>
    @endif

    <section class="mb-7 flex flex-wrap items-end justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-violet-600">Ruang ide</p>
            <h1 class="font-display text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Catatan</h1>
            <p class="mt-2 text-sm text-slate-500">Simpan ide, ringkasan, dan hal pentingmu di satu tempat.</p>
        </div>
        <form method="GET" action="{{ route('notes.index') }}" class="flex w-full max-w-sm items-center gap-2">
            <label for="notes-search" class="sr-only">Cari catatan</label>
            <div class="flex min-w-0 flex-1 items-center gap-2 rounded-2xl border border-slate-200 bg-white px-3.5 py-2.5 shadow-sm focus-within:border-violet-300 focus-within:ring-2 focus-within:ring-violet-100">
                <svg viewBox="0 0 20 20" class="size-4 shrink-0 text-slate-400" fill="none" aria-hidden="true"><circle cx="8.75" cy="8.75" r="5.75" stroke="currentColor" stroke-width="1.6"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                <input id="notes-search" type="search" name="q" value="{{ $search }}" placeholder="Cari catatan..." class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:ring-0">
            </div>
            <button class="rounded-2xl bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-slate-50">Cari</button>
        </form>
    </section>

    @if ($pinnedNotes->isNotEmpty())
        <section class="mb-9" aria-labelledby="pinned-heading">
            <div class="mb-3 flex items-center gap-2">
                <svg viewBox="0 0 20 20" class="size-4 text-violet-600" fill="none" aria-hidden="true"><path d="m7 3 6 0 1 4 2 2v1H4V9l2-2 1-4Zm3 7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <h2 id="pinned-heading" class="font-display text-lg font-bold text-slate-800">Disematkan</h2>
                <span class="text-xs font-semibold text-slate-400">{{ $pinnedNotes->count() }}</span>
            </div>
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                @foreach ($pinnedNotes as $note)
                    @include('components.note-card', ['note' => $note])
                @endforeach
            </div>
        </section>
    @endif

    @forelse ($notesByMonth as $month => $notes)
        <section class="mb-8" aria-labelledby="month-{{ $loop->index }}">
            <h2 id="month-{{ $loop->index }}" class="mb-3 font-display text-lg font-bold text-slate-800">{{ $month }}</h2>
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                @foreach ($notes as $note)
                    @include('components.note-card', ['note' => $note])
                @endforeach
            </div>
        </section>
    @empty
        @if ($pinnedNotes->isEmpty())
            <section class="rounded-3xl border border-dashed border-slate-300 bg-white/70 px-6 py-16 text-center">
                <span class="mx-auto mb-4 grid size-14 place-items-center rounded-2xl bg-violet-50 text-violet-600">
                    <svg viewBox="0 0 24 24" class="size-7" fill="none" aria-hidden="true"><path d="M7 3.75h7l5 5v11.5H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M14 4v5h5M9 13h6m-6 3.5h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                </span>
                <h2 class="font-display text-lg font-bold text-slate-800">{{ $search !== '' ? 'Catatan tidak ditemukan' : 'Belum ada catatan' }}</h2>
                <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">{{ $search !== '' ? 'Coba kata kunci lain.' : 'Mulai tulis ide pertamamu dan catatan itu akan tersimpan di sini.' }}</p>
                @if ($search === '')
                    <a href="{{ route('notes.create') }}" class="mt-5 inline-flex rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-700">Tulis catatan pertama</a>
                @endif
            </section>
        @endif
    @endforelse
</main>
@endsection
