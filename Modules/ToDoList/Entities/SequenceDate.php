<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class SequenceDate extends Model
{
    protected $table = "frequence_date_tasks";
    protected $fillable = ['id_frequence','id_task','date_in','date_out'];

    public function frequence(){
        return $this->belongsTo('Modules\ToDoList\Entities\Sequence','id_frequence');
    }

    public function task(){
        return $this->belongsTo('Modules\ToDoList\Entities\Task','id_task');
    }
}
