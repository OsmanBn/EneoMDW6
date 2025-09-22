<?php

namespace Modules\GC\Notifications;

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
    public function __construct($informations, $copies)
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
                    ->subject('INSTANCES NON ASSIGNEES')
                    ->cc($this->copies)
                    ->view('gc::mail.unassign',['informations'=>$this->informations]);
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
