<?php

namespace App\Repositories;

use App\Models\Employee;
use RonasIT\Support\Repositories\BaseRepository;

/**
 * @property Employee $model
 */
class EmployeeRepository extends BaseRepository
{
    public function __construct()
    {
        $this->setModel(Employee::class);
    }
}
