<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use CrudTrait;
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'project_notifications_enabled',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's profile based on their type.
     */
    public function profile()
    {
        switch ($this->user_type) {
            case 'student':
                return $this->hasOne(Student::class);
            case 'mentor':
                return $this->hasOne(Mentor::class);
            case 'investor':
                return $this->hasOne(Investor::class);
            default:
                return null;
        }
    }

    /**
     * Get the student profile if user is a student.
     */
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Get the mentor profile if user is a mentor.
     */
    public function mentor()
    {
        return $this->hasOne(Mentor::class);
    }

    /**
     * Get the investor profile if user is an investor.
     */
    public function investor()
    {
        return $this->hasOne(Investor::class);
    }

    /**
     * Get conversations where user is user1
     */
    public function conversationsAsUser1()
    {
        return $this->hasMany(Conversation::class, 'user1_id');
    }

    /**
     * Get conversations where user is user2
     */
    public function conversationsAsUser2()
    {
        return $this->hasMany(Conversation::class, 'user2_id');
    }

    /**
     * Get all conversations for the user
     */
    public function conversations()
    {
        return $this->conversationsAsUser1()->union($this->conversationsAsUser2());
    }

    /**
     * Get messages sent by the user
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Get matches where user is user1
     */
    public function matchesAsUser1()
    {
        return $this->hasMany(UserMatch::class, 'user1_id');
    }

    /**
     * Get matches where user is user2
     */
    public function matchesAsUser2()
    {
        return $this->hasMany(UserMatch::class, 'user2_id');
    }

    /**
     * Get all matches for the user
     */
    public function matches()
    {
        return $this->matchesAsUser1()->union($this->matchesAsUser2());
    }

    /**
     * Get user preferences
     */
    public function preferences()
    {
        return $this->hasOne(UserPreference::class);
    }

    /**
     * Get or create user preferences
     */
    public function getPreferences()
    {
        return $this->preferences ?? UserPreference::createOrUpdateForUser($this, []);
    }
}
