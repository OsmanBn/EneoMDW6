<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class Sequence extends Model
{
    protected $table = 'frequence_tasks';
    protected $fillable = ['name','number_day'];

    public function date(){
        return $this->hasMany('Modules\ToDoList\Entities\SequenceDate','id_frequence');
    }
}
