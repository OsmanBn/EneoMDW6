<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class Mail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Elements de contact
     * @var array
     */
    private $informations;
    private $type;
    private $copy;
    private $attachs;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Array $infos, $type, $copy=null,$attachs=[])
    {
        $this->informations = $infos;
        $this->type = $type;
        $this->copy = $copy;
        $this->attachs = $attachs;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $informations = $this->informations;
        $mail = $this->from(\config('app.mail_username'),\config('app.name'));
        if ($this->type == 'confirm') {
            $mail->subject('MyDailyWork - Password Configuration');
            return $mail->view('mail.confirm',compact('informations'));
        } else if($this->type == 'newinfo'){
            $mail->subject('MyDailyWork - New Incident');
            return $mail->view('renseignements::mail.newinfo',compact('informations'));
        } else if($this->type == 'newrequest'){
            $mail->subject('MyDailyWork - New Request');
            $mail->cc($this->copy);
            return $mail->view('gc::mail.newrequest',compact('informations'));
        } else if($this->type == 'updaterequest'){
            $mail->subject('MyDailyWork - Request Resolve');
            $mail->cc($this->copy);
            return $mail->view('gc::mail.updaterequest',compact('informations'));
        }  else if($this->type == 'notifyrequest'){
            $mail->subject('MyDailyWork - Request Notification');
            $mail->cc($this->copy);
            return $mail->view('gc::mail.notifyrequest',compact('informations'));
        } else if($this->type == 'assignrequest'){
            $mail->subject('MyDailyWork - Request Assign');
            $mail->cc($this->copy);
            return $mail->view('gc::mail.assignrequest',compact('informations'));
        } else if($this->type == 'relaunchrequest'){
            $mail->subject('MyDailyWork - Request Relaunch');
            $mail->cc($this->copy);
            return $mail->view('gc::mail.relaunchrequest',compact('informations'));
        } else if($this->type == 'assign-supply'){
            $mail->subject('MyDailyWork - Request Assign');
            $mail->cc($this->copy);
            return $mail->view('supply::mail.assignbuyer',compact('informations'));
        }else if($this->type == 'create-supply'){
            $mail->subject('MyDailyWork - New Request');
            $mail->cc($this->copy);
            return $mail->view('supply::mail.create',compact('informations'));
        }else if($this->type == 'reply-supply'){
            $mail->subject('MyDailyWork - Reject Request');
            $mail->cc($this->copy);
            return $mail->view('supply::mail.reject',compact('informations'));
        }else if($this->type == 'relaunch-supply'){
            $mail->subject('MyDailyWork - Request Relaunch');
            $mail->cc($this->copy);
            return $mail->view('supply::mail.relaunch',compact('informations'));
        }else if($this->type == 'mail-reply-supply'){
            $mail->subject('MyDailyWork - Resolved Request');
            $mail->cc($this->copy);
            return $mail->view('supply::mail.resolve',compact('informations'));
        }else if($this->type == 'top-auth'){
            $mail->subject('MyDailyWork - Notification Sanction');
            foreach ($this->attachs as $attach)$mail->attach(public_path() . $attach->url, array('as'=>$attach->name.$attach->type,'mine'=>$attach->type));
            $mail->cc($this->copy);
            return $mail->view('authorization::mail.top',compact('informations'));
        }
    }
}