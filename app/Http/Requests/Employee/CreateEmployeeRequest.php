<?php

namespace App\Http\Requests\Employee;

use App\Http\Requests\Request;

class CreateEmployeeRequest extends Request
{
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email',
            'company_id' => 'required|integer|exists:companies,id',
        ];
    }
}
