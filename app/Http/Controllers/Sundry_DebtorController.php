<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\sundry_debtor;
use App\lead_module;
use Auth;
/*
        This controller is created for displaying the all sundry debtors records
        the functionality of this page are:
        -add new party detail
        -Edit or  delete the sundry_debtors records
        -also we can serarch any field wise records


      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class Sundry_DebtorController extends Controller {
  public function index(Request $request)
      {
        \Artisan::call('cache:clear');
        //searching code start
         $sundry_debtors = DB::table('sundry_debtors');
         $pname=$request->searchpname;
         $email=$request->searchemail;
         $mobile=$request->searchmobile;
         $cntperson=$request->searchcntperson;
         $gst=$request->searchgst;
         if($request->searchpname != '')
         {
           $sundry_debtors->where('party_name','like','%'.$request->searchpname.'%');
         }
         if($request->searchemail != '')
         {
           $sundry_debtors->where('email_id','like','%'.$request->searchemail.'%');
         }
         if($request->searchmobile != '')
         {
           $sundry_debtors->where('Mobile','like',$request->searchmobile.'%');
         }

         if($request->searchgst != '')
         {
           $sundry_debtors->where('GST','like',$request->searchgst.'%');
         }
         $sundry_debtors = $sundry_debtors->orderBy('party_name','asc');
          $sundry_debtorss = $sundry_debtors->get();
          //print_r($sundry_debtorss);
         $sundry_debtors = $sundry_debtors->paginate(8);

         $sundry_debtor_data = DB::table('sundry_debtors')
                            ->get();
         $searchdata = DB::table('sundry_debtors')
                      ->get();
          return view('sundry_debtors.ajax', compact('sundry_debtor_data','searchdata','sundry_debtors','sundry_debtorss','pname','email','mobile','cntperson','gst'));
      }

//===================================================================================================================================================================

      public function create(Request $request)//create new party record
      {

        $exi_data =DB::table('sundry_debtors')
                        ->orderBy('party_name','asc')
                        ->get();
          if ($request->isMethod('get'))
              return view('sundry_debtors.form',compact('exi_data'));
          else {
                  $ex_flag = 0;
                  //print_r($ex_flag);
                    foreach ($exi_data as $key => $value)
                    {

                        if($exi_data[$key]->email_id == $request->email_id)
                            {
                              foreach ($exi_data as $key => $value)
                              {
                                if($exi_data[$key]->party_name == strtoupper($request->party_name))
                                {
                                  $ex_flag = 1;
                                }
                              }
                            }
                    }
                    if($ex_flag == 1)
                    {
                         echo "<script>window.location.replace('/sundry_debtor')</script>";
                    }
                    else
                    {
                        $sundry_debtors = new sundry_debtor();
                        $sundry_debtors->party_name = strtoupper($request->party_name);
                        $sundry_debtors->email_id = $request->email_id;
                        $sundry_debtors->Mobile = $request->Mobile;
                        $sundry_debtors->Address = strtoupper($request->Address);
                        $sundry_debtors->city = strtoupper($request->city);
                        $sundry_debtors->country = $request->country;
                        $sundry_debtors->pincode = $request->pincode;
                        $sundry_debtors->state = $request->state;
                        $sundry_debtors->GST = $request->GST;
                        $sundry_debtors->distance = $request->distance;
                        $sundry_debtors->tencrclub = $request->tencrclub;
                        $sundry_debtors->NoOfPaymentDays = $request->NoOfPaymentDays;
                        $sundry_debtors->rate_consideration = $request->rate_consideration;

                        $sundry_debtors->save();
                        DB::table('lead_modules')->whereIn('company_name', [$request->party_name])->update(['status' => 'converted lead']);
                        return response()->json([
                            'fail' => false,
                            'redirect_url' => url('sundry_debtor')
                        ]);
                    }
          }
      }

//========================================================================================================================================================

      public function delete($id)//delete record
      {
        
        $party_name = DB::table('sundry_debtors')
                    ->where('id',$id)
                    ->get()->first();
        //Anjali Omkar : 20-05-2022 : SMI-139 :Changed wrong column name billingto to 'name' column name   

        // $sales_party_name = DB::table('sales_orders')
        //                   ->where('billingto',$party_name->party_name)
        //                   ->where('SO_status','!=','deleted')
        //                   ->get();

         $sales_party_name = DB::table('sales_orders')
                          ->where('name',$party_name->party_name)
                          ->where('SO_status','pending')
                          ->get();

         //echo "<script>alert('".count($sales_party_name)."')</script>";

          if(count($sales_party_name) > 0)
          {
            echo "<script>alert('Sales Order Exists Of this partyname. First Delete the sales order')</script>";
          }
          else
          {
            // code...
           /*  DB::table('sundry_debtors')
            ->where('id',$id)
            ->update([
                    'status'=>'delete'
            ]); */

            sundry_debtor::destroy($id); 
            ob_clean();
            flush();
            echo "<script>location.reload();</script>";
          }
      }

//===========================================================================================================================
public function update(Request $request, $id)// update record
    {
        if ($request->isMethod('get'))
            return view('sundry_debtors.form', ['sundry_debtor' =>sundry_debtor::find($id)]);
        else {
                  $sundry_debtors = sundry_debtor::find($id);
                  $sundry_debtors->party_name = $request->party_name;
                  $sundry_debtors->email_id = $request->email_id;
                  $sundry_debtors->Mobile = $request->Mobile;
                  $sundry_debtors->Address = $request->Address;
                  $sundry_debtors->city = $request->city;
                  $sundry_debtors->country = $request->country;
                  $sundry_debtors->pincode = $request->pincode;
                  $sundry_debtors->state = $request->state;
                  $sundry_debtors->GST = $request->GST;
                  $sundry_debtors->distance = $request->distance;
                  $sundry_debtors->tencrclub = $request->tencrclub;
                  $sundry_debtors->NoOfPaymentDays = $request->NoOfPaymentDays;
                  $sundry_debtors->rate_consideration = $request->rate_consideration;
                  $sundry_debtors->save();
                  return response()->json([
                      'fail' => false,
                      'redirect_url' => url('sundry_debtor')
                  ]);
        }
    }
//==============================================================================================================================    
}
