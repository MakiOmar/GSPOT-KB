<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\UserResource\Pages\ListUsers;
use App\Filament\Auth\Login;
use App\Filament\Auth\Register;
use App\Models\User;
use App\Notifications\AgentRegistrationPendingNotification;
use Database\Seeders\RolesAndUsersSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class AgentRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndUsersSeeder::class);
    }

    public function test_agent_register_page_loads(): void
    {
        $this->get('/agent/register')
            ->assertOk()
            ->assertSee('تسجيل موظف جديد', false)
            ->assertDontSee('gamesspot.local')
            ->assertDontSee('كلمة المرور: password');
    }

    public function test_registration_creates_pending_user_without_signing_in(): void
    {
        Notification::fake();
        Filament::setCurrentPanel(Filament::getPanel('agent'));

        Livewire::test(Register::class)
            ->fillForm([
                'name' => 'موظف منتظر',
                'email' => 'pending.agent@example.com',
                'password' => 'password',
                'passwordConfirmation' => 'password',
            ])
            ->call('register')
            ->assertHasNoFormErrors()
            ->assertRedirect(Filament::getLoginUrl());

        $user = User::query()->where('email', 'pending.agent@example.com')->firstOrFail();

        $this->assertTrue($user->isPendingApproval());
        $this->assertFalse($user->hasAnyRole(['agent', 'admin', 'manager', 'team_leader']));
        $this->assertFalse($user->canAccessPanel(Filament::getPanel('agent')));
        $this->assertGuest();

        Notification::assertSentTo(
            User::query()->where('email', 'admin@gamesspot.local')->firstOrFail(),
            AgentRegistrationPendingNotification::class
        );
    }

    public function test_pending_user_cannot_log_in_to_agent_panel(): void
    {
        $user = User::factory()->pendingApproval()->create([
            'email' => 'waiting@example.com',
            'password' => 'password',
        ]);

        Filament::setCurrentPanel(Filament::getPanel('agent'));

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $user->email,
                'password' => 'password',
            ])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }

    public function test_admin_can_approve_pending_registration(): void
    {
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();
        $pending = User::factory()->pendingApproval()->create([
            'name' => 'بانتظار',
            'email' => 'approve.me@example.com',
            'password' => 'password',
        ]);

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs($admin);

        Livewire::test(ListUsers::class)
            ->callTableAction('approve', $pending);

        $pending->refresh();

        $this->assertTrue($pending->isApproved());
        $this->assertTrue($pending->hasRole('agent'));
        $this->assertTrue($pending->canAccessPanel(Filament::getPanel('agent')));
        $this->assertSame($admin->id, $pending->approved_by);
    }

    public function test_admin_can_reject_pending_registration(): void
    {
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();
        $pending = User::factory()->pendingApproval()->create([
            'email' => 'reject.me@example.com',
            'password' => 'password',
        ]);

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs($admin);

        Livewire::test(ListUsers::class)
            ->callTableAction('reject', $pending);

        $pending->refresh();

        $this->assertTrue($pending->isRejected());
        $this->assertFalse($pending->canAccessPanel(Filament::getPanel('agent')));
    }

    public function test_approved_agent_can_log_in(): void
    {
        $agent = User::query()->where('email', 'agent@gamesspot.local')->firstOrFail();

        Filament::setCurrentPanel(Filament::getPanel('agent'));

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $agent->email,
                'password' => 'password',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect();

        $this->assertAuthenticatedAs($agent);
    }
}
