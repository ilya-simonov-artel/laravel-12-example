<?php

namespace Database\Seeders;

use App\Tests\Seeders\EmployeeTestSeeder;
use Illuminate\Database\Seeder;
use App\Tests\Seeders\UserTestSeeder;
use App\Tests\Seeders\CompanyTestSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (config('app.env') === 'testing') {
            $this->call(UserTestSeeder::class);
            $this->call(CompanyTestSeeder::class);
            $this->call(EmployeeTestSeeder::class);
        } else {
            $this->call(UserSeeder::class);
            $this->call(CompanySeeder::class);
            $this->call(EmployeeSeeder::class);
        }
    }
}
