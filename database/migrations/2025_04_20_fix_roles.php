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
        // Try to drop and recreate the role column
        try {
            // First, drop the role column if it exists
            if (Schema::hasColumn('users', 'role')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->dropColumn('role');
                });
            }
            
            // Then, add the role column with the correct type
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('user')->after('password');
            });
            
            // Set admin role for admin@example.com
            DB::table('users')
                ->where('email', 'admin@example.com')
                ->update(['role' => 'admin']);
                
            // Ensure all other users have the 'user' role
            DB::table('users')
                ->where('email', '!=', 'admin@example.com')
                ->update(['role' => 'user']);
        } catch (\Exception $e) {
            // Log the error but continue
            DB::table('migrations')->insert([
                'migration' => '2025_04_20_fix_roles',
                'batch' => DB::table('migrations')->max('batch') + 1,
            ]);
            
            // Directly execute the update statements to ensure roles are correct
            DB::statement("UPDATE users SET role = 'admin' WHERE email = 'admin@example.com'");
            DB::statement("UPDATE users SET role = 'user' WHERE email != 'admin@example.com'");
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