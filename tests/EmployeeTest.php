<?php

namespace App\Tests;

use RonasIT\Support\Testing\ModelTestState;
use App\Models\Employee;
use PHPUnit\Framework\Attributes\DataProvider;

class EmployeeTest extends TestCase
{
    protected static ModelTestState $employeeState;

    public function setUp(): void
    {
        parent::setUp();

        self::$employeeState ??= new ModelTestState(Employee::class);
    }

    public function testCreate()
    {
        $data = $this->getJsonFixture('create_employee_request');
        $payload = $data[0] ?? [];

        $response = $this->actingAs($this->user)->json('post', '/api/employees', $payload);

        $response->assertCreated();

        $this->assertEqualsFixture('create_employee_response', $response->json());

        self::$employeeState->assertChangesEqualsFixture('create_employee_state');
    }

    public function testCreateNoAuth()
    {
        $data = $this->getJsonFixture('create_employee_request');
        $payload = $data[0] ?? [];

        $response = $this->json('post', '/api/employees', $payload);

        $response->assertUnauthorized();
    }

    public function testUpdate()
    {
        $data = $this->getJsonFixture('update_employee_request');
        $payload = $data[0] ?? [];

        $response = $this->actingAs($this->user)->json('put', '/api/employees/1', $payload);

        $response->assertNoContent();

        self::$employeeState->assertChangesEqualsFixture('update_employee_state');
    }

    public function testUpdateNotExists()
    {
        $data = $this->getJsonFixture('update_employee_request');
        $payload = $data[0] ?? [];

        $response = $this->actingAs($this->user)->json('put', '/api/employees/0', $payload);

        $response->assertNotFound();

        self::$employeeState->assertNotChanged();
    }

    public function testUpdateNoAuth()
    {
        $data = $this->getJsonFixture('update_employee_request');
        $payload = $data[0] ?? [];

        $response = $this->json('put', '/api/employees/1', $payload);

        $response->assertUnauthorized();

        self::$employeeState->assertNotChanged();
    }

    public function testDelete()
    {
        $response = $this->actingAs($this->user)->json('delete', '/api/employees/1');

        $response->assertNoContent();

        self::$employeeState->assertChangesEqualsFixture('delete_employee_state');
    }

    public function testDeleteNotExists()
    {
        $response = $this->actingAs($this->user)->json('delete', '/api/employees/0');

        $response->assertNotFound();

        self::$employeeState->assertNotChanged();
    }

    public function testDeleteNoAuth()
    {
        $response = $this->json('delete', '/api/employees/1');

        $response->assertUnauthorized();
    }

    public function testGet()
    {
        $response = $this->actingAs($this->user)->json('get', '/api/employees/1');

        $response->assertOk();

        $this->assertEqualsFixture('get_employee', $response->json());
    }

    public function testGetNotExists()
    {
        $response = $this->actingAs($this->user)->json('get', '/api/employees/0');

        $response->assertNotFound();
    }

    public function testGetNoAuth()
    {
        $response = $this->json('get', '/api/employees/1');

        $response->assertUnauthorized();
    }

    public static function getSearchFilters(): array
    {
        return [
            [
                'filter' => ['all' => 1],
                'fixture' => 'search_all',
            ],
            [
                'filter' => [
                    'page' => 2,
                    'per_page' => 2,
                ],
                'fixture' => 'search_by_page_per_page',
            ],
        ];
    }

    #[DataProvider('getSearchFilters')]
    public function testSearch(array $filter, string $fixture)
    {
        $response = $this->actingAs($this->user)->json('get', '/api/employees', $filter);

        $response->assertOk();

        $this->assertEqualsFixture($fixture, $response->json());
    }

    public function testSearchNoAuth()
    {
        $response = $this->json('get', '/api/employees');

        $response->assertUnauthorized();
    }
}
