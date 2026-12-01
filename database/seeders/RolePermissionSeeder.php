<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'messenger.view',
            'message.send',
            'message.delete',
            'conversation.create',
            'group.create',
            'group.manage',
            'attachment.send',
            'users.view',
            'users.manage',
            'roles.manage',
            'branches.manage',
            'audit.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $roles = [
            'Super Admin',
            'Admin Pusat',
            'IT Cabang',
            'Admin Cabang',
            'Pegawai',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        // SUPER ADMIN
        Role::findByName('Super Admin')
            ->syncPermissions($permissions);

        // ADMIN PUSAT
        Role::findByName('Admin Pusat')
            ->syncPermissions([
                'dashboard.view',
                'messenger.view',
                'message.send',
                'message.delete',
                'conversation.create',
                'group.create',
                'group.manage',
                'attachment.send',
                'users.view',
                'users.manage',
                'audit.view',
            ]);

        // IT CABANG
        Role::findByName('IT Cabang')
            ->syncPermissions([
                'dashboard.view',
                'messenger.view',
                'message.send',
                'conversation.create',
                'group.create',
                'attachment.send',
                'users.view',
            ]);

        // ADMIN CABANG
        Role::findByName('Admin Cabang')
            ->syncPermissions([
                'dashboard.view',
                'messenger.view',
                'message.send',
                'conversation.create',
                'group.create',
                'attachment.send',
                'users.view',
            ]);

        // PEGAWAI
        Role::findByName('Pegawai')
            ->syncPermissions([
                'dashboard.view',
                'messenger.view',
                'message.send',
                'conversation.create',
                'attachment.send',
            ]);

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }
}
