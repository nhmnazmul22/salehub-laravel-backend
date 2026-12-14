<?php

namespace App\Http\Controllers;

use App\Http\Requests\Unit\UnitStoreRequest;
use App\Http\Requests\Unit\UnitUpdateRequest;
use App\Http\Resources\Unit\UnitResource;
use App\Models\Unit;
use App\Services\UnitService;
use Symfony\Component\HttpFoundation\Response;

class UnitController extends BaseController
{
    public function __construct(private readonly UnitService $unitService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $result = $this->unitService->getAllUnit();

        return $this->sendSuccessResponse('Unit retrieved successful', UnitResource::collection($result));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UnitStoreRequest $request)
    {
        $result = $this->unitService->createUnit($request->validated());

        return $this->sendSuccessResponse(
            'Unit created successful',
            new UnitResource($result),
            Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Unit $unit)
    {
        return $this->sendSuccessResponse(
            'Unit retrieved successful',
            new UnitResource($unit)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Unit $unit, UnitUpdateRequest $request)
    {
        $result = $this->unitService->updateUnit($unit, $request->validated());

        return $this->sendSuccessResponse(
            'Unit updated successful',
            new UnitResource($result),
            Response::HTTP_ACCEPTED
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Unit $unit)
    {
        $this->unitService->deleteUnit($unit);

        return $this->sendSuccessResponse('Unit deleted successful', status: Response::HTTP_NO_CONTENT);
    }
}
