<?php

namespace App;

use Core\Packages\webhook\src\enums\WebhookQueueStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    use HasFactory;
    protected $connection = 'webhook';
    protected $guarded = ['id'];
    protected $casts = [
        'queue_status' => WebhookQueueStatusEnum::class,
        'params' => 'array'
    ];

}
