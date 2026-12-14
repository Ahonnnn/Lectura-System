<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'title',
        'due_date',
        'due_time',
        'task_type',
        'notes',
        'attachment_path',
        'attachment_name',
        'wa_reminder',
        'is_completed',
    ];

    protected $casts = [
        'due_date' => 'date',
        'wa_reminder' => 'boolean',
        'is_completed' => 'boolean',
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
