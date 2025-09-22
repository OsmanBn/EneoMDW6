<?php

namespace Modules\ToDoList\Entities;

use App\Media;
use App\Module;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Task extends Model
{
    protected $table = "tasks";
    protected $fillable = ['id_processus','id_frequence','id_escalade','id_supervision','id_alert','id_user',
                            'id_group','name','comment','visibility','count','current_deadline','delai','transfert'];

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
        return $this->hasMany('Modules\ToDoList\Entities\Element','id_task')->Where('type','create');
    }

    public function group(){
        return $this->belongsTo('Modules\ToDoList\Entities\Group','id_group')->where('visibility',true);
    }

    public function date(){
        return $this->hasMany(SequenceDate::class,'id_task')->orderBy('id','ASC');
    }

    public function contractant(){
        return $this->belongsToMany(Contractant::class,'contractant_matching_tasks',
            'id_task','id_contractant')->orderBy('name','ASC');
    }

    public function media(){
        return $this->hasManyThrough(Media::class,MediaTask::class, 'id_task','id_incident')
            ->Where('media_tasks.type','=','task');
    }
}
