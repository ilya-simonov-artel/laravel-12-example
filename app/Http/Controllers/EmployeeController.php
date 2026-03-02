<?php

namespace App\Http\Controllers;

use App\Http\Resources\Employee\EmployeesCollectionResource;
use App\Http\Requests\Employee\CreateEmployeeRequest;
use App\Http\Requests\Employee\DeleteEmployeeRequest;
use App\Http\Requests\Employee\GetEmployeeRequest;
use App\Http\Requests\Employee\SearchEmployeesRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Http\Resources\Employee\EmployeeResource;
use App\Services\EmployeeService;
use Symfony\Component\HttpFoundation\Response;

class EmployeeController extends Controller
{
    public function create(CreateEmployeeRequest $request, EmployeeService $service): EmployeeResource
    {
        $data = $request->onlyValidated();

        $result = $service->create($data);

        return EmployeeResource::make($result);
    }

    public function get(GetEmployeeRequest $request, EmployeeService $service, $id): EmployeeResource
    {
        $result = $service
            ->with($request->input('with', []))
            ->withCount($request->input('with_count', []))
            ->find($id);

        return EmployeeResource::make($result);
    }

    public function search(SearchEmployeesRequest $request, EmployeeService $service): EmployeesCollectionResource
    {
        $result = $service->search($request->onlyValidated());

        return EmployeesCollectionResource::make($result);
    }

    public function update(UpdateEmployeeRequest $request, EmployeeService $service, $id): Response
    {
        $service->update($id, $request->onlyValidated());

        return response('', Response::HTTP_NO_CONTENT);
    }

    public function delete(DeleteEmployeeRequest $request, EmployeeService $service, $id): Response
    {
        $service->delete($id);

        return response('', Response::HTTP_NO_CONTENT);
    }
}
