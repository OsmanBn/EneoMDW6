<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class GroupUser extends Model
{
    protected $table = 'group_user_tasks';
    protected $fillable = ['id_group','id_user'];
}
