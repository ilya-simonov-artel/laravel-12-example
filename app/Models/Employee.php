<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RonasIT\Support\Traits\ModelTrait;

class Employee extends Model
{
    use ModelTrait;

    const array ELOQUENT_RELATIONS = ['company'];

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'company_id',
    ];

    protected $hidden = ['pivot'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
