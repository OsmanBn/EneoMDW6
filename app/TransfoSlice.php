<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TransfoSlice extends Model
{
    protected $table = "transfo_slices";
    protected $fillable = ['id_incident','id_transfo','nombre'];

    public function transfo(){
        return $this->belongsTo('App\Transfo','id_transfo');
    }

    public function incident(){
        return $this->belongsTo('App\Incident','id_incident');
    }
}
