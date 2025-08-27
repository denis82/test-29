<?php

namespace App\Layers\Persistence\Repository\Car;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Brand extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'brands';

    public $timestamps = false;

    protected $guarded = [];

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class, 'brand_id');
    }

    public function models(): HasMany
    {
        return $this->hasMany(CarModel::class, 'brand_id');
    }
}
