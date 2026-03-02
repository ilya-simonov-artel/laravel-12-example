<?php

namespace App\Tests;

use RonasIT\Support\Testing\ModelTestState;
use App\Models\Company;
use PHPUnit\Framework\Attributes\DataProvider;

class CompanyTest extends TestCase
{
    protected static ModelTestState $companyState;

    public function setUp(): void
    {
        parent::setUp();

        self::$companyState ??= new ModelTestState(Company::class);
    }

    public function testCreate()
    {
        $data = $this->getJsonFixture('create_company_request');
        $payload = $data[0] ?? [];

        $response = $this->actingAs($this->user)->json('post', '/api/companies', $payload);

        $response->assertCreated();

        $this->assertEqualsFixture('create_company_response', $response->json());

        self::$companyState->assertChangesEqualsFixture('create_company_state');
    }

    public function testCreateNoAuth()
    {
        $data = $this->getJsonFixture('create_company_request');
        $payload = $data[0] ?? [];

        $response = $this->json('post', '/api/companies', $payload);

        $response->assertUnauthorized();
    }

    public function testUpdate()
    {
        $data = $this->getJsonFixture('update_company_request');
        $payload = $data[0] ?? [];

        $response = $this->actingAs($this->user)->json('put', '/api/companies/1', $payload);

        $response->assertNoContent();

        self::$companyState->assertChangesEqualsFixture('update_company_state');
    }

    public function testUpdateNotExists()
    {
        $data = $this->getJsonFixture('update_company_request');
        $payload = $data[0] ?? [];

        $response = $this->actingAs($this->user)->json('put', '/api/companies/0', $payload);

        $response->assertNotFound();

        self::$companyState->assertNotChanged();
    }

    public function testUpdateNoAuth()
    {
        $data = $this->getJsonFixture('update_company_request');
        $payload = $data[0] ?? [];

        $response = $this->json('put', '/api/companies/1', $payload);

        $response->assertUnauthorized();

        self::$companyState->assertNotChanged();
    }

    public function testDelete()
    {
        $response = $this->actingAs($this->user)->json('delete', '/api/companies/1');

        $response->assertNoContent();

        self::$companyState->assertChangesEqualsFixture('delete_company_state');
    }

    public function testDeleteNotExists()
    {
        $response = $this->actingAs($this->user)->json('delete', '/api/companies/0');

        $response->assertNotFound();

        self::$companyState->assertNotChanged();
    }

    public function testDeleteNoAuth()
    {
        $response = $this->json('delete', '/api/companies/1');

        $response->assertUnauthorized();
    }

    public function testGet()
    {
        $response = $this->actingAs($this->user)->json('get', '/api/companies/1');

        $response->assertOk();

        $this->assertEqualsFixture('get_company', $response->json());
    }

    public function testGetNotExists()
    {
        $response = $this->actingAs($this->user)->json('get', '/api/companies/0');

        $response->assertNotFound();
    }

    public function testGetNoAuth()
    {
        $response = $this->json('get', '/api/companies/1');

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
        $response = $this->actingAs($this->user)->json('get', '/api/companies', $filter);

        $response->assertOk();

        $this->assertEqualsFixture($fixture, $response->json());
    }

    public function testSearchNoAuth()
    {
        $response = $this->json('get', '/api/companies');

        $response->assertUnauthorized();
    }
}
