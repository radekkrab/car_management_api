<?php

namespace App\Http\Controllers;

use App\Http\Requests\CarStoreRequest;
use App\Http\Requests\CarUpdateRequest;
use App\Http\Resources\CarCollection;
use App\Http\Resources\CarResource;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CarController extends Controller
{
    public function index(Request $request): CarCollection
    {
        Gate::authorize('viewAny', Car::class);

        $query = Car::with(['carBrand', 'carModel', 'user']);

        if (!$request->user()->hasRole('admin')) {
            $query->where('user_id', $request->user()->id);
        }

        $cars = $query->get();

        return new CarCollection($cars);
    }

    public function store(CarStoreRequest $request): CarResource
    {
        Gate::authorize('create', Car::class);

        $car = Car::create($request->validated());

        return new CarResource($car);
    }

    public function show(Request $request, Car $car): CarResource
    {
        Gate::authorize('view', $car);

        return new CarResource($car);
    }

    public function update(CarUpdateRequest $request, Car $car): CarResource
    {
        Gate::authorize('update', $car);

        $car->update($request->validated());

        return new CarResource($car);
    }

    public function destroy(Request $request, Car $car): Response
    {
        Gate::authorize('delete', $car);

        $car->delete();

        return response()->noContent();
    }

    public function getUserCars(Request $request)
    {
        Gate::authorize('viewAny', Car::class);

        $user = $request->user();
        $cars = $user->cars()->with(['carBrand', 'carModel'])->get();

        return response()->json($cars);
    }
}
