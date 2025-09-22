<?php

namespace Modules\GC\Entities;

use Illuminate\Database\Eloquent\Model;

class Compteur extends Model
{
    protected $table = "Cpter_cc_labo";
    protected $fillable = ["Compter"];
}
