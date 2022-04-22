<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class size_list extends Model
{
    //
    protected $fillable = [
        'shape', 'size_mm','size_th','SWG','size_mmw','size_thw','SWGw' , 'sizetype'
    ];
}
