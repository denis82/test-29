<?php

namespace App\Layers\Persistence\Repository\Car;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CarModel extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'models';

    public $timestamps = false;

    protected $guarded = [];

}
