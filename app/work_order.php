<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class work_order extends Model
{
    //
    protected $fillable = [
        'id', 'party_name','Composition','Size','semi_final','Quantity','so_id','wo_dispatched','	WO_status',
        'pre_status','post_status','hmr_no','invoice_status','net_weight','gross_weight','batch_no',
        '	inv_no'
    ];

}
