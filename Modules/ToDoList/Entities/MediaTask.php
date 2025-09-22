<?php

namespace Modules\ToDoList\Entities;

use App\Module;
use Illuminate\Database\Eloquent\Model;

class MediaTask extends Model
{
    protected $fillable = ['id_task','type'];

    public function task(){
        return $this->morphTo(null,'relation','id_task');
    }

    public function getRelationAttribute(){
        if($this->type == 'task') return 'Modules\ToDoList\Entities\Task';
        else return 'Modules\ToDoList\Entities\Element';
    }

    public function media(){
        return $this->hasMany('App\Media','id_incident')
            ->Where('id_module',Module::Where('name','task')->first()->id);
    }
}
