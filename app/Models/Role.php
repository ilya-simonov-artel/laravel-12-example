<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use RonasIT\Support\Traits\ModelTrait;

class Role extends Model
{
    use ModelTrait;

    const array ELOQUENT_RELATIONS = ['users'];

    public const int ADMIN = 1;
    public const int USER = 2;

    protected $fillable = ['name'];

    protected $hidden = ['pivot'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
