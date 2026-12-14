<?php

namespace App\Services;


use App\Exceptions\BusinessException;
use App\Http\Resources\Category\CategoryWithChildrenResource;
use App\Models\Category;
use App\Repository\CategoryRepository;
use Symfony\Component\HttpFoundation\Response;

class CategoryService extends BaseService
{
    public function __construct(protected CategoryRepository $categoryRepository)
    {
    }

    public function createNewCategory(array $attributes): Category
    {
        return $this->categoryRepository->createCategory($attributes);
    }

    public function getCategoryList(): array
    {
        $result = $this->categoryRepository->findCategoryWithChildren();

        return $this->prepareResourceData($result, CategoryWithChildrenResource::class);
    }

    public function updateCategory(Category $category, array $payload): Category
    {
        $data = array_filter($payload, fn($value) => $value !== null);

        return $this->categoryRepository->update($category, $data);
    }

    /**
     * @throws BusinessException
     */
    public function deleteCategory(Category $category): ?bool
    {
        if ($category->children()->exists()) {
            throw new BusinessException(
                'Please remove the child category first.',
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        return $this->categoryRepository->delete($category);
    }
}
