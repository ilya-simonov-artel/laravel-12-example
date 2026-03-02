<?php

namespace App\Tests;

use App\Tests\Support\Traits\AuthTestTrait;
use RonasIT\Support\Testing\ModelTestState;

class PagesTest extends TestCase
{
    use AuthTestTrait;

    protected static array $users;

    protected static ModelTestState $userState;

    public function setUp(): void
    {
        TestCase::setUp();
    }

    public function testShowCompanyPageForLoggedUser()
    {
        $this->actingAs($this->admin)->get('/companies')
            ->assertStatus(200);
    }

    public function testShowCompanyPageForNotLoggedUser() {
        $this->get('/companies')->assertRedirect('/login');
    }

    public function testNotShowLoginPageForLoggedUser() {
        $this->actingAs($this->admin)->get('/login')
            ->assertRedirect('/companies');
    }

    public function testNotShowSwaggerPageForNonAdmin()
    {
        $this->actingAs($this->user)->get('/swagger-documentation')
            ->assertStatus(302)
            ->assertRedirect('/');
    }

    public function testNotShowSwaggerPageForNotLoggedUser()
    {
        $this->get('/swagger-documentation')
            ->assertStatus(302)
            ->assertRedirect('/login');
    }
}
