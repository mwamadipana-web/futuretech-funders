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
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('innovation', 3, 1)->default(0); // 0.0 to 10.0
            $table->decimal('technical_feasibility', 3, 1)->default(0);
            $table->decimal('market_potential', 3, 1)->default(0);
            $table->decimal('team_capability', 3, 1)->default(0);
            $table->decimal('funding_readiness', 3, 1)->default(0);
            $table->decimal('overall_impact', 3, 1)->default(0);
            $table->decimal('overall_rating', 3, 1)->default(0); // Calculated average
            $table->text('review_comment')->nullable(); // Optional review text
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
            
            // Ensure one rating per user per project
            $table->unique(['project_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
