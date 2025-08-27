<?php

namespace App\Layers\Persistence\Entity\Car;

use App\Layers\Persistence\Repository\Car\Car;

class CarPersistence

{
    private ?int $_carId;
    private ?int $_brandId;
    private ?int $_modelId;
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
        $this->_carId            = $carId;
        $this->_brandId          = $brandId;
        $this->_modelId          = $modelId;
        $this->_brandName        = $brandName;
        $this->_modelName        = $modelName;
        $this->_year             = $year;
        $this->_mileage          = $mileage;
        $this->_color            = $color;
    }

    public function getId(): ?int
    {
        return $this->_carId;
    }

    public function getBrandId(): ?int
    {
        return $this->_brandId;
    }
    public function getModelId(): ?int
    {
        return $this->_modelId;
    }
    public function getModelName(): ?string
    {
        return $this->_modelName;
    }
    public function getBrandName(): ?string
    {
        return $this->_brandName;
    }
    public function getYear(): ?int
    {
        return $this->_year;
    }
    public function getMileage(): ?int
    {
        return $this->_mileage;
    }
    public function getColor(): ?string
    {
        return $this->_color;
    }
}
