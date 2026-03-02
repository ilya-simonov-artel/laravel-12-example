<?php

namespace App\Tests\Support\DataProviders;

trait RoleTestDataProviderTrait
{
    use BaseTestDataProviderTrait;

    public static function getSearchFilters(): array
    {
        return [
            [
                'filter' => ['all' => 1],
                'fixture' => 'search_by_all',
            ],
            [
                'filter' => [
                    'page' => 2,
                    'per_page' => 1,
                ],
                'fixture' => 'search_by_page_per',
            ],
            [
                'filter' => ['query' => 'us'],
                'fixture' => 'get_roles_by_name',
            ],
            [
                'filter' => [
                    'desc' => true,
                    'order_by' => 'name',
                ],
                'fixture' => 'get_roles_check_order',
            ],
        ];
    }
}
