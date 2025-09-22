<?php

namespace App\Console\Commands;

use App\Jobs\Alert;
use Illuminate\Console\Command;
use Illuminate\Foundation\Bus\DispatchesJobs;

class Task extends Command
{
    use DispatchesJobs;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:task';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Commande qui sera exécutée toutes les heures pour créer les tâches';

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
        $this->dispatch((new Alert('task'))->onQueue('high'));
    }
}
