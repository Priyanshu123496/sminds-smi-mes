<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\User;
use Auth;
use DB;
/*
        This controller is created for displaying the all sundry debtors records
        the functionality of this page are:
        -add new party detail
        -Edit or  delete the page records
        -also we can serarch any field wise records


      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

not in used 
*/
class headerController extends Controller
{
  public function index(Request $request)
      {
          \Artisan::call('cache:clear');

          error_reporting(0);
          $user_party = DB::table('users')
                      ->where('name',Auth::user()->name)
                    ->pluck('company_name');

          $party_package = DB::table('party_packages')
                          ->where('party_name',$user_party[0])
                          ->pluck('package');

          $access_pages = DB::table('pages');
          if($party_package[0] == 'Basic')
          {
            $access_pages->where('Basic','yes');
          }
          if($party_package[0] == 'Advance')
          {
            $access_pages->where('Advance','yes');
          }
          if($party_package[0] == 'Super_Advance')
          {
            $access_pages->where('Super_Advance','yes');
          }

          $access_pages=$access_pages->get();
          foreach ($access_pages as $key => $value)
          {
            // code...
            $sub_type[]=$access_pages[$key]->sub_type;
          }

          $sub_type=array_unique($sub_type);
          //print_r($sub_type);
          return view('layouts.header',compact('access_pages','sub_type'));

      } //end function


} //end controller
