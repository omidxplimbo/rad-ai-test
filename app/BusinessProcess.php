<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BusinessProcess extends Model
{
    protected $fillable = [
        "deployment_business_id",
        "deployment_process_id"
    ];

    public function business(){
        return $this->belongsTo(DeploymentBusiness::class, "deployment_business_id");
    }
}
