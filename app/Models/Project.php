<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Project
 * * Represents a corporate project entity with time tracking 
 * and dependency management capabilities.
 */
class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'status',
        'category',
        'due_date',
        'estimated_hours',
        'actual_hours',
        'is_archived'
    ];

    /**
     * Relationship: Users assigned to this project.
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_users');
    }

    /**
     * Dependency Management: Projects that are blocking this project.
     */
    public function blockedBy(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'task_dependencies', 'project_id', 'depends_on_id');
    }

    /**
     * Time Tracking: All logs associated with this project.
     */
    public function timeLogs(): HasMany
    {
        return $this->hasMany(TimeLog::class);
    }

    /**
     * Communication: Filtered by visibility in the Controller.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
