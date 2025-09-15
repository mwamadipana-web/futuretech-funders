<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix any remaining bracket data in file attachment fields
        DB::table('projects')
            ->where('project_images', '[]')
            ->orWhere('project_images', '[""]')
            ->orWhere('project_images', '["null"]')
            ->orWhere('project_images', 'null')
            ->update(['project_images' => null]);

        DB::table('projects')
            ->where('project_videos', '[]')
            ->orWhere('project_videos', '[""]')
            ->orWhere('project_videos', '["null"]')
            ->orWhere('project_videos', 'null')
            ->update(['project_videos' => null]);

        DB::table('projects')
            ->where('project_documents', '[]')
            ->orWhere('project_documents', '[""]')
            ->orWhere('project_documents', '["null"]')
            ->orWhere('project_documents', 'null')
            ->update(['project_documents' => null]);

        DB::table('projects')
            ->where('presentation_file', '[]')
            ->orWhere('presentation_file', '[""]')
            ->orWhere('presentation_file', '["null"]')
            ->orWhere('presentation_file', 'null')
            ->update(['presentation_file' => null]);

        DB::table('projects')
            ->where('business_plan', '[]')
            ->orWhere('business_plan', '[""]')
            ->orWhere('business_plan', '["null"]')
            ->orWhere('business_plan', 'null')
            ->update(['business_plan' => null]);

        DB::table('projects')
            ->where('financial_model', '[]')
            ->orWhere('financial_model', '[""]')
            ->orWhere('financial_model', '["null"]')
            ->orWhere('financial_model', 'null')
            ->update(['financial_model' => null]);

        DB::table('projects')
            ->where('screenshot_gallery', '[]')
            ->orWhere('screenshot_gallery', '[""]')
            ->orWhere('screenshot_gallery', '["null"]')
            ->orWhere('screenshot_gallery', 'null')
            ->update(['screenshot_gallery' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse this data fix
    }
};
