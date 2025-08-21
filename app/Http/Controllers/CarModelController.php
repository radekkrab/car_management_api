<?php

namespace App\Http\Controllers;

use App\Http\Requests\CarModelStoreRequest;
use App\Http\Requests\CarModelUpdateRequest;
use App\Http\Resources\CarModelCollection;
use App\Http\Resources\CarModelResource;
use App\Models\CarModel;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CarModelController extends Controller
{
    public function index(Request $request): CarModelCollection
    {
        $carModels = CarModel::all();

        return new CarModelCollection($carModels);
    }

    public function store(CarModelStoreRequest $request): CarModelResource
    {
        $carModel = CarModel::create($request->validated());

        return new CarModelResource($carModel);
    }

    public function show(Request $request, CarModel $carModel): CarModelResource
    {
        return new CarModelResource($carModel);
    }

    public function update(CarModelUpdateRequest $request, CarModel $carModel): CarModelResource
    {
        $carModel->update($request->validated());

        return new CarModelResource($carModel);
    }

    public function destroy(Request $request, CarModel $carModel): Response
    {
        $carModel->delete();

        return response()->noContent();
    }
}
