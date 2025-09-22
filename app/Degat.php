<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Degat extends Model
{

    protected $table = "degats";
    protected $fillable = ['name'];

    public function incident(){
        return $this->hasMany('App\Incident','id_degat');
    }
}
