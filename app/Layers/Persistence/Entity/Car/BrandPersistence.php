<?php

namespace App\Layers\Persistence\Entity\Car;

class BrandPersistence
{
    private ?int $_brandId;
    private ?string $_brandName;


    public function __construct(
        ?int $brandId,
        ?string $brandName,
    ) {
        $this->_brandId   = $brandId;
        $this->_brandName = $brandName;
    }

    public function getId(): ?int
    {
        return $this->_brandId;
    }

    public function getName(): ?string
    {
        return $this->_brandName;
    }
}
