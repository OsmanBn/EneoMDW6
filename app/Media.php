<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = "medias";
    protected $fillable = ['name','type','url','id_incident','id_module'];

    public function incident(){
        return $this->belongsTo('App\Incident','id_incident');
    }
}
