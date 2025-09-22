<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Poteau extends Model
{
    protected $table = "poteaus";
    protected $fillable = ['name','price','id_type_reseau'];

    public function incident(){
        return $this->hasMany('App\Incident','id_poteau');
    }

    public function reseau(){
        return $this->belongsTo('App\Reseau','id_type_reseau');
    }
}
