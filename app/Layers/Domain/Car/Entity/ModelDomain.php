<?php

namespace App\Layers\Domain\Car\Entity;

class ModelDomain
{
    private ?int $_modelId;
    private string $_modelName;

    public function __construct(
        ?int $modelId,
        ?string $modelName,
    ) {
        $this->_modelId = $modelId;
        $this->_modelName = $modelName;
    }

    public function getModelId(): ?int
    {
        return $this->_modelId;
    }

    public function getModelName(): string
    {
        return $this->_modelName;
    }

}
