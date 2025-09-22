<?php

namespace App\Http\Controllers;

use App\Jobs\sendEmailJob;
use App\Mail\Mail as MyMail;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{

    public function __construct(Array $array, $type, $copy=null, $attachs=[])
    {
        $this->send($array,$type,$copy,$attachs);
    }

    public function send(Array $array, $type, $copy, $attachs)
    {
        $this->dispatch((new sendEmailJob($array,$type,$copy,$attachs))->onQueue('high'));

    }
}
