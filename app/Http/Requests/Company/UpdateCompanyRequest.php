<?php

namespace App\Http\Requests\Company;

use App\Http\Requests\Request;
use App\Services\CompanyService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UpdateCompanyRequest extends Request
{
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'user_id' => 'sometimes|integer|exists:users,id',
        ];
    }

    public function validateResolved(): void
    {
        parent::validateResolved();

        $service = app(CompanyService::class);

        if (!$service->exists($this->route('id'))) {
            throw new NotFoundHttpException(__('validation.exceptions.not_found', ['entity' => 'Company']));
        }
    }
}
