<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class mst_rcd_uts extends Model
{
    //
    protected $fillable = [
        'id', 'modified','party_name','composition','size','size','	semi_final','	min_uts','max_uts',
        '	min_elog','max_elog','Note'
    ];

}
