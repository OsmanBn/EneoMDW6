<?php

namespace Modules\ToDoList\Entities;

use App\Http\Controllers\HomeController;
use Illuminate\Database\Eloquent\Model;

class Secteur extends Model
{
    protected $table = 'processus_tasks';
    protected $fillable = ['name','id_icon','color','comment','id_domaine'];

    public function icon(){
        return $this->belongsTo('Modules\ToDoList\Entities\Icon','id_icon');
    }

    public function domaine(){
        return $this->belongsTo('Modules\ToDoList\Entities\Domaine','id_domaine');
    }

    public function getFondAttribute(){
        return '/store/Task/'.HomeController::$fond;
    }


}
