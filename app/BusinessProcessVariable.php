<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BusinessProcessVariable extends Model
{
    protected $fillable = [
        "business_process_id",
        "name",
        "type",
        "value",
    ];
}
