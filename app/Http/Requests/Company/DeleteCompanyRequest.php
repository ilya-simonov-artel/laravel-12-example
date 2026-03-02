<?php

namespace App\Http\Requests\Company;

use App\Http\Requests\Request;
use App\Services\CompanyService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DeleteCompanyRequest extends Request
{
    public function validateResolved(): void
    {
        parent::validateResolved();

        $service = app(CompanyService::class);

        if (!$service->exists($this->route('id'))) {
            throw new NotFoundHttpException(__('validation.exceptions.not_found', ['entity' => 'Company']));
        }
    }
}