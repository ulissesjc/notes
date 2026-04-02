<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'user1@gmail.com',
            'password' => 'easyPassword',
        ]);
    }

    public function test_user_can_login()
    {
        $response = $this->post('/login', [
            'email' => 'user1@gmail.com',
            'password' => 'easyPassword'
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($this->user);
    }

    public function test_user_cannot_login_with_non_existent_email()
    {
        $response = $this->post('/login', [
            'email' => 'naoexiste@gmail.com',
            'password' => 'easyPassword'
        ]);

        $response->assertSessionHas('error', 'Credenciais inválidas!');
        $this->assertGuest();
    }
    
    public function test_user_cannot_login_with_wrong_password()
    {
        $response = $this->post('/login', [
            'email' => 'user1@gmail.com',
            'password' => 'senhaerrada'
        ]);

        $response->assertSessionHas('error', 'Credenciais inválidas!');
        $this->assertGuest();
    }


}
