<?php

namespace Modules\Dispatching\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class Relaunch extends Notification
{
    use Queueable;
    private $informations;
    private $copies;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($informations,$copies=null)
    {
        $this->informations = $informations;
        $this->copies = $copies;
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
        return (new MailMessage)
            ->subject('ASSIGN SUMMARY')
            ->cc($this->copies)
            ->view('dispatching::mail.relaunch',['informations'=>$this->informations]);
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
