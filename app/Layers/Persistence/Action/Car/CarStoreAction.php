<?php

namespace App\Layers\Persistence\Action\Car;

use App\Layers\Domain\Car\Entity\CarDomain;
use App\Layers\Domain\Car\CarStoreInterface;
use App\Layers\Persistence\Model\Car\CarModel;
use App\Layers\Persistence\Repository\Car\CarRepository;

class CarStoreAction implements CarStoreInterface
{
    private CarModel $carModel;
    private CarRepository $carRepository;

    public function __construct(
        CarModel $carModel,
        CarRepository $carRepository)
    {
        $this->carModel = $carModel;
        $this->carRepository = $carRepository;
    }

    public function save(CarDomain $car): void
    {
        $this->carRepository->insert(
            $this->carModel->fromDomain($car)
        );
    }
}
