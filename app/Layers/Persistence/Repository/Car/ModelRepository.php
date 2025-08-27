<?php

namespace App\Layers\Persistence\Repository\Car;

use App\Layers\Persistence\Entity\Car\ModelPersistence;
use App\Layers\Persistence\Repository\Car\CarModel;

class ModelRepository
{
    public function getModels(): array
    {
        $modelAllEloquentModel = CarModel::all();
        return  $modelAllEloquentModel->map(
            fn (CarModel $modelEloquentModel): ModelPersistence => $this->makePersistenceEntity($modelEloquentModel)
        )->toArray();
    }
    public function getModelsByBrand(int $id): array
    {
        $modelAllEloquentModel = CarModel::where('brand_id', $id)->get();
        return  $modelAllEloquentModel->map(
            fn (CarModel $modelEloquentModel): ModelPersistence => $this->makePersistenceEntity($modelEloquentModel)
        )->toArray();
    }

    private function makePersistenceEntity(CarModel $modelEloquentModel): ModelPersistence
    {
        return new ModelPersistence(
            $modelEloquentModel->id,
            $modelEloquentModel->name,
        );
    }
}
