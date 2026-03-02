<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('ru_RU');
        $now = now();

        $companies = [];

        for ($i = 1; $i <= 503; $i++) {
            $companies[] = [
                'name' => $faker->company(),
                'user_id' => 1,
                'created_at' => $now->copy()->subDays(503 - $i),
                'updated_at' => $now,
            ];
        }

        DB::table('companies')->insert($companies);
    }
}
