<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'type' => ['nullable', Rule::in(['todo', 'event', 'reminder'])],
            'sort' => ['nullable', Rule::in(['start_time', 'status'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'view' => ['nullable', Rule::in(['week', 'month'])],
        ]);

        $selectedDate = Carbon::createFromFormat('Y-m-d', $filters['date'] ?? now()->toDateString())->startOfDay();
        $weekStart = $selectedDate->copy()->startOfWeek(Carbon::SUNDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SATURDAY);
        $monthStart = $selectedDate->copy()->startOfMonth();
        $monthEnd = $selectedDate->copy()->endOfMonth();
        $sort = $filters['sort'] ?? 'start_time';
        $direction = $filters['direction'] ?? 'asc';

        $applyType = static function (Builder $query) use ($filters): Builder {
            return $query->when($filters['type'] ?? null, fn (Builder $query, string $type) => $query->where('type', $type));
        };

        $weekSchedules = $applyType(Schedule::query())
            ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->orderBy($sort === 'status' ? 'is_completed' : 'start_time', $direction)
            ->orderBy('start_time')
            ->get();

        $calendarStart = ($filters['view'] ?? 'month') === 'week' ? $weekStart : $monthStart;
        $calendarEnd = ($filters['view'] ?? 'month') === 'week' ? $weekEnd : $monthEnd;
        $monthSchedules = $applyType(Schedule::query())
            ->whereBetween('date', [$calendarStart->toDateString(), $calendarEnd->toDateString()])
            ->orderBy('start_time')
            ->get(['date', 'type']);

        $calendarMarkers = $monthSchedules
            ->groupBy(fn (Schedule $schedule) => $schedule->date->toDateString())
            ->map(fn ($schedules) => $schedules->pluck('type')->unique()->values());

        $days = collect(range(0, 6))->map(fn (int $offset) => $weekStart->copy()->addDays($offset));
        $hours = collect(range(0, 23));
        $agendaSchedules = $weekSchedules->filter(fn (Schedule $schedule) => $schedule->date->isSameDay($selectedDate))->values();

        return view('schedules.index', [
            'selectedDate' => $selectedDate,
            'weekStart' => $weekStart,
            'days' => $days,
            'hours' => $hours,
            'agendaSchedules' => $agendaSchedules,
            'weekSchedules' => $weekSchedules,
            'calendarMarkers' => $calendarMarkers,
            'calendarMonth' => $selectedDate->copy()->startOfMonth(),
            'filters' => [
                'type' => $filters['type'] ?? '',
                'sort' => $sort,
                'direction' => $direction,
                'view' => $filters['view'] ?? 'month',
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedSchedule($request);
        Schedule::create($validated);

        return redirect()->route('schedules.index', ['date' => $validated['date']])
            ->with('status', 'Jadwal berhasil ditambahkan.');
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $this->validatedSchedule($request);
        $schedule->update($validated);

        return redirect()->route('schedules.index', ['date' => $validated['date']])
            ->with('status', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $date = $schedule->date->toDateString();
        $schedule->delete();

        return redirect()->route('schedules.index', ['date' => $date])
            ->with('status', 'Jadwal berhasil dihapus.');
    }

    public function toggleComplete(Schedule $schedule): RedirectResponse
    {
        $schedule->update(['is_completed' => ! $schedule->is_completed]);

        return back()->with('status', 'Status jadwal diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedSchedule(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['todo', 'event', 'reminder'])],
            'date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'is_completed' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'participants' => ['nullable', 'array', 'max:12'],
            'participants.*' => ['required', 'string', 'max:80'],
        ], [
            'title.required' => 'Judul jadwal wajib diisi.',
            'type.in' => 'Pilih tipe jadwal yang tersedia.',
            'date.date_format' => 'Tanggal harus menggunakan format yang valid.',
            'start_time.date_format' => 'Jam mulai harus menggunakan format HH:MM.',
            'end_time.date_format' => 'Jam selesai harus menggunakan format HH:MM.',
        ]);

        $validator->after(function ($validator) use ($request): void {
            $start = $request->input('start_time');
            $end = $request->input('end_time');

            if (is_string($start) && is_string($end) && preg_match('/^\d{2}:\d{2}$/', $start) && preg_match('/^\d{2}:\d{2}$/', $end) && $end < $start) {
                $validator->errors()->add('end_time', 'Jam selesai harus sama dengan atau setelah jam mulai.');
            }
        });

        $validated = $validator->validate();
        $validated['is_completed'] = (bool) ($validated['is_completed'] ?? false);
        $validated['participants'] = array_values(array_filter($validated['participants'] ?? []));

        return $validated;
    }
}
