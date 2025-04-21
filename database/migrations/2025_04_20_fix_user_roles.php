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
        // Check if users table exists
        if (Schema::hasTable('users')) {
            // Directly update the admin user
            DB::table('users')
                ->where('email', 'admin@example.com')
                ->update(['role' => 'admin']);
            
            // Update all other users to have 'user' role
            DB::table('users')
                ->where('email', '!=', 'admin@example.com')
                ->update(['role' => 'user']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse action needed
    }
}; 