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
        $factory = new StompConnectionFactory([
            'host' => '10.56.12.25',
            'port' => 5672,
            'login' => 'root',
            'password' => 'royLhAvLRdG1lObqPcprODFwm'
        ]);

        $context = $factory->createContext();

        $fooQueue = $context->createQueue('foo');

        $consumer = $context->createConsumer($fooQueue);

        dd($consumer);

        $message = $consumer->receive();

        $consumer->acknowledge($message);

    }
}
