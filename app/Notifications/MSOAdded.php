<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class MSOAdded extends Notification
{
  protected $mso;

  public function __construct($mso)
  {
      $this->mso = $mso;
  }

  public function via($notifiable)
  {
      return ['database']; //need to create notifications table check the below link
  }

  public function toArray($notifiable)
  {
     return [
            'mso_id' => $this->mso->id,
            'mso_name' => $this->mso->name,
        ];
  }

}
