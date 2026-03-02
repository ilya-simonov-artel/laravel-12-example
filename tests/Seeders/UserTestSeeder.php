<?php

namespace App\Tests\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $date = Carbon::getTestNow();

        $users = [
            [
                'id' => 1,
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => '$2y$12$p9Bub8AaSl7EHfoGMgaXReK7Cs50kjHswxzNPTB5B4mcoRWfHnv8u',
                'remember_token' => null,
                'created_at' => $date,
                'updated_at' => $date,
                'deleted_at' => null,
                'role_id' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Simple User',
                'email' => 'user@example.com',
                'password' => '$2y$12$p9Bub8AaSl7EHfoGMgaXReK7Cs50kjHswxzNPTB5B4mcoRWfHnv8u',
                'remember_token' => null,
                'created_at' => $date,
                'updated_at' => $date,
                'deleted_at' => null,
                'role_id' => 2,
            ],
            [
                'id' => 3,
                'name' => 'Another Admin User',
                'email' => 'seo@example.com',
                'password' => 'old_password',
                'remember_token' => null,
                'created_at' => $date,
                'updated_at' => $date,
                'deleted_at' => null,
                'role_id' => 1,
            ],
            [
                'id' => 4,
                'name' => 'Deleted User',
                'email' => 'deleteduser@example.com',
                'password' => 'old_password',
                'remember_token' => null,
                'created_at' => $date,
                'updated_at' => $date,
                'deleted_at' => '2024-10-01T00:00:00.000000Z',
                'role_id' => 2,
            ],
            [
                'id' => 5,
                'name' => 'Simple User #8',
                'email' => 'simple_user_8@example.com',
                'password' => 'old_password',
                'remember_token' => null,
                'created_at' => $date,
                'updated_at' => $date,
                'deleted_at' => null,
                'role_id' => 2,
            ],
            [
                'id' => 6,
                'name' => 'Simple User #9',
                'email' => 'simple_user_9@example.com',
                'password' => 'old_password',
                'remember_token' => null,
                'created_at' => $date,
                'updated_at' => $date,
                'deleted_at' => null,
                'role_id' => 2,
            ],
            [
                'id' => 7,
                'name' => 'Simple User #10',
                'email' => 'simple_user_10@example.com',
                'password' => 'old_password',
                'remember_token' => null,
                'created_at' => $date,
                'updated_at' => $date,
                'deleted_at' => null,
                'role_id' => 2,
            ]
        ];

        $passwordResetTokens = [
            [
                'email' => 'admin@example.com11',
                'token' => '$2y$12$tZyxJSv7BzJ493ChpMTPWeHyC2kg9D5GyrGfKoT.4Nuwil.X5.k4e',
                'created_at' => $date,
            ],
            [
                'email' => 'admin@example.com',
                'token' => '$2y$12$ewaHBY8BFibcbMKd0Xqvy.UocBssoQs9TklnL3So3l3HrGWwEEEce',
                'created_at' => $date,
            ],
        ];

        DB::table('users')->insert($users);
        DB::table('password_reset_tokens')->insert($passwordResetTokens);
    }
}
