<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'title',
        'type',
        'date',
        'start_time',
        'end_time',
        'is_completed',
        'notes',
        'participants',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_completed' => 'boolean',
            'participants' => 'array',
        ];
    }
}
