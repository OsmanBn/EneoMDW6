<?php

namespace Modules\Authorization\Entities;

use App\Media;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Modules\ToDoList\Entities\MediaTask;

class ElectricianHabilitation extends Model
{
    protected $fillable = ['id_habilitation','id_electrician','ref','start_at','end_at', 'sign_at','sign_by','created_by',
                            'place','comment'];

    public function habilitation(){
        return $this->belongsTo(Habilitation::class, 'id_habilitation');
    }

    public function electrician(){
        return $this->belongsTo(Electrician::class,'id_electrician');
    }

    public function modify(){
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getAreaAttribute(){
        $area = $this->habilitation->name.' des Réseaux ';
        $area .= str_contains($this->habilitation->name,'H')?'HTA ':'';
        $area .= str_contains($this->habilitation->name,'B')?'/ BT ':'';
        $area .= ' de la '.$this->electrician->region->name;
        return $area;
    }

    public function media(){
        return $this->hasManyThrough(Media::class,MediaTask::class, 'id_task','id_incident')
            ->Where('media_tasks.type','=','habilitation');
    }
}
