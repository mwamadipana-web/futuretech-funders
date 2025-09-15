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
        // Clean up all file attachment fields that still contain bracket data
        DB::table('projects')
            ->where(function($query) {
                $query->where('project_images', '[]')
                      ->orWhere('project_images', '[""]')
                      ->orWhere('project_images', '["null"]')
                      ->orWhere('project_images', 'null')
                      ->orWhere('project_images', '')
                      ->orWhere('project_images', '{}');
            })
            ->update(['project_images' => null]);

        DB::table('projects')
            ->where(function($query) {
                $query->where('project_videos', '[]')
                      ->orWhere('project_videos', '[""]')
                      ->orWhere('project_videos', '["null"]')
                      ->orWhere('project_videos', 'null')
                      ->orWhere('project_videos', '')
                      ->orWhere('project_videos', '{}');
            })
            ->update(['project_videos' => null]);

        DB::table('projects')
            ->where(function($query) {
                $query->where('project_documents', '[]')
                      ->orWhere('project_documents', '[""]')
                      ->orWhere('project_documents', '["null"]')
                      ->orWhere('project_documents', 'null')
                      ->orWhere('project_documents', '')
                      ->orWhere('project_documents', '{}');
            })
            ->update(['project_documents' => null]);

        DB::table('projects')
            ->where(function($query) {
                $query->where('presentation_file', '[]')
                      ->orWhere('presentation_file', '[""]')
                      ->orWhere('presentation_file', '["null"]')
                      ->orWhere('presentation_file', 'null')
                      ->orWhere('presentation_file', '')
                      ->orWhere('presentation_file', '{}');
            })
            ->update(['presentation_file' => null]);

        DB::table('projects')
            ->where(function($query) {
                $query->where('business_plan', '[]')
                      ->orWhere('business_plan', '[""]')
                      ->orWhere('business_plan', '["null"]')
                      ->orWhere('business_plan', 'null')
                      ->orWhere('business_plan', '')
                      ->orWhere('business_plan', '{}');
            })
            ->update(['business_plan' => null]);

        DB::table('projects')
            ->where(function($query) {
                $query->where('financial_model', '[]')
                      ->orWhere('financial_model', '[""]')
                      ->orWhere('financial_model', '["null"]')
                      ->orWhere('financial_model', 'null')
                      ->orWhere('financial_model', '')
                      ->orWhere('financial_model', '{}');
            })
            ->update(['financial_model' => null]);

        DB::table('projects')
            ->where(function($query) {
                $query->where('screenshot_gallery', '[]')
                      ->orWhere('screenshot_gallery', '[""]')
                      ->orWhere('screenshot_gallery', '["null"]')
                      ->orWhere('screenshot_gallery', 'null')
                      ->orWhere('screenshot_gallery', '')
                      ->orWhere('screenshot_gallery', '{}');
            })
            ->update(['screenshot_gallery' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration only cleans data, no rollback needed
    }
};
