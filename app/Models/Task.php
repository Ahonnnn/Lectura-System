<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'title',
        'due_date',
        'due_time',
        'type',
        'is_completed',
        'notes'
    ];
}
