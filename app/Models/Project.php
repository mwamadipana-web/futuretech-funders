<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Backpack\CRUD\app\Models\Traits\HasUploadFields;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ProjectCreatedNotification;
use App\Services\ProjectNotificationService;

class Project extends Model
{
    use CrudTrait;
    use HasFactory;



    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'problem_statement',
        'solution_overview',
        'target_market',
        'business_model',
        'revenue_model',
        'competitive_advantage',
        'technology_stack',
        'development_stage',
        'funding_stage',
        'funding_amount_needed',
        'funding_amount_raised',
        'equity_offered',
        'expected_roi',
        'timeline',
        'team_size',
        'founder_experience',
        'intellectual_property',
        'regulatory_compliance',
        'market_size',
        'growth_potential',
        'risk_factors',
        'exit_strategy',
        'success_metrics',
        'milestones',
        'partnerships',
        'customer_validation',
        'traction_metrics',
        'financial_projections',
        'legal_structure',
        'tax_considerations',
        'international_expansion',
        'sustainability_focus',
        'social_impact',
        'industry_standards',
        'certifications',
        'quality_assurance',
        'security_compliance',
        'data_privacy',
        'accessibility',
        'inclusivity',
        'environmental_impact',
        'ethical_considerations',
        'diversity_initiatives',
        'mentorship_program',
        'networking_opportunities',
        'learning_resources',
        'community_engagement',
        'status',
        'featured',
        'priority_level',
        'tags',
        'category',
        'subcategory',
        'location',
        'timezone',
        'language_requirements',
        'cultural_considerations',
        'legal_jurisdiction',
        'currency',
        'payment_methods',
        'contract_terms',
        'dispute_resolution',
        'confidentiality_agreement',
        'non_compete_clause',
        'intellectual_property_rights',
        'data_ownership',
        'mentor_id',
        'investor_id',
        'student_id',
        'approved',
        'approved_at',
        'approved_by',
        'rejection_reason',
        'published_at',
        'archived_at',
        // File attachments
        'cover_photo',
        'project_images',
        'project_videos',
        'project_documents',
        'presentation_file',
        'business_plan',
        'financial_model',
        'demo_video_url',
        'screenshot_gallery',
        'images',
        'documents',
        'videos',
    ];

    protected $casts = [
        'funding_amount_needed' => 'decimal:2',
        'funding_amount_raised' => 'decimal:2',
        'equity_offered' => 'decimal:2',
        'expected_roi' => 'decimal:2',
        'market_size' => 'decimal:2',
        'growth_potential' => 'decimal:2',
        'team_size' => 'integer',
        'founder_experience' => 'integer',
        'timeline' => 'integer',
        'milestones' => 'array',
        'traction_metrics' => 'array',
        'financial_projections' => 'array',
        'partnerships' => 'array',
        'customer_validation' => 'array',
        'risk_factors' => 'array',
        'success_metrics' => 'array',
        'technology_stack' => 'string',
        'tags' => 'string',
        'featured' => 'boolean',
        'approved' => 'boolean',
        'approved_at' => 'datetime',
        'published_at' => 'datetime',
        'archived_at' => 'datetime',
        'funding_stage' => 'string',
        'development_stage' => 'string',
        'industry_standards' => 'array',
        'certifications' => 'array',
        'security_compliance' => 'array',
        'data_privacy' => 'array',
        'accessibility' => 'array',
        'inclusivity' => 'array',
        'environmental_impact' => 'array',
        'ethical_considerations' => 'array',
        'diversity_initiatives' => 'array',
        'mentorship_program' => 'array',
        'networking_opportunities' => 'array',
        'learning_resources' => 'array',
        'community_engagement' => 'array',
        'payment_methods' => 'array',
        'contract_terms' => 'array',
        'dispute_resolution' => 'array',
        'intellectual_property_rights' => 'array',
        'data_ownership' => 'array',
        'screenshot_gallery' => 'string',
        'images' => 'array',
        'documents' => 'array',
        'videos' => 'array',
    ];

    protected $dates = [
        'approved_at',
        'published_at',
        'archived_at',
    ];

    // Relationships
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    public function investor(): BelongsTo
    {
        return $this->belongsTo(Investor::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'project_student');
    }

    public function mentors(): BelongsToMany
    {
        return $this->belongsToMany(Mentor::class, 'project_mentor');
    }

    public function investors(): BelongsToMany
    {
        return $this->belongsToMany(Investor::class, 'project_investor');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->approved()->topLevel()->with('user', 'replies.user');
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class)->approved();
    }

    public function likes()
    {
        return $this->hasMany(ProjectLike::class)->where('type', 'like');
    }

    public function dislikes()
    {
        return $this->hasMany(ProjectLike::class)->where('type', 'dislike');
    }

    public function userLike()
    {
        if (auth()->check()) {
            return $this->hasOne(ProjectLike::class)->where('user_id', auth()->id());
        }
        return null;
    }

    public function averageRatings()
    {
        return $this->ratings()
            ->selectRaw('
                AVG(innovation) as avg_innovation,
                AVG(technical_feasibility) as avg_technical_feasibility,
                AVG(market_potential) as avg_market_potential,
                AVG(team_capability) as avg_team_capability,
                AVG(funding_readiness) as avg_funding_readiness,
                AVG(overall_impact) as avg_overall_impact,
                AVG(overall_rating) as avg_overall_rating,
                COUNT(*) as total_ratings
            ')
            ->first();
    }

    public function userRating()
    {
        if (auth()->check()) {
            return $this->ratings()->where('user_id', auth()->id())->first();
        }
        return null;
    }



    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('approved', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $statuses = [
            'draft' => 'secondary',
            'pending' => 'warning',
            'active' => 'success',
            'funded' => 'info',
            'completed' => 'primary',
            'archived' => 'dark',
            'rejected' => 'danger',
        ];

        return $statuses[$this->status] ?? 'secondary';
    }

    public function getFundingProgressAttribute()
    {
        if ($this->funding_amount_needed <= 0) {
            return 0;
        }

        return round(($this->funding_amount_raised / $this->funding_amount_needed) * 100, 2);
    }

    public function getIsFullyFundedAttribute()
    {
        return $this->funding_amount_raised >= $this->funding_amount_needed;
    }

    public function getFormattedFundingAmountNeededAttribute()
    {
        return '$' . number_format($this->funding_amount_needed, 2);
    }

    public function getFormattedFundingAmountRaisedAttribute()
    {
        return '$' . number_format($this->funding_amount_raised, 2);
    }

    public function getFormattedEquityOfferedAttribute()
    {
        return $this->equity_offered . '%';
    }

    public function getFormattedExpectedRoiAttribute()
    {
        return $this->expected_roi . '%';
    }

    public function getFormattedMarketSizeAttribute()
    {
        return '$' . number_format($this->market_size, 2);
    }

    public function getFormattedGrowthPotentialAttribute()
    {
        return $this->growth_potential . '%';
    }

    // Mutators
    public function setSlugAttribute($value)
    {
        $this->attributes['slug'] = \Str::slug($value);
    }

    // Removed custom mutator - using Backpack's built-in upload system instead

    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = ucwords($value);
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            if (empty($project->slug)) {
                $project->slug = \Str::slug($project->title);
            }
        });

        // Send notifications when project is created
        static::created(function ($project) {
            // Use the notification service to send to all relevant users
            $notificationService = new ProjectNotificationService();
            $notificationService->sendProjectCreatedNotifications($project);
        });
    }

    /**
     * Configure file upload fields using withFiles macro
     */
    public function withFiles()
    {
        return $this->withFiles([
            'project_images' => 'projects/images',
            'presentation_file' => 'projects/presentations',
            'business_plan' => 'projects/business-plans',
            'financial_model' => 'projects/financial-models',
        ]);
    }
}
