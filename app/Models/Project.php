<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];


    // Main Relationship (One-to-Many)
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    // Filter Completed Tasks
    public function completedTasks(): HasMany
    {
        return $this->hasMany(Task::class)->where('is_completed', true);
    }


    // Filter Incompleted Tasks
    public function incompletedTasks(): HasMany
    {
        return $this->hasMany(Task::class)->where('is_completed', false);
    }


    // Check for Pending Tasks
    public function hasIncompletedTasks(): bool
    {
        return $this->incompletedTasks()->exists();
    }


    // Calculate Progress Percentage (Accessor)
    public function getProgressPercentageAttribute(){

        if($this->tasks_count > 0) {
            return ($this->completed_tasks_count / $this->tasks_count) * 100;
        }

        return 0;
    }
}
