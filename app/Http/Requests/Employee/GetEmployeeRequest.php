<?php

namespace App\Http\Requests\Employee;

use App\Http\Requests\Request;
use App\Services\EmployeeService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class GetEmployeeRequest extends Request
{
    public function rules(): array
    {
        return [
            'with' => 'array',
            'with.*' => 'string|required',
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