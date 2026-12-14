<?php

namespace App\Repository;

use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryRepository extends BaseRepository
{
    public function __construct(protected Category $category)
    {
    }

    public function createCategory(array $attributes): Category
    {
        return $this->category->create($attributes);
    }

    public function findCategoryWithChildren(): LengthAwarePaginator
    {
        return $this->category
            ->whereNull('parentId')
            ->with('children')
            ->paginate(15);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category->refresh()->load('children');
    }

    public function delete(Category $category): ?bool
    {
        return $category->delete();
    }
}
