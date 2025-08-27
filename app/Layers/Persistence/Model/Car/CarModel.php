<?php

namespace App\Layers\Persistence\Model\Car;

use App\Layers\Domain\Car\Entity\CarDomain;
use App\Layers\Persistence\Entity\Car\CarPersistence;

class CarModel
{
    public function toDomain(CarPersistence $carPersistence): CarDomain
    {
        return new CarDomain(
            $carPersistence->getId(),
            $carPersistence->getBrandId(),
            $carPersistence->getModelId(),
            $carPersistence->getBrandName(),
            $carPersistence->getModelName(),
            $carPersistence->getYear(),
            $carPersistence->getMileage(),
            $carPersistence->getColor(),
        );
    }
    public function fromDomain(CarDomain $car): CarPersistence
    {
        return new CarPersistence(
            $car->getCarId(),
            $car->getCarBrandId(),
            $car->getCarModelId(),
            $car->getCarBrandName(),
            $car->getCarModelName(),
            $car->getCarYear(),
            $car->getCarMileage(),
            $car->getCarColor(),
        );
    }
}
