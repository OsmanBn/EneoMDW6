<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PoteauSlice extends Model
{
    protected $table = "poteau_slices";
    protected $fillable = ['id_incident','id_poteau','nombre'];

    public function poteau(){
        return $this->belongsTo('App\Poteau','id_poteau');
    }

    public function incident(){
        return $this->belongsTo('App\Incident','id_incident');
    }
}
