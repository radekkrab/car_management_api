<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Car;
use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\CarController
 */
final class CarControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $cars = Car::factory()->count(3)->create();

        $response = $this->get(route('cars.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\CarController::class,
            'store',
            \App\Http\Requests\CarStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $car_brand = CarBrand::factory()->create();
        $car_model = CarModel::factory()->create();

        $response = $this->post(route('cars.store'), [
            'car_brand_id' => $car_brand->id,
            'car_model_id' => $car_model->id,
        ]);

        $cars = Car::query()
            ->where('car_brand_id', $car_brand->id)
            ->where('car_model_id', $car_model->id)
            ->get();
        $this->assertCount(1, $cars);
        $car = $cars->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $car = Car::factory()->create();

        $response = $this->get(route('cars.show', $car));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\CarController::class,
            'update',
            \App\Http\Requests\CarUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $car = Car::factory()->create();
        $car_brand = CarBrand::factory()->create();
        $car_model = CarModel::factory()->create();

        $response = $this->put(route('cars.update', $car), [
            'car_brand_id' => $car_brand->id,
            'car_model_id' => $car_model->id,
        ]);

        $car->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($car_brand->id, $car->car_brand_id);
        $this->assertEquals($car_model->id, $car->car_model_id);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $car = Car::factory()->create();

        $response = $this->delete(route('cars.destroy', $car));

        $response->assertNoContent();

        $this->assertModelMissing($car);
    }
}
