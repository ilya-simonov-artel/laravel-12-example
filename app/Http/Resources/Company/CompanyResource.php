<?php
namespace App\Http\Resources\Company;
use App\Models\Company;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Employee\EmployeeResource;

/**
 * @property Company $resource
 */

class CompanyResource extends JsonResource
{
    public static $wrap = null;
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'owner' => $this->whenLoaded('owner', function () {
                return [
                    'id' => $this->resource->owner->id,
                    'name' => $this->resource->owner->name,
                    'email' => $this->resource->owner->email,
                ];
            }),
            'employees' => $this->whenLoaded('employees', function () {
                return EmployeeResource::collection($this->resource->employees);
            }),
            'created_at' => $this->resource->created_at->format('d-m-Y H:i:s'),
            'updated_at' => $this->resource->updated_at->format('d-m-Y H:i:s'),
        ];
    }
}
