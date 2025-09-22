<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class Icon extends Model
{
    protected $table = 'icon_tasks';
    protected $fillable = ['name'];

    public function secteur(){
        return $this->belongsTo('Modules\ToDoList\Entities\Secteur','id','id_icon');
    }
}
