<?php

namespace App\Tests\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $date = Carbon::getTestNow();

        $employees = [
            [
                'id' => 1,
                'first_name' => 'Иван',
                'last_name' => 'Петров',
                'email' => 'ivan.petrov@example.com',
                'company_id' => 1,
                'created_at' => $date,
                'updated_at' => $date,
            ],
            [
                'id' => 2,
                'first_name' => 'Мария',
                'last_name' => 'Соколова',
                'email' => 'maria.sokolova@example.com',
                'company_id' => 2,
                'created_at' => $date,
                'updated_at' => $date,
            ],
            [
                'id' => 3,
                'first_name' => 'Алексей',
                'last_name' => 'Иванов',
                'email' => 'alexey.ivanov@example.com',
                'company_id' => 3,
                'created_at' => $date,
                'updated_at' => $date,
            ],
        ];

        DB::table('employees')->insert($employees);
    }
}

