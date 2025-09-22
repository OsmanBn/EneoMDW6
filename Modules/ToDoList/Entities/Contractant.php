<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class Contractant extends Model
{
    protected $table = "contractant_tasks";
    protected $fillable = [];

    public function contractant(){
        return $this->hasMany('Modules\ToDoList\Entities\ContractantTeam','id_contractant');
    }
}
