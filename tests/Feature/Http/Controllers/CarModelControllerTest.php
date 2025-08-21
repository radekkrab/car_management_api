<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\CarModelController
 */
final class CarModelControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $carModels = CarModel::factory()->count(3)->create();

        $response = $this->get(route('car-models.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\CarModelController::class,
            'store',
            \App\Http\Requests\CarModelStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $name = fake()->name();
        $car_brand = CarBrand::factory()->create();

        $response = $this->post(route('car-models.store'), [
            'name' => $name,
            'car_brand_id' => $car_brand->id,
        ]);

        $carModels = CarModel::query()
            ->where('name', $name)
            ->where('car_brand_id', $car_brand->id)
            ->get();
        $this->assertCount(1, $carModels);
        $carModel = $carModels->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $carModel = CarModel::factory()->create();

        $response = $this->get(route('car-models.show', $carModel));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\CarModelController::class,
            'update',
            \App\Http\Requests\CarModelUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $carModel = CarModel::factory()->create();
        $name = fake()->name();
        $car_brand = CarBrand::factory()->create();

        $response = $this->put(route('car-models.update', $carModel), [
            'name' => $name,
            'car_brand_id' => $car_brand->id,
        ]);

        $carModel->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($name, $carModel->name);
        $this->assertEquals($car_brand->id, $carModel->car_brand_id);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $carModel = CarModel::factory()->create();

        $response = $this->delete(route('car-models.destroy', $carModel));

        $response->assertNoContent();

        $this->assertModelMissing($carModel);
    }
}
