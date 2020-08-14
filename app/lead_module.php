<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class lead_module extends Model
{
    //
    protected $fillable = [
        'Date', 'person_name','company_name','ph_no','email_id','address','product',
        'source','status','assign'
    ];

}
