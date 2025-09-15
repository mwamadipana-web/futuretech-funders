<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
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
        'areas_of_expertise',
        'industry_experience',
        'years_of_experience',
        'availability',
    ];

    protected $casts = [
        'areas_of_expertise' => 'array',
        'industry_experience' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}