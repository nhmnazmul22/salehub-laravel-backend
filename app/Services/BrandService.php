<?php

namespace App\Services;

use App\Models\Brand;
use App\Repository\BrandRepository;
use Illuminate\Database\Eloquent\Collection;

class BrandService extends BaseService
{
    public function __construct(private readonly BrandRepository $brandRepository) {}

    public function getAllBrand(): Collection
    {
        return $this->brandRepository->getBrands();
    }

    public function createBrand(array $attributes): Brand
    {
        return $this->brandRepository->createBrand($attributes);
    }

    public function updateBrand(Brand $brand, array $attributes): Brand
    {
        return $this->brandRepository->updateBrand($brand, $attributes);
    }

    public function deleteBrand(Brand $brand): ?bool
    {
        return $this->brandRepository->deleteBrand($brand);
    }
}
