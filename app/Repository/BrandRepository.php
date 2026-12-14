<?php

namespace App\Repository;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Collection;

class BrandRepository extends BaseRepository
{
    public function __construct(protected Brand $brand) {}

    public function getBrands(): Collection
    {
        return $this->brand->where('isActive', true)->get();
    }

    public function createBrand(array $attributes): Brand
    {
        return $this->brand->create($attributes);
    }

    public function updateBrand(Brand $brand, array $attributes): Brand
    {
        $brand->update($attributes);

        return $brand->refresh();
    }

    public function deleteBrand(Brand $brand): ?bool
    {
        return $brand->delete();
    }
}
