<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProcessCollection extends Model
{

    protected $fillable = [
        "process_id",
        "collection_id",
    ];

    public function collection(){
        return $this->belongsTo(Collection::class);
    }

    public function process()
    {
        return $this->belongsTo(Process::class);
    }

}
