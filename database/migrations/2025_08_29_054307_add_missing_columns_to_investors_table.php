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
        Schema::table('investors', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('id');
            $table->boolean('is_active')->default(true)->after('is_verified');
            $table->integer('total_investments')->default(0)->after('is_active');
            $table->decimal('average_rating', 3, 1)->default(0.0)->after('total_investments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('investors', function (Blueprint $table) {
            $table->dropColumn(['is_verified', 'is_active', 'total_investments', 'average_rating']);
        });
    }
};
