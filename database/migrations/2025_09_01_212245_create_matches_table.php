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
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user1_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('user2_id')->constrained('users')->onDelete('cascade');
            $table->decimal('match_score', 3, 2); // Score from 0.00 to 1.00
            $table->json('match_reasons')->nullable(); // Array of reasons for the match
            $table->string('match_type'); // 'student-mentor', 'student-investor', 'mentor-investor'
            $table->boolean('is_mutual')->default(false); // Both users liked each other
            $table->boolean('user1_liked')->default(false); // User1 liked User2
            $table->boolean('user2_liked')->default(false); // User2 liked User1
            $table->timestamp('user1_liked_at')->nullable();
            $table->timestamp('user2_liked_at')->nullable();
            $table->boolean('is_active')->default(true); // Match is still active
            $table->timestamp('last_interaction_at')->nullable();
            $table->timestamps();
            
            // Ensure unique matches
            $table->unique(['user1_id', 'user2_id']);
            
            // Indexes for performance
            $table->index(['user1_id', 'is_active']);
            $table->index(['user2_id', 'is_active']);
            $table->index(['match_score', 'is_active']);
            $table->index('match_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
