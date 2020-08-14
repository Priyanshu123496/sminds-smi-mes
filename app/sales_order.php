<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class sales_order extends Model
{
    //
    protected $fillable = [
        'id','name','shippingto','booking','so_date','composition','size','hardness','quantity','	rate',
        'po_number','paid','SO_status','	Total_dispatched','Pending_order','work_order_qauntity',
        'work_order_pending_to_dispatch','note','	hmr_no'
    ];

}
