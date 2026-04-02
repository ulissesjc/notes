<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->post('/user/store', [
            'email' => 'user1@gmail.com',
            'password' => 'easyPassword',
            'password_confirmation' => 'easyPassword'
        ]);

        $response->assertRedirect('/');

        $this->assertDatabaseHas('users', [
            'email' => 'user1@gmail.com',
        ]);
    }

    public function test_user_cannot_register_with_existing_email()
    {
        User::factory()->create(['email' => 'user1@gmail.com']);

        $response = $this->post('/user/store', [
            'email' => 'user1@gmail.com',
            'password' => 'easyPassword',
            'password_confirmation' => 'easyPassword'
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }

    /**
     * Verifica
     * @return void
     */
    public function test_user_cannot_register_with_wrong_password_confirmation()
    {
        $response = $this->post('/user/store', [
            'email' => 'user1@gmail.com',
            'password' => 'easyPassword',
            'password_confirmation' => 'hardPassword'
        ]);

        $response->assertSessionHasErrors('password_confirmation');
        $this->assertDatabaseMissing('users', ['email' => 'user1@gmail.com']);
    }

    public function test_user_cannot_register_with_empty_values()
    {
        $response = $this->post('/user/store', [
            'email' => '',
            'password' => '',
            'password_confirmation' => ''
        ]);

        $response->assertSessionHasErrors(['email', 'password', 'password_confirmation']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_user_cannot_register_with_invalid_email()
    {
        $response = $this->post('/user/store', [
            'email' => 'emailinvalido',
            'password' => 'easyPassword',
            'password_confirmation' => 'easyPassword'
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_user_cannot_register_with_invalid_password()
    {
        $response = $this->post('/user/store', [
            'email' => 'user1@gmail.com',
            'password' => 123,
            'password_confirmation' => 123
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_user_cannot_register_with_short_password()
    {
        $response = $this->post('/user/store', [
            'email' => 'user1@gmail.com',
            'password' => 'abcd', //menos de 5 caracteres
            'password_confirmation' => 'abcd'
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_user_cannot_register_with_long_password()
    {
        $response = $this->post('/user/store', [
            'email' => 'user1@gmail.com',
            'password' => str_repeat('a', 31),// mais de 30 caracteres
            'password_confirmation' => str_repeat('a', 31),
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }
}
