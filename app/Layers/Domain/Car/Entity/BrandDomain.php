<?php

namespace App\Layers\Domain\Car\Entity;

class BrandDomain
{
    private ?int $_brandId;
    private string $_brandName;

    public function __construct(
        ?int $brandId,
        ?string $brandName,
    ) {
        $this->_brandId = $brandId;
        $this->_brandName = $brandName;
    }

    public function getBrandId(): ?int
    {
        return $this->_brandId;
    }

    public function getBrandName(): string
    {
        return $this->_brandName;
    }

}
