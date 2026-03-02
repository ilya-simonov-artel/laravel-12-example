<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use App\Services\UserService;

class UserSeeder extends Seeder
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'testAdmin@example.com',
                'password' => 'admin_password',
                'role_id' => Role::ADMIN,
            ],
            [
                'name' => 'Test User Example',
                'email' => 'testUser@example.com',
                'password' => 'user_password',
                'role_id' => Role::USER,
            ],
        ];

        foreach ($users as $data) {
            $this->createUserIfNotExists($data);
        }
    }

    private function createUserIfNotExists(array $data): void
    {
        $user = User::where('email', $data['email'])->withTrashed()->first();

        if (!$user) {
            $this->userService->create($data);
        }
    }
}
