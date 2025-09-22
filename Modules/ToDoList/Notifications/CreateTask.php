<?php

namespace Modules\ToDoList\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class CreateTask extends Notification
{
    use Queueable;
    private $informations;
    private $copie;
    private $transfert;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($informations, $copie = null, $transfert = false)
    {
        $this->informations = $informations;
        $this->copie = $copie;
        $this->transfert = $transfert;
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
        if($this->transfert) $page = 'transfert';
        else $page = 'new';
        if($this->copie != null)
        return (new MailMessage)
            ->subject('NOUVELLE TACHE')
            ->cc($this->copie->email)
            ->view('todolist::mail.'.$page,['informations'=>$this->informations]);
        else return (new MailMessage)
            ->subject('NOUVELLE TACHE')
            ->view('todolist::mail.'.$page,['informations'=>$this->informations]);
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
