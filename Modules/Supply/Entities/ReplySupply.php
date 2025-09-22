<?php

namespace Modules\Supply\Entities;

use Illuminate\Database\Eloquent\Model;

class ReplySupply extends Model
{
    protected $fillable = ['id_supply','id_user','reply','comment'];

    public function supply(){
        return $this->belongsTo('Modules\Supply\Entities\Supply','id_supply');
    }
}
