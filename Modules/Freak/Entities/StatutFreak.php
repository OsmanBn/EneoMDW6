<?php

namespace Modules\Freak\Entities;

use Illuminate\Database\Eloquent\Model;

class StatutFreak extends Model
{
    protected $fillable = ['name'];
    protected $table = 'statut_freaks';
}
