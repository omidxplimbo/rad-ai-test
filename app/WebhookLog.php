<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    use HasFactory;
    protected $connection = 'webhook';
    protected $guarded = ['id'];
    public $timestamps = false;

}
