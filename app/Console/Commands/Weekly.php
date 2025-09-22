<?php

namespace App\Console\Commands;

use App\Jobs\Alert;
use Illuminate\Console\Command;
use Illuminate\Foundation\Bus\DispatchesJobs;

class Weekly extends Command
{
    use DispatchesJobs;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'week:relaunch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Permet de faire toutes les relances hebdomadaires';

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
        $this->dispatch((new Alert('unassign-gc'))->onQueue('high'));
    }
}
