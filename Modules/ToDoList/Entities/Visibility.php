<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class Visibility extends Model
{
    protected $table = "visibility_tasks";
    protected $fillable = ['id_user','id_task','muet','refus','type'];

    public function getRelationAttribute(){
        if($this->type == 'task') return 'Modules\ToDoList\Entities\Task';
        else return 'Modules\ToDoList\Entities\Element';
    }

    public function task(){
        return $this->morphTo(null,'relation','id_task');
    }

    public function user(){
        return $this->belongsTo('App\User','id_user');
    }

}
