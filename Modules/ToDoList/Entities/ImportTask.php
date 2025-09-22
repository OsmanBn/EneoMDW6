<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class ImportTask extends Model
{
    protected $fillable = ["current_deadline"];

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex(){
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function agence(){
        return $this->belongsTo('Modules\Freak\Entities\Agence','id_agence');
    }

    public function processus(){
        return $this->belongsTo('Modules\ToDoList\Entities\Secteur','id_processus');
    }

    public function frequence(){
        return $this->belongsTo('Modules\ToDoList\Entities\Sequence','id_frequence');
    }

    public function create(){
        return $this->belongsTo('App\User','id_user');
    }

    public function supervision(){
        return $this->belongsTo('App\User','id_supervision');
    }

    public function alert(){
        return $this->belongsTo('Modules\ToDoList\Entities\Alert','id_alert');
    }

    public function escalade(){
        return $this->belongsTo('App\User','id_escalade');
    }

    public function user(){
        return $this->belongsToMany('App\User','detail_tasks',
            'id_task','id_user')->distinct();
    }

    public function detail(){
        return $this->hasMany('Modules\ToDoList\Entities\Element','id_task')->Where('type','import');
    }

    public function group(){
        return $this->belongsTo('Modules\ToDoList\Entities\Group','id_group')->where('visibility',true);
    }

    public function date(){
        return $this->hasMany('Modules\ToDoList\Entities\SequenceDate','id_task')->orderBy('id','ASC');
    }

    public function contractant(){
        return $this->belongsToMany('Modules\ToDoList\Entities\Contractant','contractant_matching_tasks',
            'id_task','id_contractant')->orderBy('name','ASC');
    }

    public function media(){
        return $this->hasManyThrough('App\Media','Modules\ToDoList\Entities\MediaTask',
            'id_task','id_incident')->Where('media_tasks.type','task');
    }
}
