<?php

namespace App\Http\Resources\Brand;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BrandResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'brandId' => $this->resource->brandId,
            'cuid' => $this->resource->cuid,
            'name' => $this->resource->name,
            'shortName' => $this->resource->shortName,
            'isActive' => $this->resource->isActive,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
