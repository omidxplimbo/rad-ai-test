<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DeploymentProcess extends Model
{
    protected $fillable = [
        "name",
        "request"
    ];
    
}
