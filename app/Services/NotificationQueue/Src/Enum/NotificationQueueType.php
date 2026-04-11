<?php

namespace App\Services\NotificationQueue\Src\Enum;

enum NotificationQueueType: string
{
    case SMS = 'sms';
    case EMAIL = 'email';

}
