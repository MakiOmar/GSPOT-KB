<?php

namespace Tests\Feature;

use App\Models\KbSynonym;
use App\Models\User;
use Database\Seeders\RolesAndUsersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KbSynonymResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_synonym_list_renders_alias_badges(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        KbSynonym::query()->create([
            'term' => 'قفل',
            'aliases' => ['اللعبة مقفولة', 'game locked'],
        ]);

        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/kb-synonyms')
            ->assertOk()
            ->assertSee('قفل')
            ->assertSee('game locked')
            ->assertSee('اللعبة مقفولة');
    }
}
