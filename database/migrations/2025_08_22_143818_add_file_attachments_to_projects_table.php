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
            // Project images and media - store file paths
            $table->string('project_images')->nullable()->after('tags');
            $table->string('project_videos')->nullable()->after('project_images');
            $table->string('project_documents')->nullable()->after('project_videos');
            
            // Project presentation files - store file paths
            $table->string('presentation_file')->nullable()->after('project_documents');
            $table->string('business_plan')->nullable()->after('presentation_file');
            $table->string('financial_model')->nullable()->after('business_plan');
            
            // Project demo and showcase
            $table->string('demo_video_url')->nullable()->after('financial_model');
            $table->string('screenshot_gallery')->nullable()->after('demo_video_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'project_images',
                'project_videos', 
                'project_documents',
                'presentation_file',
                'business_plan',
                'financial_model',
                'demo_video_url',
                'screenshot_gallery'
            ]);
        });
    }
};
