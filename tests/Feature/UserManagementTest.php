<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\UserResource;
use App\Filament\Admin\Resources\UserResource\Pages\CreateUser;
use App\Filament\Admin\Resources\UserResource\Pages\EditUser;
use App\Filament\Admin\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use Database\Seeders\RolesAndUsersSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndUsersSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_only_admin_can_view_user_management(): void
    {
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();
        $manager = User::query()->where('email', 'manager@gamesspot.local')->firstOrFail();

        $this->actingAs($admin);
        $this->assertTrue(UserResource::canViewAny());

        $this->actingAs($manager);
        $this->assertFalse(UserResource::canViewAny());
    }

    public function test_admin_can_list_users(): void
    {
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(ListUsers::class)
            ->assertOk()
            ->assertCanSeeTableRecords(User::query()->get());
    }

    public function test_admin_can_create_a_user_with_a_role(): void
    {
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();
        $agentRole = Role::findByName('agent');

        $this->actingAs($admin);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'موظف جديد',
                'email' => 'new.agent@gamesspot.local',
                'password' => 'password',
                'roles' => [$agentRole->id],
                'approval_status' => User::APPROVAL_APPROVED,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = User::query()->where('email', 'new.agent@gamesspot.local')->firstOrFail();

        $this->assertTrue(Hash::check('password', $created->password));
        $this->assertTrue($created->hasRole('agent'));
        $this->assertTrue($created->isApproved());
        $this->assertTrue($created->canAccessPanel(Filament::getPanel('agent')));
        $this->assertFalse($created->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_created_admin_can_manage_users(): void
    {
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();
        $adminRole = Role::findByName('admin');

        $this->actingAs($admin);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'مسؤول جديد',
                'email' => 'new.admin@gamesspot.local',
                'password' => 'password',
                'roles' => [$adminRole->id],
                'approval_status' => User::APPROVAL_APPROVED,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = User::query()->where('email', 'new.admin@gamesspot.local')->firstOrFail();

        $this->assertTrue($created->hasRole('admin'));
        $this->assertTrue($created->canManageUsers());
        $this->assertTrue($created->canAccessPanel(Filament::getPanel('admin')));

        $this->actingAs($created);
        $this->assertTrue(UserResource::canViewAny());
    }

    public function test_admin_can_change_role_and_password(): void
    {
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();
        $agent = User::query()->where('email', 'agent@gamesspot.local')->firstOrFail();
        $managerRole = Role::findByName('manager');

        $this->actingAs($admin);

        Livewire::test(EditUser::class, ['record' => $agent->getRouteKey()])
            ->fillForm([
                'name' => $agent->name,
                'email' => $agent->email,
                'password' => 'new-secret-pass',
                'roles' => [$managerRole->id],
                'approval_status' => User::APPROVAL_APPROVED,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $agent->refresh();

        $this->assertTrue(Hash::check('new-secret-pass', $agent->password));
        $this->assertTrue($agent->hasRole('manager'));
        $this->assertFalse($agent->hasRole('agent'));
    }

    public function test_admin_cannot_delete_themselves(): void
    {
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();

        $this->actingAs($admin);

        $this->assertFalse(UserResource::canDelete($admin));
    }
}
