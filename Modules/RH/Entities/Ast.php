<?php

namespace Modules\RH\Entities;

use Illuminate\Database\Eloquent\Model;

class Ast extends Model
{
    protected $table = "asts";
    protected $fillable = ['name'];

    public function besoin(){
        return $this->hasMany('Modules\RH\Entities\Besoin','id_ast');
    }
}
