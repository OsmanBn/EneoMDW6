<?php

namespace Modules\Authorization\Entities;

use Illuminate\Database\Eloquent\Model;

class HTraining extends Model
{
    protected $fillable = ['id_training','id_type','id_purpose','code','name','validity',
                            'activate','created_by','updated_by','visibility','comment'];
}
