<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Layers\Persistence\Repository\Car\Brand;
use App\Layers\Persistence\Repository\Car\CarModel;
use App\Layers\Persistence\Repository\Car\Car;
use Illuminate\Database\Seeder;

class CarBrandsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $toyota = Brand::create(['name' => 'Toyota']);
        $bmw = Brand::create(['name' => 'BMW']);
        $mercedes = Brand::create(['name' => 'Mercedes-Benz']);

        $camry = CarModel::create(['name' => 'Camry', 'brand_id' => $toyota->id]);
        $corolla = CarModel::create(['name' => 'Corolla', 'brand_id' => $toyota->id]);
        $rav4 = CarModel::create(['name' => 'RAV4', 'brand_id' => $toyota->id]);

        $x5 = CarModel::create(['name' => 'X5', 'brand_id' => $bmw->id]);
        $series3 = CarModel::create(['name' => '3 Series', 'brand_id' => $bmw->id]);

        $cClass = CarModel::create(['name' => 'C-Class', 'brand_id' => $mercedes->id]);
        $eClass = CarModel::create(['name' => 'E-Class', 'brand_id' => $mercedes->id]);

        Car::create([
            'brand_id' => $toyota->id,
            'model_id' => $camry->id,
            'year' => 2022,
            'mileage' => 15000,
            'color' => 'Black'
        ]);

        Car::create([
            'brand_id' => $bmw->id,
            'model_id' => $x5->id,
            'year' => 2023,
            'mileage' => 5000,
            'color' => 'White'
        ]);

        Car::create([
            'brand_id' => $mercedes->id,
            'model_id' => $cClass->id,
            'year' => 2021,
            'mileage' => 30000,
            'color' => 'Silver'
        ]);
    }
}
