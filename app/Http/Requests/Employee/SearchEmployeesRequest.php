<?php

namespace App\Http\Requests\Employee;

use App\Http\Requests\Request;

class SearchEmployeesRequest extends Request
{
    public function rules(): array
    {
        return [
            'page' => 'integer',
            'per_page' => 'integer',
            'order_by' => 'string',
            'desc' => 'boolean',
            'all' => 'boolean',
            'with' => 'array',
            'query' => 'string|nullable',
            'with.*' => 'string',
        ];
    }
}