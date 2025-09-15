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
        Schema::table('projects', function (Blueprint $table) {
            // Make business fields nullable for student projects
            $table->text('problem_statement')->nullable()->change();
            $table->text('solution_overview')->nullable()->change();
            $table->text('target_market')->nullable()->change();
            $table->text('business_model')->nullable()->change();
            $table->text('revenue_model')->nullable()->change();
            $table->text('competitive_advantage')->nullable()->change();
            
            // Make user_id nullable since students might not have user_id initially
            $table->foreignId('user_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Make fields required again
            $table->text('problem_statement')->nullable(false)->change();
            $table->text('solution_overview')->nullable(false)->change();
            $table->text('target_market')->nullable(false)->change();
            $table->text('business_model')->nullable(false)->change();
            $table->text('revenue_model')->nullable(false)->change();
            $table->text('competitive_advantage')->nullable(false)->change();
            
            // Make user_id required again
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
