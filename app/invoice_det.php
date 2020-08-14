<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class invoice_det extends Model
{
    //
    protected $fillable = [
        'inv_no', 'date','transport','Frieght_paid','auto_no','party_name','booking',
        'po_number','po_date','compo','size','quantity','rate','final_qty','total_bundle',
        'sub_total','final_total','gst','final_amount','wo_id','post_status','lr','status',
        'ebn','eb_status','supply_type','sub_type'
    ];

}
