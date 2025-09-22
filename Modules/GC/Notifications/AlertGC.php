<?php

namespace Modules\GC\Notifications;

use App\Http\Controllers\MailController;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class AlertGC extends Notification
{
    use Queueable;
    private $informations;
    private $type;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($informations, $type = null)
    {
        $this->informations = $informations;
        $this->type = $type;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        if($this->type === null) return (new MailMessage)
                    ->subject('INSTANCES GRANDS COMPTES')
                    ->view('gc::mail.request',['informations'=>$this->informations]);
        else return (new MailMessage)
                    ->subject('INSTANCES GRANDS COMPTES')
                    ->view('gc::mail.kam',['informations'=>$this->informations]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
