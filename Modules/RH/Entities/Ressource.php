<?php

namespace Modules\RH\Entities;

use Illuminate\Database\Eloquent\Model;

class Ressource extends Model
{
    protected $table = "ressources";
    protected $fillable = ['name','matricule','id_grade','utilise'];

    public function besoin(){
        return $this->hasOne('Modules\RH\Entities\Besoin','id_ressource');
    }

    public function grade(){
        return $this->belongsTo('Modules\RH\Entities\Grade','id_grade');
    }
}
