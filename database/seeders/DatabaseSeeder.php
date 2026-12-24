<?php

namespace Database\Seeders;

use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $today = Carbon::today();

        foreach ([
            ['Call Bhavin', 'reminder', '09:00', '09:30', ['Bhavin Patel', 'You']],
            ['Design 2 App Screens', 'todo', '10:00', '12:00', ['You']],
            ['Meeting with Jhon', 'event', '14:00', '15:00', ['Jhon Smith', 'Maya Chen', 'You']],
            ['Review project brief', 'todo', '16:00', '16:45', ['You']],
            ['Send weekly update', 'reminder', '18:00', '18:15', ['You']],
        ] as [$title, $type, $start, $end, $participants]) {
            Schedule::firstOrCreate(
                ['title' => $title, 'date' => $today->toDateString()],
                [
                    'type' => $type,
                    'start_time' => $start,
                    'end_time' => $end,
                    'participants' => $participants,
                ],
            );
        }
    }
}
