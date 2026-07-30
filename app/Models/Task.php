<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'user_id', 'title', 'description',
        'priority', 'due_date', 'is_completed',
    ];

    protected $casts = [
        'due_date'     => 'date',
        'is_completed' => 'boolean',
    ];

    // Task dimiliki SATU Project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Task dimiliki SATU User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Task punya BANYAK lampiran
    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class);
    }

    public function isOverdue(): bool
    {
        return ! $this->is_completed
            && $this->due_date !== null
            && $this->due_date->isPast();
    }
}

