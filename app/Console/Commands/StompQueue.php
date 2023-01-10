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
            'host' => 'example.com',
            'port' => 1000,
            'login' => 'theLogin',
        ]);

        $context = $factory->createContext();

        dd($context);

    }
}
