<?php

namespace Modules\Freak\Entities;

use Illuminate\Database\Eloquent\Model;

class Action extends Model
{
    protected $fillable = ['type','name'];
}
