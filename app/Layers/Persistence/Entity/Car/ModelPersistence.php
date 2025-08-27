<?php

namespace App\Layers\Persistence\Entity\Car;

class ModelPersistence
{
    private ?int $_modelId;
    private ?string $_modelName;


    public function __construct(
        ?int $modelId,
        ?string $modelName,
    ) {
        $this->_modelId   = $modelId;
        $this->_modelName = $modelName;
    }

    public function getId(): ?int
    {
        return $this->_modelId;
    }

    public function getName(): ?string
    {
        return $this->_modelName;
    }
}
