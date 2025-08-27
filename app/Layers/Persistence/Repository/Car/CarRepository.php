<?php

namespace App\Layers\Persistence\Repository\Car;

use App\Layers\Persistence\Entity\Car\CarPersistence;

class CarRepository
{
    public function insert(CarPersistence $carPersistence): void
    {
        $carEloquentModel = new Car([
            'brand_id' => $carPersistence->getBrandId(),
            'model_id' => $carPersistence->getModelId(),
            'year'     => $carPersistence->getYear(),
            'mileage'  => $carPersistence->getMileage(),
            'color'    => $carPersistence->getColor()
        ]);
        $carEloquentModel->save();
    }

    public function update($id, CarPersistence $carPersistence): void
    {
        $carEloquentModel = Car::find($id);

        $carEloquentModel->brand_id = $carPersistence->getBrandId();
        $carEloquentModel->model_id = $carPersistence->getModelId();
        $carEloquentModel->year     = $carPersistence->getYear();
        $carEloquentModel->mileage  = $carPersistence->getMileage();
        $carEloquentModel->color    = $carPersistence->getColor();

        $carEloquentModel->save();
    }

    public function deleteCar(int $id): void
    {
        Car::withTrashed()->where('id', $id)->forceDelete();
    }

    public function getCarById(int $id): CarPersistence
    {
        $carEloquentModel = Car::find($id);
        return $this->makePersistenceEntity($carEloquentModel);
    }

    public function getCars(): array
    {
        $carAllEloquentModel = Car::all();
        return  $carAllEloquentModel->map(
            fn (Car $carEloquentModel): CarPersistence => $this->makePersistenceEntity($carEloquentModel)
        )->toArray();
    }

    public function getAllCarsWithDetails(): array
    {
        $carAllEloquentModel =  Car::with(['brand', 'model'])->orderBy('created_at', 'desc')->get();
        return  $carAllEloquentModel->map(
            fn (Car $carEloquentModel): CarPersistence => $this->makePersistenceEntity($carEloquentModel)
        )->toArray();

    }

    private function makePersistenceEntity(Car $carEloquentModel): CarPersistence
    {
        return new CarPersistence(
            $carEloquentModel->id,
            $carEloquentModel->brand_id,
            $carEloquentModel->model_id,
            ($carEloquentModel->brand->name)? $carEloquentModel->brand->name :'',
            ($carEloquentModel->model->name)? $carEloquentModel->model->name :'',
            $carEloquentModel->year,
            $carEloquentModel->mileage,
            $carEloquentModel->color
        );
    }

}
