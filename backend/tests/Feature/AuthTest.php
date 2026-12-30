<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_berhasil_dan_mendapat_token(): void
    {
        $this->postJson('/api/login', [
            'email' => 'admin.ti@stash.test',
            'password' => 'password',
        ])
            ->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'email', 'role']]);
    }

    public function test_password_salah_mendapat_401(): void
    {
        $this->postJson('/api/login', [
            'email' => 'admin.ti@stash.test',
            'password' => 'salah',
        ])->assertStatus(401)->assertJsonStructure(['message']);
    }

    public function test_input_kosong_mendapat_422(): void
    {
        $this->postJson('/api/login', [])
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['email', 'password']]);
    }

    public function test_tanpa_token_mendapat_401_dengan_format_json(): void
    {
        $this->getJson('/api/me')
            ->assertStatus(401)
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_logout_menghapus_token(): void
    {
        $login = $this->postJson('/api/login', [
            'email' => 'admin.ti@stash.test',
            'password' => 'password',
        ]);

        $this->withToken($login->json('token'))
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
