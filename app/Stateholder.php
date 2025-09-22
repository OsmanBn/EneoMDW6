<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Stateholder extends Model
{
    protected $table = "stateholders";
    protected $fillable = ['name'];

    public function incident(){
        return $this->belongsTo('App\Incident','id_stateholder');
    }

}
