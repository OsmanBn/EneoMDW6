<?php

namespace Modules\Authorization\Entities;

use Illuminate\Database\Eloquent\Model;

class OrganeAuthorization extends Model
{
    protected $fillable = ['name'];

    public function session(){
        return $this->hasMany(Session::class,'id_center');
    }
}
