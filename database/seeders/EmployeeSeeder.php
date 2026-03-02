<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use Database\Factories\EmployeeFactory;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        Company::query()
            ->pluck('id')
            ->each(function (int $companyId) {
                EmployeeFactory::new()
                    ->count(random_int(1, 5))
                    ->create(['company_id' => $companyId]);
            });
    }
}
