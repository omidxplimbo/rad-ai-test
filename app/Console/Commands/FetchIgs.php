<?php

namespace App\Console\Commands;
use Core\System\Http\Traits\FetchIgsToRedisTrait;

use Illuminate\Console\Command;

class FetchIgs extends Command
{
    use FetchIgsToRedisTrait;

    protected $signature = 'fetchIgs:start';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        dd($this->fetchIgs());
    }
}
