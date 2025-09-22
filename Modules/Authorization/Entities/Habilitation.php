<?php

namespace Modules\Authorization\Entities;

use Illuminate\Database\Eloquent\Model;

class Habilitation extends Model
{
    protected $fillable = ['level','name'];
}
