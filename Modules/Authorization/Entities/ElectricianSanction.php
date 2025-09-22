<?php

namespace Modules\Authorization\Entities;

use App\Media;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Modules\ToDoList\Entities\MediaTask;

class ElectricianSanction extends Model
{
    protected $fillable = ['id_result','id_electrician','start_at','end_at', 'sign_at','sign_by','comment','correction','decision','motif','created_by'];

    public function result(){
        return $this->belongsTo(Result::class, 'id_result');
    }

    public function electrician(){
        return $this->belongsTo(Electrician::class,'id_electrician');
    }

    public function modify(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function media(){
        return $this->hasManyThrough(Media::class,MediaTask::class, 'id_task','id_incident')
            ->Where('media_tasks.type','=','sanction');
    }
}
