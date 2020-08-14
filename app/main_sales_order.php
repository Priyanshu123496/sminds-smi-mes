<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class main_sales_order extends Model
{
    //
    protected $fillable = [
        'id','name','shippingto','booking','so_date','composition','size','hardness','quantity','	rate',
        'po_number','po_date','paid','SO_status','hmr_no','note','username'
    ];

}
