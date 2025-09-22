<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $table = 'group_tasks';
    protected $fillable = ['name','id_create','comment','visibility'];


    public function users(){
        return $this->belongsToMany('App\User','group_user_tasks',
            'id_group','id_user');
    }

    public function create(){
        return $this->belongsTo('App\User','id_create');
    }

    public function getCountAttribute(){
        return $this->users()->count();
    }
}
