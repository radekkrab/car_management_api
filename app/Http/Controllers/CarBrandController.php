<?php

namespace App\Http\Controllers;

use App\Http\Requests\CarBrandStoreRequest;
use App\Http\Requests\CarBrandUpdateRequest;
use App\Http\Resources\CarBrandCollection;
use App\Http\Resources\CarBrandResource;
use App\Models\CarBrand;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CarBrandController extends Controller
{
    public function index(Request $request): CarBrandCollection
    {
        $carBrands = CarBrand::all();

        return new CarBrandCollection($carBrands);
    }

    public function store(CarBrandStoreRequest $request): CarBrandResource
    {
        $carBrand = CarBrand::create($request->validated());

        return new CarBrandResource($carBrand);
    }

    public function show(Request $request, CarBrand $carBrand): CarBrandResource
    {
        return new CarBrandResource($carBrand);
    }

    public function update(CarBrandUpdateRequest $request, CarBrand $carBrand): CarBrandResource
    {
        $carBrand->update($request->validated());

        return new CarBrandResource($carBrand);
    }

    public function destroy(Request $request, CarBrand $carBrand): Response
    {
        $carBrand->delete();

        return response()->noContent();
    }
}
