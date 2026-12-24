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

    public function test_calendar_has_month_and_year_navigation_controls(): void
    {
        $this->get('/?date=2026-12-31&view=month')
            ->assertOk()
            ->assertSee('aria-label="Bulan sebelumnya"', false)
            ->assertSee('aria-label="Bulan berikutnya"', false)
            ->assertSee('aria-label="Tahun sebelumnya"', false)
            ->assertSee('aria-label="Tahun berikutnya"', false)
            ->assertSee('date=2026-11-30', false)
            ->assertSee('date=2027-01-31', false)
            ->assertSee('date=2025-12-31', false)
            ->assertSee('date=2027-12-31', false);
    }

    public function test_month_calendar_shows_six_weeks_with_muted_adjacent_month_dates(): void
    {
        $this->get('/?date=2026-12-24&view=month')
            ->assertOk()
            ->assertSee('data-calendar-date="2026-11-29" data-calendar-outside-month="true"', false)
            ->assertSee('data-calendar-date="2027-01-09" data-calendar-outside-month="true"', false)
            ->assertSee('data-calendar-date="2026-12-24" data-calendar-outside-month="false"', false)
            ->assertSee('data-calendar-navigation', false);
    }

    public function test_week_timeline_covers_midnight_through_eleven_pm(): void
    {
        $this->get('/?date=2026-12-24')
            ->assertOk()
            ->assertSee('12 AM')
            ->assertSee('1 AM')
            ->assertSee('11 PM');
    }

    public function test_mobile_timeline_shows_the_selected_day_and_day_navigation(): void
    {
        Schedule::create([
            'title' => 'Selected day task',
            'type' => 'todo',
            'date' => '2026-12-24',
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);

        $this->get('/?date=2026-12-24')
            ->assertOk()
            ->assertSee('<section id="mobile-day-timeline"', false)
            ->assertSee('Agenda harian')
            ->assertSee('00:00')
            ->assertSee('23:00')
            ->assertSee('Selected day task')
            ->assertSee('aria-label="Hari sebelumnya"', false)
            ->assertSee('aria-label="Hari berikutnya"', false);
    }

    public function test_timeline_card_height_matches_schedule_duration(): void
    {
        Schedule::create([
            'title' => 'Long meeting',
            'type' => 'event',
            'date' => '2026-12-24',
            'start_time' => '13:00',
            'end_time' => '17:00',
        ]);

        $this->get('/?date=2026-12-24')
            ->assertOk()
            ->assertSee('top: 884px; height: 272px;', false)
            ->assertSee('13:00–17:00');
    }

    public function test_timeline_shows_completion_and_notes_in_schedule_card(): void
    {
        $notes = 'Prepare the project materials.';
        $schedule = Schedule::create([
            'title' => 'Project work',
            'type' => 'todo',
            'date' => '2026-12-24',
            'start_time' => '13:00',
            'end_time' => '17:00',
            'notes' => $notes,
        ]);

        $this->get('/?date=2026-12-24')
            ->assertOk()
            ->assertSee('<p class="mt-1.5 line-clamp-3 whitespace-pre-line break-words rounded-lg bg-white/70 px-1.5 py-1 text-[9px] leading-snug opacity-80">'.$notes.'</p>', false)
            ->assertDontSee('aria-label="Selesai"', false);

        $schedule->update(['is_completed' => true]);

        $this->get('/?date=2026-12-24')
            ->assertOk()
            ->assertSee('aria-label="Selesai"', false);
    }

    public function test_short_timeline_cards_show_the_time_range_for_each_schedule_type(): void
    {
        foreach ([
            ['Short task', 'todo', '09:38', '10:00'],
            ['Short event', 'event', '10:38', '11:00'],
            ['Short reminder', 'reminder', '11:38', '12:00'],
        ] as [$title, $type, $start, $end]) {
            Schedule::create([
                'title' => $title,
                'type' => $type,
                'date' => '2026-12-24',
                'start_time' => $start,
                'end_time' => $end,
            ]);
        }

        $this->get('/?date=2026-12-24')
            ->assertOk()
            ->assertSee('09:38–10:00')
            ->assertSee('10:38–11:00')
            ->assertSee('11:38–12:00');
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
