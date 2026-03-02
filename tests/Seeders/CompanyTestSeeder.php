<?php

namespace App\Tests\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanyTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $date = Carbon::getTestNow();

        $companies = [
            [
                'id' => 1,
                'name' => 'ООО Рога и Копыта',
                'user_id' => 1,
                'created_at' => $date,
                'updated_at' => $date,
            ],
            [
                'id' => 2,
                'name' => 'ЗАО Позитив',
                'user_id' => 2,
                'created_at' => $date,
                'updated_at' => $date,
            ],
            [
                'id' => 3,
                'name' => 'ИП Иванов',
                'user_id' => 3,
                'created_at' => $date,
                'updated_at' => $date,
            ],
        ];

        DB::table('companies')->insert($companies);
    }
}
