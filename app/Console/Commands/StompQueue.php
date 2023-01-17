<?php

namespace App\Console\Commands;

use Enqueue\Stomp\StompConnectionFactory;
use Illuminate\Console\Command;
use Exception;

use Stomp\Client;
use Stomp\Network\Connection;
use Stomp\Network\Observer\HeartbeatEmitter;
use Stomp\StatefulStomp;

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
        $factory = new StompConnectionFactory('stomp://192.168.112.23:61613?login=root&password=j]Bm0RU8gLhbPUG');

        $context = $factory->createContext();

        $fooQueue = $context->createQueue('cms-in-CMS');

        $consumer = $context->createConsumer($fooQueue);

        $message = $consumer->receive();

        dd( $message);

        // $connection = new Connection('tcp://192.168.112.23:61613');
        // $client = new Client($connection);
        // $client->setLogin('root', 'j]Bm0RU8gLhbPUG');
        // try {
        //     $client->connect();
        // } catch (Exception $e) {
        //     dd($e->getMessage());
        // }
        // $stomp = new StatefulStomp($client);
        // $stomp->subscribe('cms-in-CMS');
        // $stomp->begin();

        // dd( $stomp->read() );
    }
}
