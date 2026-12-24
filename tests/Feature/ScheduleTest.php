<?php

namespace Tests\Feature;

use App\Models\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_schedule_index_filters_by_date_and_type(): void
    {
        Schedule::create([
            'title' => 'Design review',
            'type' => 'event',
            'date' => '2026-12-24',
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]);
        Schedule::create([
            'title' => 'Different day task',
            'type' => 'todo',
            'date' => '2026-12-25',
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]);

        $this->get('/?date=2026-12-24&type=event')
            ->assertOk()
            ->assertSee('Design review')
            ->assertDontSee('Different day task');
    }

    public function test_week_timeline_covers_midnight_through_eleven_pm(): void
    {
        $this->get('/?date=2026-12-24')
            ->assertOk()
            ->assertSee('12 AM')
            ->assertSee('1 AM')
            ->assertSee('11 PM');
    }

    public function test_schedule_can_be_created_with_participants(): void
    {
        $this->post('/schedules', [
            'title' => 'Call Bhavin',
            'type' => 'reminder',
            'date' => '2026-12-24',
            'start_time' => '09:00',
            'end_time' => '09:30',
            'participants' => ['Bhavin Patel', 'You'],
        ])->assertRedirect('/?date=2026-12-24');

        $this->assertDatabaseHas('schedules', [
            'title' => 'Call Bhavin',
            'type' => 'reminder',
            'participants' => json_encode(['Bhavin Patel', 'You']),
        ]);
    }

    public function test_schedule_rejects_an_end_time_before_start_time(): void
    {
        $this->from('/?date=2026-12-24')
            ->post('/schedules', [
                'title' => 'Invalid time',
                'type' => 'event',
                'date' => '2026-12-24',
                'start_time' => '11:00',
                'end_time' => '10:59',
            ])
            ->assertRedirect('/?date=2026-12-24')
            ->assertSessionHasErrors(['end_time']);

        $this->assertDatabaseMissing('schedules', ['title' => 'Invalid time']);
    }

    public function test_schedule_can_be_updated_toggled_and_deleted(): void
    {
        $schedule = Schedule::create([
            'title' => 'Original title',
            'type' => 'todo',
            'date' => '2026-12-24',
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]);

        $this->put("/schedules/{$schedule->id}", [
            'title' => 'Updated title',
            'type' => 'todo',
            'date' => '2026-12-24',
            'start_time' => '10:00',
            'end_time' => '11:00',
        ])->assertRedirect('/?date=2026-12-24');

        $this->patch("/schedules/{$schedule->id}/complete")->assertRedirect();
        $this->assertDatabaseHas('schedules', ['id' => $schedule->id, 'title' => 'Updated title', 'is_completed' => 1]);

        $this->delete("/schedules/{$schedule->id}")->assertRedirect('/?date=2026-12-24');
        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }
}
