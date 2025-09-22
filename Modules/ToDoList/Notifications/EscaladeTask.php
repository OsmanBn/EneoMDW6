<?php

namespace Modules\ToDoList\Notifications;

use App\Jobs\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class EscaladeTask extends Notification
{
    use Queueable;
    private $informations;
    private $email;
    private $type;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($informations,$email,$type=null)
    {
        $this->informations = $informations;
        $this->email = $email;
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
        if($this->type == null) return (new MailMessage)
            ->subject('ESCALADE TACHE')
            ->cc($this->email)
            ->view('todolist::mail.escalade',['informations'=>$this->informations]);
        else return (new MailMessage)
            ->subject('ESCALADE TACHE')
            ->cc($this->email)
            ->view('todolist::mail.timeout',['informations'=>$this->informations]);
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
