<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\CarBrand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\CarBrandController
 */
final class CarBrandControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $carBrands = CarBrand::factory()->count(3)->create();

        $response = $this->get(route('car-brands.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\CarBrandController::class,
            'store',
            \App\Http\Requests\CarBrandStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $name = fake()->name();

        $response = $this->post(route('car-brands.store'), [
            'name' => $name,
        ]);

        $carBrands = CarBrand::query()
            ->where('name', $name)
            ->get();
        $this->assertCount(1, $carBrands);
        $carBrand = $carBrands->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $carBrand = CarBrand::factory()->create();

        $response = $this->get(route('car-brands.show', $carBrand));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\CarBrandController::class,
            'update',
            \App\Http\Requests\CarBrandUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $carBrand = CarBrand::factory()->create();
        $name = fake()->name();

        $response = $this->put(route('car-brands.update', $carBrand), [
            'name' => $name,
        ]);

        $carBrand->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($name, $carBrand->name);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $carBrand = CarBrand::factory()->create();

        $response = $this->delete(route('car-brands.destroy', $carBrand));

        $response->assertNoContent();

        $this->assertModelMissing($carBrand);
    }
}
