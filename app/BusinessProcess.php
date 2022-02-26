<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BusinessProcess extends Model
{
    protected $fillable = [
        "deployment_business_id",
        "deployment_process_id",
        "status",
        "response"
    ];

    public function business(){
        return $this->belongsTo(DeploymentBusiness::class, "deployment_business_id");
    }

    public function process()
    {
        return $this->belongsTo(DeploymentProcess::class, "deployment_process_id");
    }

    public function variables(){
        return $this->hasMany(BusinessProcessVariable::class);
    }
}
