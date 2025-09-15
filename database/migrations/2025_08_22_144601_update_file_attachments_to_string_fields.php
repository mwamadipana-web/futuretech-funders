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
            // Change JSON fields to string fields for file storage
            $table->string('project_images')->nullable()->change();
            $table->string('project_videos')->nullable()->change();
            $table->string('project_documents')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Revert back to JSON fields if needed
            $table->json('project_images')->nullable()->change();
            $table->string('project_videos')->nullable()->change();
            $table->string('project_documents')->nullable()->change();
        });
    }
};
