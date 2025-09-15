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
        // First, ensure the featured column exists
        if (!Schema::hasColumn('projects', 'featured')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->boolean('featured')->default(false)->after('status');
            });
        }

        // Mark the first 8 projects as featured
        DB::table('projects')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->update(['featured' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the featured column if it was added
        if (Schema::hasColumn('projects', 'featured')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('featured');
            });
        }
    }
};
