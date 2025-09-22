<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Mail\Mail as MyMail;
use Illuminate\Support\Facades\Mail;

class sendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $array;
    private $type;
    private $copy;
    private $attachs;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($array, $type, $copy = null, $attachs = [])
    {
        $this->array = $array;
        $this->type = $type;
        $this->copy = $copy;
        $this->attachs = $attachs;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->array['email'])->send(new MyMail($this->array, $this->type, $this->copy,$this->attachs));
    }
}
