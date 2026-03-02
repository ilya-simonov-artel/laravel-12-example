<?php

namespace App\Http\Requests\Users;

use App\Http\Requests\Request;
use App\Models\User;

class GetUserProfileRequest extends Request
{
    public function rules(): array
    {
        $availableRelations = implode(',', User::ELOQUENT_RELATIONS);

        return [
            'with' => 'array',
            'with.*' => "required|string|in:{$availableRelations}",
        ];
    }
}
