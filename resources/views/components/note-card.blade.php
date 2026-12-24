<article class="group relative min-w-0 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-md sm:p-5">
    <a href="{{ route('notes.edit', $note) }}" class="block min-w-0 pr-16" aria-label="Buka catatan {{ $note->title ?: 'Tanpa judul' }}">
        <div class="mb-2 flex items-center gap-2">
            @if ($note->is_pinned)
                <span class="inline-flex items-center gap-1 rounded-full bg-violet-50 px-2 py-0.5 text-[10px] font-bold text-violet-700">
                    <span aria-hidden="true">⌖</span> Disematkan
                </span>
            @endif
            <span class="text-[11px] font-medium text-slate-400">{{ $note->updated_at->translatedFormat('d M Y') }}</span>
        </div>
        <h3 class="truncate font-display text-base font-bold text-slate-900 group-hover:text-violet-700">{{ $note->title ?: 'Tanpa judul' }}</h3>
        <p class="note-preview mt-1.5 line-clamp-3 whitespace-pre-line break-words text-sm leading-relaxed text-slate-500">{{ \Illuminate\Support\Str::limit(trim(strip_tags($note->content)), 180) ?: 'Belum ada isi catatan.' }}</p>
    </a>
    <div class="absolute right-3 top-3 flex items-center gap-1">
        <form method="POST" action="{{ route('notes.pin', $note) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="grid size-9 place-items-center rounded-xl text-slate-400 transition hover:bg-violet-50 hover:text-violet-700" aria-label="{{ $note->is_pinned ? 'Lepas sematan' : 'Sematkan catatan' }}" title="{{ $note->is_pinned ? 'Lepas sematan' : 'Sematkan' }}">
                <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="m7 3 6 0 1 4 2 2v1H4V9l2-2 1-4Zm3 7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </form>
        <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Hapus catatan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="grid size-9 place-items-center rounded-xl text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus catatan">
                <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true"><path d="M4.5 6h11m-9.5 0 .6 10h7.8l.6-10M8 6V4h4v2m-3 3v4m2-4v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </form>
    </div>
</article>
