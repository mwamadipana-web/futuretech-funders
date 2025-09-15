<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'preferred_match_types',
        'preferred_skills',
        'preferred_industries',
        'preferred_experience_levels',
        'min_experience_years',
        'max_experience_years',
        'only_verified_users',
        'only_active_users',
        'min_match_score',
        'max_distance_km',
        'location',
        'latitude',
        'longitude',
        'blocked_users',
        'notification_preferences',
        'is_active',
    ];

    protected $casts = [
        'preferred_match_types' => 'array',
        'preferred_skills' => 'array',
        'preferred_industries' => 'array',
        'preferred_experience_levels' => 'array',
        'only_verified_users' => 'boolean',
        'only_active_users' => 'boolean',
        'min_match_score' => 'decimal:2',
        'blocked_users' => 'array',
        'notification_preferences' => 'array',
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Get the user that owns the preferences
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for active preferences
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get default preferences for a user
     */
    public static function getDefaults(): array
    {
        return [
            'preferred_match_types' => ['mentor', 'investor', 'student'],
            'preferred_skills' => [],
            'preferred_industries' => [],
            'preferred_experience_levels' => ['beginner', 'intermediate', 'advanced', 'expert'],
            'min_experience_years' => null,
            'max_experience_years' => null,
            'only_verified_users' => false,
            'only_active_users' => true,
            'min_match_score' => 0.30,
            'max_distance_km' => null,
            'location' => null,
            'latitude' => null,
            'longitude' => null,
            'blocked_users' => [],
            'notification_preferences' => [
                'new_matches' => true,
                'mutual_matches' => true,
                'match_reminders' => true,
                'weekly_summary' => true,
            ],
            'is_active' => true,
        ];
    }

    /**
     * Create or update preferences for a user
     */
    public static function createOrUpdateForUser(User $user, array $preferences): self
    {
        $defaults = self::getDefaults();
        $mergedPreferences = array_merge($defaults, $preferences);
        $mergedPreferences['user_id'] = $user->id;

        return self::updateOrCreate(
            ['user_id' => $user->id],
            $mergedPreferences
        );
    }

    /**
     * Check if a user is blocked
     */
    public function isUserBlocked(User $user): bool
    {
        $blockedUsers = $this->blocked_users ?? [];
        return in_array($user->id, $blockedUsers);
    }

    /**
     * Block a user
     */
    public function blockUser(User $user): bool
    {
        $blockedUsers = $this->blocked_users ?? [];
        if (!in_array($user->id, $blockedUsers)) {
            $blockedUsers[] = $user->id;
            $this->blocked_users = $blockedUsers;
            return $this->save();
        }
        return true;
    }

    /**
     * Unblock a user
     */
    public function unblockUser(User $user): bool
    {
        $blockedUsers = $this->blocked_users ?? [];
        $blockedUsers = array_filter($blockedUsers, fn($id) => $id !== $user->id);
        $this->blocked_users = array_values($blockedUsers);
        return $this->save();
    }

    /**
     * Get notification preference
     */
    public function getNotificationPreference(string $key, bool $default = true): bool
    {
        $preferences = $this->notification_preferences ?? [];
        return $preferences[$key] ?? $default;
    }

    /**
     * Set notification preference
     */
    public function setNotificationPreference(string $key, bool $value): bool
    {
        $preferences = $this->notification_preferences ?? [];
        $preferences[$key] = $value;
        $this->notification_preferences = $preferences;
        return $this->save();
    }
}
