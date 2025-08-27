<?php

namespace App\Layers\Domain\Car\Dto;
use Illuminate\Support\Str;

class CreateCarDto
{
    private int $_brand_id;
    private int $_model_id;
    private ?int $_year;
    private ?int $_mileage;
    private ?string $_color;

    public function __construct(
        int $brand_id,
        int $model_id,
        int $year,
        int $mileage,
        string $color,
        )
    {
        $this->_year     = $year;
        $this->_color    = $color;
        $this->_mileage  = $mileage;
        $this->_model_id = $model_id;
        $this->_brand_id = $brand_id;
    }

    public function getBrandId(): int
    {
        return $this->_brand_id;
    }
    public function getModelId(): int
    {
        return $this->_model_id;
    }
    public function getYear(): int
    {
        return $this->_year;
    }
    public function getMileage(): string
    {
        return $this->_mileage;
    }
    public function getColor(): string
    {
        return $this->_color;
    }
}
