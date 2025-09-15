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
        // Set default user_type for existing users
        DB::table('users')->whereNull('user_type')->update(['user_type' => 'user']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reset user_type to null for users that were set to 'user'
        DB::table('users')->where('user_type', 'user')->update(['user_type' => null]);
    }
};
