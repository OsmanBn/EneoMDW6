<?php

namespace Modules\Authorization\Entities;

use Illuminate\Database\Eloquent\Model;

class HSession extends Model
{
    protected $fillable = ['id_session','id_region','id_training','id_purpose','id_parent','id_habilitation','code','name',
        'date','trainer','id_center','place','hour','duration','mark','start_at','end_at','comment','created_by','updated_by','visibility'];
}
