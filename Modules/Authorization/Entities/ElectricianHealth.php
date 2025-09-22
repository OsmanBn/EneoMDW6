<?php

namespace Modules\Authorization\Entities;

use App\Media;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Modules\ToDoList\Entities\MediaTask;

class ElectricianHealth extends Model
{
    protected $fillable = ['id_health','id_electrician','ref','start_at','end_at', 'sign_at','sign_by','created_by',
        'place','comment'];

    public function health(){
        return $this->belongsTo(Health::class, 'id_health');
    }

    public function electrician(){
        return $this->belongsTo(Electrician::class,'id_electrician');
    }

    public function modify(){
        return $this->belongsTo(User::class, 'created_by');
    }

    public function media(){
        return $this->hasManyThrough(Media::class,MediaTask::class, 'id_task','id_incident')
            ->Where('media_tasks.type','=','health');
    }
}
