<?php

namespace App\Layers\Presentation\View\Car;

use App\App;
use Illuminate\Support\Arr;
use App\Layers\Domain\Car\Entity\BrandDomain;

class BrandView
{
    public const BRAND_ID   = 'brand_id';
    public const BRAND_NAME   = 'brand_name';

    public function __construct()
    {
    }

    public function toInstance(BrandDomain $model): array
    {
        return [
            self::BRAND_ID   => $model->getBrandId(),
            self::BRAND_NAME   => $model->getBrandName(),
        ];
    }

    public function toArray(array $models): array
    {
        return Arr::map($models, function (BrandDomain $value, string $key) {
            return $this->toInstance($value) ;
        });
    }

}
