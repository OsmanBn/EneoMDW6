<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class ContractantTeam extends Model
{
    protected $table = "contractant_team_tasks";
    protected $fillable = ['id_region','id_dex','id_contractant','id_user','nombre','visibility'];

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }
    public function dex(){
        return $this->belongsTo('App\Dex','id_dex');
    }
    public function contractant(){
        return $this->belongsTo('Modules\ToDoList\Entities\Contractant','id_contractant');
    }
    public function user(){
        return $this->belongsTo('App\User','id_user');
    }
}
