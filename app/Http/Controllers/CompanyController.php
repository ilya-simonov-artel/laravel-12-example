<?php

namespace App\Http\Controllers;

use App\Http\Resources\Company\CompaniesCollectionResource;
use App\Http\Requests\Company\CreateCompanyRequest;
use App\Http\Requests\Company\DeleteCompanyRequest;
use App\Http\Requests\Company\GetCompanyRequest;
use App\Http\Requests\Company\SearchCompaniesRequest;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Http\Resources\Company\CompanyResource;
use App\Services\CompanyService;
use Symfony\Component\HttpFoundation\Response;

class CompanyController extends Controller
{
    public function create(CreateCompanyRequest $request, CompanyService $service): CompanyResource
    {
        $data = $request->onlyValidated();
        $data['user_id'] = $request->user()->id;

        $result = $service->create($data);

        return CompanyResource::make($result);
    }

    public function get(GetCompanyRequest $request, CompanyService $service, $id): CompanyResource
    {
        $result = $service
            ->with($request->input('with', []))
            ->withCount($request->input('with_count', []))
            ->find($id);

        return CompanyResource::make($result);
    }

    public function search(SearchCompaniesRequest $request, CompanyService $service): CompaniesCollectionResource
    {
        $result = $service->search($request->onlyValidated());

        return CompaniesCollectionResource::make($result);
    }

    public function update(UpdateCompanyRequest $request, CompanyService $service, $id): Response
    {
        $service->update($id, $request->onlyValidated());

        return response('', Response::HTTP_NO_CONTENT);
    }

    public function delete(DeleteCompanyRequest $request, CompanyService $service, $id): Response
    {
        $service->delete($id);

        return response('', Response::HTTP_NO_CONTENT);
    }
}
