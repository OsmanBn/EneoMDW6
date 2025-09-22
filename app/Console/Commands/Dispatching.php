<?php

namespace App\Console\Commands;

use App\Jobs\Alert;
use Illuminate\Console\Command;
use Illuminate\Foundation\Bus\DispatchesJobs;

class Dispatching extends Command
{
    use DispatchesJobs;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dispatch:relaunch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cette commande permet de faire les relances de toutes les incohérences du dispatching';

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
        $this->dispatch((new Alert('cashier-dispatch'))->onQueue('high'));
    }
}
