<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Reseau extends Model
{
    protected $table = "incident_type_reseaus";

    public function cable(){
        return $this->hasMany('App\Cable','id_type_reseau');
    }

    public function poteau(){
        return $this->hasMany('App\Poteau','id_type_reseau');
    }

    public function transfo(){
        return $this->hasMany('App\Transfo','id_type_reseau');
    }

    public function incident(){
        return $this->hasMany('App\Incident','id_reseau');
    }

    public function isolateur(){
        return $this->hasMany('App\Isolateur','id_type_reseau');
    }
}
