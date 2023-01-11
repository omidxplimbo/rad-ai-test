<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Enqueue\Stomp\StompConnectionFactory;

class StompQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stompQueue:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

        $factory = new StompConnectionFactory('stomp+activemq://example.com:1000?login=theLogin');

        $context = $factory->createContext();

        $cmsInCmsQueue = $context->createQueue('CMS-in-CMS');

        $consumer = $context->createConsumer($cmsInCmsQueue);

        $message = $consumer->receive();

        $cmsOutCmsQueue = $context->createQueue('CMS-out-CMS');

        dd($message);

    }
}
