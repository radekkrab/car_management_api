<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Car;
use App\Models\CarBrand;
use App\Models\CarModel;

class CarFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Car::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'car_brand_id' => CarBrand::factory(),
            'car_model_id' => CarModel::factory(),
            'user_id' => fake()->numberBetween(1, 3),
            'year' => fake()->numberBetween(-10000, 10000),
            'mileage' => fake()->numberBetween(-10000, 10000),
            'color' => fake()->word(),
        ];
    }
}
