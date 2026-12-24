@extends('layouts.app')

@section('content')
<main class="mx-auto min-h-screen max-w-5xl px-4 pb-12 pt-5 sm:px-6 lg:px-10 lg:py-8" x-data="noteEditor()" x-init="sync()">
    <header class="mb-6 flex items-center justify-between gap-3">
        <a href="{{ route('notes.index') }}" class="inline-flex items-center gap-2 rounded-xl px-2 py-2 text-sm font-semibold text-slate-500 transition hover:bg-white hover:text-slate-800" aria-label="Kembali ke daftar catatan">
            <svg viewBox="0 0 20 20" class="size-5" fill="none" aria-hidden="true"><path d="m12.5 4.5-5.5 5.5 5.5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="hidden sm:inline">Semua catatan</span>
        </a>
        <div class="flex items-center gap-2">
            <nav class="inline-flex items-center gap-1 rounded-2xl border border-slate-200/80 bg-white p-1 shadow-sm" aria-label="Navigasi utama">
                <a href="{{ route('schedules.index') }}" class="rounded-xl px-3 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-slate-800 sm:text-sm">Jadwal</a>
                <a href="{{ route('notes.index') }}" aria-current="page" class="rounded-xl bg-violet-50 px-3 py-2 text-xs font-semibold text-violet-700 sm:text-sm">Catatan</a>
            </nav>
            @if ($note)
                <form method="POST" action="{{ route('notes.pin', $note) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-xs font-semibold text-slate-500 transition hover:border-violet-200 hover:text-violet-700 sm:px-3 sm:text-sm">{{ $note->is_pinned ? 'Lepas pin' : 'Sematkan' }}</button>
                </form>
            @endif
        </div>
    </header>

    @if (session('status'))
        <div class="mb-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ $note ? route('notes.update', $note) : route('notes.store') }}" @submit="sync()">
        @csrf
        @if ($note)
            @method('PUT')
        @endif
        <input x-ref="content" type="hidden" name="content">

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/80 pb-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-violet-600">Editor catatan</p>
                <p class="mt-1 text-xs text-slate-400">{{ $note ? 'Terakhir diubah '.$note->updated_at->translatedFormat('d M Y, H:i') : 'Catatan baru' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-violet-700">
                    <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="M4 3.5h10l2.5 2.5v10.5H3.5v-12A1 1 0 0 1 4.5 3.5ZM6 3.5v5h7v-5M6.5 16v-5h7v5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                    Simpan
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-2xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <label for="note-title" class="sr-only">Judul catatan</label>
            <input id="note-title" type="text" name="title" value="{{ old('title', $note?->title) }}" maxlength="160" placeholder="Judul catatan" class="w-full border-0 bg-transparent px-5 pt-6 font-display text-2xl font-extrabold tracking-tight text-slate-900 outline-none placeholder:text-slate-300 focus:ring-0 sm:px-8 sm:pt-8 sm:text-3xl">

            <div class="sticky top-0 z-10 mt-5 border-y border-slate-100 bg-white/95 px-3 py-2 backdrop-blur sm:px-6">
                <div class="flex items-center gap-1 overflow-x-auto" role="toolbar" aria-label="Pemformatan catatan">
                    <div class="flex shrink-0 items-center gap-1 border-r border-slate-200 pr-2">
                        @foreach (['H1', 'H2', 'H3', 'H4'] as $heading)
                            <button type="button" @mousedown.prevent @click="format('formatBlock', '{{ $heading }}')" class="grid size-9 place-items-center rounded-lg text-xs font-extrabold text-slate-600 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Judul {{ substr($heading, 1) }}">{{ $heading }}</button>
                        @endforeach
                    </div>
                    <div class="flex shrink-0 items-center gap-1 border-r border-slate-200 px-2">
                        <button type="button" @mousedown.prevent @click="format('bold')" class="grid size-9 place-items-center rounded-lg font-extrabold text-slate-700 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Tebal">B</button>
                        <button type="button" @mousedown.prevent @click="format('italic')" class="grid size-9 place-items-center rounded-lg font-serif text-lg italic text-slate-700 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Miring">I</button>
                        <button type="button" @mousedown.prevent @click="format('underline')" class="grid size-9 place-items-center rounded-lg font-semibold text-slate-700 underline transition hover:bg-violet-50 hover:text-violet-700" aria-label="Garis bawah">U</button>
                        <button type="button" @mousedown.prevent @click="format('strikeThrough')" class="grid size-9 place-items-center rounded-lg font-semibold text-slate-700 line-through transition hover:bg-violet-50 hover:text-violet-700" aria-label="Coret">S</button>
                    </div>
                    <div class="flex shrink-0 items-center gap-1 border-r border-slate-200 px-2">
                        <button type="button" @mousedown.prevent @click="format('insertUnorderedList')" class="grid size-9 place-items-center rounded-lg text-slate-600 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Daftar berpoin">
                            <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><circle cx="4" cy="5" r="1" fill="currentColor"/><circle cx="4" cy="10" r="1" fill="currentColor"/><circle cx="4" cy="15" r="1" fill="currentColor"/><path d="M8 5h8M8 10h8M8 15h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </button>
                        <button type="button" @mousedown.prevent @click="format('insertOrderedList')" class="grid size-9 place-items-center rounded-lg text-xs font-bold text-slate-600 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Daftar bernomor">1.</button>
                        <button type="button" @mousedown.prevent @click="format('formatBlock', 'BLOCKQUOTE')" class="grid size-9 place-items-center rounded-lg text-lg font-bold text-slate-600 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Kutipan">“</button>
                    </div>
                    <div class="flex shrink-0 items-center gap-1 pl-2">
                        <button type="button" @mousedown.prevent @click="format('justifyLeft')" class="grid size-9 place-items-center rounded-lg text-slate-600 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Rata kiri">
                            <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="M3 4h14M3 8h9M3 12h14M3 16h9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </button>
                        <button type="button" @mousedown.prevent @click="format('justifyCenter')" class="grid size-9 place-items-center rounded-lg text-slate-600 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Rata tengah">
                            <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="M3 4h14M5.5 8h9M3 12h14M5.5 16h9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </button>
                        <button type="button" @mousedown.prevent @click="format('justifyRight')" class="grid size-9 place-items-center rounded-lg text-slate-600 transition hover:bg-violet-50 hover:text-violet-700" aria-label="Rata kanan">
                            <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="M3 4h14M8 8h9M3 12h14M8 16h9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div
                x-ref="editor"
                contenteditable="true"
                role="textbox"
                aria-label="Isi catatan"
                aria-multiline="true"
                data-placeholder="Catat sesuatu..."
                @input="sync()"
                class="note-editor min-h-[55vh] px-5 py-6 text-base leading-8 text-slate-700 outline-none sm:px-8 sm:py-8"
            >{!! $editorContent !!}</div>
        </section>
    </form>
</main>
@endsection
