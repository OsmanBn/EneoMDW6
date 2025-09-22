<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $table = 'alert_tasks';
    protected $fillable = ['name','number','hour','comment'];


}
