<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\sales_order;
use App\main_sales_order;
use App\work_order;
use DateTime;
use Auth;
use Mail;
use Redirect;
/*
        This controller is created for displaying all pending sales orders

        functionalities:

                - we can generate new work orders
                - we can dispatch or delete the sales orders
                -also we can see the combined sales order list date,size wise
      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries

*/
class MainSalesController extends Controller {

  //validating date function
  public function  validateDate($date)
  {
      $d = DateTime::createFromFormat('Y-m-d', $date);
      return $d && $d->format('Y-m-d') == $date;//return date;
  }

//adding new sales order function
  public function create(Request $request)//add new reocrd
  {
    /* fetching all records partyname wise*/
    $p_name=DB::table('sundry_debtors')
            ->orderBy('party_name')
            ->get();
    $t_name=DB::table('transporter_details')
            ->get();
    $composition = DB::table('compositions')
                  ->orderBy('id','asc')
                  ->get();
    $size_list = DB::table('size_lists')
                  ->orderBy('id','asc')
                  ->get();
  //print_r($size_list);
    $master_rcd = DB::table('mst_rcd_uts')
                ->get();
      if ($request->isMethod('get'))
          return view('main_sales_order.newso',compact('size_list','p_name','t_name','composition','master_rcd'));
      else
      {
        $count = $request->post_row_count;
        //echo $request->party_flag;
         if($request->party_flag == 0)
         {
           return Redirect::back();
           //return view('sales_orders.form',compact('dis','partyitempricedata','priceleveldata','p_name','so_no','model_code','t_name','dis'));
         }
         else
         {
           echo "<script>window.location.replace('/main_sales_order');</script>";
         }
      }
  }

  public function create_post(Request $request)//inserting the new sales order data
  {
    error_reporting(0);
    $so_no =DB::table('sales_orders')
              ->MAX('id');
    $mso_no =DB::table('main_sales_orders')
              ->MAX('id');
  //  echo $max_id;
    if(count($so_no) == '')
    {
      $so_no = 0;
    }
    $explode_composition = explode('|',$request->totcomposition);
    $count = count($explode_composition);
    $explode_size =  explode('|',$request->totsize);
    $explode_semisize = explode('|',$request->totsemifinalsize);
    $explode_quantity =  explode('|',$request->totqty);
    $explode_rate = explode('|',$request->totrate);
    //#main_sales_order remove adding to individual sales order
    /*for($i=0;$i<$count;$i++)
    {
      $sales_orders = new sales_order();

      $sales_orders->id = $so_no + 1 +$i;
      //$sales_orders->main_so = $mso_no + 1;
      $sales_orders->so_date = $request->date;
      $sales_orders->name = $request->billing;
      if($request->shipping == '')
      {
          $sales_orders->shippingto = $request->billing;
      }
      else
      {
          $sales_orders->shippingto = $request->shipping;
      }
      $sales_orders->booking = $request->booking;
      $sales_orders->composition = $explode_composition[$i];
      $sales_orders->rate = $explode_rate[$i];
      $sales_orders->size = $explode_size[$i];
      $sales_orders->hardness = $explode_semisize[$i];
      $sales_orders->quantity = $explode_quantity[$i];
      $sales_orders->Total_dispatched = 0;
      $sales_orders->paid = $request->fricharge;
      $sales_orders->Pending_order = $explode_quantity[$i];
      $sales_orders->work_order_pending_to_dispatch=$explode_quantity[$i];
      $sales_orders->SO_status='pending';
      $sales_orders->save();

    }*/

    $main_sales_orders = new main_sales_order();
    $main_sales_orders->id = $mso_no + 1;
    $main_sales_orders->so_date = $request->date;
    $main_sales_orders->name = $request->billing;
    if($request->shipping == '')
    {
        $main_sales_orders->shippingto = $request->billing;
    }
    else
    {
        $main_sales_orders->shippingto = $request->shipping;
    }
    $main_sales_orders->booking = $request->booking;
    $main_sales_orders->composition = $request->totcomposition;
    $main_sales_orders->rate = $request->totrate;
    $main_sales_orders->size = $request->totsize;
    $main_sales_orders->hardness = $request->totsemifinalsize;
    $main_sales_orders->quantity = $request->totqty;
    $main_sales_orders->note = $request->note;
    $main_sales_orders->paid = $request->fricharge;
    $main_sales_orders->SO_status='pending';
    $main_sales_orders->save();
    $concat_size='';
    $to_email = DB::table('sundry_debtors')
              ->where('party_name',$request->billing)
              ->get();
        $to_email[0]->email_id = 'nagashree.iyer@gmail.com';
      /*if($to_email[0]->email_id == '')
      {
        $to_email[0]->email_id = 'crmteam.smi@gmail.com';
      }*/
      if($to_email[0]->email_id == '')
      {
        $to_email[0]->email_id = 'info@supermetalind.com';
      }
      for($j=0;$j<$count;$j++)
      {
        if($j < $count-1)
        {
          if($explode_size[$j] <= 12)
            {
              $concat_size.=$explode_size[$j]."MM".'|';
            }
            else
            {
              $concat_size.=$explode_size[$j]."TH".'|';
            }
        }
        else
        {
            if($explode_size[$j] <= 12)
            {
              $concat_size.=$explode_size[$j]."MM";
            }
            else
            {
              $concat_size.=$explode_size[$j]."TH";
            }
        }

      }
$comment = "Greetings!
<br>M/s. ".$request->billing."
<br>We confirm your following purchase order:
<br>Compo : ".$request->totcomposition."
<br>Size : ".$concat_size."
<br>Qty : ".$request->totqty." Kgs
<br>Booking : ".$request->booking."
<br>Rate : ".$request->totrate."-/+GST
<br>Note : ".$request->note."
<br>Revert back for any query.
<br>Thank You
<br>CRM Team
<br>Super Metal Industries";

    $subject = "Purchase order confirmation";
    //$headers = "From: crmteam.smi@gmail.com" . "\r\n";
    $headers = "From: info@supermetalind.com" . "\r\n";
    $data=array(
      'to_email'=>$to_email[0]->email_id,
      'messages'=>$comment,
      'subject'=>$subject

    );
//echo $comment;
    /*Mail::send('DispatchMail.post_mail_body',$data,function($message) use ($data)
    {
      //var_dump($message);
      $message->to($data['to_email']);
      $message->subject($data['subject']);
      $message->from('crmteam.smi@gmail.com');

    });*/

  //  mail($file,$admin_email, $subject, $comment, $headers);
  //	echo $comment."<br>";
  //	echo $admin_email."<br>";
  /*  $message = urlencode("Greetings!
  M/s. ".$request->billing."
  We confirm your following purchase order:
  Compo : ".$request->totcomposition."
  Size : ".$concat_size."
  Qty : ".$request->totqty." Kgs
  Booking : ".$request->booking."
  Rate : ".$request->totrate."-/+GST
  Note : ".$request->note."
  Revert back for any query.
  Thank You
  CRM Team
  Super Metal Industries");
    $authKey = "146145A1YlBoqWCeb58d4a322";
    $senderId = "SuMeIn";
    $route = "4";
    $mobileNo=$to_email[0]->Mobile." 9979447790";
      $postData = array(
        'authkey' => $authKey,
        'mobiles' => $mobileNo,
        'message' => $message,
        'sender' => $senderId,
        'route' => $route,
        'country'=>'0'
      );
      $url="https://control.msg91.com/api/sendhttp.php";
      $ch = curl_init();
        curl_setopt_array($ch, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $postData
      ));
      curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
      $output = curl_exec($ch);
    */return response()->json([
        'fail' => false,
        'redirect_url' => url('sales_order')
    ]);
  echo "<script>window.location.replace('/main_sales_order');</script>";
}
public function mainindex(Request $request)// display all pending sales order
  {

      $sundry_data=DB::table('sales_orders')
                  ->select('name')
                  ->where('SO_status','pending')
                  ->groupBy('name')
                  ->get();
      $compo_data=DB::table('sales_orders')
                  ->select('composition')
                  ->where('SO_status','pending')
                  ->groupBy('composition')
                  ->get();
      $size_data=DB::table('sales_orders')
                  ->select('size')
                  ->where('SO_status','pending')
                  ->groupBy('size')
                  ->get();

      $p_name=$request->searchname;
      $compo_name=$request->searchcompo;
      $size_name=$request->searchsize;
      $date=$request->searchdate;
      $date=$this->validateDate($date);
      if(DateTime::createFromFormat('Y-m-d', $date))
      {
    //  print_r($date);
      }
      $booking=$request->searchbooking;
      //echo $booking;


      $sales_orders =  DB::table('main_sales_orders')
                  ->where('SO_status',['pending'])
                  ->orderBy('id','DESC')
                  ->get();
                /*  $user_party = DB::table('users')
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

                  $sub_type=array_unique($sub_type);*/
                //  print_r($pages);
      if($request->isMethod('get'))
      {
         if ($request->ajax())
        return view('main_sales_order.main_index', compact('sales_orders','sundry_data','p_name','compo_data','compo_name','size_data','size_name','access_pages','sub_type'));
        else
        {
          return view('main_sales_order.main_ajax', compact('sales_orders','sundry_data','p_name','compo_data','compo_name','size_data','size_name','access_pages','sub_type'));

        }
      }

else
{

 $sales_orders = DB::table('sales_orders')->where('SO_status',['pending'])->get();
 $input = Input::all();
 $c_array=$sales_orders;
//  print_r($c_array);
 if(!empty($c_array))
 {
   foreach ($c_array as $key => $value)
    {

     // code...
     $compo[] = $c_array[$key]->composition;
     $size[] = $c_array[$key]->size;
    }


   $main=$request->submit;

   $size1 = array_unique($size);
   $compo1 = array_unique($compo);

   //print_r($compo);
   if($main == 'Combined List')
   {

      return view('main_sales_order.list',compact('c_array','size1','compo1','access_pages','sub_type'));

   }//end if
   if($main == 'Back' || $main == 'Clear Selection')
   {
       //print_r($main);
     echo "<script>window.location.replace('/main_sales_order');</script>";
   }//end Back End
   if($main == 'Display')
   {
     $sales_orders =  DB::table('sales_orders')
                 ->where('SO_status',['pending']);
        if($date !='')
        {
          $sales_orders->where('so_date', 'like',$date);
        }
        if($booking!='')
        {
          $sales_orders->where('booking','like',$booking);
        }
         if($p_name != '')
         {

           $sales_orders->where('name', 'like',$p_name);
         }
         if($compo_name != '')
         {
           //  $request->session()->put('searchcompo', $request->has('searchcompo') ? $request->get('searchcompo') : ($request->session()->has('searchcompo') ? $request->session()->get('searchcompo') : ''));
           $sales_orders->where('composition', 'like',$compo_name);
         }
       // $sales_orders = $sales_orders->where('compositio', 'like', '%'.$request->session()->get('searchcompo') . '%');
       if($size_name != '')
       {
         //$request->session()->put('searchsize', $request->has('searchsize') ? $request->get('searchsize') : ($request->session()->has('searchsize') ? $request->session()->get('searchsize') : ''));
         $sales_orders->where('size', 'like',$size_name);
       }
            $sales_orders=$sales_orders->get();
          return view('main_sales_order.ajax', compact('sales_orders','sundry_data','p_name','compo_data','compo_name','size_data','size_name','booking','booking_data'));

   }//end display function
 //$selected = $input['selected'];
 error_reporting(0);

 //work order generating code start
  $so_ids = $input['hide'];
  $txt_vals = $input['text_id'];

  $so_txt_com = array_combine($so_ids,$txt_vals);

  foreach ($so_txt_com as $key => $value)
            {
              if($value != "")
              {
                if($value <= 500)
                {
                  foreach($c_array as $key1 => $c_arrays)
                  {
                    if($c_arrays->id==$key)
                    {
                   //   echo $c_arrays->id;
                         $c_array[$key1]->work_order_qauntity=$c_array[$key1]->work_order_qauntity + $value;
                         $c_array[$key1]->work_order_pending_to_dispatch = $c_array[$key1]->Pending_order - $c_array[$key1]->work_order_qauntity;
                         //echo $c_array[$key1]->work_order_pending_to_dispatch;
                         $order_id = $c_array[$key1]->id;
                         $date = $c_array[$key1]->so_date;
                         $name = $c_array[$key1]->name;
                         $booking = $c_array[$key1]->booking;
                         $ratio =$c_array[$key1]->composition;
                         $rate = $c_array[$key1]->rate;
                        $final_size = $c_array[$key1]->size;
                        $semi_final_size = $c_array[$key1]->hardness;
                        $total_order =$c_array[$key1]->quantity;
                        $hmr_no = $c_array[$key1]->hmr_no;

                         /*
                         $values = array('party_name' => $name ,'Composition' => $ratio,
                                         'Size'=>$final_size,'semi_final' =>$semi_final_size,
                                         'Quantity'=>$txt_vals,
                                         'so_id'=>$order_id,'WO_status'=>'pending',
                                         'post_status'=>'no','hmr_no'=>$hmr_no);
                                       //var_dump($values);
                        DB::table('work_orders')->insert($values);
                        */
                       $woq=$c_array[$key1]->work_order_qauntity;
                      $wopd=$c_array[$key1]->work_order_pending_to_dispatch;
                     //echo $wopd;




                             DB::insert('insert into work_orders (party_name,Composition,Size,semi_final,Quantity,so_id,WO_status,post_status,hmr_no)
                                                           values(?,?,?,?,?,?,?,?,?)',[$name,$ratio,$final_size,$semi_final_size,$value,$order_id,'pending','no',$hmr_no]);

                               DB::table('sales_orders')
                               ->where('id', $key)
                               ->update([
                                        'work_order_qauntity' => $woq,
                                        'work_order_pending_to_dispatch' => $wopd
                                      ]);


                }


             }
           }

           else
          {
            foreach($c_array as $key1 => $c_arrays)
            {
              if($c_arrays->id==$key)
              {
                 $c_array[$key1]->work_order_qauntity=$c_array[$key1]->work_order_qauntity + $value;
                 $c_array[$key1]->work_order_pending_to_dispatch = $c_array[$key1]->Pending_order - $c_array[$key1]->work_order_qauntity;
                 $order_id = $c_array[$key1]->id;
                 $date = $c_array[$key1]->so_date;
                 $name = $c_array[$key1]->name;
                 $booking = $c_array[$key1]->booking;
                 $ratio =$c_array[$key1]->composition;
                 $rate = $c_array[$key1]->rate;
                 $final_size = $c_array[$key1]->size;
                 $semi_final_size = $c_array[$key1]->hardness;
                 $total_order =$c_array[$key1]->quantity;
                 $hmr_no = $c_array[$key1]->hmr_no;

                $wo = intval($value/500);
                $wo1=$wo;
                //echo $wo;
                while($wo > 0)
                {
                  //inserting record in work order
                   DB::insert('insert into work_orders (party_name,Composition,Size,semi_final,Quantity,so_id,WO_status,post_status,hmr_no)
                                                 values(?,?,?,?,?,?,?,?,?)',[$name,$ratio,$final_size,$semi_final_size,'500',$order_id,'pending','no',$hmr_no]);
/*
                   $values = (string)['party_name' => $name ,'Composition' => $ratio,
                                   'Size'=>$final_size,'semi_final' =>$semi_final_size,
                                   'Quantity'=>'500',
                                   'so_id'=>$order_id,'WO_status'=>'pending',
                                   'post_status'=>'no','hmr_no'=>$hmr_no];
                                   //var_dump($values);
                   DB::table('work_orders')->insert($values);
*/										$wo = $wo - 1;
                }
                $sum = $value - (500 * $wo1);
                if($sum != 0)
                {
                     $values = array('party_name' => $name ,'Composition' => $ratio,
                     'Size'=>$final_size,'semi_final' =>$semi_final_size,
                     'Quantity'=>$sum,
                     'so_id'=>$order_id,'WO_status'=>'pending',
                     'post_status'=>'no','hmr_no'=>$hmr_no);
                                   //var_dump($values);
                     DB::table('work_orders')->insert($values);
                }

                //updating sales order feild: work_order_quantity and pending to dispatch

                $woq=$c_array[$key1]->work_order_qauntity;
                $wopd=$c_array[$key1]->work_order_pending_to_dispatch;
                 DB::table('sales_orders')
                 ->where('id', $key)
                 ->update([
                          'work_order_qauntity' => $woq,
                          'work_order_pending_to_dispatch' => $wopd
                         ]);
              }
            }
           }

         }

     }
       // work order generating code end
         //dispatch function start here
                  //error_reporting(0);
                   error_reporting(0);
                  if($_POST['chklistitem'] != "")
                  {
                    $alert="";
                    //echo "checkbox for dispatch";
                    $sdis = $_POST['chklistitem'];
                    foreach($sdis AS $key => $value)
                    {
                      //if work order not dispatch but try to dispatch sales_order alert shown

                        $work_orders = DB::table('work_orders')->where([
                                 'WO_status' => 'pending',
                                 'so_id' =>$value
                                ])
                                ->get();
                      $i=0;

                    if(count($work_orders) > 0)
                      {

                          $alert.= "Work order exist of ".$value." First DISPATCH Work order No. :".$work_orders[0]->id % 1000 ."\\n";
                          $i=1;
                         //  echo "<script>alert('".$alert."')</script>";

                      }

                      //else update sales_order
                    else
                      {
                         DB::table('sales_orders')
                         ->where('id', $value)
                         ->update([
                                  'SO_status' => 'dispatch'
                                 ]);
                    }
                  }
                    if($i==1)
                    {
                      echo "<script>alert('".$alert."')</script>";
                    }
                     //return \App::make('redirect')->back()->with('flash_success', 'Thank you,!');
                  }

                   //end dispatch code
                   error_reporting(0);
                  //delete reocrd code start
                  if($_POST['chklistdel'] != "")
                  {
                    $sdel = $_POST['chklistdel'];
                     //var_dump($sdel);
                    foreach($sdel AS $key => $value)
                    {
                      //echo $value;
                       DB::table('sales_orders')
                       ->where('id', $value)
                       ->update([
                                'SO_status' => 'delete'
                               ]);

                         $work_orders = DB::table('work_orders')->where([
                                        'WO_status' => 'pending',
                                        'so_id' =>$value
                                       ])
                                       ->get();

                     if(count($work_orders) > 0)
                       {

                       DB::table('work_orders')
                       ->where('id', $value)
                       ->update([
                                'WO_status' => 'delete'
                               ]);
                        }


                    }
                       //return \App::make('redirect')->back()->with('flash_success', 'Thank you,!');

   }
   //delete reocrd code end
  echo "<script>window.location.replace('/sales_order');</script>";
 } //end empty condition
  // echo "<script>window.location.replace('/sales_order/submit');</script>";
}

}
  public function index(Request $request)// display all pending sales order
    {

        $sundry_data=DB::table('main_sales_orders')
                    ->select('name')
                    ->where('SO_status','pending')
                    ->groupBy('name')
                    ->get();
        $compo_data=DB::table('main_sales_orders')
                    ->select('composition')
                    ->where('SO_status','pending')
                    ->groupBy('composition')
                    ->get();
        $size_data=DB::table('main_sales_orders')
                    ->select('size')
                    ->where('SO_status','pending')
                    ->groupBy('size')
                    ->get();

        $p_name=$request->searchname;
        $compo_name=$request->searchcompo;
        $size_name=$request->searchsize;
        $date=$request->searchdate;

        $booking=$request->searchbooking;
        $sales_orders =  DB::table('main_sales_orders')
                    ->where('SO_status',['pending'])
                    /*->orderBy('id','DESC')*/
                    ->get();
                  /*  $user_party = DB::table('users')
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

                    $sub_type=array_unique($sub_type);*/
                  //  print_r($pages);
        if($request->isMethod('get'))
        {
           if ($request->ajax())
          return view('main_sales_order.index', compact('sales_orders','sundry_data','p_name','compo_data','compo_name','size_data','size_name','access_pages','sub_type'));
          else
          {
            return view('main_sales_order.ajax', compact('sales_orders','sundry_data','p_name','compo_data','compo_name','size_data','size_name','access_pages','sub_type'));

          }
        }

else
 {

   $sales_orders = DB::table('main_sales_orders')->where('SO_status',['pending'])->get();
   $input = Input::all();
   $c_array=$sales_orders;
   if(!empty($c_array))
   {
     foreach ($c_array as $key => $value)
      {

       // code...
       $compo[] = $c_array[$key]->composition;
       $size[] = $c_array[$key]->size;
      }


     $main=$request->submit;

     $size1 = array_unique($size);
     $compo1 = array_unique($compo);

     //print_r($compo);
     if($main == 'Combined List')
     {

        return view('main_sales_order.list',compact('c_array','size1','compo1','access_pages','sub_type'));

     }//end if
     if($main == 'Back' || $main == 'Clear Selection')
     {
         //print_r($main);
       echo "<script>window.location.replace('/main_sales_order');</script>";
     } //end Back End
     if($main == 'Display')
     {
       $sales_orders =  DB::table('main_sales_orders')
                   ->where('SO_status',['pending']);
          if($date !='')
          {
            $sales_orders->where('so_date', 'like',$date);
          }
          if($booking!='')
          {
            $sales_orders->where('booking','like',$booking);
          }
           if($p_name != '')
           {

             $sales_orders->where('name', 'like',$p_name);
           }
           if($compo_name != '')
           {
             //  $request->session()->put('searchcompo', $request->has('searchcompo') ? $request->get('searchcompo') : ($request->session()->has('searchcompo') ? $request->session()->get('searchcompo') : ''));
             $sales_orders->where('composition', 'like',$compo_name);
           }
         // $sales_orders = $sales_orders->where('compositio', 'like', '%'.$request->session()->get('searchcompo') . '%');
         if($size_name != '')
         {
           //$request->session()->put('searchsize', $request->has('searchsize') ? $request->get('searchsize') : ($request->session()->has('searchsize') ? $request->session()->get('searchsize') : ''));
           $sales_orders->where('size', 'like',$size_name);
         }
              $sales_orders=$sales_orders->get();
            return view('main_sales_order.ajax', compact('sales_orders','sundry_data','p_name','compo_data','compo_name','size_data','size_name','booking','booking_data'));

     }//end display function
   //$selected = $input['selected'];
                     error_reporting(0);
                    //delete reocrd code start
                    if($_POST['chklistdel'] != "")
                    {
                      $sdel = $_POST['chklistdel'];
                       //var_dump($sdel);
                      foreach($sdel AS $key => $value)
                      {
                        //echo $value;
                         DB::table('main_sales_orders')
                         ->where('id', $value)
                         ->update([
                                  'SO_status' => 'delete'
                                 ]);

                      }
                         //return \App::make('redirect')->back()->with('flash_success', 'Thank you,!');

     }
     //delete reocrd code end
    echo "<script>window.location.replace('/main_sales_order');</script>";
   } //end empty condition
    // echo "<script>window.location.replace('/sales_order/submit');</script>";
}

  }

      public function update(Request $request, $id)// updating sales order data
    {
      $p_name=DB::table('sundry_debtors')
              ->get();
      //print_r($p_name);
            $t_name=DB::table('transporter_details')
                      ->get();
              $composition = DB::table('compositions')
                            ->orderBy('id','asc')
                            ->get();
              $master_rcd = DB::table('mst_rcd_uts')
                          ->get();
              $size_list = DB::table('size_lists')
                            ->orderBy('id','asc')
                            ->get();
      if ($request->isMethod('get'))
          return view('main_sales_order.newso',compact('size_list','p_name','t_name','composition','master_rcd'), ['sales_order' =>sales_order::find($id)]);
      else
      {


          //echo $request->post_row_count;
          $final_compo[] = '';
          $final_size[] = '';
          $final_rate[] = '';
          $final_hardness[] = '';
          $final_qty[] = '';
          $final_basamt[] = '';

          for($i=1; $i <= $request->post_row_count;$i++)
          {
            $compo = 'compo';
            $compo .= $i;
            $final_compo[] = $request->$compo;
            //print_r($request->$compo);
            $size = 'size';
            $size .= $i;
            $final_size[] = $request->$size;
            //print_r($request->$size);
            $rate = 'rate';
            $rate .= $i;
            $final_rate[] = $request->$rate;
            //print_r($request->$rate);
            $quantity = 'quantity';
            $quantity .= $i;
            $final_qty[] = $request->$quantity;
            //print_r($request->$quantity);

            $basamt = 'basamt';
            $basamt .= $i;
            $final_basamt[] = $request->$rate * $request->$quantity;
            //print_r($request->$basamt);

            $semifinalsize = 'semifinalsize';
            $semifinalsize .= $i;
            $final_hardness[] = $request->$semifinalsize;
            //print_r($request->$semifinalsize);
          }
          /*print_r($final_compo);
          print_r($final_size);
          print_r($final_rate);
          print_r($final_qty);
          print_r($final_basamt);
          print_r($final_hardness);
*/
          $flag = count($final_compo) - 1;
          $dcompo="";
          $dsize="";
          $dhardness="";
          $dqty="";
          $drate="";
          $dbasamt="";
          $dhmr_no = "";
          for($i=1;$i<$flag;$i++)
          {

            $dcompo.=$final_compo[$i];
            $dsize.=$final_size[$i];
            $dhardness.=$final_hardness[$i];
            $dqty.=$final_qty[$i];
            $drate.=$final_rate[$i];
            $dbasamt .= $final_basamt[$i];
            $mst_data=DB::table('mst_rcd_uts')
                      ->where('party_name',$request->billing)
                      ->where('size',$final_size[$i])
                      ->where('composition',$final_compo[$i])
                      ->pluck('id');
            //print_r($mst_data);
            $dhmr_no .= $mst_data;
          if($i+1 < $flag)
            {
              $dcompo.="|";
              $dsize.="|";
              $dhardness.="|";
              $dqty.="|";
              $drate.="|";
              $dbasamt.="|";
              $dhmr_no.="|";
            }

          }
          $sales_orders = sales_order::find($id);
          $sales_orders->name  = $request->billing;
          $sales_orders->shippingto  = $request->shipping;
          $sales_orders->so_date = $request->odate;
          $sales_orders->booking = $request->destination;
          $sales_orders->composition = $dcompo;
          $sales_orders->rate = $drate;
          $sales_orders->size = $dsize;
          $sales_orders->hardness = $dhardness;
          $sales_orders->quantity = $dqty;
          $sales_orders->po_number = $request->po_number;
          $sales_orders->po_date = $request->po_date;
          $sales_orders->note = $request->note;
          $sales_orders->hmr_no = $dhmr_no;
          $sales_orders->save();
        /*  DB::table('work_orders')
              ->where('so_id',$id)
              ->update([
                          'party_name'=>$request->name,
                          'Composition'=>$request->composition,
                          'Size'=>$request->size,
                          'semi_final'=>$request->hardness
                      ]);*/

            echo "<script>window.location.replace('/sales_order');</script>";
      }
    }


  //party wise order HISTORY
  public function status(request $request)
  {


//print_r($sub_type);

    $sundry=DB::table('sundry_debtors')
                ->orderby('party_name','asc')
                ->get();
                $from=$request->from;
                $to=$request->to;
                $pname=$request->party_name;
                $status=$request->status;

                $year=date('Y');
               $min="$year-04-01";
               $max="($year+1)-03-31";

      $so_data =DB::table('sales_orders')
                ->where('name',$pname);
      if($status == 'All')
      {
        $so_data->where('SO_status','pending')
                ->orwhere('SO_status','dispatch');
      }
      if($status == 'pending')
      {
        $so_data->where('SO_status','pending');
      }
      if($status == 'dispatch')
      {
        $so_data->where('SO_status','dispatch');
      }
      if($from != "" && $to != "")
			{
        if($from > $to)
        {
          echo "<script>alert(' From Date To Date કરતાં ઓછી હોવી જોઈએ');
                window.location.replace('/sales_order/status');
          </script>";
        }
        $so_data->whereBetween('so_date',array($from,$to));
			}
			else if($from != "" && $to == "")
			{
				$so_data->where('so_date', 'like', $from);
			}
			else if($from == "" && $to != "")
			{
				$so_data->where('so_date', 'like', $to);
			}
      $so_data=$so_data->orderBy('id','asc')
              ->get();

      $wo_data= DB::table('work_orders')
                  ->leftjoin('sales_orders', 'work_orders.so_id', '=', 'sales_orders.id')
                  ->leftjoin('draw', 'draw.wo_no', '=', 'work_orders.id')
                  ->leftjoin('invoice_det','invoice_det.inv_no','=','work_orders.inv_no')
                  ->select('work_orders.*','draw.wo_no','draw.WT','draw.Machine_no','draw.Die_size','invoice_det.date','invoice_det.final_qty')
                  ->where('work_orders.WO_status','pending')
                  ->orwhere('work_orders.WO_status','dispatch')
              ->get();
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

    if($request->isMethod('get'))
    return view('main_sales_order.status',compact('access_pages','sub_type','sundry','from','to','pname','so_data','wo_data'));
    else
    {
      if($pname == "")
      {
        echo "<script>alert('please Enter Party Name')
                      window.location.replace('/sales_order/status');
             </script>";
      }
      //print_r($wo_data);
       return view('main_sales_order.status',compact('sundry','from','to','pname','so_data','wo_data'));
    }
  }//end status function
}//end controller
