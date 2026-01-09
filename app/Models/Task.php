<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'project_id', 'name', 'priority'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }


    protected static function booted()
{
    static::creating(function ($task) {
        if (is_null($task->priority)) {
            $maxPriority = Task::where('user_id', $task->user_id)
                ->where('project_id', $task->project_id)
                ->max('priority');
            $task->priority = ($maxPriority ?? 0) + 1;
        }
    });

    static::deleted(function ($deletedTask) {
        // Re-normalize priorities after deletion
        Task::where('user_id', $deletedTask->user_id)
            ->where('project_id', $deletedTask->project_id)
            ->where('priority', '>', $deletedTask->priority)
            ->decrement('priority');
    });
}
}