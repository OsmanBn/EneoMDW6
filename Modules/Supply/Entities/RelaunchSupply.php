<?php

namespace Modules\Supply\Entities;

use Illuminate\Database\Eloquent\Model;

class RelaunchSupply extends Model
{
    protected $fillable = ['id_supply','id_relaunch','id_user','id_buyer','comment'];
}
