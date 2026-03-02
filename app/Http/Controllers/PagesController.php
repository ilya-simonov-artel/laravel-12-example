<?php
namespace App\Http\Controllers;
use App\Http\Resources\Company\CompanyResource;
use App\Http\Resources\Employee\EmployeeResource;
use App\Models\Company;
use App\Models\Employee;
use App\Services\CompanyService;
use App\Services\EmployeeService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class PagesController extends Controller
{
    public function home(): InertiaResponse
    {
        return Inertia::render('Home');
    }
    public function login(): InertiaResponse
    {
        return Inertia::render('Login');
    }

    public function companies(): InertiaResponse
    {
        $service = app(CompanyService::class);

        return Inertia::render('Companies', $service->getCompaniesPageData(request()->all()));
    }

    public function employees(): InertiaResponse
    {
        $service = app(EmployeeService::class);

        return Inertia::render('Employees', $service->getEmployeesPageData(request()->all()));
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function employeeDetail($id): InertiaResponse|RedirectResponse
    {
        $employee = Employee::with('company')->find($id);

        if (!$employee) {
            return redirect()->route('employees');
        }

        $returnTo = request()->get('return_to', route('employees'));

        return Inertia::render('EmployeeDetail', [
            'employee' => new EmployeeResource($employee),
            'return_to' => $returnTo,
        ]);
    }

    public function companyDetail($id): InertiaResponse|RedirectResponse
    {
        $company = Company::with(['owner', 'employees'])->find($id);

        if (!$company) {
            return redirect()->route('companies');
        }

        $returnTo = request()->get('return_to', route('companies'));

        return Inertia::render('CompanyDetail', [
            'company' => new CompanyResource($company),
            'return_to' => $returnTo,
        ]);
    }
}
