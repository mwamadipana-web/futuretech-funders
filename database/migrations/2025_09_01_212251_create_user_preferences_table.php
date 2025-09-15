<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->json('preferred_match_types')->nullable(); // ['mentor', 'investor', 'student']
            $table->json('preferred_skills')->nullable(); // Skills they want to see in matches
            $table->json('preferred_industries')->nullable(); // Industries they're interested in
            $table->json('preferred_experience_levels')->nullable(); // Experience levels they prefer
            $table->integer('min_experience_years')->nullable(); // Minimum years of experience
            $table->integer('max_experience_years')->nullable(); // Maximum years of experience
            $table->boolean('only_verified_users')->default(false); // Only show verified users
            $table->boolean('only_active_users')->default(true); // Only show active users
            $table->decimal('min_match_score', 3, 2)->default(0.30); // Minimum match score threshold
            $table->integer('max_distance_km')->nullable(); // Maximum distance in kilometers
            $table->string('location')->nullable(); // User's location for distance matching
            $table->decimal('latitude', 10, 8)->nullable(); // Latitude for distance calculation
            $table->decimal('longitude', 11, 8)->nullable(); // Longitude for distance calculation
            $table->json('blocked_users')->nullable(); // Array of user IDs to block
            $table->json('notification_preferences')->nullable(); // Notification settings
            $table->boolean('is_active')->default(true); // Preferences are active
            $table->timestamps();
            
            // Ensure one preference record per user
            $table->unique('user_id');
            
            // Indexes for performance
            $table->index(['user_id', 'is_active']);
            $table->index('min_match_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
