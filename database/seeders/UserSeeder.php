<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = \App\Models\Role::pluck('id', 'name')->toArray();

        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@towerbts.com',
            'password' => Hash::make('password'),
            'imei' => '123456789012345',
            'role' => 'admin',
            'role_id' => $roles['admin'] ?? null,
            'no_hp' => '081234567890',
            'area_kerja' => 'Head Office',
            'is_active' => true,
        ]);

        // Manager Operasional RSS
        User::create([
            'name' => 'Manager Operasional RSS',
            'email' => 'manager@towerbts.com',
            'password' => Hash::make('password'),
            'imei' => '123456789012346',
            'role' => 'manager_operasional_rss',
            'role_id' => $roles['manager_operasional_rss'] ?? null,
            'no_hp' => '081234567891',
            'area_kerja' => 'Jakarta',
            'is_active' => true,
        ]);

        // RSS (Regional Support Supervisor)
        User::create([
            'name' => 'RSS',
            'email' => 'rss@towerbts.com',
            'password' => Hash::make('password'),
            'imei' => '123456789012348',
            'role' => 'rss',
            'role_id' => $roles['rss'] ?? null,
            'no_hp' => '081234567893',
            'area_kerja' => 'Jakarta',
            'is_active' => true,
        ]);

        // HD RSS (Help Desk RSS)
        User::create([
            'name' => 'Help Desk RSS',
            'email' => 'hdrss@towerbts.com',
            'password' => Hash::make('password'),
            'imei' => '123456789012351',
            'role' => 'hd_rss',
            'role_id' => $roles['hd_rss'] ?? null,
            'no_hp' => '081234567896',
            'area_kerja' => 'Head Office',
            'is_active' => true,
        ]);

        // Engineer
        User::create([
            'name' => 'Engineer',
            'email' => 'engineer@towerbts.com',
            'password' => Hash::make('password'),
            'imei' => '123456789012353',
            'role' => 'engineer',
            'role_id' => $roles['engineer'] ?? null,
            'no_hp' => '081234567898',
            'area_kerja' => 'Jakarta',
            'is_active' => true,
        ]);

        // Mitra (Partner)
        User::create([
            'name' => 'Mitra',
            'email' => 'mitra@towerbts.com',
            'password' => Hash::make('password'),
            'imei' => '123456789012362',
            'role' => 'mitra',
            'role_id' => $roles['mitra'] ?? null,
            'no_hp' => '081234567807',
            'area_kerja' => 'Jakarta',
            'is_active' => true,
        ]);

        $this->command->info('✅ Created 6 users (1 for each role)');
        $this->command->info('📧 Email format: role@towerbts.com');
        $this->command->info('🔑 Default password for all users: password');
        $this->command->info('🔗 Users connected to Role models with permissions');
    }
}
