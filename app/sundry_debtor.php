<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
class sundry_debtor extends Model
{


  protected $fillable = [
      'party_name', 'email_id','Mobile','Address','city','pincode','state','GST','distance'
  ];

}
