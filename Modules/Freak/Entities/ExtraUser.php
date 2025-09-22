<?php

namespace Modules\Freak\Entities;

use Illuminate\Database\Eloquent\Model;

class ExtraUser extends Model
{
    protected $fillable = ['id_module','id_user','param'];

    public function module(){
        return $this->belongsTo('App\Module','id_module');
    }

    public function user(){
        return $this->belongsTo('App\User','id_user');
    }
}
