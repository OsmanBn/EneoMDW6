<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cause extends Model
{
    protected $table="causes";
    protected $fillable = ['name'];

    public function incident(){
        return $this->hasMany('App\Incident','id_cause');
    }
}
