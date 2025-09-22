<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Depart extends Model
{
    protected $table="departs";
    protected $fillable = ['name','id_region','id_dex'];

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex(){
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function base(){
        return $this->hasMany('App\Base','id_depart');
    }

    public function incident(){
        return $this->hasMany('App\Incident','id_depart');
    }
}
