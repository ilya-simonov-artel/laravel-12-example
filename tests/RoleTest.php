<?php

namespace App\Tests;

use App\Services\RoleService;
use PHPUnit\Framework\Attributes\DataProvider;
use App\Tests\Support\DataProviders\RoleTestDataProviderTrait;

class RoleTest extends TestCase
{
    use RoleTestDataProviderTrait;

    #[DataProvider('getSearchFilters')]
    public function testSearch(array $filter, string $fixture)
    {
        $results = app(RoleService::class)->search($filter);

        $this->assertEqualsFixture($fixture, $results->jsonSerialize());
    }
}
