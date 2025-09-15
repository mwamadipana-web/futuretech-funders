<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investor extends Model
{
    use CrudTrait;
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'company_name',
        'job_title',
        'bio',
        'profile_picture',
        'linkedin_profile',
        'website',
        'investment_focus',
        'investment_stage',
        'previously_invested_in',
        'is_verified',
        'is_active',
        'total_investments',
        'average_rating',
        'investment_range',
        'investment_preferences',
    ];

    protected $casts = [
        'investment_focus' => 'array',
        'investment_stage' => 'array',
        'previously_invested_in' => 'array',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'total_investments' => 'integer',
        'average_rating' => 'decimal:1',
        'investment_preferences' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function investments()
    {
        return $this->hasMany(Project::class, 'investor_id');
    }


}