<?php

namespace Modules\CutOff\Entities;

use Illuminate\Database\Eloquent\Model;

class CompanyCut extends Model
{
    protected $fillable = ['name'];

    public function team(){
        return $this->hasMany('Modules\CutOff\Entities\TeamCut','id_company');
    }
}
