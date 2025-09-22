<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Transfo extends Model
{

    protected $table = "transfos";
    protected $fillable = ['name','price','id_type_reseau'];

    public function incident(){
        return $this->hasMany('App\Incident','id_transfo');
    }

    public function reseau(){
        return $this->belongsTo('App\Reseau','id_type_reseau');
    }

}
