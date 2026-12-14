<?php

namespace App\Http\Controllers;

use App\Http\Requests\Brand\BrandStoreRequest;
use App\Http\Requests\Brand\BrandUpdateRequest;
use App\Http\Resources\Brand\BrandResource;
use App\Models\Brand;
use App\Services\BrandService;
use Symfony\Component\HttpFoundation\Response;

class BrandController extends BaseController
{
    public function __construct(private readonly BrandService $brandService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $result = $this->brandService->getAllBrand();

        return $this->sendSuccessResponse('Brand retrieved successful', BrandResource::collection($result));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BrandStoreRequest $request)
    {
        $result = $this->brandService->createBrand($request->validated());

        return $this->sendSuccessResponse(
            'Brand created successful',
            new BrandResource($result),
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        return $this->sendSuccessResponse(
            'Brand retrieved successful',
            new BrandResource($brand)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Brand $brand, BrandUpdateRequest $request)
    {
        $result = $this->brandService->updateBrand($brand, $request->validated());

        return $this->sendSuccessResponse(
            'Brand updated successful',
            new BrandResource($result),
            Response::HTTP_ACCEPTED
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        $this->brandService->deleteBrand($brand);

        return $this->sendSuccessResponse('Brand deleted successful', status: Response::HTTP_NO_CONTENT);
    }
}
