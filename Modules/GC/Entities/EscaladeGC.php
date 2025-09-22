<?php

namespace Modules\GC\Entities;

use Illuminate\Database\Eloquent\Model;

class EscaladeGC extends Model
{
    protected $fillable = ['id_user','id_copie','id_gc','type'];
}
