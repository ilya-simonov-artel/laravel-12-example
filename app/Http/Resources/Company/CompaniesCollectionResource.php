<?php

namespace App\Http\Resources\Company;

use Illuminate\Http\Resources\Json\ResourceCollection;

class CompaniesCollectionResource extends ResourceCollection
{
    public $collects = CompanyResource::class;
}
