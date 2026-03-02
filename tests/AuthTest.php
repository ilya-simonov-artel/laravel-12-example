<?php

namespace App\Tests;

use App\Models\User;
use App\Tests\Support\Traits\AuthTestTrait;
use RonasIT\Support\Testing\ModelTestState;

class AuthTest extends TestCase
{
    use AuthTestTrait;

    protected static array $users;

    protected static ModelTestState $userState;

    public function setUp(): void
    {
        TestCase::setUp();

        self::$users ??= $this->getJsonFixture('users');
        self::$userState ??= new ModelTestState(User::class);
    }

    public function testLoginWebSuccess()
    {
        $user = User::where('email', '=', self::$users[1]['email'])->first();

        $response = $this->post('/login', [
            'email' => self::$users[1]['email'],
            'password' => self::$users[1]['password'],
        ]);

        $response->assertRedirect('/companies');
        $this->assertAuthenticatedAs($user);
    }

    public function testLoginWebFail()
    {
        $response = $this->post('/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpass',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function testLogoutWeb()
    {
        $user = User::where('email', '=', self::$users[1]['email'])->first();

        $response = $this->post('/login', [
            'email' => self::$users[1]['email'],
            'password' => self::$users[1]['password'],
        ]);

        $response->assertRedirect('/companies');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }
}
