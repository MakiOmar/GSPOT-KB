<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (['kb.view', 'kb.manage', 'kb.approve', 'kb.analytics'] as $permission) {
            Permission::findOrCreate($permission);
        }

        $agent = Role::findOrCreate('agent');
        $agent->syncPermissions(['kb.view']);

        $teamLeader = Role::findOrCreate('team_leader');
        $teamLeader->syncPermissions(['kb.view', 'kb.analytics']);

        $manager = Role::findOrCreate('manager');
        $manager->syncPermissions(['kb.view', 'kb.manage', 'kb.approve', 'kb.analytics']);

        $admin = Role::findOrCreate('admin');
        $admin->syncPermissions(Permission::all());

        $users = [
            ['name' => 'مسؤول النظام', 'email' => 'admin@gamesspot.local', 'role' => 'admin'],
            ['name' => 'مدير الكول سنتر', 'email' => 'manager@gamesspot.local', 'role' => 'manager'],
            ['name' => 'تيم ليدر', 'email' => 'leader@gamesspot.local', 'role' => 'team_leader'],
            ['name' => 'موظف كول سنتر', 'email' => 'agent@gamesspot.local', 'role' => 'agent'],
        ];

        foreach ($users as $row) {
            $user = User::query()->updateOrCreate(
                ['email' => $row['email']],
                [
                    'name' => $row['name'],
                    'password' => Hash::make('password'),
                    'approval_status' => User::APPROVAL_APPROVED,
                    'approved_at' => now(),
                ]
            );
            $user->syncRoles([$row['role']]);
        }
    }
}
