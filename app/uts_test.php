<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class uts_test extends Model
{
    //
    protected $fillable = [
        'id', 'date','wo_id','bundle_no','f_size','net_wt','max_load','max_elog','break_load',
        'break_elog','uts','note','status','gross_weight','inv_status','inv_no',
        'rejection_note'
    ];
}
