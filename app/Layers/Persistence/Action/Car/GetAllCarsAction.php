<?php

namespace App\Layers\Persistence\Action\Car;

use App\Layers\Persistence\Model\Car\CarModel;
use App\Layers\Domain\Car\GetAllCarsInterface;
use App\Layers\Persistence\Entity\Car\CarPersistence;
use App\Layers\Persistence\Repository\Car\CarRepository;

class GetAllCarsAction implements GetAllCarsInterface
{
    private CarModel $_CarModel;
    private CarRepository $_CarRepository;

    public function __construct(CarModel $CarModel,  CarRepository $CarRepository)
    {
        $this->_CarModel = $CarModel;
        $this->_CarRepository = $CarRepository;
    }

    public function getAll(): array
    {
        return array_map(
            function (CarPersistence $CarPersistence){
                return $this->_CarModel->toDomain($CarPersistence);
            },
            $this->_CarRepository->getCars()
        );
    }

    public function getAllCarsWithBrandAndModel(): array
    {
        return array_map(
            function (CarPersistence $CarPersistence){
                return $this->_CarModel->toDomain($CarPersistence);
            },
            $this->_CarRepository->getAllCarsWithDetails()
        );
    }
}
