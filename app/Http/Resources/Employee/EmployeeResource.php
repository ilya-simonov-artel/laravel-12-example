<?php

namespace App\Http\Resources\Employee;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Employee;
use App\Http\Resources\Company\CompanyResource;

/**
 * @property Employee $resource
 */
class EmployeeResource extends JsonResource
{
    public static $wrap = null;

    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id,
            'first_name' => $this->resource->first_name,
            'last_name' => $this->resource->last_name,
            'email' => $this->resource->email,
            'company_name' => $this->whenLoaded('company', function () {
                return $this->resource->company->name;
            }),
            'company' => $this->whenLoaded('company', function () {
                return new CompanyResource($this->resource->company);
            }),
            'created_at' => $this->resource->created_at?->format('d-m-Y H:i:s'),
            'updated_at' => $this->resource->updated_at?->format('d-m-Y H:i:s'),
        ];
    }
}
