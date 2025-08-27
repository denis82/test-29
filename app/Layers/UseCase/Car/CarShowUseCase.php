<?php

namespace App\Layers\UseCase\Car;

use App\Layers\Domain\Car\CarShowInterface;
use App\Layers\Domain\Car\Entity\CarDomain;

class CarShowUseCase
{
    private CarShowInterface $_carShow;

    public function __construct(CarShowInterface $carShow)
    {
         $this->_carShow = $carShow;
    }
    public function getCarById(int $id): CarDomain
    {
        return $this->_carShow->getCarById($id);
    }
}
