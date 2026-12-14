<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleOverride extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'original_date',
        'new_date',
        'start_time',
        'end_time',
        'room',
        'reason',
    ];

    protected $casts = [
        'original_date' => 'date',
        'new_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
