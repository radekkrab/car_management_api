<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colors = ['Red', 'Blue', 'Black', 'White', 'Silver', 'Gray', 'Green', 'Yellow'];
        $users = User::all();

        $cars = [];


        for ($i = 0; $i < 50; $i++) {
            $carBrandId = rand(1, 15);
            $carModelId = rand(($carBrandId * 5) - 4, $carBrandId * 5);

            $cars[] = [
                'car_brand_id' => $carBrandId,
                'car_model_id' => $carModelId,
                'user_id' => $users->random()->id,
                'year' => rand(2010, 2024),
                'mileage' => rand(0, 200000),
                'color' => $colors[array_rand($colors)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach ($cars as $car) {
            Car::factory()->create([
                'car_brand_id' => $car['car_brand_id'],
                'car_model_id' => $car['car_model_id'],
                'user_id' => $car['user_id'],
                'year' => $car['year'],
                'mileage' => $car['mileage'],
                'color' => $car['color'],
                'created_at' => $car['created_at'],
                'updated_at' => $car['updated_at'],
            ]);
        }

    }
}
