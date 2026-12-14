<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class FilamentLoginUrlTest extends TestCase
{
    public function test_forced_root_url_includes_wamp_subdirectory(): void
    {
        config(['app.url' => 'http://localhost/gamesspot-kb/public']);
        URL::forceRootUrl(config('app.url'));

        $this->assertSame(
            'http://localhost/gamesspot-kb/public/livewire-test',
            url('livewire-test')
        );
    }

    public function test_agent_login_page_loads(): void
    {
        // phpunit APP_URL is http://localhost (no subdirectory) — page must still render.
        $this->get('/agent/login')->assertOk();
    }

    public function test_login_pages_do_not_show_seed_credentials(): void
    {
        $this->get('/agent/login')
            ->assertOk()
            ->assertDontSee('agent@gamesspot.local')
            ->assertDontSee('كلمة المرور: password')
            ->assertSee('دخول الموظفين', false);

        $this->get('/admin/login')
            ->assertOk()
            ->assertDontSee('admin@gamesspot.local')
            ->assertDontSee('manager@gamesspot.local')
            ->assertSee('دخول الإدارة', false);
    }

    public function test_agent_login_links_to_registration(): void
    {
        $this->get('/agent/login')
            ->assertOk()
            ->assertSee('/agent/register', false);
    }
}
