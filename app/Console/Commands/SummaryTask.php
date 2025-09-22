<?php

namespace App\Console\Commands;

use App\Jobs\Alert;
use Illuminate\Console\Command;
use Illuminate\Foundation\Bus\DispatchesJobs;

class SummaryTask extends Command
{
    use DispatchesJobs;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'summary:task';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'La commande qui envoi chaque matin la situation des activités des utilisateurs';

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
        $this->dispatch((new Alert('summary'))->onQueue('high'));
        $this->dispatch((new Alert('task'))->onQueue('high'));
        $this->dispatch((new Alert('outOfDelay'))->onQueue('high'));
        $this->dispatch((new Alert('relaunch-supply'))->onQueue('high'));
        $this->dispatch((new Alert('late-supply'))->onQueue('high'));
        $this->dispatch((new Alert('reply-supply'))->onQueue('high'));
    }
}
