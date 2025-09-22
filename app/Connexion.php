<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Connexion extends Model
{
    protected $fillable = ['id_user','hour','ip_adress','session','module','link','request'];
}
