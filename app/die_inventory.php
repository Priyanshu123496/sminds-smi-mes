<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class die_inventory extends Model
{
    //
    protected $fillable = [
        'shape','outer_size','diameter','breadth','status'
    ];

    public $timestamps = false;
}
