<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class VerifyAdminAccess extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:verify {--reset : Reset admin password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify and fix admin user access';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Verifying admin access...');
        
        // Get the admin user
        $admin = User::where('email', 'admin@example.com')->first();
        
        if (!$admin) {
            $this->error('Admin user not found! Creating admin user...');
            
            // Create admin user
            $admin = User::create([
                'name' => 'System Administrator',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
            
            $this->info('Admin user created successfully!');
        } else {
            $this->info('Admin user found: ' . $admin->name);
            $this->info('Admin email: ' . $admin->email);
            $this->info('Admin role: ' . $admin->role);
            
            // Check if the role is set correctly
            if ($admin->role !== 'admin') {
                $this->warn('Admin role is incorrect! Fixing...');
                $admin->role = 'admin';
                $admin->save();
                $this->info('Admin role fixed successfully!');
            }
            
            // Reset password if requested
            if ($this->option('reset')) {
                $admin->password = Hash::make('admin123');
                $admin->save();
                $this->info('Admin password reset to "admin123"');
            }
            
            // Verify isAdmin method works
            if ($admin->isAdmin()) {
                $this->info('isAdmin() method working correctly.');
            } else {
                $this->error('isAdmin() method NOT working! This should not happen if role is set correctly.');
            }
        }
        
        // Verify database column type
        try {
            $columnType = DB::connection()->getDoctrineSchemaManager()
                ->listTableColumns('users')['role']->getType()->getName();
            
            $this->info('Role column type: ' . $columnType);
            
            if ($columnType !== 'string') {
                $this->warn('Role column is not a string type. This might cause issues.');
            }
        } catch (\Exception $e) {
            $this->warn('Could not check column type: ' . $e->getMessage());
        }
        
        $this->info('');
        $this->info('Admin access verification complete!');
        $this->info('Admin login: admin@example.com');
        $this->info('Admin password: admin123');
        
        return 0;
    }
} 