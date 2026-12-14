<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Http\Requests\Category\CategoryStoreRequest;
use App\Http\Requests\Category\CategoryUpdateRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Category\CategoryWithChildrenResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends BaseController
{
    public function __construct(protected CategoryService $categoryService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $result = $this->categoryService->getCategoryList();

        return $this->sendSuccessResponse(
            'Category retrieved successfully',
            $result
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryStoreRequest $request)
    {
        $result = $this->categoryService->createNewCategory($request->validated());
        return $this->sendSuccessResponse(
            'Category successfully created',
            new CategoryResource($result),
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Category $category)
    {
        $category->load('children');

        return $this->sendSuccessResponse(
            'Category retrieved successfully',
            new CategoryWithChildrenResource($category)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryUpdateRequest $request, Category $category)
    {
        $updatedCategory = $this->categoryService->updateCategory($category, $request->validated());

        return $this->sendSuccessResponse(
            'Category update successful',
            new CategoryWithChildrenResource($updatedCategory),
            Response::HTTP_ACCEPTED
        );
    }

    /**
     * Remove the specified resource from storage.
     * @throws BusinessException
     */
    public function destroy(Request $request, Category $category)
    {
        $this->categoryService->deleteCategory($category);

        return $this->sendSuccessResponse(
            'Category delete successful',
            null,
            Response::HTTP_NO_CONTENT
        );
    }
}
