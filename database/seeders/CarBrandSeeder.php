<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            ['name' => 'Toyota'],
            ['name' => 'Honda'],
            ['name' => 'Ford'],
            ['name' => 'BMW'],
            ['name' => 'Mercedes-Benz'],
            ['name' => 'Audi'],
            ['name' => 'Volkswagen'],
            ['name' => 'Nissan'],
            ['name' => 'Hyundai'],
            ['name' => 'Kia'],
            ['name' => 'Chevrolet'],
            ['name' => 'Volvo'],
            ['name' => 'Mazda'],
            ['name' => 'Subaru'],
            ['name' => 'Lexus'],
        ];

        foreach ($brands as $brand) {
            CarBrand::factory()->create([
                'name' => $brand['name'],
            ]);
        }
    }
}
