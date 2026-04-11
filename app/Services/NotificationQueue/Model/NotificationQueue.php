<?php

namespace App\Services\NotificationQueue\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationQueue extends Model
{
    use HasFactory;

    protected $table = 'notification_queue';

    protected $fillable = [
        'notification_payload',
        'retry_count',
        'is_sent',
        'sent_at',
        'error_message',
        'order',
        'client_id',
        'result',
        'type',
        'max_retry_count',
        'business_id',
        'unique_id',
        'is_locked',
        'parent_method',
        'has_error',
        'locked_at',
        'creator_user_sso_id',
        'updater_user_sso_id',
    ];

    protected $casts = [
        'is_sent' => 'boolean',
        'has_error' => 'boolean',
        'is_locked' => 'boolean',
        'sent_at' => 'timestamp',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
        'order' => 'integer',
        'business_id' => 'integer',
        'creator_user_sso_id' => 'integer',
        'updater_user_sso_id' => 'integer',
    ];

    protected $hidden = [
        'is_locked',
        'locked_at',
        'id'
    ];

    public function scopePending($query)
    {
        return $query->where('is_sent', false);
    }

    public function scopeSent($query)
    {
        return $query->where('is_sent', true);
    }

    public function scopeFailed($query)
    {
        return $query->where('is_sent', false)
            ->whereColumn('retry_count', '>=', 'max_retry_count');
    }
}
