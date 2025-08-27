<?php

namespace App\Layers\Domain\Car\Entity;

class CarDomain
{
    private ?int $_carId;
    private ?int $_brandId;
    private ?int $_modelId;
    private ?string $_brandName;
    private ?string $_modelName;
    private ?int $_year;
    private ?int $_mileage;
    private ?string $_color;

    public function __construct(
        ?int $carId,
        ?int $brandId,
        ?int $modelId,
        ?string $brandName,
        ?string $modelName,
        ?int $year,
        ?int $mileage,
        ?string $color,
    ) {
        $this->_brandId = $brandId;
        $this->_brandName = $brandName;

        $this->_carId     = $carId;
        $this->_brandId   = $brandId;
        $this->_modelId   = $modelId;
        $this->_brandName = $brandName;
        $this->_modelName = $modelName;
        $this->_year      = $year;
        $this->_mileage   = $mileage;
        $this->_color     = $color;
    }


    public function getCarId(): ?int
    {
        return $this->_carId;
    }
    public function getCarBrandId(): ?int
    {
        return $this->_brandId;
    }
    public function getCarModelId(): string
    {
        return $this->_modelId;
    }
    public function getCarBrandName(): string
    {
        return $this->_brandName;
    }
    public function getCarModelName(): string
    {
        return $this->_modelName;
    }

    public function getCarYear(): int
    {
        return $this->_year;
    }
    public function getCarMileage(): string
    {
        return $this->_mileage;
    }
    public function getCarColor(): string
    {
        return $this->_color;
    }

}
