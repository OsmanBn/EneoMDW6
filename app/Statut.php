<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Statut extends Model
{

    protected $table = "statuts";
    protected $fillable = ['name'];

    public function incident(){
        return $this->hasMany('App\Incident','id_statut');
    }
}
