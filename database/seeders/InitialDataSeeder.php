<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@tower-bts.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'no_hp' => '08123456789',
            'is_active' => true,
        ]);

        // Create HD RSS User
        $hdRss = User::create([
            'name' => 'HD RSS User',
            'email' => 'hdrss@tower-bts.com',
            'password' => Hash::make('password'),
            'role' => 'hd_rss',
            'no_hp' => '08123456790',
            'is_active' => true,
        ]);

        // Create Engineer User
        $engineer = User::create([
            'name' => 'Engineer User',
            'email' => 'engineer@tower-bts.com',
            'password' => Hash::make('password'),
            'role' => 'engineer',
            'no_hp' => '08123456791',
            'is_active' => true,
        ]);

        // Link users to roles
        $adminRole = Role::where('name', 'admin')->first();
        $hdRssRole = Role::where('name', 'hd_rss')->first();
        $engineerRole = Role::where('name', 'engineer')->first();

        try {
            if ($adminRole) {
                $admin->update(['role_id' => $adminRole->id]);
            }
            if ($hdRssRole) {
                $hdRss->update(['role_id' => $hdRssRole->id]);
            }
            if ($engineerRole) {
                $engineer->update(['role_id' => $engineerRole->id]);
            }
        } catch (\Exception $e) {
            // role_id column might not exist yet, skip
        }

        $this->command->info('✓ Users created successfully!');
        $this->command->info('  - admin@tower-bts.com / password');
        $this->command->info('  - hdrss@tower-bts.com / password');
        $this->command->info('  - engineer@tower-bts.com / password');
    }
}
