<?php

namespace Modules\RH\Entities;

use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    protected $fillable = ['name'];


    public function besoin(){
        return $this->hasMany('Modules\RH\Entities\Besoin','id_demande');
    }
}
