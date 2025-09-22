<?php

namespace Modules\Program\Entities;

use Illuminate\Database\Eloquent\Model;

class Compteur extends Model
{
    protected $table = "cpter_cc_labo";
    protected $fillable = ["Compter"];
}
