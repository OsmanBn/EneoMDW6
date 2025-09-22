<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CableSlide extends Model
{
    protected $table = "cable_slices";
    protected $fillable = ['id_incident','id_cable','nombre'];

    public function cable(){
        return $this->belongsTo('App\Cable','id_cable');
    }

    public function incident(){
        return $this->belongsTo('App\Incident','id_incident');
    }
}
