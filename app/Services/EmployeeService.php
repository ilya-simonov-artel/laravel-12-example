<?php

namespace App\Services;

use App\Repositories\EmployeeRepository;
use Illuminate\Support\Arr;
use RonasIT\Support\Services\EntityService;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @mixin EmployeeRepository
 * @property EmployeeRepository $repository
 */
class EmployeeService extends EntityService
{
    public function __construct()
    {
        $this->setRepository(EmployeeRepository::class);
    }

    public function getEmployeesPageData(array $requestData = []): array
    {
        $filters = array_merge($requestData, ['per_page' => 10, 'with' => ['company']]);

        if (array_key_exists('desc', $filters)) {
            $filters['desc'] = filter_var($filters['desc'], FILTER_VALIDATE_BOOLEAN);
        }

        if (empty($filters['order_by'])) {
            unset($filters['order_by'], $filters['desc']);
        }

        $result = $this->search($filters);
        $employees = \App\Http\Resources\Employee\EmployeeResource::collection($result->items())->resolve();

        $orderBy = $requestData['order_by'] ?? null;
        $desc = filter_var($requestData['desc'] ?? false, FILTER_VALIDATE_BOOLEAN);

        return [
            'employees' => $employees,
            'pagination' => [
                'current_page' => $result->currentPage(),
                'last_page' => $result->lastPage(),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
            ],
            'sort' => [
                'field' => $orderBy ?: null,
                'direction' => $orderBy ? ($desc ? 'desc' : 'asc') : null,
            ],
        ];
    }

    public function search(array $filters = []): LengthAwarePaginator
    {
        return $this
            ->with(Arr::get($filters, 'with', []))
            ->withCount(Arr::get($filters, 'with_count', []))
            ->searchQuery($filters)
            ->filterByQuery(['id', 'name', 'created_at', 'updated_at'])
            ->getSearchResults();
    }
}
