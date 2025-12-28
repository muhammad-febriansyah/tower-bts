<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Permission::truncate();
        Role::truncate();
        DB::table('permission_role')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Permissions
        $permissions = [
            // User Management
            ['name' => 'users.view', 'display_name' => 'Lihat Pengguna', 'group' => 'Manajemen Pengguna'],
            ['name' => 'users.create', 'display_name' => 'Tambah Pengguna', 'group' => 'Manajemen Pengguna'],
            ['name' => 'users.update', 'display_name' => 'Edit Pengguna', 'group' => 'Manajemen Pengguna'],
            ['name' => 'users.delete', 'display_name' => 'Hapus Pengguna', 'group' => 'Manajemen Pengguna'],

            // Site Management
            ['name' => 'sites.view', 'display_name' => 'Lihat Site', 'group' => 'Manajemen Site'],
            ['name' => 'sites.create', 'display_name' => 'Tambah Site', 'group' => 'Manajemen Site'],
            ['name' => 'sites.update', 'display_name' => 'Edit Site', 'group' => 'Manajemen Site'],
            ['name' => 'sites.delete', 'display_name' => 'Hapus Site', 'group' => 'Manajemen Site'],

            // Trouble Tickets
            ['name' => 'tickets.view', 'display_name' => 'Lihat Tiket', 'group' => 'Trouble Ticket'],
            ['name' => 'tickets.create', 'display_name' => 'Buat Tiket', 'group' => 'Trouble Ticket'],
            ['name' => 'tickets.update', 'display_name' => 'Update Tiket', 'group' => 'Trouble Ticket'],
            ['name' => 'tickets.delete', 'display_name' => 'Hapus Tiket', 'group' => 'Trouble Ticket'],
            ['name' => 'tickets.assign', 'display_name' => 'Assign Tiket', 'group' => 'Trouble Ticket'],
            ['name' => 'tickets.export', 'display_name' => 'Export Tiket', 'group' => 'Trouble Ticket'],

            // Budget Management
            ['name' => 'budget.view', 'display_name' => 'Lihat Budget', 'group' => 'Manajemen Budget'],
            ['name' => 'budget.create', 'display_name' => 'Buat Request Budget', 'group' => 'Manajemen Budget'],
            ['name' => 'budget.update', 'display_name' => 'Edit Budget', 'group' => 'Manajemen Budget'],
            ['name' => 'budget.delete', 'display_name' => 'Hapus Budget', 'group' => 'Manajemen Budget'],
            ['name' => 'budget.review', 'display_name' => 'Review Budget', 'group' => 'Manajemen Budget'],
            ['name' => 'budget.approve', 'display_name' => 'Approve/Reject Budget', 'group' => 'Manajemen Budget'],
            ['name' => 'budget.transfer', 'display_name' => 'Transfer Budget', 'group' => 'Manajemen Budget'],

            // MBP (Mobile Backup Power)
            ['name' => 'mbp.view', 'display_name' => 'Lihat Permintaan MBP', 'group' => 'Manajemen MBP'],
            ['name' => 'mbp.create', 'display_name' => 'Buat Permintaan MBP', 'group' => 'Manajemen MBP'],
            ['name' => 'mbp.update', 'display_name' => 'Update MBP', 'group' => 'Manajemen MBP'],
            ['name' => 'mbp.delete', 'display_name' => 'Hapus MBP', 'group' => 'Manajemen MBP'],
            ['name' => 'mbp.assign', 'display_name' => 'Assign MBP', 'group' => 'Manajemen MBP'],

            // Special Teams
            ['name' => 'special-teams.view', 'display_name' => 'Lihat Tim Khusus', 'group' => 'Tim Khusus'],
            ['name' => 'special-teams.create', 'display_name' => 'Buat Tim Khusus', 'group' => 'Tim Khusus'],
            ['name' => 'special-teams.update', 'display_name' => 'Edit Tim Khusus', 'group' => 'Tim Khusus'],
            ['name' => 'special-teams.delete', 'display_name' => 'Hapus Tim Khusus', 'group' => 'Tim Khusus'],
            ['name' => 'special-teams.assign', 'display_name' => 'Assign Tim Khusus', 'group' => 'Tim Khusus'],

            // Reports
            ['name' => 'reports.view', 'display_name' => 'Lihat Laporan', 'group' => 'Laporan'],
            ['name' => 'reports.export', 'display_name' => 'Export Laporan', 'group' => 'Laporan'],

            // Settings
            ['name' => 'settings.view', 'display_name' => 'Lihat Pengaturan', 'group' => 'Pengaturan'],
            ['name' => 'settings.update', 'display_name' => 'Edit Pengaturan', 'group' => 'Pengaturan'],

            // Roles & Permissions
            ['name' => 'roles.view', 'display_name' => 'Lihat Role', 'group' => 'Role & Permission'],
            ['name' => 'roles.create', 'display_name' => 'Buat Role', 'group' => 'Role & Permission'],
            ['name' => 'roles.update', 'display_name' => 'Edit Role', 'group' => 'Role & Permission'],
            ['name' => 'roles.delete', 'display_name' => 'Hapus Role', 'group' => 'Role & Permission'],
            ['name' => 'permissions.manage', 'display_name' => 'Kelola Permission', 'group' => 'Role & Permission'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Create Roles with Permissions
        $this->createAdminRole();
        $this->createHdRssRole();
        $this->createRssRole();
        $this->createManagerRole();
        $this->createEngineerRole();
        $this->createMitraRole();
    }

    private function createAdminRole()
    {
        $role = Role::create([
            'name' => 'admin',
            'display_name' => 'Administrator',
            'description' => 'Has full access to the system',
            'is_active' => true,
        ]);

        // Admin has all permissions
        $role->permissions()->attach(Permission::all());
    }

    private function createHdRssRole()
    {
        $role = Role::create([
            'name' => 'hd_rss',
            'display_name' => 'Help Desk RSS',
            'description' => 'Can create and manage tickets and MBP requests',
            'is_active' => true,
        ]);

        $permissions = Permission::whereIn('name', [
            'tickets.view', 'tickets.create', 'tickets.assign', 'tickets.export',
            'mbp.view', 'mbp.create', 'mbp.assign',
            'sites.view',
            'budget.view',
        ])->get();

        $role->permissions()->attach($permissions);
    }

    private function createRssRole()
    {
        $role = Role::create([
            'name' => 'rss',
            'display_name' => 'RSS',
            'description' => 'Can manage tickets and review budgets',
            'is_active' => true,
        ]);

        $permissions = Permission::whereIn('name', [
            'tickets.view', 'tickets.assign',
            'budget.view', 'budget.review', 'budget.approve', 'budget.transfer',
            'sites.view',
        ])->get();

        $role->permissions()->attach($permissions);
    }

    private function createManagerRole()
    {
        $role = Role::create([
            'name' => 'manager_operasional_rss',
            'display_name' => 'Manager Operasional RSS',
            'description' => 'Can manage operations and assign special teams',
            'is_active' => true,
        ]);

        $permissions = Permission::whereIn('name', [
            'tickets.view', 'tickets.assign',
            'budget.view', 'budget.review', 'budget.approve', 'budget.transfer',
            'special-teams.view', 'special-teams.assign',
            'sites.view',
            'reports.view',
        ])->get();

        $role->permissions()->attach($permissions);
    }

    private function createEngineerRole()
    {
        $role = Role::create([
            'name' => 'engineer',
            'display_name' => 'Engineer',
            'description' => 'Field engineer who handles tickets',
            'is_active' => true,
        ]);

        $permissions = Permission::whereIn('name', [
            'tickets.view', 'tickets.update',
            'budget.view', 'budget.create',
            'mbp.view', 'mbp.update',
            'sites.view',
        ])->get();

        $role->permissions()->attach($permissions);
    }

    private function createMitraRole()
    {
        $role = Role::create([
            'name' => 'mitra',
            'display_name' => 'Mitra',
            'description' => 'Partner/contractor who handles tickets',
            'is_active' => true,
        ]);

        $permissions = Permission::whereIn('name', [
            'tickets.view', 'tickets.update',
            'budget.view', 'budget.create',
            'mbp.view', 'mbp.update',
            'sites.view',
        ])->get();

        $role->permissions()->attach($permissions);
    }
}
