<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BusinessProcess extends Model
{
    protected $fillable = [
        "business_id",
        "collection_id",
        "process_id",
        "status",
        "orders",
        "response"
    ];

    public function business(){
        return $this->belongsTo(Business::class);
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }
    
    public function process()
    {
        return $this->belongsTo(Process::class);
    }

    public function variables(){
        return $this->hasMany(BusinessVariable::class);
    }
}
