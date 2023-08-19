<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\transporter_details;
use Auth;
/*
        This controller is created for displaying the all transporter_details
        the functionality of this page are:
        -add new transporter_details
        -Edit or  delete the transporter_details
        -also we can serarch any field wise records


      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class TransportController extends Controller {
  public function index(Request $request)
      {

        $transporter_details = DB::table('transporter_details');
        $tname = $request->searchtname;
        $email = $request->searchemail;
        $mobile = $request->searchmobile;
        $gst = $request->searchgst;
       if($request->searchtname  != '')
       {
         $transporter_details->where('name', 'like', '%' . $request->searchtname . '%');
       }
       if($request->searchemail  != '')
       {
         $transporter_details->where('email', 'like', '%' . $request->searchemail . '%');
       }
       if($request->searchmobile != '')
       {
          $transporter_details->where('phone', 'like',  $request->searchmobile . '%');
       }
       if($request->searchgst  != '')
       {
         $transporter_details->where('GST', 'like',  $request->searchgst . '%');
       }
           $transporter_detailss = $transporter_details->get();
           //print_r($sundry_debtorss);
           $transporter_details = $transporter_details->paginate(8);
           $transporter_data = DB::table('transporter_details')
                              ->get();
                                       
        /*   $user_party = DB::table('users')
                       ->where('name',Auth::user()->name)
                     ->pluck('company_name');

           $party_package = DB::table('party_packages')
                           ->where('name',$user_party[0])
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
           }*/
      //searching code end
      $sub_type ='';     $access_pages = '';
              return view('transporter_details.ajax', compact('tname','email','gst','mobile','transporter_data','sub_type','transporter_details','transporter_detailss','access_pages'));//display search wise records
      }

      public function create(Request $request)//add new reocrd
      {
        $exi_data =DB::table('transporter_details')
                        ->orderBy('name','asc')
                        ->get();
          if ($request->isMethod('get'))
              return view('transporter_details.form',compact('exi_data'));
          else {
            /*$ex_flag = 0;
               //print_r($ex_flag);
                  foreach ($exi_data as $key => $value)
                  {

                    if($exi_data[$key]->email_id == $request->email_id)
                    {
                      foreach ($exi_data as $key => $value)
                      {
                        if($exi_data[$key]->name == strtoupper($request->name))
                        {
                          $ex_flag = 1;
                        }
                      }
                    }
                  }
                  if($ex_flag == 1)
                  {
                    echo "<script>window.location.replace('/transporter')</script>";
                  }
                  else
                  {*/
                    $transporter_details = new transporter_details();
                    $transporter_details->name = strtoupper($request->name);
                    $transporter_details->email = $request->email;
                    $transporter_details->phone = $request->phone;
                    $transporter_details->address = strtoupper($request->address);
                    $transporter_details->city = $request->city;
                    $transporter_details->pincode = $request->pincode;
                    $transporter_details->state = $request->state;
                    $transporter_details->GST = $request->GST;
                    $transporter_details->save();
                    return response()->json([
                        'fail' => false,
                        'redirect_url' => url('transporter')
                    ]);
                //}
          }
      }

      public function delete($id)//delete records
      {
          transporter_details::destroy($id);
          //return redirect('/transporter');
      }

      public function update(Request $request, $id)//update records
    {
        if ($request->isMethod('get'))
            {
            
               return view('transporter_details.form', ['transporter_details' =>transporter_details::find($id)]);
            }
        else {

           
            $transporter_details = transporter_details::find($id);
            $transporter_details->name = $request->name;
            $transporter_details->email = $request->email;
            $transporter_details->phone = $request->phone;
            $transporter_details->address = $request->address;
            $transporter_details->city = $request->city;
            $transporter_details->pincode = $request->pincode;
            $transporter_details->state = $request->state;
            $transporter_details->GST = $request->GST;
            $transporter_details->save();
            return response()->json([
                'fail' => false,
                'redirect_url' => url('transporter')
            ]);
        }
    }

//==========================================================================================================================
//Anjali Omkar:06-07-2023:SMI-192:Display transport paid list
    public function transportpaid_list(request $request)
    {
     
      
      $transporter_details = DB::table('transporter_details')
                                ->orderBy('name','asc')
                                ->get();


      if($request->isMethod('get'))
        {
          $fromdate = $todate = $transport = '';  $transport_ledger_data = '';
          return view('transporter_details.paidlist', compact('transporter_details' ,'transport','transport_ledger_data', 'fromdate' , 'todate'));
        }
      else
        {
            //dd($request);
            $fromdate = $request->fromdate;
            $todate   = $request->todate;
            $transport = $request->trans;

            $transport_ledger_data = DB::table('transport_ledger')
                                      ->where('id', '!=' , '-1');
                if($transport != '')
                {
                  $transport_ledger_data->where('transporter_name', $transport );
                }
                if($fromdate != '' &&  $todate=='')
                {
                  $transport_ledger_data->whereBetween('time_c',array($fromdate.' 00:00:00',$fromdate.' 23:59:59'));
                }
                else if($fromdate =='' && $todate !='')
                {
                  $transport_ledger_data->whereBetween('time_c',array($todate.' 00:00:00',$todate.' 23:59:59'));
                }
                else if($fromdate !='' && $todate !='')
                {
                  $transport_ledger_data->whereBetween('time_c',array($fromdate.' 00:00:00',$todate.' 23:59:59'));
                } 

                $transport_ledger_data = $transport_ledger_data->orderBy('id','asc')
                ->get(); 

               
               

                return view('transporter_details.paidlist', compact('transporter_details' ,'transport','transport_ledger_data', 'fromdate' , 'todate'));
        }   
    }
}
