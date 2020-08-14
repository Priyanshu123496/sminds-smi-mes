<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class transporter_details extends Model
{
    //
    protected $fillable = [
        'name','GST','mode','address','city','state','pincode','email','phone'
    ];

    public $timestamps = false;
}
