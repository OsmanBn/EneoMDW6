<?php

namespace Modules\ToDoList\Entities;

use Illuminate\Database\Eloquent\Model;

class ContractantMatching extends Model
{
    protected $table = "contractant_matching_tasks";
    protected $fillable = ['id_task','id_contractant'];

}
