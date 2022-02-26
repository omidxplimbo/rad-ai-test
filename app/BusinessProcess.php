<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BusinessProcess extends Model
{
    protected $fillable = [
        "deployment_business_id",
        "deployment_process_id"
    ];
}
