<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_note_can_be_created_edited_and_deleted_with_safe_formatting(): void
    {
        $this->post(route('notes.store'), [
            'title' => 'Project ideas',
            'content' => '<p onclick="bad()">Plan <strong>the launch</strong><script>bad()</script></p>',
        ])->assertRedirect();

        $note = Note::query()->firstOrFail();

        $this->assertSame('<p>Plan <strong>the launch</strong></p>', $note->content);
        $this->get(route('notes.edit', $note))
            ->assertOk()
            ->assertSee('Project ideas')
            ->assertSee('Tebal');

        $this->put(route('notes.update', $note), [
            'title' => 'Updated ideas',
            'content' => '<h2 style="text-align: center; color: red">Next steps</h2>',
        ])->assertRedirect(route('notes.edit', $note));

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Updated ideas',
            'content' => '<h2 style="text-align: center">Next steps</h2>',
        ]);

        $this->delete(route('notes.destroy', $note))
            ->assertRedirect(route('notes.index'));

        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }

    public function test_notes_can_be_searched_and_pinned(): void
    {
        $matchingNote = Note::create([
            'title' => 'Meeting prep',
            'content' => '<p>Bring the blue folder.</p>',
        ]);
        Note::create([
            'title' => 'Weekend list',
            'content' => '<p>Read a book.</p>',
        ]);

        $this->get(route('notes.index', ['q' => 'blue folder']))
            ->assertOk()
            ->assertSee('Meeting prep')
            ->assertDontSee('Weekend list');

        $this->patch(route('notes.pin', $matchingNote))
            ->assertRedirect(route('notes.index'));

        $this->assertDatabaseHas('notes', [
            'id' => $matchingNote->id,
            'is_pinned' => true,
        ]);

        $this->get(route('notes.index'))
            ->assertOk()
            ->assertSee('Disematkan')
            ->assertSee('Meeting prep');
    }

    public function test_empty_notes_are_rejected_after_unsafe_content_is_removed(): void
    {
        $this->from(route('notes.create'))
            ->post(route('notes.store'), [
                'title' => ' ',
                'content' => '<script>not a note</script>',
            ])
            ->assertRedirect(route('notes.create'))
            ->assertSessionHasErrors(['content']);

        $this->assertDatabaseCount('notes', 0);
    }
}
