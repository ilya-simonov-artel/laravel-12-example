<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;
use App\Helpers\AppHelper as AppHelperClass;

/**
 * @mixin AppHelperClass
 */

class AppHelper extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'app_helper';
    }
}
