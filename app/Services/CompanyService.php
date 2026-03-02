<?php

namespace App\Services;

use App\Http\Resources\Company\CompanyListResource;
use App\Repositories\CompanyRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use RonasIT\Support\Services\EntityService;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @mixin CompanyRepository
 * @property CompanyRepository $repository
 */
class CompanyService extends EntityService
{
    public function __construct()
    {
        $this->setRepository(CompanyRepository::class);
    }

    public function getCompaniesPageData(array $requestData = []): array
    {
        $filters = array_merge($requestData, ['per_page' => 10]);

        if (array_key_exists('desc', $filters)) {
            $filters['desc'] = filter_var($filters['desc'], FILTER_VALIDATE_BOOLEAN);
        }

        if (empty($filters['order_by'])) {
            unset($filters['order_by'], $filters['desc']);
        }

        $result = $this->search($filters);
        $companies = CompanyListResource::collection($result->items())->resolve();

        $orderBy = $requestData['order_by'] ?? null;
        $desc = filter_var($requestData['desc'] ?? false, FILTER_VALIDATE_BOOLEAN);

        return [
            'companies' => $companies,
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

    public function find($id): ?Model
    {
        return $this->repository->find($id);
    }
}
