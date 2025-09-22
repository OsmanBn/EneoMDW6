<?php

namespace Modules\RH\Entities;

use Illuminate\Database\Eloquent\Model;

class Critique extends Model
{
    protected $table = "critiques";
    protected $fillable = ['level','name'];

    public function besoin(){
        return $this->hasMany('Modules\RH\Entities\Besoin','id_critique');
    }
}
