<?php
namespace App\Http\Resources\Company;
use App\Models\Company;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Company $resource
 */

class CompanyListResource extends JsonResource
{
    public static $wrap = null;
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'created_at' => $this->resource->created_at->format('d-m-Y H:i:s'),
            'updated_at' => $this->resource->updated_at->format('d-m-Y H:i:s'),
        ];
    }
}
