<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'user1_id',
        'user2_id',
        'match_score',
        'match_reasons',
        'match_type',
        'is_mutual',
        'user1_liked',
        'user2_liked',
        'user1_liked_at',
        'user2_liked_at',
        'is_active',
        'last_interaction_at',
    ];

    protected $casts = [
        'match_reasons' => 'array',
        'is_mutual' => 'boolean',
        'user1_liked' => 'boolean',
        'user2_liked' => 'boolean',
        'is_active' => 'boolean',
        'user1_liked_at' => 'datetime',
        'user2_liked_at' => 'datetime',
        'last_interaction_at' => 'datetime',
        'match_score' => 'decimal:2',
    ];

    /**
     * Get the first user in the match
     */
    public function user1(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user1_id');
    }

    /**
     * Get the second user in the match
     */
    public function user2(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user2_id');
    }

    /**
     * Get the other user in the match (for a given user)
     */
    public function getOtherUser(User $user): ?User
    {
        if ($this->user1_id === $user->id) {
            return $this->user2;
        } elseif ($this->user2_id === $user->id) {
            return $this->user1;
        }
        return null;
    }

    /**
     * Check if a user has liked this match
     */
    public function hasUserLiked(User $user): bool
    {
        if ($this->user1_id === $user->id) {
            return $this->user1_liked;
        } elseif ($this->user2_id === $user->id) {
            return $this->user2_liked;
        }
        return false;
    }

    /**
     * Like a match (for a specific user)
     */
    public function like(User $user): bool
    {
        if ($this->user1_id === $user->id) {
            $this->user1_liked = true;
            $this->user1_liked_at = now();
        } elseif ($this->user2_id === $user->id) {
            $this->user2_liked = true;
            $this->user2_liked_at = now();
        } else {
            return false;
        }

        // Check if it's now mutual
        if ($this->user1_liked && $this->user2_liked) {
            $this->is_mutual = true;
        }

        $this->last_interaction_at = now();
        return $this->save();
    }

    /**
     * Unlike a match (for a specific user)
     */
    public function unlike(User $user): bool
    {
        if ($this->user1_id === $user->id) {
            $this->user1_liked = false;
            $this->user1_liked_at = null;
        } elseif ($this->user2_id === $user->id) {
            $this->user2_liked = false;
            $this->user2_liked_at = null;
        } else {
            return false;
        }

        $this->is_mutual = false;
        $this->last_interaction_at = now();
        return $this->save();
    }

    /**
     * Scope for active matches
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for mutual matches
     */
    public function scopeMutual($query)
    {
        return $query->where('is_mutual', true);
    }

    /**
     * Scope for matches involving a specific user
     */
    public function scopeForUser($query, User $user)
    {
        return $query->where(function ($q) use ($user) {
            $q->where('user1_id', $user->id)
              ->orWhere('user2_id', $user->id);
        });
    }

    /**
     * Scope for high-quality matches
     */
    public function scopeHighQuality($query, float $threshold = 0.7)
    {
        return $query->where('match_score', '>=', $threshold);
    }

    /**
     * Get match type display name
     */
    public function getMatchTypeDisplayAttribute(): string
    {
        return match ($this->match_type) {
            'student-mentor' => 'Student & Mentor',
            'student-investor' => 'Student & Investor',
            'mentor-investor' => 'Mentor & Investor',
            default => ucfirst(str_replace('-', ' & ', $this->match_type))
        };
    }

    /**
     * Get match quality level
     */
    public function getQualityLevelAttribute(): string
    {
        if ($this->match_score >= 0.8) {
            return 'Excellent';
        } elseif ($this->match_score >= 0.6) {
            return 'Good';
        } elseif ($this->match_score >= 0.4) {
            return 'Fair';
        } else {
            return 'Poor';
        }
    }
}
