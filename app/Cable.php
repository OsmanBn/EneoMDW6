<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cable extends Model
{

    protected $table = "cables";
    protected $fillable = ['name','price','id_type_reseau'];

    public function incident(){
        return $this->hasMany('App\Incident','id_cable');
    }

    public function reseau(){
        return $this->belongsTo('App\Reseau','id_type_reseau');
    }
}
