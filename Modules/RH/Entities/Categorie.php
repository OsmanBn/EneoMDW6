<?php

namespace Modules\RH\Entities;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = "categories";
    protected $fillable = ['name'];

    public function besoin(){
        return $this->hasMany('Modules\RH\Entities\Besoin','id_categorie');
    }
}
