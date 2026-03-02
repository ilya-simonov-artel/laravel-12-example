<?php
namespace App\Repositories;
use App\Models\Company;
use RonasIT\Support\Repositories\BaseRepository;
use Illuminate\Support\Arr;
/**
 * @property Company $model
 */
class CompanyRepository extends BaseRepository
{
    public function __construct()
    {
        $this->setModel(Company::class);
    }
    public function searchQuery(array $filter = []): self
    {
        // Преобразуем sort_by/sort_order в order_by/desc для базового репозитория
        if (!empty($filter['sort_by'])) {
            $filter['order_by'] = $filter['sort_by'];
        }
        if (!empty($filter['sort_order'])) {
            $filter['desc'] = $filter['sort_order'] === 'desc';
        }
        return parent::searchQuery($filter);
    }
}
