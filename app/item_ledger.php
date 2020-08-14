<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class item_ledger extends Model
{
    //
    protected $fillable = [
        'composition', 'size_mm','size_th','semi_final_size'
    ];
}
