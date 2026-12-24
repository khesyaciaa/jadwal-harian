<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Support\NoteContentSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $notes = Note::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(fn (Builder $query) => $query
                    ->where('title', 'like', $term)
                    ->orWhere('content', 'like', $term));
            })
            ->orderByDesc('is_pinned')
            ->orderByDesc('updated_at')
            ->get();

        return view('notes.index', [
            'pinnedNotes' => $notes->where('is_pinned', true)->values(),
            'notesByMonth' => $notes->where('is_pinned', false)
                ->groupBy(fn (Note $note): string => $note->updated_at->translatedFormat('F Y')),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return $this->editorView(null);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedNote($request);
        $note = Note::create($validated);

        return redirect()->route('notes.edit', $note)->with('status', 'Catatan berhasil disimpan.');
    }

    public function edit(Note $note): View
    {
        return $this->editorView($note);
    }

    public function update(Request $request, Note $note): RedirectResponse
    {
        $note->update($this->validatedNote($request));

        return redirect()->route('notes.edit', $note)->with('status', 'Catatan berhasil disimpan.');
    }

    public function togglePin(Note $note): RedirectResponse
    {
        $note->update(['is_pinned' => ! $note->is_pinned]);

        return redirect()->route('notes.index')->with('status', $note->is_pinned
            ? 'Catatan disematkan.'
            : 'Sematan catatan dilepas.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return redirect()->route('notes.index')->with('status', 'Catatan dihapus.');
    }

    private function editorView(?Note $note): View
    {
        $content = old('content', $note?->content ?? '');

        return view('notes.editor', [
            'note' => $note,
            'editorContent' => NoteContentSanitizer::sanitize((string) $content),
        ]);
    }

    /**
     * @return array{title: string|null, content: string}
     */
    private function validatedNote(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:160'],
            'content' => ['nullable', 'string', 'max:50000'],
        ]);

        $title = trim($validated['title'] ?? '');
        $content = NoteContentSanitizer::sanitize($validated['content'] ?? '');
        if ($title === '' && trim(strip_tags($content)) === '') {
            throw ValidationException::withMessages([
                'content' => 'Tambahkan judul atau isi catatan sebelum menyimpan.',
            ]);
        }

        return [
            'title' => $title !== '' ? $title : null,
            'content' => $content,
        ];
    }
}
