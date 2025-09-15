<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'user_id',
        'innovation',
        'technical_feasibility',
        'market_potential',
        'team_capability',
        'funding_readiness',
        'overall_impact',
        'overall_rating',
        'review_comment',
        'is_approved'
    ];

    protected $casts = [
        'innovation' => 'decimal:1',
        'technical_feasibility' => 'decimal:1',
        'market_potential' => 'decimal:1',
        'team_capability' => 'decimal:1',
        'funding_readiness' => 'decimal:1',
        'overall_impact' => 'decimal:1',
        'overall_rating' => 'decimal:1',
        'is_approved' => 'boolean',
    ];

    /**
     * Get the project that owns the rating.
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the user that owns the rating.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get only approved ratings.
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    /**
     * Calculate overall rating from individual criteria.
     */
    public function calculateOverallRating()
    {
        $criteria = [
            $this->innovation,
            $this->technical_feasibility,
            $this->market_potential,
            $this->team_capability,
            $this->funding_readiness,
            $this->overall_impact
        ];
        
        $this->overall_rating = round(array_sum($criteria) / count($criteria), 1);
        return $this->overall_rating;
    }

    /**
     * Boot method to automatically calculate overall rating.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($rating) {
            $rating->calculateOverallRating();
        });
    }
}
