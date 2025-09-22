<?php

namespace Modules\Dispatching\Entities;

use Illuminate\Database\Eloquent\Model;

class FunctionAgencyDispatch extends Model
{
    protected $table = "function_agency_dispatches";
    protected $fillable = ['name'];
}
