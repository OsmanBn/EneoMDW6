<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Isolateur extends Model
{
    protected $table = "isolateurs";
    protected $fillable = ['name','price','id_type_reseau'];

    public function incident(){
        return $this->hasMany('App\Incident','id_solateur');
    }

    public function reseau(){
        return $this->belongsTo('App\Reseau','id_type_reseau');
    }
}
