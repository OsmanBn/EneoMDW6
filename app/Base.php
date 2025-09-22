<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Base extends Model
{
    protected $table = "bases";
    protected $fillable = ['name','id_region','id_dex','id_depart'];

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex(){
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function depart(){
        return $this->belongsTo('App\Depart','id_depart');
    }

    public function incident(){
        return $this->hasMany('App\Incident','id_base');
    }


}
