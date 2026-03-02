<?php

namespace App\Helpers;

use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

class AppHelper
{
    /**
     * Создаёт новую роль, если она не существует
     *
     * @param array $role Массив данных роли
     * @return void
     */
    public function createRole(array $role): void
    {
        $service = app(RoleService::class);

        if ($service->findBy('slug', $role['slug']) === null) {
            $item = new Role();
            $item->name = $role['name'];
            $item->slug = $role['slug'];
            $item->save();
        }
    }

    /**
     * Удаляет роль
     *
     * @param array $role Массив данных роли
     * @return void
     */
    public function deleteRole(array $role): void
    {
        $roleRaw = Role::where($role)->first();
        $roleRaw->forceDelete();
    }
}
