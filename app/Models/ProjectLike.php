<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectLike extends Model
{
    protected $fillable = [
        'user_id',
        'project_id',
        'type'
    ];

    protected $casts = [
        'type' => 'string'
    ];

    /**
     * Get the user who liked the project
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the project that was liked
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
