<?php

namespace Modules\GC\Notifications;

use App\Http\Controllers\MailController;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class EscaladeGC extends Notification
{
    use Queueable;
    private $informations;
    private $copies;
    private $type;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($informations,$copies, $type = null)
    {
        $this->informations = $informations;
        $this->copies = $copies;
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
        return (new MailMessage)
            ->subject('INSTANCES GRANDS COMPTES - HORS DELAIS')
            ->cc($this->copies)
            ->view('gc::mail.daily',['informations'=>$this->informations]);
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
