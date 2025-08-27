<?php

namespace App\Layers\Persistence\Action\Car;

use App\Layers\Domain\Car\Entity\CarDomain;
use App\Layers\Domain\Car\CarUpdateInterface;
use App\Layers\Persistence\Model\Car\CarModel;
use App\Layers\Persistence\Repository\Car\CarRepository;

class CarUpdateAction implements CarUpdateInterface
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

    public function save(int $id, CarDomain $car): void
    {
        $this->carRepository->update($id,
            $this->carModel->fromDomain($car)
        );
    }
}
