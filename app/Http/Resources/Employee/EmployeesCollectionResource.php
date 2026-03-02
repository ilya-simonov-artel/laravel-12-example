<?php

namespace App\Http\Resources\Employee;

use Illuminate\Http\Resources\Json\ResourceCollection;

class EmployeesCollectionResource extends ResourceCollection
{
    public $collects = EmployeeResource::class;
}
