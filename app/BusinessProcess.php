<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessProcess extends Model
{

    use SoftDeletes;
    
    protected $fillable = [
        "business_id",
        "collection_id",
        "repetitive_id",
        "index_value",
        "process_id",
        "status",
        "orders",
        "response",
        "error"
    ];

    public function business(){
        return $this->belongsTo(Business::class);
    }

 
    public function process()
    {
        return $this->belongsTo(Process::class);
    }

    public function variables(){
        return $this->hasMany(BusinessVariable::class);
    }
}
