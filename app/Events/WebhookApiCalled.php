<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WebhookApiCalled
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $responseObject;
    public $service;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($service, $responseObject)
    {
        $this->responseObject = $responseObject;
        $this->service = $service;
    }

}
