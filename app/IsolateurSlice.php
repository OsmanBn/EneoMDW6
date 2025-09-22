<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class IsolateurSlice extends Model
{
    protected $table = "isolateur_slices";
    protected $fillable = ['id_incident','id_isolateur','nombre'];

    public function isolateur(){
        return $this->belongsTo('App\Isolateur','id_isolateur');
    }

    public function incident(){
        return $this->belongsTo('App\Incident','id_incident');
    }
}
