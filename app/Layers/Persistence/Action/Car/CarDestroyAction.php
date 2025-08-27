<?php

namespace App\Layers\Persistence\Action\Car;

use App\Layers\Domain\Car\CarDestroyInterface;
use App\Layers\Persistence\Model\Car\CarModel;
use App\Layers\Persistence\Repository\Car\CarRepository;

class CarDestroyAction implements CarDestroyInterface
{
    private CarModel $carModel;
    private CarRepository $carRepository;

    public function __construct(CarModel $carModel, CarRepository $carRepository)
    {
        $this->carModel = $carModel;
        $this->carRepository = $carRepository;
    }

    public function delete(int $id): void
    {
        $this->carRepository->deleteCar($id);
    }
}
