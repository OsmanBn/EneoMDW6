<?php

namespace Modules\Authorization\Entities;

use Illuminate\Database\Eloquent\Model;

class Health extends Model
{
    protected $fillable = ['level','name'];
}
