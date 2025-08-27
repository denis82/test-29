<?php

namespace App\Layers\Persistence\Repository\Car;

use App\Layers\Persistence\Entity\Car\BrandPersistence;
use App\Layers\Persistence\Repository\Car\Brand;

class BrandRepository
{
    public function getBrands(): array
    {
        $brandAllEloquentBrand = Brand::all();
        return  $brandAllEloquentBrand->map(
            fn (Brand $brandEloquentModel): BrandPersistence => $this->makePersistenceEntity($brandEloquentModel)
        )->toArray();
    }

    private function makePersistenceEntity(Brand $brandEloquentModel): BrandPersistence
    {
        return new BrandPersistence(
            $brandEloquentModel->id,
            $brandEloquentModel->name,
        );
    }
}
