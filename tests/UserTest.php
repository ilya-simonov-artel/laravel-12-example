<?php

namespace App\Tests;

use App\Models\User;
use App\Tests\Support\Traits\AuthTestTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use RonasIT\Support\Testing\ModelTestState;
use App\Tests\Support\DataProviders\UserTestDataProviderTrait;

class UserTest extends TestCase
{
    use AuthTestTrait, UserTestDataProviderTrait;

    private const string TEST_URL = '/api/users';

    protected static ModelTestState $userState;

    public function setUp(): void
    {
        parent::setUp();

        self::$userState ??= new ModelTestState(User::class);
    }

    public function testUpdate()
    {
        $data = $this->getJsonFixture('update_user');

        $response = $this->actingAs($this->admin)->json('put', self::TEST_URL.'/2', $data);

        $response->assertNoContent();

        self::$userState->assertChangesEqualsFixture('user_updated_users_state');
    }

    public function testUpdateByUser()
    {
        $data = $this->getJsonFixture('update_user');

        $response = $this->actingAs($this->user)->json('put', self::TEST_URL.'/2', $data);

        $response->assertForbidden();
    }

    public function testUpdateWithEmailOfAnotherUser()
    {
        $response = $this->actingAs($this->admin)->json('put', self::TEST_URL.'/2', [
            'email' => 'admin@example.com',
        ]);

        $response->assertUnprocessable();

        self::$userState->assertNotChanged();
    }

    public function testUpdateNotExists()
    {
        $data = $this->getJsonFixture('update_user');

        $response = $this->actingAs($this->admin)->json('put', self::TEST_URL.'/0', $data);

        $response->assertNotFound();
    }

    public function testUpdateNoAuth()
    {
        $data = $this->getJsonFixture('update_user');

        $response = $this->json('put', self::TEST_URL.'/1', $data);

        $response->assertUnauthorized();

        self::$userState->assertNotChanged();
    }

    public function testUpdateProfile()
    {
        $data = $this->getJsonFixture('update_user');

        $response = $this->actingAs($this->admin)->json('put', '/api/profile', $data);

        $response->assertNoContent();

        self::$userState->assertChangesEqualsFixture('profile_updated_users_state');
    }

    public function testUpdateProfileWithPassword()
    {
        $data = $this->getJsonFixture('update_profile_with_password');

        $response = $this->actingAs($this->user)->json('put', '/api/profile', $data);

        $response->assertNoContent();
    }

    public function testUpdateProfileWithPasswordEmptyOldPassword()
    {
        $data = $this->getJsonFixture('update_profile_with_password_without_old');

        $response = $this->actingAs($this->user)->json('put', '/api/profile', $data);

        $response->assertUnprocessable();
    }

    public function testUpdateProfileWithPasswordWrongOldPassword()
    {
        $data = $this->getJsonFixture('update_profile_with_password_with_wrong_old');

        $response = $this->actingAs($this->user)->json('put', '/api/profile', $data);

        $response->assertUnprocessable();
    }

    public function testUpdateProfileNoAuth()
    {
        $data = $this->getJsonFixture('update_user');

        $response = $this->json('put', '/api/profile', $data);

        $response->assertUnauthorized();

        self::$userState->assertNotChanged();
    }

    public function testGetProfile()
    {
        $response = $this->actingAs($this->admin)->json('get', '/api/profile', [
            'with' => User::ELOQUENT_RELATIONS
        ]);

        $response->assertOk();

        $this->assertEqualsFixture('get_user', $response->json());
    }

    public function testGet()
    {
        $response = $this->actingAs($this->admin)->json('get', self::TEST_URL.'/1', [
            'with' => User::ELOQUENT_RELATIONS
        ]);

        $response->assertOk();

        $this->assertEqualsFixture('get_user', $response->json());
    }

    public function testGetNotExists()
    {
        $response = $this->actingAs($this->admin)->json('get', self::TEST_URL.'/0');

        $response->assertNotFound();
    }

    #[DataProvider('getSearchFilters')]
    public function testSearch(array $filter, string $fixture)
    {
        $response = $this->actingAs($this->admin)->json('get', self::TEST_URL, $filter);

        $response->assertOk();

        $this->assertEqualsFixture($fixture, $response->json());
    }
}
