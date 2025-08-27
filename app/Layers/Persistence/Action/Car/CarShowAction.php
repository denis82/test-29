<?php

namespace App\Layers\Persistence\Action\Car;

use App\Layers\Domain\Car\CarShowInterface;
use App\Layers\Domain\Car\Entity\CarDomain;
use App\Layers\Persistence\Model\Car\CarModel;
use App\Layers\Persistence\Repository\Car\CarRepository;

class CarShowAction implements CarShowInterface
{
    private CarModel $carModel;
    private CarRepository $carRepository;

    public function __construct(CarModel $carModel, CarRepository $carRepository)
    {
        $this->carModel = $carModel;
        $this->carRepository = $carRepository;
    }

    public function getCarById(int $id): CarDomain
    {
        return$this->carModel->toDomain($this->carRepository->getCarById($id));
    }
}
