<?php

namespace App\Tests\Support\DataProviders;

trait UserTestDataProviderTrait
{
    use BaseTestDataProviderTrait;

    public static function getSearchFilters(): array
    {
        return [
            [
                'filter' => ['all' => 1],
                'fixture' => 'search_by_all_user',
            ],
            [
                'filter' => [
                    'page' => 1,
                    'per_page' => 2,
                ],
                'fixture' => 'search_by_page_per_page_user',
            ],
            [
                'filter' => ['query' => 'Another User'],
                'fixture' => 'get_users_by_name',
            ],
            [
                'filter' => ['query' => 'admin@example.com'],
                'fixture' => 'get_users_by_email',
            ],
            [
                'filter' => ['query' => 'Admin'],
                'fixture' => 'get_users_by_query',
            ],
            [
                'filter' => [
                    'query' => 'Admin',
                    'with' => ['role'],
                    'order_by' => 'created_at',
                    'desc' => false,
                ],
                'fixture' => 'get_users_complex',
            ],
            [
                'filter' => [
                    'desc' => false,
                    'order_by' => 'name',
                ],
                'fixture' => 'get_users_check_order',
            ],
        ];
    }
}
