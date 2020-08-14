<?php

namespace App;

use App\Notifications\MSOAdded;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable;
    use HasRoles;

    protected $fillable = [
        'id','company_name','name','email','password','type'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
    public function sendClientAddedNotification($mso)
    {
      $this->notify(new MSOAdded($mso));
    }
}
