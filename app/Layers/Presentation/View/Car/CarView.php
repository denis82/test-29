<?php

namespace App\Layers\Presentation\View\Car;

use App\App;
use Illuminate\Support\Arr;
use App\Layers\Domain\Car\Entity\CarDomain;

class CarView
{
    public const CAR_ID      = 'car_id';
    public const CAR_BRAND   = 'brand_id';
    public const CAR_MODEL   = 'model_id';
    public const CAR_YEAR    = 'year';
    public const CAR_MILEAGE = 'mileage';
    public const CAR_COLOR   = 'color';
    public const BRAND_NAME  = 'brand_name';
    public const MODEL_NAME  = 'model_name';

    public function __construct()
    {
    }

    public function toInstance(CarDomain $car): array
    {
        return [
            self::CAR_ID      => $car->getCarId(),
            self::CAR_BRAND   => $car->getCarBrandId(),
            self::CAR_MODEL   => $car->getCarModelId(),
            self::BRAND_NAME  => $car->getCarBrandName(),
            self::MODEL_NAME  => $car->getCarModelName(),
            self::CAR_YEAR    => $car->getCarYear(),
            self::CAR_MILEAGE => $car->getCarMileage(),
            self::CAR_COLOR   => $car->getCarColor(),
        ];
    }

    public function toArray(array $cars): array
    {
        return Arr::map($cars, function (CarDomain $value, string $key) {
            return $this->toInstance($value) ;
        });
    }

}
