<?php

namespace App\Http\Requests\Company;

use App\Http\Requests\Request;

class CreateCompanyRequest extends Request
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'user_id' => 'sometimes|integer|exists:users,id',
        ];
    }
}
