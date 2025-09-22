<?php

namespace Modules\RH\Entities;

use Illuminate\Database\Eloquent\Model;

class Fonction extends Model
{
    protected $table = "fonctions";
    protected $fillable = ['name'];

    public function feuille(){
        return $this->belongsTo('Modules\RH\Entities\Feuille','id_feuille');
    }
}
