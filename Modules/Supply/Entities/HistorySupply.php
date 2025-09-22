<?php

namespace Modules\Supply\Entities;

use Illuminate\Database\Eloquent\Model;

class HistorySupply extends Model
{
    protected $fillable = ['id_supply','name','id_region','id_dex','id_direction','invest','code','chief','id_statut','id_buyer','begin_date','analyze_date','buyer_date','cadrage_date',
        'mount_date','sign_date','valid_date','approve_date','launch_date','receive_date','assign_date','end_date','analyze_prev_date','buyer_prev_date','cadrage_prev_date',
        'mount_prev_date','sign_prev_date','valid_prev_date','approve_prev_date','launch_prev_date','receive_prev_date','assign_prev_date','end_prev_date',
        'created_by','description','comment','resolve','reply','visibility','updated_by'];
}
