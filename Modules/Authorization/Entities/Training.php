<?php

namespace Modules\Authorization\Entities;

use App\Media;
use App\Module;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Modules\ToDoList\Entities\MediaTask;

class Training extends Model
{
    protected $fillable = ['id_type','id_purpose','code','name','validity','activate','visibility','comment','created_by','updated_by'];

    public function type(){
        return $this->belongsTo(TypeTraining::class, 'id_type');
    }

    public function purpose(){
        return $this->belongsTo(PurposeTraining::class, 'id_purpose');
    }

    public function creer(){
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modify(){
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function media(){
        return $this->hasManyThrough(Media::class,MediaTask::class, 'id_task','id_incident')
            ->Where('media_tasks.type','=','training');
    }


}
