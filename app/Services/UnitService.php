<?php

namespace App\Services;

use App\Models\Unit;
use App\Repository\UnitRepository;
use Illuminate\Database\Eloquent\Collection;

class UnitService extends BaseService
{
    public function __construct(private readonly UnitRepository $unitRepository) {}

    public function getAllUnit(): Collection
    {
        return $this->unitRepository->getUnits();
    }

    public function createUnit(array $attributes): Unit
    {
        return $this->unitRepository->createUnit($attributes);
    }

    public function updateUnit(Unit $unit, array $attributes): Unit
    {
        return $this->unitRepository->updateUnit($unit, $attributes);
    }

    public function deleteUnit(Unit $unit): ?bool
    {
        return $this->unitRepository->deleteUnit($unit);
    }
}
