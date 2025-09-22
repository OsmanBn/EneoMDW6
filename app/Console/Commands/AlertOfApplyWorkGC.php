<?php

namespace App\Console\Commands;

use App\Jobs\Alert;
use Illuminate\Console\Command;
use Illuminate\Foundation\Bus\DispatchesJobs;

class AlertOfApplyWorkGC extends Command
{
    use DispatchesJobs;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'alert:work';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cette commande permet d\'alerter les utilisateurs ayant les requêtes en instances avec pour deadline proche ou depassée';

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
        $this->dispatch((new Alert('request-gc'))->onQueue('high'));
    }
}
