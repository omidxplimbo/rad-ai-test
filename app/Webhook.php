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
    protected $appends = ['queue_status_title'];

    public function getQueueStatusTitleAttribute()
    {
        $case = WebhookQueueStatusEnum::tryFrom($this->queue_status) ?? '';
        return $case ? $case->getTitle() : "";
    }

}
