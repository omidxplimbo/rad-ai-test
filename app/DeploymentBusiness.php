<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DeploymentBusiness extends Model
{
    protected $fillable = [
        "name",
        "api_token",
        "client_secret",
        "client_id",
    ];
}
