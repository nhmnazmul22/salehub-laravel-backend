<?php

namespace App\Repository;

use App\Models\Unit;
use Illuminate\Database\Eloquent\Collection;

class UnitRepository extends BaseRepository
{
    public function __construct(protected Unit $unit) {}

    public function getUnits(): Collection
    {
        return $this->unit->where('isActive', true)->get();
    }

    public function createUnit(array $attributes): Unit
    {
        return $this->unit->create($attributes);
    }

    public function updateUnit(Unit $unit, array $attributes): Unit
    {
        $unit->update($attributes);

        return $unit->refresh();
    }

    public function deleteUnit(Unit $unit): ?bool
    {
        return $unit->delete();
    }
}
