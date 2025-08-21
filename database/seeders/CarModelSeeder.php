<?php

namespace Database\Seeders;

use App\Models\CarModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $models = [
            // Toyota
            ['name' => 'Camry', 'car_brand_id' => 1],
            ['name' => 'Corolla', 'car_brand_id' => 1],
            ['name' => 'RAV4', 'car_brand_id' => 1],
            ['name' => 'Highlander', 'car_brand_id' => 1],
            ['name' => 'Tacoma', 'car_brand_id' => 1],

            // Honda
            ['name' => 'Civic', 'car_brand_id' => 2],
            ['name' => 'Accord', 'car_brand_id' => 2],
            ['name' => 'CR-V', 'car_brand_id' => 2],
            ['name' => 'Pilot', 'car_brand_id' => 2],
            ['name' => 'HR-V', 'car_brand_id' => 2],

            // Ford
            ['name' => 'F-150', 'car_brand_id' => 3],
            ['name' => 'Focus', 'car_brand_id' => 3],
            ['name' => 'Explorer', 'car_brand_id' => 3],
            ['name' => 'Mustang', 'car_brand_id' => 3],
            ['name' => 'Escape', 'car_brand_id' => 3],

            // BMW
            ['name' => '3 Series', 'car_brand_id' => 4],
            ['name' => '5 Series', 'car_brand_id' => 4],
            ['name' => 'X5', 'car_brand_id' => 4],
            ['name' => 'X3', 'car_brand_id' => 4],
            ['name' => '7 Series', 'car_brand_id' => 4],

            // Mercedes-Benz
            ['name' => 'C-Class', 'car_brand_id' => 5],
            ['name' => 'E-Class', 'car_brand_id' => 5],
            ['name' => 'S-Class', 'car_brand_id' => 5],
            ['name' => 'GLC', 'car_brand_id' => 5],
            ['name' => 'GLE', 'car_brand_id' => 5],
        ];

        foreach ($models as $model) {
            CarModel::factory()->create([
                'name' => $model['name'],
                'car_brand_id' => $model['car_brand_id'],
            ]);
        }
    }
}
