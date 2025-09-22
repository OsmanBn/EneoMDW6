<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class Domaine extends Model
{
    protected $table = "domaine_tasks";
    protected $fillable = ['name','namespace'];

    public function secteur(){
        return $this->hasMany('Modules\ToDoList\Entities\Domaine','id_domaine');
    }
}
