<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create or get permissions
        $edit = Permission::firstOrCreate(['name' => 'edit tasks', 'guard_name' => 'web']);
        $delete = Permission::firstOrCreate(['name' => 'delete tasks', 'guard_name' => 'web']);
        $publish = Permission::firstOrCreate(['name' => 'publish tasks', 'guard_name' => 'web']);
        $unpublish = Permission::firstOrCreate(['name' => 'unpublish tasks', 'guard_name' => 'web']);

        // Create roles and assign existing permissions
        $manager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $manager->givePermissionTo([$edit, $delete]);

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo(Permission::all());

        // Create demo users
        $user1 = User::factory()->create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
        ]);
        $user1->assignRole($manager);

        $user2 = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);
        $user2->assignRole($admin);
    }
}
