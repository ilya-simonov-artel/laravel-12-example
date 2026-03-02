<?php

namespace App\Http\Requests\Employee;

use App\Http\Requests\Request;
use App\Services\EmployeeService;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UpdateEmployeeRequest extends Request
{
    public function rules(): array
    {
        return [
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => [
                'sometimes',
                'email',
                'max:255',
                Rule::unique('employees', 'email')->ignore($this->route('id')),
            ],
            'company_id' => 'sometimes|integer|exists:companies,id',
        ];
    }

    public function validateResolved(): void
    {
        parent::validateResolved();

        $service = app(EmployeeService::class);

        if (!$service->exists($this->route('id'))) {
            throw new NotFoundHttpException(__('validation.exceptions.not_found', ['entity' => 'Employee']));
        }
    }
}
