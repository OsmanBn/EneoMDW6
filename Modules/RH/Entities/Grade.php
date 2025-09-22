<?php

namespace Modules\RH\Entities;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $table = "grades";
    protected $fillable = ['name'];

    public function besoin(){
        return $this->hasMany('Modules\RH\Entities\Besoin','id_grade');
    }

    public function ressource(){
        return $this->hasMany('Modules\RH\Entities\Ressource','id_grade');
    }
}
