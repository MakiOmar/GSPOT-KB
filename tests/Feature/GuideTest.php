<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndUsersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuideTest extends TestCase
{
    use RefreshDatabase;

    private function userWithEmail(string $email): User
    {
        $this->seed(RolesAndUsersSeeder::class);

        return User::query()->where('email', $email)->firstOrFail();
    }

    public function test_guest_is_redirected_to_agent_login(): void
    {
        $this->get('/guide')->assertRedirect(route('filament.agent.auth.login'));
    }

    public function test_agent_sees_guide_home_and_section_in_arabic_rtl(): void
    {
        $agent = $this->userWithEmail('agent@gamesspot.local');

        $this->actingAs($agent)
            ->get('/guide')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('noindex', false)
            ->assertSee('ابدأ من هنا');

        $this->actingAs($agent)->get('/guide/agent-search')->assertOk();
    }

    public function test_manager_and_leader_can_open_admin_pages_of_the_guide(): void
    {
        $manager = $this->userWithEmail('manager@gamesspot.local');
        $leader = User::query()->where('email', 'leader@gamesspot.local')->firstOrFail();

        $this->actingAs($manager)->get('/guide/admin-articles')->assertOk();
        $this->actingAs($leader)->get('/guide/admin-analytics')->assertOk();
    }

    public function test_unknown_page_returns_404(): void
    {
        $agent = $this->userWithEmail('agent@gamesspot.local');

        $this->actingAs($agent)->get('/guide/does-not-exist')->assertNotFound();
        $this->actingAs($agent)->get('/guide/..%2F..%2F.env')->assertNotFound();
    }

    public function test_user_without_a_staff_role_is_forbidden(): void
    {
        $this->seed(RolesAndUsersSeeder::class);
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get('/guide')->assertForbidden();
    }

    public function test_every_registered_page_renders(): void
    {
        $agent = $this->userWithEmail('agent@gamesspot.local');

        foreach (array_keys(config('guide.pages')) as $slug) {
            $this->actingAs($agent)->get('/guide/'.$slug)->assertOk();
        }
    }

    public function test_every_screenshot_used_in_pages_exists(): void
    {
        $missing = [];

        foreach (glob(resource_path('views/guide/pages/*.blade.php')) as $view) {
            preg_match_all('/<x-guide\.shot\s+file="([^"]+)"/', file_get_contents($view), $matches);

            foreach ($matches[1] as $file) {
                if (! is_file(public_path('img/guide/'.$file))) {
                    $missing[] = basename($view).' → '.$file;
                }
            }
        }

        $this->assertSame([], $missing);
    }

    public function test_registered_pages_have_a_view_and_every_view_is_registered(): void
    {
        $slugs = array_keys(config('guide.pages'));
        $views = array_map(fn (string $path) => basename($path, '.blade.php'), glob(resource_path('views/guide/pages/*.blade.php')));

        sort($slugs);
        sort($views);

        $this->assertSame($slugs, $views);
    }
}
