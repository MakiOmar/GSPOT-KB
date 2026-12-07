<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndUsersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KbAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_team_leader_can_view_analytics(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        $leader = User::query()->where('email', 'leader@gamesspot.local')->firstOrFail();
        $agent = User::query()->where('email', 'agent@gamesspot.local')->firstOrFail();

        $this->assertTrue($leader->canViewAnalytics());
        $this->assertFalse($agent->canViewAnalytics());
        $this->assertFalse($agent->canManageKb());
    }
}
