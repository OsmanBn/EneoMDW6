<?php

namespace Modules\Supply\Entities;

use Illuminate\Database\Eloquent\Model;

class HistoryStatutSupply extends Model
{
    protected $table = "hstatut_supplies";
    protected $fillable = ['id_statut','id_supply','id_user'];
}
