<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Redirect;
use DB;
use Mail;
use App\Http\Requests;
use App\invoice_det;
use App\Http\Controllers\Controller;
use PDF;
use Dompdf\Dompdf;
use iio\libmergepdf\Merger;
use Symfony\Component\Finder\Finder;
use Response;
use Auth;

/*
        This controller is created for three pages like:
                    - for invoice generating
                    - for bundle selection

        the functionality of this page are:

        - generating invoice  pdf
        - generating packing list
        - generating tc

      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries

*/
class invoiceController extends Controller
{
  //==============================================================================================


  public function get_melting_batchno(Request $request)
    {
      $casting_id = $request->q;

      $melting_batch_data = DB::table('melting')
                            ->where('id' , $casting_id )
                            ->get();

      echo $melting_batch_data[0]->Batch_No;

    }
  //==============================================================================================

  public function invoice_wo_galai(Request $request)
  {
    $pending_mso = 0;
    session_start();
    //$f_paid =$_SESSION['fri_paid'];
    //$_SESSION['fri_paid'] = $f_paid ;

    $woid                 = $_SESSION['chklistdel'];
    //$_SESSION['fri_paid'] = $f_paid;
    $inv                  = $_SESSION['invoice'];
    //print_r($inv);

    $work_orders = array();
    foreach($woid as $value)
    {
        $fetch_composition_data = DB::table('work_orders')
                                  ->where('id' ,  $value)
                                  ->get();
        $work_orders[$value] = $fetch_composition_data[0]->Composition;
        //echo $value; echo '<br>';
    }


    // $batch_array =  DB::table('melting')
    //                   ->orderBy('id','DESC')
    //                   ->select('id','Grade','Batch_no')
    //                   ->get();

    $batch_array = DB::table('melting')
      ->orderBy('id', 'DESC')
      ->select('id', 'Grade', 'Batch_No')
      ->whereIn('Batch_No', function ($query) {
          $query->select('batch_no')
                ->from('spectro_report');
      })
      ->get();



    if ($request->isMethod('get'))
      {
        return view('invoice.invoice_wogalai' , compact('pending_mso' , 'woid' ,  'inv' , 'work_orders' , 'batch_array' ));

      }
    else
      {
         // dd($request);
          for($i=1; $i < $request->post_row_count;$i++)
            {
                    // $woid ="post_w_id";
                    $woid ="w_id";
                    $woid.= $i;

                    $compoid="compo";
                    $compoid.= $i;

                    $batchid="sample_no";
                    $batchid.= $i;

                    //Anjali Omkar : SMI-229: define variable for melting_batch_no
                    $posted_melting_batch_no= $request->$batchid;


                    if($posted_melting_batch_no!='' && $posted_melting_batch_no > 0) //14-08-2023:Anjali Omkar: Only one entry for linkning wo/vs is mandatory.
                    {
                      $fetch_casting_data = DB::table('melting')
                      ->where('Batch_No', $posted_melting_batch_no)
                      ->get();


                        $casting_id = $fetch_casting_data[0]->id;

                                      DB::table('work_orders')
                                      ->where('id', $request->$woid)
                                      ->update([
                                            'batch_no' => $casting_id
                                            ]);

                      }



            } // foreach ends here
            //exit;
             echo"<script type='text/javascript'>
            location='/invoice/inv_generate_bun';
              </script>";

      }

  }

  //===============================================================================================

    //displying all work orders which net weight done code start
    public function index(Request $request)
        {
          error_reporting(0);
          $pending_mso = 0;
          $user_party = DB::table('users')
                      ->where('name',Auth::user()->name)
                    ->pluck('company_name');

          $party_package = DB::table('party_packages')
                          ->where('party_name',$user_party[0])
                          ->pluck('package');
          $mso_data=DB::table('main_sales_orders')
                      ->where('SO_status','pending')
                      ->get();
            if(count($mso_data) > 0)
            {
              $pending_mso = 1;
            }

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
          $work_orders = DB::table('work_orders')
                        ->join('sales_orders', 'work_orders.so_id', '=', 'sales_orders.id')
                        ->select('work_orders.*', 'sales_orders.booking','sales_orders.paid')
                        ->where('WO_status', '!=', 'delete')
                        ->Where('invoice_status', '!=', 'yes')
                        ->Where('net_weight', '=', 'yes')
                        ->get()
                         ;
                        // print_r($work_orders);

             $inv = DB::table('invoice_det')
             ->orderBy('id','desc')
             ->take(1)
             ->pluck('inv_no')
             ;
                         //print_r($inv);
            if ($request->ajax())
                return view('invoice.index', compact('work_orders','inv','access_pages','sub_type','pending_mso'));
            else
                return view('invoice.ajax', compact('work_orders','inv','access_pages','sub_type','pending_mso'));
        }

        //if we want to change or show the detail of invoice hen this function is used(invoice/list/update)
        public function update(Request $request,$inv_no)
        {
          error_reporting(0);
          $pending_mso = 0;
          $user_party = DB::table('users')
                      ->where('name',Auth::user()->name)
                    ->pluck('company_name');

          $party_package = DB::table('party_packages')
                          ->where('party_name',$user_party[0])
                          ->pluck('package');
          $mso_data=DB::table('main_sales_orders')
                      ->where('SO_status','pending')
                      ->get();
            if(count($mso_data) > 0)
            {
              $pending_mso = 1;
            }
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
          $invno=$inv_no;
        if ($request->isMethod('get'))
        {
          $data = DB::table('invoice_det')
                ->where('inv_no',$inv_no)
                ->get();
          $utsarray = DB::table('bun_data')
                      ->where('inv_no',$inv_no)
                      ->get();
          $wo_array= DB::table('work_orders')
                      ->get();
          $transport = DB::table('transporter_details')//getting transport detail
                        ->get();
          return view('invoice.form',compact('data','utsarray','wo_array','transport','invno','access_pages','sub_type','pending_mso'));
        }

        else
        {
            //dd($request);
            $main=$request->submit;
            //Anjali Omkar : 22-06-2022 : SMI-153 : Delete invoice functionality
            if($main == 'Delete')
             {//1
                    $inv_no_tobe_deleted = $request->inv_no_hidden;

                    DB::table('bun_data')
                      ->where('inv_no' , $inv_no_tobe_deleted)
                      ->update([ 'inv_status'=>'no',
                                  'inv_no' => '0' ]);

                    DB::table('work_orders')
                                  ->where('inv_no', $inv_no_tobe_deleted)
                                  ->update([
                                          'wo_dispatched' => '0',
                                          'invoice_status'=>'no',
                                          'inv_no' => '0'
                                          ]);

                    DB::table('inv_data_report')->where('inv_no','=', $inv_no_tobe_deleted)->delete();

                    DB::table('invoice_det')->where('inv_no','=', $inv_no_tobe_deleted)->delete();

                    return Redirect::to('/invoice/list');

             }//1


            if($main == 'Back')
            {//2
              return Redirect::to('/invoice/list');
            }//2
            if($request->ebn == null)
            {
                $ebno = 0;
            }
            else
            {
                $ebno = $request->ebn;
            }
            if($main == 'Update')
            {
              DB::table('invoice_det')
                ->where('inv_no',$invno)
                ->update([
                          'transport' => $request->transname,
                          'Frieght_paid' => $request->paid,
                          'auto_no' =>$request->tempo,
                          'booking'=>$request->booking,
                          'lr' =>$request->lr,
                          'ebn' =>$ebno

                ]);
                DB::table('invoice_det')
                  ->where('inv_no',$invno)
                  ->where('ebn',0)
                  ->whereOr('ebn',null)
                  ->update([
                            'ebn' =>0,
                            'eb_status'=>0
                  ]);
                  return Redirect::back();
            }
        }
      }
//on submit of index function
public function submit(Request $request)
{
  //dd($request);
  error_reporting(0);

  $inv = 0;

  $inv = DB::table('invoice_det')
  ->orderBy('id','desc')
  ->take(1)
  ->pluck('inv_no')
  ;
              $paid_status =$request->paid;



              $ent_inv_no  =$request->inv_no;
  						$max_ent_inv_no=$inv[0]+5;
  						 //echo $ent_inv_no;

               //echo $inv;


               //condition for invoice number is right or not
  						 if($ent_inv_no > $inv[0] && $ent_inv_no < $inv[0]+5)
              //if($ent_inv_no > 0)
  							  {
  								 // echo "hello";
  						    if($request->chklistdel != "")//condition for checkbox checked or not
  								{
  										$inv=$request->inv_no;
                      //echo $inv;
  										$sdel = $request->chklistdel;

                      $a=count($sdel);
  										session_start(); // DO CALL ON TOP OF BOTH PAGES
  										$_SESSION['chklistdel'] = $sdel;//array of work order number
  									  $_SESSION['invoice'] = $inv;
                     //  $_SESSION['f_paid'] = $paid_status;

  										foreach($sdel AS $key => $value)
  										{
  											$work=$value;

                        $fetchsoid = DB::table('work_orders')
                                    ->where('id', $work)
                                    ->get();
                        $tempsoid  =  $fetchsoid[0]->so_id;

                        $fetchpaidstatus = DB::table('sales_orders')
                                            ->where('id', $tempsoid)
                                            ->get();
                        $paid_status = $fetchpaidstatus[0]->paid;

                        $_SESSION['f_paid'] = $paid_status;

                        $work_orders = DB::table('work_orders')//getting batch number
                                      ->where('id', '=', $work)
                                      ->pluck('batch_no');



                         //$tempsoid = $work_orders[0]->so_id;
//print_r($work_orders);
//if melting batch not linked to workorder alert msg
                        foreach ($work_orders as $key => $batchvalue)
                         {
                            //echo $batchvalue;
                            // code...
                            if($work_orders[0] != "")
    												{
                              $link_wo_id[]=$work;

                            }
    												else
    												{
                              $unlink_wo_id[]=$work;
                            }
                  	   }

                    }

                          /* if(empty($unlink_wo_id))
                          {
                            echo"<script type='text/javascript'>
                          location='/invoice/inv_generate_bun';
                            </script>";
                          }
                          else
                          {
                              // code...
                              $work_id = $value % 1000;
                              $alert_msg1 ="$work_id work order માં Melting બેચ નંબર ખૂટે છે.....";
                              $alert_msg2 = "Melting Batch Number is Missing";
                              $alert_msg  = $alert_msg1.$alert_msg2;
                              //Commneted By Anjali Omkar :09-05-2022:.If work order is not linked with melting then onclick of OK button on invoice generation page route to wo/galai page with selected work order on same page

                              // echo"<script type='text/javascript'>
                              // alert('".$alert_msg."')
                              // location='/invoice';
                              // </script>";

                              //Anjali Omkar :09-05-2022:.If work order is not linked with melting then onclick of OK button on invoice generation page route to wo/galai page with selected work order on same page

                              echo "<script type='text/javascript'>
                              alert('".$alert_msg."');
                              //location='/invoice';
                              window.open('/wo_galai','_blank');
                              </script>";

                          } */

                          echo"<script type='text/javascript'>
                          location='/invoice/invoice_wo_galai';
                            </script>";

  										}

                  else {

                     echo"<script type='text/javascript'>
                    alert('No checkbox is checked!')
                     location='/invoice';
                     </script>";
                  }


  					}

  							 else//alert on wrong invoice number
  							 {
  								 $alert_msg1 ="Invoice No. is incorrect. It should be greater than " . $inv[0] ." and less than " .$max_ent_inv_no;
  							      echo"<script type='text/javascript'>
                      alert('".$alert_msg1."')
                      location='/invoice';
                      </script>";
  							 }
        }


//update net weight and gross weight
public function bunupdate(Request $request,$id,$bno)
{
  $pending_mso = 0;
  $user_party = DB::table('users')
              ->where('name',Auth::user()->name)
            ->pluck('company_name');

  $party_package = DB::table('party_packages')
                  ->where('party_name',$user_party[0])
                  ->pluck('package');
  $mso_data=DB::table('main_sales_orders')
              ->where('SO_status','pending')
              ->get();
    if(count($mso_data) > 0)
    {
      $pending_mso = 1;
    }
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
  if($request->isMethod('get'))
  {
    $data=DB::table('bun_data')
            ->where('wo_id',$id)
            ->where('bundle_no',$bno)
            ->get();
//print_r($data[0]->bundle_no);
          return view('invoice.bunupdate',compact('data','access_pages','sub_type','pending_mso'));
  }
  else
  {
    $posted_gross_wt = (float)$request->gwt;
    $posted_net_wt   = (float)$request->nwt;

    /* if($posted_gross_wt > ($posted_net_wt + 0.200)) */

    if($posted_gross_wt > ($posted_net_wt + 0.200)) //Anjali Omkar :30-06-2023: posted values need to be typecasted for comparison
    {
      echo "<script>alert('Difference between gross weight and net weight is more than 200 gms')
      window.location.replace('/invoice/inv_generate_bun')
                  </script>";

    }
    else
    {
      DB::table('bun_data')
        ->where('wo_id',$request->wo_no)
        ->where('bundle_no',$request->bun_no)
        ->update([
                  'net_wt'=>$request->nwt,
                  'gross_weight'=>$request->gwt
        ]);
        echo "<script>
        window.location.replace('/invoice/inv_generate_bun')
                    </script>";
    }
  }

}
//selection of bundle code start which we want to make invoice for it
    public function generate_bun(Request $request)
    {
      error_reporting(0);

      $pending_mso = 0;

      $user_party = DB::table('users')
                  ->where('name',Auth::user()->name)
                ->pluck('company_name');

      $party_package = DB::table('party_packages')
                      ->where('party_name',$user_party[0])
                      ->pluck('package');
      $mso_data=DB::table('main_sales_orders')
                  ->where('SO_status','pending')
                  ->get();
        if(count($mso_data) > 0)
        {
          $pending_mso = 1;
        }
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
        //
          session_start();
          $f_paid = $request->fri_paid;
          $woid=$_SESSION['chklistdel'];
          $_SESSION['fri_paid'] = $f_paid;
          $inv=$_SESSION['invoice'];

          //print_r($woid[0]); exit;
          //Anjali Omkar:05-06-2023: Add last invoice transport to this invoice of same party
          $fetch_party_name_data = DB::table('work_orders')
                                    ->where('id' , $woid[0])
                                    ->get();

          $last_inv_data = DB::table('invoice_det')
                      ->where('party_name',$fetch_party_name_data[0]->party_name )
                      ->orderby('id','desc')
                      ->take(1)
                      ->get();




        if ($request->isMethod('get'))
        {
            $transport = DB::table('transporter_details')//getting transport detail
                    ->get();

                    for($i=0; $i<count($woid); $i++)//getting bundles of selected work order
                    {
                        $uts = DB::table('bun_data')
                                  ->where('inv_status', '!=' ,'yes')
                                  ->where('inv_status', '!=' ,'deleted')
                                  ->where('net_wt' , '!=' , '0') //Added By Anjali Omkar :10-05-2023
                                  ->get();
                    }

          $paymentdays_data = DB::table('sundry_debtors')
                              ->where('party_name',$fetch_party_name_data[0]->party_name )
                              ->get();

                             // print_r($uts); exit;

          return view('invoice.generate_bun',compact('paymentdays_data', 'last_inv_data','transport','uts','woid','f_paid','inv','access_pages','sub_type','pending_mso'));
        }
        else {
                
                if($request->chklistdel != "")
                {
                      //  echo "hello";
                        //dd($request);
                        $date = $request->date;
                        $trans = $request->trans;
                        $veh_no = $request->veh_no;
                        $sdel = $request->chklistdel;
                        $f_paid = $request->fri_paid;
                        $net_wt = $request->netwt;
                        //$NoOfPaymentDays = $request->NoOfPaymentDays;
                        $_SESSION['chklistbun'] = $sdel; //selected checkboxes on inv_gen_bun page
                        $_SESSION['wo'] = $woid;
                        $_SESSION['fri_paid'] = $f_paid;
                        $_SESSION['date'] = $date;
                        $_SESSION['trans'] = $trans;
                        $_SESSION['veh_no'] = $veh_no;
                        $_SESSION['fr_type_cmb'] = $request->fr_type_cmb;
                        //$_SESSION['NoOfPaymentDays'] = $request->NoOfPaymentDays;
                        echo"<script type='text/javascript'>
                        location='/invoice/final_generate_inv';
                        </script>";
                    }
              }
    }
//end code of selection of bundle


public function array_combine_($keys, $values)//function for combining two array
{
  $result = array();
  foreach ($keys as $i => $k)
  {
    $result[$k][] = $values[$i];
  }
  array_walk($result, create_function('&$v', '$v = (count($v) == 1)? array_pop($v): $v;'));
  return $result;
}

public function word_nu($number)//function for display amount in word format
{
$no = round($number);
//$point = round($number - $no, 2) * 100;
$hundred = null;
$digits_1 = strlen($no);
$i = 0;
$str = array();
$words = array('0' => '', '1' => 'One', '2' => 'Two','3' => 'Three', '4' => 'Four', '5' => 'Five', '6' => 'Six','7' => 'Seven', '8' => 'Eight', '9' => 'Nine','10' => 'Ten', '11' => 'Eleven', '12' => 'Twelve','13' => 'Thirteen', '14' => 'Fourteen','15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen','18' => 'Eighteen', '19' =>'Nineteen', '20' => 'Twenty','30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty','60' => 'Sixty', '70' => 'Seventy','80' => 'Eighty', '90' => 'Ninety');
$digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
while ($i < $digits_1)
{
  $divider = ($i == 2) ? 10 : 100;
  $number = floor($no % $divider);
  $no = floor($no / $divider);
  $i += ($divider == 10) ? 1 : 2;
  if ($number)
  {
    $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
    $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
    $str [] = ($number < 21) ? $words[$number] ." " . $digits[$counter] . $plural . " " . $hundred : $words[floor($number / 10) * 10]. " " . $words[$number % 10] . " "	. $digits[$counter] . $plural . " " . $hundred;
  }
  else $str[] = null;
}
$str = array_reverse($str);
$result = implode('', $str);
/*$points = ($point) ?
"." . $words[$point / 10] . " " .
$words[$point = $point % 10] : '';*/
return $result;
}

public function moneyFormatIndia($num)//function for displaying number in indian money format
{
$explrestunits = "" ;
if(strlen($num)>3)
{
  $lastthree = substr($num, strlen($num)-3, strlen($num));
  $restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits
  $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
  $expunit = str_split($restunits, 2);
  for($i=0; $i<sizeof($expunit); $i++)
  {
    // creates each of the 2's group and adds a comma to the end
    if($i==0)
    {
      $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
    }
    else
    {
      $explrestunits .= $expunit[$i].",";
    }
  }
  $thecash = $explrestunits.$lastthree;
}
else
{
  $thecash = $num;
}
return $thecash; // writes the final format where $currency is the currency symbol.
}

//final step for generating the invoice
public function generate_invoice(Request $request)
    {

      $pending_mso = 0;
      $user_party = DB::table('users')
                  ->where('name',Auth::user()->name)
                ->pluck('company_name');

      $party_package = DB::table('party_packages')
                      ->where('party_name',$user_party[0])
                      ->pluck('package');

      $access_pages = DB::table('pages');
      $mso_data     = DB::table('main_sales_orders')
                      ->where('SO_status','pending')
                      ->get();
        if(count($mso_data) > 0)
        {
          $pending_mso = 1;
        }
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
          session_start();
//getting session data
          $date      = $_SESSION['date'];
          $transport = $_SESSION['trans'];
          $veh_no    = $_SESSION['veh_no'];
          $inv       = $_SESSION['invoice'];
          $paid      = $_SESSION['fri_paid'];
          $woid      = $_SESSION['chklistbun']; //selected checkboxes on inv_gen_bun page
         // $NoOfPaymentDays = $_SESSION['NoOfPaymentDays'];

          $session_paid_type = $_SESSION['fr_type_cmb'];

          $fetch_transport_id = DB::table('transporter_details')
          ->where('name', $transport)
          ->get();

          //print_r($woid); exit;
          $work_order = DB::table('work_orders')
                  ->where('invoice_status', '!=' ,'yes')
                  ->where('net_weight', '=' ,'yes')
                  ->get();

          $utsarray = DB::table('bun_data')
                  ->where('inv_status', '!=' ,'yes')
                  ->where('inv_status', '!=' ,'deleted')
                  ->get();

          $sales_order = DB::table('sales_orders')
                    ->get();

            foreach($woid As $key => $value)//condition for getting only  work orders from selected bundles and work orders
            	{
            		$myText = (string)$value;
            		$pieces[] = explode("&", $myText);
            	}
              //print_r($woid);
           

             
              
                error_reporting(0);

                      $i=0;
                      $j=0;
                      //print_r($pieces);echo '<br>'; 
                    foreach($pieces AS $key => $value)//getting unique work order
                    {
                     
                      foreach($value AS $vkey => $vvalue)
                      {
                       
                        if($vkey == 0)
                        {
                          $test[$i] = $vvalue;
                          $i++;
                        }
                        if($vkey==1)
                        {
                          $test1[$j] = $vvalue;
                          $j++;
                        }
                      }
                      //echo "end<br>";
                    }

                    // print_r($test);echo '<br>'; 
                    // print_r($test1);echo '<br>'; 
                   // exit;

                    

                    $wo_uniq = array_unique($test1);
                    $wo_uniq1 = array_unique($test1);
                    $nwo = "";
                    $len = count($wo_uniq);
                    $space = 1;
                    foreach($wo_uniq AS $ckey => $cvalue)//combining array of work order with & percent
                    {
                      $nwo.= $cvalue;
                      if($space < $len)
                      {
                        $nwo.= " & ";
                        $space++;
                      }
                    }
                    //function combine array 1=>1,2,5

                    //combining work orders and bundles belonging to this invoice
                    $com = $this->array_combine_($test1,$test);
                    $wo_uni = array_unique($test1);
                    foreach($com AS $ckey => $cvalue)
                    {
                      $qty=0;
                      $qbun = 0;
                      foreach($utsarray AS $ukey => $uvalue)//getting bundle net weight
                      {
                        if($ckey == $utsarray[$ukey]->wo_id)
                        {
                          if(is_array($cvalue))//condition for array of bundles
                          {
                            foreach($cvalue AS $c1key => $c1value)
                            {
                              if($c1value == $utsarray[$ukey]->bundle_no)
                              {
                                $qty = $qty + $utsarray[$ukey]->net_wt;
                                $qbun = $qbun + 1;
                              }
                            }
                          }
                          else//condition for single bundle
                          {
                            if($cvalue == $utsarray[$ukey]->bundle_no)
                            {
                              $qty = $qty + $utsarray[$ukey]->net_wt;
                              $qbun = $qbun + 1;
                            }
                          }

                        }
                      }
                      $total_qty[] = $qty;// array of selected bundles qty
                      $tbun[] = $qbun; // array of selected bundles number
                    }




                      $qty_wo = array_combine($wo_uni,$total_qty);
                      $bun_wo = array_combine($wo_uni,$tbun);
                      //print_r($bun_wo);
                      //echo "<br>";
                      foreach($wo_uni AS $wokey => $wovalue)
                      {
                        foreach($work_order As $wkey => $wvalue)
                        {
                          if($work_order[$wkey]->id == $wovalue)
                          {
                            $so[] = $work_order[$wkey]->so_id;// getting sales order ids
                          }
                        }
                      }



                      $so_wo = array_combine($wo_uni,$so);//combining work orders and sales orders
                      //print_r($so_wo);
                      $so1 = array_unique($so);//getting unique sales order ids
                      //print_r($so1);
                      //getting data like name, booking, total qty. bundle,size , compo, sub total gst, etc by the below code
                      foreach($so1 AS $sokey => $sovalue)
                      {
                        $qty=0;
                        $bun=0;
                        foreach($so_wo AS $sokey1 => $sovalue1)
                        {
                          if($sovalue == $sovalue1)
                          {
                            foreach($qty_wo AS $qqkey => $qqvalue)
                            {
                              if($sokey1 ==  $qqkey)
                              {
                                $qty = $qty + $qqvalue;
                                //$bun = $bun + 1;
                                //echo "hi";
                                //echo $qty;
                              }
                            }
                            foreach($bun_wo AS $qqkey1 => $qqvalue1)
                            {

                              if($sokey1 ==  $qqkey1)
                              {
                                //$qty = $qty + $qqvalue;
                                $bun = $bun + $qqvalue1;
                                //echo "hi";
                              }
                            }
                          }
                        }
                        $f_qty[] = $qty;
                        $f_bun[] = $bun;
                      }



                      //print_r($f_bun);
                      $t_qty=0;
                      foreach($f_qty AS $fkey => $fvalue)
                      {
                        $t_qty = $t_qty + $fvalue;
                        //echo $t_qty;
                      }
                      $t_bun=0;
                      foreach($test AS $fkey => $fvalue)
                      {
                        $t_bun++;
                      }
                      foreach($so1 AS $skey => $svalue)
                      {
                        foreach($sales_order AS $sokey => $sovalue)
                        {
                          $sales_order_id = $svalue;
                          if($svalue == $sales_order[$sokey]->id)
                          {
                            //getting party details
                            $pname = $sales_order[$sokey]->name;
                            $paid_type  = $sales_order[$sokey]->paid;
                            $booking = $sales_order[$sokey]->booking;
                            $po[] = $sales_order[$sokey]->so_date;
                            $ponum = $sales_order[$sokey]->po_number;
                            $podate = $sales_order[$sokey]->po_date;
                            $compo[] = $sales_order[$sokey]->composition;
                            $size[] = $sales_order[$sokey]->size;
                            $rate[] = $sales_order[$sokey]->rate;
                          }
                        }
                      }

                      // Ensure party name is present before proceeding (avoids null insert into invoice_det)
                      $woIds = [];
                      foreach ((array)($_SESSION['chklistbun'] ?? []) as $val) {
                        $parts = explode("&", (string)$val);
                        if (isset($parts[1])) {
                          $woIds[] = (int)$parts[1];
                        }
                      }

                      $primaryOrder = null;
                      if ($woIds) {
                        $primaryOrder = DB::table('work_orders')
                                          ->join('sales_orders', 'work_orders.so_id', '=', 'sales_orders.id')
                                          ->select('sales_orders.name', 'sales_orders.booking')
                                          ->whereIn('work_orders.id', $woIds)
                                          ->orderBy('work_orders.id')
                                          ->first();
                      }

                      if (empty($primaryOrder?->name)) {
                        echo "<script>alert('Party name missing for the selected bundles. Please re-select and retry.'); window.location.href='/invoice';</script>";
                        return;
                      }

                      if (!isset($pname) || $pname === null) {
                        $pname = $primaryOrder->name;
                      }
                      if (!isset($booking) || $booking === null) {
                        $booking = $primaryOrder->booking;
                      }

                      
                      $sun_data = DB::table('sundry_debtors')//getting gst number of party
                              ->where('party_name', '=' ,$pname)
                              ->get();

                              //print_r($sun_data);
                      $codeg = substr($sun_data[0]->GST,0,2);
                      $tencrclub = $sun_data[0]->tencrclub;
                      $sundry_debtor_id = $sun_data[0]->id;
                      $distance=$sun_data[0]->distance;

                      $cumulative_invoice= DB::table('customer_cumulative_invoice')//getting gst number of party
                              ->where('id', '=' ,$sundry_debtor_id)
                              ->get();
                      $cumulative_invoice_value = $cumulative_invoice[0]->cumulative_invoice_value;
                      $fetched_inv_no           = $cumulative_invoice[0]->inv_no;
                      //print_r($codeg);
                      //formating the data
                      $ncompo = "";
                      $len = count($compo);
                      $space = 1;
                      foreach($compo AS $ckey => $cvalue)//combining compositions with & percent ex:cuZn37 &cuzn37
                      {
                        $ncompo.= $cvalue;
                        if($space < $len)
                        {
                          $ncompo.= " & ";
                          $space++;
                        }
                      }
                      //print_r($ncompo);
                      $nsize = "";
                      $len = count($compo);
                      $space = 1;
                      foreach($size AS $ckey => $cvalue)//combining sizes with & percent ex:1.34&1.35
                      {
                        $nsize.= $cvalue;
                        if($space < $len)
                        {
                          $nsize.= " & ";
                          $space++;
                        }
                      }
                      //echo $nsize;
                      $ndate = "";
                      $len = count($compo);
                      $space = 1;
                      foreach($po AS $ckey => $cvalue)////combining po date with & percent ex:07-08-11&07-08-11
                      {
                        $ndate.= $cvalue;
                        if($space < $len)
                        {
                          $ndate.= " & ";
                          $space++;
                        }
                      }
        					//end of formating and data getting
                    $nabc = "";
                    $nrate = "";
                    $len = count($f_qty);
                    $space = 1;
                    $spaced = 1;
                    for($i=0;$i<count($f_qty);$i++)
                    {
                      //echo $abc[$i]."<br>";

                      $nabc.= $f_qty[$i];
                      if($space < $len)
                      {
                        $nabc.= " & ";
                        $space++;
                      }
                      $nrate.= $rate[$i];
                      if($spaced < $len)
                      {
                        $nrate.= " & ";//combining rates with & percent ex:408&410
                        $spaced++;
                      }
                    }
                    $final =0;
                    $nsub = "";
                    $len = count($f_qty);
                    $space = 1;
                    for($i=0;$i<count($f_qty);$i++)
                    {
                      $j=$i+1;
                      $sub[$i] = round($f_qty[$i] * $rate[$i]);//getting sub total of multiple sales order of particular party
                      $nsub.= $sub[$i];
                      if($space < $len)
                      {
                        $nsub.= " & ";
                        $space++;
                      }
                      $final = $sub[$i] + $final;//sub total without gst
                    }
                    //nagashree 230921: Adding freight charges to final_d
                    $sub_total_display = $final;

                    //Commented by Anjali Omkar : 27-06-2023 : Compare paid type from generate bundle page control

                    //Anjali Omkar : SMI-138 : Changing code for paid type 'Paid_Inclusive'. dont add freight charges to final total amount : code starts here
                    //if($paid > 0 &&  $paid_type != 'Paid_Inclusive')

                    if($paid > 0 &&  $session_paid_type != 'Paid_Inclusive')  //Anjali Omkar : 27-06-2023 : Compare paid type from generate bundle page control
                    {
                      $final = $final + $paid;
                    }
                    else
                    {
                      $final = $final ;
                    }


                    //for numbering function
                      unset($sum1);
                    	unset($compos1);
                    	unset($size3);
                    	unset($size2);
                    	unset($wo3);
                    	unset($uts_min);
                    	unset($uts_max);
                    	unset($elog_min);
                    	unset($elog_max);
                    	unset($wo_com);
                    	unset($size1);
                    	unset($qty1);
                    	unset($so_uni);
                    	unset($so_wo);
                    	unset($compo_uni);
                    	unset($pieces);
                    	unset($store);
                    	unset($wo_store);
                    	unset($store_so);
                    	unset($uts);
                    	unset($elog);
                    	unset($wo_compo);
                    	unset($wo_size);
                    	unset($wo_qty);
                    	$size = $nsize;
                    	$qty = $nabc;
                    	$compo = $ncompo;
                    	$wo = $nwo;
                    	$pieces = explode(" & ", $wo);
                    	foreach($pieces AS $pkey => $pvalue)
                    	{
                    		foreach($work_order AS $wkey => $wvalue)
                    		{
                    			if($pvalue == $work_order[$wkey]->id)
                    			{
                            //arrays of compositon ,size ,rate,sales order ids
                    				$store[] = $work_order[$wkey]->Composition;
                    				$wo_store[] = $work_order[$wkey]->wo_id;
                    				$store_size[] = $work_order[$wkey]->Size;
                    				$store_so[] = $work_order[$wkey]->so_id;
                    				//$store_rate[] = $work_order[$wkey]['rate'];
                    			}
                    		}
                    	}

                    	$wo_com = array_combine($wo_store,$store);
                    	//echo $wo_com;
                    	$size1 = explode(" & ", $size);//truncate the & percent from size array
                    	$qty1 = explode(" & ", $qty);//truncate the & percent from qty array
                    	$so_uni = array_unique($store_so);//truncate the & percent from sales order ids array
                    	$so_wo = array_combine($pieces,$store_so);//truncate the & percent from work order and sales order ids array
                    	$flagg=1;
                    	foreach($so_uni AS $sskey => $ssvalue)
                    	{
                    		$sum=0;
                    		$i=0;
                    		$wo2=0;
                    		$emptyflag = 1;
                    		//print_r($com);
                    		foreach($so_wo AS $swkey => $swvalue)
                    		{
                    			if($ssvalue == $swvalue)
                    			{
                    				$sum = $sum + $total_qty[$i];
                    				$compos = $store[$i];
                    				$size2 = $store_size[$i];
                    				$wo2 = $swkey;
                            $bun_data[] = DB::table('bun_data')//getting workorder wise bundles
                                    ->where('wo_id', '=' ,$wo2)
                                    ->where('inv_status', '!=','deleted')
                                    ->get();
                        if ($bun_data->num_rows > 0)
                        {
                          while($row = $bun_data->fetch_assoc())
                          {
                            foreach($com AS $key12 => $value12)
                            {
                              if($key12 == $wo2)
                              {
                              //getting value of min-max
                                    if(is_array($value12))
                                    {
                                      foreach($value12 AS $v1key => $v2key)
                                      {
                                      //echo "<center>".$v2key."</center>";
                                        if($row->bundle_no == $v2key)
                                        {
                                        $uts[] = $row->uts;
                                        $elog[] = $row->max_elog;
                                        }
                                      }
                                    }
                                    else
                                    {

                                        if($row->bundle_no == $value12)
                                        {
                                        //echo "here";
                                        $uts[] = $row->uts;
                                        $elog[] = $row->max_elog;
                                        }
                                    }
                              }
                            }
                          }
                        }

                    		//echo "<center>".$svalue."</center>";
                    				foreach($uts AS $tempkey => $tempvalue)
                    				{
                    					//$value = trim($tempvalue);
                      					if(empty($tempvalue))
                      					{
                      						//if data is empty
                      						$emptyflag = $emptyflag * 1;
                      					}
                      					else
                      					{
                      						//if not
                      						$emptyflag = $emptyflag * 0;
                      					}
                    				}
                    				if($emptyflag == 0)
                    				{

                    					//testing of at least 1 bun is done
                    					$uts = array_filter($uts,'strlen');
                    					$elog = array_filter($elog,'strlen');
                    					$min_uts = min($uts);
                    					$max_uts = max($uts);
                    					$min_elog = min($elog);
                    					$max_elog = max($elog);
                    				}
                    				else
                    				{
                    					//testing is not done
                    					//taking from qc

                              $mst_data[] = DB::table('mst_rcd_uts')
                                      ->where('party_name', '=' ,$pname)
                                      ->where('composition', '=',$compos)
                                      ->where('size', '=',$size2)
                                      ->get();

                    					if ($mst_data->num_rows > 0)
                    					{
                    						while($row = $mst_data->fetch_assoc())
                    						{
                    							$min_uts = $row->min_uts;
                    							$max_uts = $row->max_uts;
                    							$min_elog = $row->min_elog;
                    							$max_elog = $row->max_elog;
                    						}
                    					}
                    				}
                    				if($min_uts == "")
                    				{
                    					//if still null then a word doc generated else pdf generate
                    					$flagg = $flagg * 0;
                    				}
                    			}
                    			$i=$i+1;
                    		}
                    		$sum1[] = $sum;
                    		$compos1[] = $compos;
                    		$size3[] = $size2;
                    		$wo3[] = $wo2;
                    		$uts_min[] = $min_uts;
                    		$uts_max[] = $max_uts;
                    		$elog_min[] = $min_elog;
                    		$elog_max[] = $max_elog;
                    		unset($uts);
                    		unset($min_uts);
                    		unset($max_uts);
                    		unset($min_elog);
                    		unset($max_elog);
                    		unset($elog);
                    	}
                    	$wo_compo = array_combine($wo3,$compos1);
                    	$wo_size = array_combine($wo3,$size3);
                    	$wo_qty = array_combine($wo3,$sum1);
                    	$uts_min_wo = array_combine($wo3,$uts_min);
                    	$uts_max_wo = array_combine($wo3,$uts_max);
                    	$elog_min_wo = array_combine($wo3,$elog_min);
                    	$elog_max_wo = array_combine($wo3,$elog_max);
                    	$compo_uni = array_unique($compos1);
                    	$batch=0;
                    	$break = 0;
?>
<?php
$bun_data_ids_array = array();

foreach ($woid as $wvalue)
 {  
   $wo_bundle_array = explode("&", $wvalue);
   $fetched_wo      = $wo_bundle_array[1]; 
   $fetched_bundle  = $wo_bundle_array[0];

  $fetched_bun_data_ids_qry =  DB::select(DB::raw("SELECT id FROM bun_data WHERE wo_id =".$fetched_wo." AND bundle_no =".$fetched_bundle.""));
  array_push($bun_data_ids_array, $fetched_bun_data_ids_qry[0]->id );
 }

//print_r($bun_data_ids_array);exit;
//28-09-2023 : Anjali Omkar : SMI-204 : Change query for Confirmation screen
//new bundle query 
$bundle_raw_qry_txt = "SELECT sales_orders.id , work_orders.Composition , sales_orders.size , sum(bun_data.net_wt) as qty , sales_orders.rate ,
                                  count(bun_data.id) as packeges , sum(bun_data.net_wt) * rate as subtotal
                                  FROM `bun_data`
                                  Left JOIN work_orders on bun_data.wo_id = work_orders.id
                                  left join sales_orders on work_orders.so_id = sales_orders.id
                                  WHERE bun_data.id IN ( ";
 $bcounter = 1 ;                             
 foreach($bun_data_ids_array as $bvalue)
 {
  $bundle_raw_qry_txt.= $bvalue;
  if($bcounter != count($bun_data_ids_array))
  {
    $bundle_raw_qry_txt.= " , ";
  }
  $bcounter++;
 }                                 

 $bundle_raw_qry_txt.=" ) GROUP by sales_orders.id";

 $bundle_raw_qry_data = DB::select(DB::raw($bundle_raw_qry_txt));

 //print_r($bundle_raw_qry_data);

//exit;

//new bundle query ends here
//formatting of data display for  bundles , qty, rate, amt and gst values
$tt=0;
$test_inv ="<table  width='99%' style='font-size: 12pt; border:1px solid black;border-collapse:collapse;'>";
$test_inv.= "<tr >";
$t1 = "<td  style='border:1px solid black; width:5%'><center><b>";
$t2 = "<td  style='border:1px solid black;width:5%' valign='top'><center><b>";
$t3 = "<td  style='border:1px solid black;width:30%' valign='top'><b>";
$t4 = "<td  style='border:1px solid black;width:10%' valign='top'><b>";
$t5 = "<td  style='border:1px solid black;width:10%' valign='top' align='right'><b>";
$t6 = "<td valign='top' style='border:1px solid black;width:10%'align='right' valign='top'><b>";
 $m=1;
 $pro = 'PRO';
 foreach($bundle_raw_qry_data as $bkey=>$bvalue )
  {
    //pro starts here
          //setting the product code and hsn number for inv
          $cvalue =  $bundle_raw_qry_data[$bkey]->Composition;
        if (strpos($cvalue, 'CuZn') !== false)  // if shape is shape then it is strip else its wire
        {
          if (strpos($bundle_raw_qry_data[$bkey]->size, 'X') !== false)
            {
              $cvalue = "Brass strip";
              $pro = "Brass strip";
              $pro_code= "740921";
            }
            else
            {
              $cvalue = "Brass Wire";
              $pro = "Brass Wire";
              $pro_code= "740821";
            }

        }
        elseif (strpos($cvalue, 'CuSn') !== false)
        {
          if (strpos($bundle_raw_qry_data[$bkey]->size, 'X') !== false)
          {
            $cvalue = "Tin strip";
            $pro    = "Tin strip";
          }
          else
          {
            $cvalue = "Tin Wire";
            $pro    = "Tin Wire";
          }

          $pro_code= "740829";
        }
        elseif (strpos($cvalue, 'Cop') !== false)
        {

          if (strpos($bundle_raw_qry_data[$bkey]->size, 'X') !== false)
          {
            $cvalue = "Copper strip";
            $pro    = "Copper strip";
          }
          else
          {
            $cvalue = "Copper Wire";
            $pro    = "Copper Wire";
          }

          //$pro = "Copper Wire";
          $pro_code= "740819";
        }

        if($bundle_raw_qry_data[$bkey]->size > 12)
        {
          $bundle_raw_qry_data[$bkey]->size.= " TH";
        }

        else
        {
          $bundle_raw_qry_data[$bkey]->size.= " MM";
        }
    //pro ends here
  $t1.= $m."<br><br>";
 $t2.= $bundle_raw_qry_data[$bkey]->packeges."<br><br>";
 $t3.= $pro."</b><br>&nbsp;&nbsp;&nbsp;<b>".$bundle_raw_qry_data[$bkey]->Composition." ".$bundle_raw_qry_data[$bkey]->size."&nbsp;</b> <br><b>"; // TO BE CHANGED
 $t4.= $bundle_raw_qry_data[$bkey]->qty." Kgs<br><br>";
 $t5.= $bundle_raw_qry_data[$bkey]->rate."<br><br>";
 $t6.= $bundle_raw_qry_data[$bkey]->subtotal."<br><br>";
 $tt++;
 $m++;
}
//28-09-2023 : Anjali Omkar : Commented old code to display confirmation screen table

/* foreach($compo_uni AS $ckey => $cvalue)
{
  unset($wo_fid);
  foreach($wo_compo AS $wwkey => $wwvalue)
  {
    if($wwvalue == $cvalue)
    {
      $wo_fid[] = $wwkey;
    }
  }

  $batch_no[] = DB::table('work_orders')
              ->where('id', '=' ,$wo_fid[0])
              ->get();
  if ($batch_no->num_rows > 0)
  {
    while($row = $batch_no->fetch_assoc())
    {
      $batch = $row->batch_no;
    }
  }
  $tryflag=0;
//tc format end
    foreach($wo_fid AS $wo_key => $wo_value)
    {
      //getting size and compo,min uts,max uts etc from the unique array related to the wo
      unset($size3);
      foreach($wo_size AS $w_size => $w_size1)
      {
        if($wo_value == $w_size)
        {
          $size3[] = $w_size1;
        }
      }
      unset($sum1);
      foreach($wo_qty AS $w_sum => $w_sum1)
      {
        if($wo_value == $w_sum)
        {
          $sum1[] = $w_sum1;
        }
      }
      unset($uts_min1);
      foreach($uts_min_wo AS $w_sum => $w_sum1)
      {
        if($wo_value == $w_sum)
        {
          $uts_min1[] = $w_sum1;
        }
      }
      unset($uts_max1);
      foreach($uts_max_wo AS $w_sum => $w_sum1)
      {
        if($wo_value == $w_sum)
        {
          $uts_max1[] = $w_sum1;
        }
      }
      unset($elog_min1);
      foreach($elog_min_wo AS $w_sum => $w_sum1)
      {
        if($wo_value == $w_sum)
        {
          $elog_min1[] = $w_sum1;
        }
      }
      unset($elog_max1);
      foreach($elog_max_wo AS $w_sum => $w_sum1)
      {
        if($wo_value == $w_sum)
        {
          $elog_max1[] = $w_sum1;
        }
      }
      for($n=0; $n<count($sum1);$n++)
      {
        // display in tc
        $m++;

        //setting the product code and hsn number for inv
        if (strpos($cvalue, 'CuZn') !== false)  // if shape is shape then it is strip else its wire
        {
          if (strpos($size3[$n], 'X') !== false)
            {
              $cvalue = "Brass strip";
              $pro = "Brass strip";
              $pro_code= "740921";
            }
            else
            {
              $cvalue = "Brass Wire";
              $pro = "Brass Wire";
              $pro_code= "740821";
            }

        }
        elseif (strpos($cvalue, 'CuSn') !== false)
        {
          if (strpos($size3[$n], 'X') !== false)
          {
            $cvalue = "Tin strip";
            $pro    = "Tin strip";
          }
          else
          {
            $cvalue = "Tin Wire";
            $pro    = "Tin Wire";
          }

          $pro_code= "740829";
        }
        elseif (strpos($cvalue, 'Cop') !== false)
        {

          if (strpos($size3[$n], 'X') !== false)
          {
            $cvalue = "Copper strip";
            $pro    = "Copper strip";
          }
          else
          {
            $cvalue = "Copper Wire";
            $pro    = "Copper Wire";
          }

          //$pro = "Copper Wire";
          $pro_code= "740819";
        }

        if($size3[$n] > 12)
        {
          $size3[$n].= " TH";
        }

        else
        {
          $size3[$n].= " MM";
        }
        //display in invoice
      //  $xml_sub = $sub[$m-1];
      //  $sub[$m-1] = $this->moneyFormatIndia($sub[$m-1]);
        $t1.= $m."<br><br>";
        $t2.= $f_bun[$m-1]."<br><br>";
        $t3.= $pro."</b><br>&nbsp;&nbsp;&nbsp;<b>".$cvalue." ".$size3[$n]."&nbsp;</b> <br><b>"; // TO BE CHANGED
        $t4.= $sum1[$n]." Kgs<br><br>";
        $t5.= $rate[$m-1]."<br><br>";
        $t6.= $sub[$m-1]."<br><br>";
        $tt++;
      }
    }

} */
if($tt > 1)
{
  $t1.= "</center>";
  $t2.= "</center>";
  $t3.= "";
  $t4.= "</b>";
  $t5.= "";
  $t6.= "</b>";
}
else
{
  $t1.= "</center>";
  $t2.= "</center>";
  $t3.= "";
  $t4.= "</b>";
  $t5.= "";
  $t6.= "</b><br>";
}
$space_t = "";
for($i=0; $i<75;$i++)
{
  $space_t.= "&nbsp;";
}
$final_d1 = $this->moneyFormatIndia($sub_total_display);
if($tt > 1)
{
  //$test_inv.= "<tr>";
  $t1.= "<br>&nbsp;";
  $t2.= "<br>&nbsp;";
  $t3.= "<br>".$space_t."SUB TOTAL</b>";
  $t4.= "<br>&nbsp;";
  $t5.= "<br>&nbsp;";
  $t6.= "_______________<br><font align='right'><b>".$final_d1."</b><br>";
  //$test_inv.= "</tr>";
}
else
{
  //$test_inv.= "<tr>";
  $t1.= "";
  $t2.= "";
  $t3.= "";
  $t4.= "";
  $t5.= "";
  $t6.= "";
  //$test_inv.= "</tr>";
}
unset($gst);
unset($gname);
//$code=24;
 // Anjali Omkar : SMI-138 : Changing code for paid type 'Paid_Inclusive'. dont add freight charges to final total amount : code starts here
//if($paid > 0 && $paid_type != 'Paid_Inclusive') //Commented by Anjali Omkar : 27-06-2023

if($paid > 0 && $session_paid_type != 'Paid_Inclusive') //Compare with generate bundle page control freight type
{
  $t3.= "<b><i><br>S Freight Outward"."</i></b><br>";


    $t6.="<b>".$paid."</b><br>";

}
//calculating gst calculation based on the state code
if($codeg == '24')
{
  $rate_g = "9%";
  $tax1 = (9 * $final) / 100;
  $tax1= round($tax1);
  $rate_T = $tax1 + $tax1;
  $rate_T1 = $tax1 + $tax1;
  $tax1 = $this->moneyFormatIndia($tax1);
  $rate_T =  $this->moneyFormatIndia($rate_T);
  $gst = array($tax1,$tax1);
  $gname = array("SGST","CGST");
  $tax = array("Central Tax","State Tax");
  $pers = round(($final * 9) / 100);
  $perc = round(($final * 9) / 100);
  $peri = 0;
  $final_tot = ($final +   $pers +   $perc +$peri);
}
else
{
  $rate_g = "18%";
  $tax1 = (18 * $final) / 100;
  $tax1= round($tax1);
  $rate_T = $tax1;
  $rate_T1 = $tax1;
  $tax1 =  $this->moneyFormatIndia($tax1);
  $rate_T =  $this->moneyFormatIndia($rate_T);
  $gst = array($tax1);
  $gname = array("IGST");
  $tax = array("Integrated Tax");
  $pers =0;
  $perc =0;
  $peri =  round(($final * 18) / 100);
  $final_tot = ($final +   $pers +   $perc + $peri);
}

//echo $final_tot;
$space_t = "";
for($i=0; $i<75;$i++)
{
  $space_t.= "&nbsp;";
}
$i=0;
$t3.="<br>";
if(strtoupper($sun_data[0]->country) == 'INDIA')
{
  for($t=0;$t<count($gst);$t++)
  {
    //$test_inv.= "<tr>";
    $t1.= "<br>";
    $t2.= "<br>";
    $t3.= "<b><i>".$space_t."".$gname[$t]."&nbsp;(".$rate_g.")</i></b><br>";

    $t4.= "<br>";
    $t5.= "<br>";

    $t6.= "<b>".$gst[$t]."</b><br>";
    //$test_inv.= "</tr>";
  }
}

//SMI-126 06042022 Nagashree : Addition of TCS on Sales tax

/*
SELECT  sundry_debtors.id , date , invoice_det.party_name , SUM(`final_amount`) FROM `invoice_det`
LEFT join sundry_debtors on sundry_debtors.party_name = invoice_det.party_name
WHERE date > '2023-03-31'
GROUP by sundry_debtors.id */

$tcs_value = 0;
if($tencrclub == "no")
{
  if($cumulative_invoice_value > 5000000)
  {
    $tcs_value = round($final_tot * 0.001);
  }
  //SMI-126 06042022 Nagashree : the cumulative value has just crossed 50 lakhs in the current invoice
  else if(($cumulative_invoice_value + $final_tot) > 5000000)
  {
    $tcs_value = round((($cumulative_invoice_value + $final_tot) - 5000000) * 0.001);
  }
  else {
    $tcs_value  = 0;
  }
  $final_tot = $final_tot + $tcs_value;
}
if($tcs_value > 0)
{
  $t1.= "<br>";
  $t2.= "<br>";
  $t3.= "<b><i>".$space_t."TCS ON SALES </i></b><br>";
  $t4.= "<br>";
  $t5.= "<br>";
  $t6.= "<b>".$tcs_value."</b><br>";
}

//$test_inv.= "<tr>";
$t1.= "<br>";
$t2.= "<br>";
$t3.= "<br>";
$t4.= "<br>";
$t5.= "<br>";
$t6.= "<br>";
$t1.= "</td>";
$t2.= "</td>";
$t3.= "</td>";
$t4.= "</td>";
$t5.= "</td>";
$test_inv.= $t1;
$test_inv.= $t2;
$test_inv.= $t3;
$test_inv.= $t4;
$test_inv.= $t5;
$test_inv.= $t6;
$test_inv.= "</tr>";
//$test_inv.= "</tr>";
$test_inv.="<tr>";
$test_inv.= "<td  style='border:1px solid black; width:5%'></td>";
$test_inv.= "<td  style='border:1px solid black;width:5%'></td>";
$test_inv.= "<td  style='border:1px solid black;width:30% '>".$space_t."<b>TOTAL</b></td>";
$test_inv.= "<td  style='border:1px solid black;width:10%'><b>".$t_qty." Kgs</b></td>";
$test_inv.= "<td  style='border:1px solid black;width:10%'></td>";
if(strtoupper($sun_data[0]->country) == 'INDIA')
{
$test_inv.= "<td style='border:1px solid black;' align='right'><b>Rs ".$final_tot."</b></td>";
}
else
{
  $test_inv.= "<td style='border:1px solid black;' align='right'><b>Rs ".$final."</b></td>";
}
$test_inv.="</tr>";
$test_inv.= "</table>";
if (date('m') > 3) {
  $year = date('y')."-".(date('y') +1);
  $year_wo_hyphen = date('y').(date('y') +1);
}
else {
  $year = (date('y')-1)."-".date('y');
  $year_wo_hyphen = (date('y')-1).date('y');
}

if ($request->isMethod('get'))
        {
            return view('invoice.invoice_detail',compact('paid_type','date','transport','veh_no','inv','year','paid','test_inv','ponum','podate','booking','pname','access_pages','sub_type','pending_mso'));//display invoice detail in form
        }
        //======================================================get method code ends here=============================================
else
        {
          if(strtoupper($sun_data[0]->country) == 'INDIA')
          {
            $aftergstamt = $final_tot;
          }
          else
          {
            $aftergstamt = $final;
          }

          //echo $year; // 2015-2016
          $r_id = dechex($inv)."-".$year_wo_hyphen;

          $request_xml='<ENVELOPE><HEADER>
          <TALLYREQUEST>Import Data</TALLYREQUEST>
          </HEADER><BODY>
          <IMPORTDATA>
          <REQUESTDESC>
          <REPORTNAME>Vouchers</REPORTNAME>
          <STATICVARIABLES>
          <SVCURRENTCOMPANY>Super Metal Industries(Partnership)</SVCURRENTCOMPANY>
          </STATICVARIABLES>
          </REQUESTDESC>
          <REQUESTDATA>
          <TALLYMESSAGE xmlns:UDF="TallyUDF">
           <VOUCHER REMOTEID="16478ad1-907c-4359-829a-5ea7afaf6471-000070b8-'.$r_id.'" VCHKEY="16478ad1-907c-4359-829a-5ea7afaf6471-0000af4e:0000001c-'.$r_id.'"  VCHTYPE="Sale - GST" ACTION="Create" OBJVIEW="Invoice Voucher View">
           <ADDRESS.LIST TYPE="String">
           <ADDRESS>'.$sun_data[0]->Address.','.$sun_data[0]->city.'</ADDRESS>
           <ADDRESS>'.$sun_data[0]->state.','.$sun_data[0]->country.'</ADDRESS>
           </ADDRESS.LIST>
           <DISPATCHFROMADDRESS.LIST TYPE="String">
           <DISPATCHFROMADDRESS>B114/115, AKSHAR INDUSTRIAL PARK</DISPATCHFROMADDRESS>
           <DISPATCHFROMADDRESS>SARKHEJ BAVLA ROAD</DISPATCHFROMADDRESS>
           <DISPATCHFROMADDRESS>VASNA CHARCHARWADI</DISPATCHFROMADDRESS>
           </DISPATCHFROMADDRESS.LIST>
           <BASICBUYERADDRESS.LIST TYPE="String">
           <BASICBUYERADDRESS>'.$sun_data[0]->Address.','.$sun_data[0]->city.'</BASICBUYERADDRESS>
           <BASICBUYERADDRESS>'.$sun_data[0]->state.','.$sun_data[0]->country.'</BASICBUYERADDRESS>
           </BASICBUYERADDRESS.LIST>
           <OLDAUDITENTRYIDS.LIST TYPE="Number">
           <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
           </OLDAUDITENTRYIDS.LIST>
           <DATE>'.date('Ymd',strtotime($date)).'</DATE>
           <REFERENCEDATE>'.date('Ymd',strtotime($date)).'</REFERENCEDATE>
           <IRNACKDATE>'.date('Ymd',strtotime($date)).'</IRNACKDATE>
           <GUID>16478ad1-907c-4359-829a-5ea7afaf6471-'.$r_id.'</GUID>
           <GSTREGISTRATIONTYPE>Regular</GSTREGISTRATIONTYPE>
           <STATENAME>'.$sun_data[0]->state.'</STATENAME>
           <VOUCHERTYPENAME>Sale - GST</VOUCHERTYPENAME>
           <ENTEREDBY>super</ENTEREDBY>
           <COUNTRYOFRESIDENCE>'.$sun_data[0]->country.'</COUNTRYOFRESIDENCE>
           <PARTYGSTIN>'.$sun_data[0]->GST.'</PARTYGSTIN>
           <PLACEOFSUPPLY>'.$sun_data[0]->state.'</PLACEOFSUPPLY>
           <PARTYNAME>'.$sun_data[0]->party_name.'</PARTYNAME>
           <PARTYLEDGERNAME>'.$sun_data[0]->party_name.'</PARTYLEDGERNAME>
           <REFERENCE>SMI/'.$inv.'/'.$year.'</REFERENCE>
           <PARTYMAILINGNAME>'.$sun_data[0]->party_name.'</PARTYMAILINGNAME>
           <PARTYPINCODE>'.$sun_data[0]->pincode.'</PARTYPINCODE>
           <BILLTOPLACE>AHMEDABAD</BILLTOPLACE>
           <DISPATCHFROMNAME>Super Metal Industries</DISPATCHFROMNAME>
           <DISPATCHFROMSTATENAME>Gujarat</DISPATCHFROMSTATENAME>
           <DISPATCHFROMPINCODE>382213</DISPATCHFROMPINCODE>
           <DISPATCHFROMPLACE>AHMEDABAD</DISPATCHFROMPLACE>
           <SHIPTOPLACE>'.$sun_data[0]->city.'</SHIPTOPLACE>
           <CONSIGNEEGSTIN>'.$sun_data[0]->GST.'</CONSIGNEEGSTIN>
           <CONSIGNEEMAILINGNAME>'.$sun_data[0]->party_name.'</CONSIGNEEMAILINGNAME>
           <CONSIGNEEPINCODE>'.$sun_data[0]->pincode.'</CONSIGNEEPINCODE>
           <CONSIGNEESTATENAME>'.$sun_data[0]->state.'</CONSIGNEESTATENAME>
           <VOUCHERNUMBER>SMI/'.$inv.'/'.$year.'</VOUCHERNUMBER>
           <BASICBASEPARTYNAME>'.$sun_data[0]->party_name.'</BASICBASEPARTYNAME>
           <CSTFORMISSUETYPE/>
           <CSTFORMRECVTYPE/>
           <FBTPAYMENTTYPE>Default</FBTPAYMENTTYPE>
           <PERSISTEDVIEW>Invoice Voucher View</PERSISTEDVIEW>
           <BASICSHIPPEDBY>'.$transport.'</BASICSHIPPEDBY>
           <BASICBUYERNAME>'.$sun_data[0]->party_name.'</BASICBUYERNAME>
           <BASICFINALDESTINATION>'.$booking.'</BASICFINALDESTINATION>
           <BASICSHIPVESSELNO>'.$veh_no.'</BASICSHIPVESSELNO>
           <CONSIGNEECOUNTRYNAME>'.$sun_data[0]->country.'</CONSIGNEECOUNTRYNAME>
           <VCHGSTCLASS/>
           <BUYERPINNUMBER>'.substr($sun_data[0]->GST,2,11).'</BUYERPINNUMBER>
           <CONSIGNEEPINNUMBER>'.substr($sun_data[0]->GST,2,11).'</CONSIGNEEPINNUMBER>
           <VCHENTRYMODE>Item Invoice</VCHENTRYMODE>
           <VOUCHERTYPEORIGNAME>Sale - GST</VOUCHERTYPEORIGNAME>
           <DIFFACTUALQTY>No</DIFFACTUALQTY>
           <ISMSTFROMSYNC>No</ISMSTFROMSYNC>
           <ISDELETED>No</ISDELETED>
           <ISSECURITYONWHENENTERED>No</ISSECURITYONWHENENTERED>
           <AUDITED>No</AUDITED>
           <FORJOBCOSTING>No</FORJOBCOSTING>
           <ISOPTIONAL>No</ISOPTIONAL>
           <EFFECTIVEDATE>'.date('Ymd',strtotime($date)).'</EFFECTIVEDATE>
           <USEFOREXCISE>No</USEFOREXCISE>
           <ISFORJOBWORKIN>No</ISFORJOBWORKIN>
           <USEFOREXCISE>No</USEFOREXCISE>
           <ISFORJOBWORKIN>No</ISFORJOBWORKIN>
           <ALLOWCONSUMPTION>No</ALLOWCONSUMPTION>
           <USEFORINTEREST>No</USEFORINTEREST>
           <USEFORGAINLOSS>No</USEFORGAINLOSS>
           <USEFORGODOWNTRANSFER>No</USEFORGODOWNTRANSFER>
           <USEFORCOMPOUND>No</USEFORCOMPOUND>
           <USEFORSERVICETAX>No</USEFORSERVICETAX>
           <ISONHOLD>No</ISONHOLD>
           <ISBOENOTAPPLICABLE>No</ISBOENOTAPPLICABLE>
           <ISGSTSECSEVENAPPLICABLE>No</ISGSTSECSEVENAPPLICABLE>
           <ISEXCISEVOUCHER>No</ISEXCISEVOUCHER>
           <EXCISETAXOVERRIDE>No</EXCISETAXOVERRIDE>
           <USEFORTAXUNITTRANSFER>No</USEFORTAXUNITTRANSFER>
           <IGNOREPOSVALIDATION>No</IGNOREPOSVALIDATION>
           <EXCISEOPENING>No</EXCISEOPENING>
           <USEFORFINALPRODUCTION>No</USEFORFINALPRODUCTION>
           <ISTDSOVERRIDDEN>No</ISTDSOVERRIDDEN>
           <ISTCSOVERRIDDEN>No</ISTCSOVERRIDDEN>
           <ISTDSTCSCASHVCH>No</ISTDSTCSCASHVCH>
           <INCLUDEADVPYMTVCH>No</INCLUDEADVPYMTVCH>
           <ISSUBWORKSCONTRACT>No</ISSUBWORKSCONTRACT>
           <ISVATOVERRIDDEN>No</ISVATOVERRIDDEN>
           <IGNOREORIGVCHDATE>No</IGNOREORIGVCHDATE>
           <ISVATPAIDATCUSTOMS>No</ISVATPAIDATCUSTOMS>
           <ISDECLAREDTOCUSTOMS>No</ISDECLAREDTOCUSTOMS>
           <ISSERVICETAXOVERRIDDEN>No</ISSERVICETAXOVERRIDDEN>
           <ISISDVOUCHER>No</ISISDVOUCHER>
           <ISEXCISEOVERRIDDEN>No</ISEXCISEOVERRIDDEN>
           <ISEXCISESUPPLYVCH>No</ISEXCISESUPPLYVCH>
           <ISGSTOVERRIDDEN>No</ISGSTOVERRIDDEN>
           <GSTNOTEXPORTED>No</GSTNOTEXPORTED>
           <IGNOREGSTINVALIDATION>No</IGNOREGSTINVALIDATION>
           <ISGSTREFUND>No</ISGSTREFUND>
           <OVRDNEWAYBILLAPPLICABILITY>No</OVRDNEWAYBILLAPPLICABILITY>
           <ISVATPRINCIPALACCOUNT>No</ISVATPRINCIPALACCOUNT>
           <IGNOREEINVVALIDATION>No</IGNOREEINVVALIDATION>
           <IRNJSONEXPORTED>No</IRNJSONEXPORTED>
           <IRNCANCELLED>No</IRNCANCELLED>
           <ISSHIPPINGWITHINSTATE>No</ISSHIPPINGWITHINSTATE>
           <ISOVERSEASTOURISTTRANS>No</ISOVERSEASTOURISTTRANS>
           <ISDESIGNATEDZONEPARTY>No</ISDESIGNATEDZONEPARTY>
           <ISCANCELLED>No</ISCANCELLED>
           <HASCASHFLOW>No</HASCASHFLOW>
           <ISPOSTDATED>No</ISPOSTDATED>
           <USETRACKINGNUMBER>No</USETRACKINGNUMBER>
           <ISINVOICE>Yes</ISINVOICE>
           <MFGJOURNAL>No</MFGJOURNAL>
           <HASDISCOUNTS>No</HASDISCOUNTS>
           <ASPAYSLIP>No</ASPAYSLIP>
           <ISCOSTCENTRE>No</ISCOSTCENTRE>
           <ISSTXNONREALIZEDVCH>No</ISSTXNONREALIZEDVCH>
           <ISEXCISEMANUFACTURERON>No</ISEXCISEMANUFACTURERON>
           <ISBLANKCHEQUE>No</ISBLANKCHEQUE>
           <ISVOID>No</ISVOID>
           <ORDERLINESTATUS>No</ORDERLINESTATUS>
           <VATISAGNSTCANCSALES>No</VATISAGNSTCANCSALES>
           <VATISPURCEXEMPTED>No</VATISPURCEXEMPTED>
           <ISVATRESTAXINVOICE>No</ISVATRESTAXINVOICE>
           <VATISASSESABLECALCVCH>No</VATISASSESABLECALCVCH>
           <ISVATDUTYPAID>Yes</ISVATDUTYPAID>
           <ISDELIVERYSAMEASCONSIGNEE>No</ISDELIVERYSAMEASCONSIGNEE>
           <ISDISPATCHSAMEASCONSIGNOR>No</ISDISPATCHSAMEASCONSIGNOR>
           <ISDELETEDVCHRETAINED>No</ISDELETEDVCHRETAINED>
           <CHANGEVCHMODE>No</CHANGEVCHMODE>
           <RESETIRNQRCODE>No</RESETIRNQRCODE>
           <EWAYBILLDETAILS.LIST>
           <CONSIGNORADDRESS.LIST TYPE="String">
           <CONSIGNORADDRESS>B-114/115, Akshar Industrial Park,Vasna Charcharvadi, Sarkhej-Bavla Rd,opp. Zydus Cadila, Ahmedabad, Gujarat - 382213</CONSIGNORADDRESS>
           </CONSIGNORADDRESS.LIST>
           <CONSIGNEEADDRESS.LIST TYPE="String">
           <CONSIGNEEADDRESS>'.$sun_data[0]->Address.','.$sun_data[0]->city.' , '.$sun_data[0]->state.'-'.$sun_data[0]->pincode.' , '.$sun_data[0]->country.'</CONSIGNEEADDRESS>
           </CONSIGNEEADDRESS.LIST>
           <BILLDATE>'.date('Ymd',strtotime($date)).'</BILLDATE>
           <DOCUMENTTYPE>Tax Invoice</DOCUMENTTYPE>
           <CONSIGNEEPINCODE>'.$sun_data[0]->pincode.'</CONSIGNEEPINCODE>
           <SUBTYPE>Supply</SUBTYPE>
           <CONSIGNORPLACE>AHMEDABAD</CONSIGNORPLACE>
           <CONSIGNORPINCODE>382330</CONSIGNORPINCODE>
           <CONSIGNEEPLACE>'.$sun_data[0]->city.'</CONSIGNEEPLACE>
           <SHIPPEDFROMSTATE>Gujarat</SHIPPEDFROMSTATE>
           <SHIPPEDTOSTATE>'.$sun_data[0]->state.'</SHIPPEDTOSTATE>
           <IGNOREGSTINVALIDATION>No</IGNOREGSTINVALIDATION>
           <ISCANCELLED>No</ISCANCELLED>
           <ISCANCELPENDING>No</ISCANCELPENDING>
           <IGNOREGENERATIONVALIDATION>No</IGNOREGENERATIONVALIDATION>
           <ISEXPORTEDFORGENERATION>No</ISEXPORTEDFORGENERATION>
           <TRANSPORTDETAILS.LIST>
           <TRANSPORTERID>'.$fetch_transport_id[0]->GST.'</TRANSPORTERID>
               <TRANSPORTERNAME>'.$transport.'</TRANSPORTERNAME>
               <IGNOREVEHICLENOVALIDATION>No</IGNOREVEHICLENOVALIDATION>
               <ISTRANSIDPENDING>No</ISTRANSIDPENDING>
               <ISTRANSIDUPDATED>Yes</ISTRANSIDUPDATED>
               <IGNORETRANSIDVALIDATION>No</IGNORETRANSIDVALIDATION>
               <ISEXPORTEDFORTRANSPORTERID>No</ISEXPORTEDFORTRANSPORTERID>
               <ISPARTBPENDING>No</ISPARTBPENDING>
               <ISPARTBUPDATED>No</ISPARTBUPDATED>
               <IGNOREPARTBVALIDATION>No</IGNOREPARTBVALIDATION>
               <ISEXPORTEDFORPARTB>No</ISEXPORTEDFORPARTB>
               <DISTANCE>'.$sun_data[0]->distance.'</DISTANCE>
           </TRANSPORTDETAILS.LIST>
           </EWAYBILLDETAILS.LIST>
           ';


               $request_xml.='<LEDGERENTRIES.LIST>
                <OLDAUDITENTRYIDS.LIST TYPE="Number">
                 <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                </OLDAUDITENTRYIDS.LIST>
                <LEDGERNAME>'.$sun_data[0]->party_name.'</LEDGERNAME>
                <GSTCLASS/>
                <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                <LEDGERFROMITEM>No</LEDGERFROMITEM>
                <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
                <ISPARTYLEDGER>Yes</ISPARTYLEDGER>
                <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                <AMOUNT>-'.$aftergstamt.'</AMOUNT>
                <BILLALLOCATIONS.LIST>
                 <NAME>SMI/'.$inv.'/'.$year.'</NAME>
                 <BILLTYPE>New Ref</BILLTYPE>
                 <TDSDEDUCTEEISSPECIALRATE>No</TDSDEDUCTEEISSPECIALRATE>
                 <AMOUNT>-'.$aftergstamt.'</AMOUNT>
               </BILLALLOCATIONS.LIST>
               </LEDGERENTRIES.LIST>';
                              // Nagashree 23-09-2021 : following if condition is added to add S Freight Outward tag in XML

                              //Anjali Omkar : 09-05-2023 : if paid status is 'paid' then display these tags
                              //if(strtoupper($paid_type) == 'PAID')
                              //if($paid > 0 && $paid_type != 'Paid_Inclusive') //Commented by Anjali Omkar : 09-05-2023
                              if($paid > 0 && $session_paid_type != 'Paid_Inclusive') //27-06-2023
                              {
                                $request_xml.= '<LEDGERENTRIES.LIST>
                                 <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                  <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                 </OLDAUDITENTRYIDS.LIST>
                                 <LEDGERNAME>S Freight Outward</LEDGERNAME>
                                 <GSTCLASS/>
                                 <GSTOVRDNTAXABILITY>Taxable</GSTOVRDNTAXABILITY>
                                 <ISDEEMEDPOSITIVE>No</ISDEEMEDPOSITIVE>
                                 <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                 <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
                                 <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                 <ISLASTDEEMEDPOSITIVE>No</ISLASTDEEMEDPOSITIVE>
                                 <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                 <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                 <AMOUNT>'.$paid.'</AMOUNT>
                                 <VATEXPAMOUNT>'.$paid.'</VATEXPAMOUNT>
                                 <RATEDETAILS.LIST>
                                  <GSTRATEDUTYHEAD>Integrated Tax</GSTRATEDUTYHEAD>
                                  <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                 </RATEDETAILS.LIST>
                                 <RATEDETAILS.LIST>
                                  <GSTRATEDUTYHEAD>Central Tax</GSTRATEDUTYHEAD>
                                  <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                 </RATEDETAILS.LIST>
                                 <RATEDETAILS.LIST>
                                  <GSTRATEDUTYHEAD>State Tax</GSTRATEDUTYHEAD>
                                  <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                 </RATEDETAILS.LIST>
                                 <RATEDETAILS.LIST>
                                  <GSTRATEDUTYHEAD>Cess</GSTRATEDUTYHEAD>
                                  <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                 </RATEDETAILS.LIST>
                                </LEDGERENTRIES.LIST>';

                              }

                              // Following if condition is to put GST Tags in XML
                              if(strtoupper($sun_data[0]->country) == 'INDIA')
                              {
                                for($t=0;$t<count($gst);$t++)
                                {

                                $request_xml .='<LEDGERENTRIES.LIST>
                                 <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                  <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                 </OLDAUDITENTRYIDS.LIST>
                                 <ROUNDTYPE>Normal Rounding</ROUNDTYPE>
                                 <LEDGERNAME>'.$gname[$t].'</LEDGERNAME>
                                 <METHODTYPE>GST</METHODTYPE>
                                 <GSTCLASS/>
                                 <ISDEEMEDPOSITIVE>No</ISDEEMEDPOSITIVE>
                                 <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                 <REMOVEZEROENTRIES>Yes</REMOVEZEROENTRIES>
                                 <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                 <ISLASTDEEMEDPOSITIVE>No</ISLASTDEEMEDPOSITIVE>
                                 <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                 <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                 <ROUNDLIMIT> 1</ROUNDLIMIT>
                                 <AMOUNT>'.$gst[$t].'</AMOUNT>
                                 <VATEXPAMOUNT>'.$gst[$t].'</VATEXPAMOUNT>
                                 </LEDGERENTRIES.LIST>';
                               }
                              }
                              //SMI-126 060422 Nagashree: XML addition for TCS ON SALES
                              if($tcs_value >0)
                              {
                                $request_xml .= '<LEDGERENTRIES.LIST>
                                     <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                      <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                     </OLDAUDITENTRYIDS.LIST>
                                     <LEDGERNAME>TCS ON SALES</LEDGERNAME>
                                     <GSTCLASS/>
                                     <ISDEEMEDPOSITIVE>No</ISDEEMEDPOSITIVE>
                                     <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                     <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
                                     <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                     <ISLASTDEEMEDPOSITIVE>No</ISLASTDEEMEDPOSITIVE>
                                     <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                     <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                     <AMOUNT>'.$tcs_value.'</AMOUNT>
                                     <VATEXPAMOUNT>'.$tcs_value.'</VATEXPAMOUNT>
                                    </LEDGERENTRIES.LIST>';
                              }
                              $m=0;
                             foreach($compo_uni AS $ckey => $cvalue)
                             {
                               unset($wo_fid);
                               foreach($wo_compo AS $wwkey => $wwvalue)
                               {
                                 if($wwvalue == $cvalue)
                                 {
                                   $wo_fid[] = $wwkey;
                                 }
                               }

                               $batch_no[] = DB::table('work_orders')
                                           ->where('id', '=' ,$wo_fid[0])
                                           ->get();
                               if ($batch_no->num_rows > 0)
                               {
                                 while($row = $batch_no->fetch_assoc())
                                 {
                                   $batch = $row->batch_no;
                                 }
                               }
                               $tryflag=0;
                             //tc format end
                                 foreach($wo_fid AS $wo_key => $wo_value)
                                 {
                                   //getting size and compo,min uts,max uts etc from the unique array related to the wo
                                   unset($size3);
                                   foreach($wo_size AS $w_size => $w_size1)
                                   {
                                     if($wo_value == $w_size)
                                     {
                                       $size3[] = $w_size1;
                                     }
                                   }
                                   unset($sum1);
                                   foreach($wo_qty AS $w_sum => $w_sum1)
                                   {
                                     if($wo_value == $w_sum)
                                     {
                                       $sum1[] = $w_sum1;
                                     }
                                   }
                                   unset($uts_min1);
                                   foreach($uts_min_wo AS $w_sum => $w_sum1)
                                   {
                                     if($wo_value == $w_sum)
                                     {
                                       $uts_min1[] = $w_sum1;
                                     }
                                   }
                                   unset($uts_max1);
                                   foreach($uts_max_wo AS $w_sum => $w_sum1)
                                   {
                                     if($wo_value == $w_sum)
                                     {
                                       $uts_max1[] = $w_sum1;
                                     }
                                   }
                                   unset($elog_min1);
                                   foreach($elog_min_wo AS $w_sum => $w_sum1)
                                   {
                                     if($wo_value == $w_sum)
                                     {
                                       $elog_min1[] = $w_sum1;
                                     }
                                   }
                                   unset($elog_max1);
                                   foreach($elog_max_wo AS $w_sum => $w_sum1)
                                   {
                                     if($wo_value == $w_sum)
                                     {
                                       $elog_max1[] = $w_sum1;
                                     }
                                   }
                                   for($n=0; $n<count($sum1);$n++)
                                   {
                                     // display in tc
                                     $m++;

                                     //setting the product code and hsn number for inv
                                     if (strpos($cvalue, 'CuZn') !== false)
                                     {
                                       $pro = "Brass Wire";
                                       $pro_code= "740821";
                                     }
                                     if (strpos($cvalue, 'CuSn') !== false)
                                     {
                                       $pro = "Tin Wire";
                                       $pro_code= "740829";
                                     }
                                     if (strpos($cvalue, 'Cop') !== false || strpos($cvalue, 'COP') !== false)
                                     {
                                       $pro = "Copper Wire";
                                       $pro_code= "740819";
                                     }

                                     if($size3[$n] > 12)
                                     {
                                       $size3[$n].= " TH";
                                     }

                                     else
                                     {
                                       $size3[$n].= " MM";
                                     }
                                     //display in invoice


                                      //21-06-2023 : Commented by Anjali Omkar : In <BASICUSERDESCRIPTION> tag display only size

                          /*  $request_xml.='<ALLINVENTORYENTRIES.LIST>
                           <BASICUSERDESCRIPTION.LIST TYPE="String">
                            <BASICUSERDESCRIPTION>'.$cvalue.' '.$size.'</BASICUSERDESCRIPTION> */

                            $request_xml.='<ALLINVENTORYENTRIES.LIST>
                            <BASICUSERDESCRIPTION.LIST TYPE="String">
                            <BASICUSERDESCRIPTION>'.$cvalue.' '.$size3[$n].'</BASICUSERDESCRIPTION>
                                      </BASICUSERDESCRIPTION.LIST>
                                      <STOCKITEMNAME>'.$pro.'</STOCKITEMNAME>
                                      <BASICNUMPACKAGES>'.$f_bun[$m-1].'</BASICNUMPACKAGES>
                                      <ISDEEMEDPOSITIVE>No</ISDEEMEDPOSITIVE>
                                      <ISLASTDEEMEDPOSITIVE>No</ISLASTDEEMEDPOSITIVE>
                                      <ISAUTONEGATE>No</ISAUTONEGATE>
                                      <ISCUSTOMSCLEARANCE>No</ISCUSTOMSCLEARANCE>
                                      <ISTRACKCOMPONENT>No</ISTRACKCOMPONENT>
                                      <ISTRACKPRODUCTION>No</ISTRACKPRODUCTION>
                                      <ISPRIMARYITEM>No</ISPRIMARYITEM>
                                      <ISSCRAP>No</ISSCRAP>
                                      <RATE>'.$rate[$m-1].'/kgs</RATE>
                                      <AMOUNT>'.$sub[$m-1].'</AMOUNT>
                                      <ACTUALQTY> '.$sum1[$n].' kgs</ACTUALQTY>
                                      <BILLEDQTY> '.$sum1[$n].' kgs</BILLEDQTY>
                                      <BATCHALLOCATIONS.LIST>
                                       <GODOWNNAME>Main Location</GODOWNNAME>
                                       <BATCHNAME>Primary Batch</BATCHNAME>
                                       <INDENTNO/>
                                       <ORDERNO/>
                                       <TRACKINGNUMBER/>
                                       <DYNAMICCSTISCLEARED>No</DYNAMICCSTISCLEARED>
                                       <AMOUNT>'.$sub[$m-1].'</AMOUNT>
                                       <ACTUALQTY> '.$sum1[$n].' kgs</ACTUALQTY>
                                       <BILLEDQTY> '.$sum1[$n].' kgs</BILLEDQTY>
                                     </BATCHALLOCATIONS.LIST>
                                      <ACCOUNTINGALLOCATIONS.LIST>
                                       <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                        <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                       </OLDAUDITENTRYIDS.LIST>
                                       <LEDGERNAME>Gst Sales</LEDGERNAME>
                                       <GSTCLASS/>
                                       <ISDEEMEDPOSITIVE>No</ISDEEMEDPOSITIVE>
                                       <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                       <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
                                       <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                       <ISLASTDEEMEDPOSITIVE>No</ISLASTDEEMEDPOSITIVE>
                                       <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                       <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                       <AMOUNT>'.$sub[$m-1].'</AMOUNT>';

                                       if($paid > 0 ||  $CO_count > 1  ||  $codeg == '24' )
                                          {
                                            $request_xml.='<RATEDETAILS.LIST>
                                            <GSTRATEDUTYHEAD>Integrated Tax</GSTRATEDUTYHEAD>
                                            <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                            </RATEDETAILS.LIST>
                                            <RATEDETAILS.LIST>
                                            <GSTRATEDUTYHEAD>Central Tax</GSTRATEDUTYHEAD>
                                            <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                            </RATEDETAILS.LIST>
                                            <RATEDETAILS.LIST>
                                            <GSTRATEDUTYHEAD>State Tax</GSTRATEDUTYHEAD>
                                            <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                            </RATEDETAILS.LIST>
                                            <RATEDETAILS.LIST>
                                            <GSTRATEDUTYHEAD>Cess</GSTRATEDUTYHEAD>
                                            <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                            </RATEDETAILS.LIST>';
                                          }

                                       $request_xml.='</ACCOUNTINGALLOCATIONS.LIST>
                                      </ALLINVENTORYENTRIES.LIST>';
                                     $tt++;
                                   }
                                 }

                             }

                             //Anjali Omkar : 09-05-2023 :SMI-182 : For paid inclusive paid type add these tags
                             //if($paid_type == 'Paid_Inclusive') // 27-06-2023
                             if($session_paid_type == 'Paid_Inclusive')
                             {
                              $request_xml.='<INVOICEDELNOTES.LIST>
                              <BASICSHIPPINGDATE>'.date('Ymd', strtotime($date)).'</BASICSHIPPINGDATE>
                              <BASICSHIPDELIVERYNOTE>Freight paid</BASICSHIPDELIVERYNOTE>
                              </INVOICEDELNOTES.LIST>';
                             }

                             $request_xml .='
                              </VOUCHER>
                            </TALLYMESSAGE>
                            <TALLYMESSAGE xmlns:UDF="TallyUDF">
                             <COMPANY>
                              <REMOTECMPINFO.LIST MERGE="Yes">
                               <NAME>16478ad1-907c-4359-829a-5ea7afaf6471</NAME>
                               <REMOTECMPNAME>Dummy SMI</REMOTECMPNAME>
                               <REMOTECMPSTATE>Gujarat</REMOTECMPSTATE>
                              </REMOTECMPINFO.LIST>
                             </COMPANY>
                            </TALLYMESSAGE>
                           </REQUESTDATA>
                          </IMPORTDATA>
                         </BODY>
                        </ENVELOPE>';

                         $file_name    = 'Upload/invoice/invoice_'.$inv.'.xml';
                          file_put_contents($file_name, $request_xml);
                        //downloading xml file
                        /* nagashree:commenting out this code so that file is on the server and not on client
                        header('Content-Disposition: attachment;filename=' . $file_name);
                        header('Content-Type: text/xml');
                        echo($request_xml); */

                        //xml file send to  tally server
                        /* nagashree: commenting out the code where the xml file is directly uploaded to server
                        /*$server = '192.168.1.21:9000';
                        $headers = array( "Content-type: text/xml" ,"Content-length: ".strlen($request_xml) ,"Connection: close" );

                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, $server);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 1000);
                        curl_setopt($ch, CURLOPT_POST, true);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, $requestXML);
                        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        $data = curl_exec($ch);

                        if(curl_errno($ch))
                        {
                            print $data;
                            echo "<script>alert('$data');</script>";
                        }
                        else
                        {
                            //echo " request accepted";
                            //print $data;
                            curl_close($ch);
                        }*/

          //send the xml file to officestaff to upload
          $subject = "Invoice:".$inv;
          //$headers = "From: crmteam.smi@gmail.com" . "\r\n";
          $headers = "From: info@supermetalind.com" . "\r\n";
          $comment = "Please Find Attached the xml file for upload";
          $email = "officestaff.smi@gmail.com";
          $data=array(
            'to_email'=>$email,
            'messages'=>$comment,
            'subject'=>$subject,
            'a_file'=>$file_name
          );

          //Commented by Anjali Omkar : 15-05-2023
          /*  try
          {
            Mail::send('DispatchMail.invoice_body',$data,function($message) use ($data)
            {
              //var_dump($message);
              $message->to($data['to_email']);
              $message->subject($data['subject']);
              $message->from('crmteam.smi@gmail.com');
              $message->attach($data['a_file']);
            });
          }
          catch(Exception $e){
            // do nothing

          } */

          //anjali Omkar : 15-05-2023 : SMI-183 : Download xml file if mailing fails because of no internet connection
          $MailFailures = 0;
            Mail::send('DispatchMail.invoice_body',$data,function($message) use ($data)
          {
            //var_dump($message);
            $message->to($data['to_email']);
            $message->subject($data['subject']);
            //$message->from('crmteam.smi@gmail.com');
            $message->from('info@supermetalind.com');
            $message->attach($data['a_file']);
          });

          $MailFailures = count(Mail::failures());

          //insert data in invoice_det table
         DB::insert('insert into invoice_det ( inv_no,date,transport,
                                                Frieght_paid,auto_no,
                                                party_name,booking,
                                                po_number,po_date,
                                                compo,size,quantity,
                                                rate,final_qty,total_bundle,
                                                sub_total,final_total,gst,tcs_on_sales,final_amount,wo_id,freight_type )
                                                values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                [$inv,$date,$transport,$paid,
                                                $veh_no,$pname,$booking,$ponum,$podate,
                                                $ncompo,$nsize,$nabc,$nrate,$t_qty,$t_bun,
                                                $nsub,$sub_total_display,$rate_T1,$tcs_value,$final_tot,$nwo,$session_paid_type ]);

          //Anjali Omkar : 13-05-2022 : SMI-138 : fetch the id of invoice
          $latest_generated_invoice_id = DB::getPdo()->lastInsertId();



          $update_value =  $cumulative_invoice_value + $final_tot;
        //  echo"<script type='text/javascript'>
        //  alert('".$update_value."/".$sundry_debtor_id."')
        //  location='/invoice';
        //  </script>";

          DB::table('customer_cumulative_invoice')
            ->where('id',$sundry_debtor_id)
            ->update([
                    'cumulative_invoice_value'=> $update_value
                    ]);

          //Anjali Omkar : 06-07-2023 : Add freight amount to transporter_ledger with name, inv_no.

          $transporter_data = DB::table('transporter_details')
                              ->where('name', $transport)
                              ->get();

          $fetched_transporter_id = $transporter_data[0]->id;
          $fetched_transporter_name = $transporter_data[0]->name;

          DB::insert('insert into transport_ledger (	transporter_id , transporter_name , 	paid_amount , sales_invoice_number)
            values(?,?,?,?)',[$fetched_transporter_id ,  $fetched_transporter_name , $paid ,  $latest_generated_invoice_id  ]);


          /* if($fetched_inv_no == '' || $fetched_inv_no <=0)
            {
              DB::table('customer_cumulative_invoice')
              ->where('id',$sundry_debtor_id)
              ->update([
                      'inv_no'=> $inv
                      ]);
            }   */

          $j=0;
        foreach($com AS $key => $value)
         {
          if(is_array($value))
                {
                  foreach($value AS $tkey => $tvalue)
                  {
                    DB::table('bun_data')
                      ->where('wo_id',$key)
                      ->where('bundle_no',$tvalue)
                      ->update([

                              'inv_status'=>'yes',
                              'inv_no' =>$inv
                              ]);
                  }
                }
                else
                {
                  DB::table('bun_data')
                    ->where('wo_id',$key)
                    ->where('bundle_no',$value)
                    ->update([
                            'inv_status'=>'yes',
                            'inv_no' =>$inv
                            ]);
                }

    					$result_so = DB::table('work_orders')
                          ->where('id',$key);
    					if ($result_so->num_rows > 0)
    						{
    								while($row = $result_so->fetch_assoc())
    								{
        									$so_id1=$row->so_id;
        									$p_name=$row->party_name;
    							        $compo=$row->Composition;
    							        $size_a=$row->Size;
    								}
    						}
    					$result_rate = DB::table('sales_orders')
                          ->where('id',$so_id1);
    					if ($result_rate->num_rows > 0)
    						{
    								while($row = $result_rate->fetch_assoc())
    								{
    									$rate=$row->rate;

    								}
    						}
           }
            foreach($so1 AS $sokey => $sovalue)
  					{

  						$sub_nw_total = 0; // sales order wise net_weight total
  						$combined_wo = "";
  						$i=0;
  						$compo_so = "";
  						$size_so =  "";
  						$rate_so ="";
  						$rate_so = $rate[0].$rate[1].$rate[2];
  						foreach($so_wo AS $sokey_c => $sovalue_c)
  						{
  							if($sovalue == $sovalue_c)
  							{
  								if($compo_so == "")
  								{
  									$compo_so = $store[$i];
  									$size_so = $store_size[$i];
  								}
  								if ( $combined_wo != "")
  								{
  									$combined_wo.= " & ";
  								}
  								$combined_wo.= $sokey_c % 1000;
  							}
  							$i++;
  						}
  						foreach($com AS $ckey => $cvalue)
  						{
  							$sub_nw_total1 = 0;
  							$wp=$com[$ckey]->Quantity;
  							foreach($utsarray AS $ukey => $uvalue)
  							{
  								if ($sovalue == $so_wo[$ckey])
  								{
  								if($ckey == $utsarray[$ukey]->wo_id)
  								{
  										if(is_array($cvalue))
  										{
  											foreach($cvalue AS $c1key => $c1value)
  											{
  												if($c1value == $utsarray[$ukey]->bundle_no)
  												{

  													$sub_nw_total += $utsarray[$ukey]->net_wt;
  													$sub_nw_total1 += $utsarray[$ukey]->net_wt;
  												}
  											}
  										}
  										else
  										{
  											if($cvalue == $utsarray[$ukey]->bundle_no)
  											{
  													$sub_nw_total +=$utsarray[$ukey]->net_wt;
  													$sub_nw_total1 += $utsarray[$ukey]->net_wt;
  											}
  										}
                    DB::table('work_orders')
                      ->where('id',$utsarray[$ukey]->wo_id)
                      ->update([
                              'wo_dispatched' => $sub_nw_total1,
                              'invoice_status'=>'yes',
                              'inv_no' =>$inv
                              ]);
  									}

  								}
  							}
  						}
  						$final_sub = ($sub_nw_total * $rate_so);
              DB::insert('insert into inv_data_report(date,sales_id,inv_no,
                                                    p_name,compo,
                                                    size,qty,
                                                    rate,sub_total)
                                                    values(?,?,?,?,?,?,?,?,?)',
                                                  [$date,$sovalue,$inv,$pname,$compo_so,
                                                    $size_so,$sub_nw_total,$rate,$final_sub]);


  						$j++;


              // //anjali Omkar : 15-05-2023 : SMI-183 : Download xml file if mailing fails because of no internet connection
              if( $MailFailures > 0 )
              {
               header('Content-Disposition: attachment;filename=' . $file_name);
               header('Content-Type: text/xml');
               readfile($file_name);
              }

              //
  			}

        //===================================================================================================
        //Anjali Omkar : 14-05-2022 : Send email to customer with attached copy of invoice (1 n 2 page) , TEST CERTIFICATE code , packing list
        //code starts here

        $fetch_invno = DB::table('invoice_det')
        ->where('id',$latest_generated_invoice_id)
        ->get();

        $value = $fetch_invno[0]->inv_no;

        $part_name = DB::table('invoice_det')
        ->where('inv_no',$value)
        ->get();

        $sun_email = DB::table('sundry_debtors')
        ->where('party_name',$part_name[0]->party_name)
        ->get();

        $sun_email_id = $sun_email[0]->email_id ; //'devteam.sminds@gmail.com';//$sun_email[0]->email_id;

        $finalpdf1  = "";
        $finalpdf2  = "";
        $finalpdf3  = "";
        $final_tc   = "";
        $final_pack = "";
        $final_env  = "";
        $pdf_generate_flag = 0;

        $pdf_generate_flag = 1;
        $inv_data = $array = $fr_paid = $p_name = $Composition = $Size = "";
        $Rate = $quantity = $booking = $veh_no = $transport = $ebno = $ponum = "";

        $inv_data = DB::table('invoice_det')
                    ->where('inv_no',$value)
                    ->get();

        $array = DB::table('work_orders')
                ->where('inv_no',$value)
                ->get();

        $fr_paid       = $inv_data[0]->Frieght_paid;
        $p_name        = $inv_data[0]->party_name;
        $Composition   = $inv_data[0]->compo;
        $Size          = $inv_data[0]->size;
        $Rate          = $inv_data[0]->rate;
        $quantity      = $inv_data[0]->quantity;
        $booking       = $inv_data[0]->booking;
        $veh_no        = $inv_data[0]->auto_no;
        $transport     = $inv_data[0]->transport;
        $ebno          = $inv_data[0]->ebn;
        $ponum         = $_POST['ponumber'];
        $podate        = $_POST['podate'];
        $podate_insert =(date("Y-m-d", strtotime($_POST['podate']))) ;
        $final_qty     = $inv_data[0]->final_qty;
        $total_bundle  = $inv_data[0]->total_bundle;
        $sub_total     = $inv_data[0]->sub_total;
        $final_total   = $inv_data[0]->final_total;
        $gst_value     = $inv_data[0]->gst;
        $tcs_value     = $inv_data[0]->tcs_on_sales;
        $final_amount  = $inv_data[0]->final_amount;
        $wo_id         = $inv_data[0]->wo_id;
        $timestamp     = strtotime($inv_data[0]->date);
        $lr            = $inv_data[0]->lr;

        $Size1        = $Composition1 = $Rate1 = $Quantity1 = $Sub_total1="";
        $date         = $pieces ="";
        $store        = $wo_store = $store_size = $store_so=[];
        $Size1        = explode(" & ", $Size);
        $Composition1 = explode(" & ", $Composition);
        $Rate1        = explode(" & ", $Rate);
        $Quantity1    = explode(" & ", $quantity);
        $Sub_total1   = explode(" & ", $sub_total);
        $date         = date('d-m-Y', $timestamp);

        $pieces       = explode(" & ", $wo_id);//getting workorder number invoice wise

        $salesorders_id    = $array[0]->so_id;
        $fetch_freightType =  DB::table('sales_orders')
                              ->where('id',$salesorders_id)
                              ->get();
        $fetched_PaidType  =  $fetch_freightType[0]->paid;

        $fetch_transport_id = DB::table('transporter_details')
        ->where('name', $transport)
        ->get();

        foreach($pieces AS $pkey => $pvalue)
          {
             foreach($array AS $wkey => $wvalue)
                {
                  if($pvalue == $array[$wkey]->id)
                     {
                        //store invoice wise size,sales id,composition and work order number
                        $store[]      = $array[$wkey]->Composition;
                        $wo_store[]   = $array[$wkey]->id;
                        $store_size[] = $array[$wkey]->Size;
                        $store_so[]   = $array[$wkey]->so_id;

                     }//ifend

                }// array foreach
          }// pieces

          $wo_com = $so_uni = $so_wo = $sum1 = $compos1 = $size3 = $wo3 = $bundle =[];
          $wo_com = array_combine($wo_store,$store);  //combining work order and compositon
          $so_uni = array_unique($store_so);          //get unique sales order id
          $so_wo  = array_combine($pieces,$store_so); //combining so_id and wo_id

          foreach($so_uni AS $sskey => $ssvalue)
              {
                $sum = 0;
                $i = 0;
                $wo2 = 0;
                $emptyflag = 1;
                $bun = 0;
                foreach($so_wo AS $swkey => $swvalue)
                    {

                       if($ssvalue == $swvalue)
                          {
                                     $sum = $Quantity1[$i];
                                     $compos = $store[$i];
                                     $size2 = $store_size[$i];
                                     $wo2 = $swkey;

                                      //Anjali Omkar : 22-06-2022 : SMI-152 : Take count of no.of blundles for relevant invoice no.
                                      //   $bundle_no = DB::select(DB::raw("SELECT MAX(`bundle_no`) as 'count' FROM `bun_data` WHERE `inv_no`=".$value." and`wo_id`=".$wo2));

                                      $bundle_no = DB::select(DB::raw("SELECT COUNT(`bundle_no`) as 'count' FROM `bun_data` WHERE `inv_no`=".$value." and`wo_id`=".$wo2));

                                      //print_r($bundle_no[0]->count
                                      $bun  = $bun + $bundle_no[0]->count;
                          }
                                    //$bundle[] = $bundle_no[0]->count;
                                    $i++;

                    }

                    $sum1[]    = $sum;//sales order wise total amt
                    $compos1[] = $compos;//sales order wise compositon
                    $size3[]   = $size2;//sales order wise size
                    $wo3[]     = $wo2;////sales order wise work order no
                    $bundle[]  = $bun;

              }
              $wo_compo  = array_combine($wo3,$compos1);//combining work order and Composition
              $wo_size   = array_combine($wo3,$size3);//combining work order and size
              $wo_qty    = array_combine($wo3,$sum1);//combining work order and total amt
              $compo_uni = array_unique($compos1);//getting unique composition
              $sun_data  = DB::table('sundry_debtors')
                          ->where('party_name','=',$inv_data[0]->party_name)
                          ->get();

                                                        //getting party detail
              $address = $sun_data[0]->Address;
              $gst_no  = $sun_data[0]->GST;
              $city    = $sun_data[0]->city;
              $state   = $sun_data[0]->state;
              $pin     = $sun_data[0]->pincode;


              unset($gst);
              unset($gname);
              $code = substr($gst_no,0,2);

              //calculating gst according to state
              if($code == '24')
              {

              $rate_g = "9%";
              $tax1 = $gst_value/2;
              $tax1= round($tax1);
              $rate_T = $tax1 + $tax1;
              $word_tax = $this->word_nu($rate_T);
              $tax1 = $this->moneyFormatIndia($tax1);
              $rate_T = $this->moneyFormatIndia($rate_T);
              $gst = array($tax1,$tax1);
              $gname = array("SGST","CGST");
              $tax = array("Central Tax","State Tax");
              }
              else
              {
              $rate_g = "18%";
              $tax1 =  $gst_value;
              $tax1= round($tax1);
              $rate_T = $tax1;
              $word_tax = $this->word_nu($rate_T);
              $tax1 = $this->moneyFormatIndia($tax1);
              $rate_T = $this->moneyFormatIndia($rate_T);
              $gst = array($tax1);
              $gname = array("IGST");
              $tax = array("Integrated Tax");
              }

              //invoice table format start
              //header of invoices
               $test_inv_header1 = "<table width='100%'><tr><td><center><b><br><br><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tax Invoice &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(ORIGINAL FOR RECEIVER) </b></center></td></tr></table>";

               echo "<div style='page-break-after:always'>";

               //invoice contain start
               $test_inv= "";
               $test_inv.= "
               <table  width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;'>
               <tr>
               <td valign='top' width='50%' rowspan='3' style='border:1px solid black;'><b>Super Metal Industries</b><br>
               B-114/115, Akshar Industrial Park,<br>
               Vasna Charcharvadi, Sarkhej-Bavla Rd,<br>
               opp. Zydus Cadila, Ahmedabad, Gujarat - 382213<br>
               GSTIN/UIN: 24ADZFS2704B1Z4<br>
               E-Mail: info@supermetalind.com</td>";
               if (date('m') > 3)
                {
                 $year = date('y')."-".(date('y') +1);
                 $year_wo_hyphen = date('y').(date('y') +1);
                }
              else
               {
                 $year = (date('y')-1)."-".date('y');
                 $year_wo_hyphen = (date('y')-1).date('y');
               }
               if($ebno == '0')
               {
               $test_inv.= "<td  valign='top' style='border:1px solid black;'>Invoice No.<br><b>"."SMI/".$value."/".$year."</b></td>";

               }
               else
               {
               $test_inv.= "<td  valign='top' style='border:1px solid black;'>Invoice No.&nbsp;&nbsp;EwayBill No.<br><b>"."SMI/".$value."/".$year."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$ebno."</b></td>";
               }
               $test_inv.="<td height='10' valign='top' style='border:1px solid black;'>Dated<br><b>".$date."</b></td>
               </tr>
               <tr>
               <td  width='25%' style='border:1px solid black;'>Delivery Note<br>&nbsp;</td>
               <td valign='top' style='border:1px solid black;'>Terms of Payment<br>&nbsp;</td>
               </tr>
               <tr>
               <td valign='top' style='border:1px solid black;'>Supplier's Ref<br><b>".$value."</b></td>";

               if($fr_paid > 0)
               {
               $test_inv.= "<td valign='top' style='border:1px solid black;'>Other Reference(s)<br><b>Frieght Paid : </b><b>".$fr_paid."</b></td>";
               }
               else
               {
               $test_inv.= "<td valign='top' style='border:1px solid black;'>Other Reference(s)<br>&nbsp;</td>";
               }

               $test_inv.=	"
               </tr>
               <tr>
               <td width='52%' rowspan='3' style='border:1px solid black;' valign='top'><font style='font-size: 7pt;'>Consignee</font><br>
               <b>{$sun_data[0]->party_name }</b><br>
               {$sun_data[0]->Address}<br>
               {$sun_data[0]->city},{$sun_data[0]->state} - {$sun_data[0]->pincode}, India<br>
               State Name :{$sun_data[0]->state}, Code : ".substr($gst_no,0,2)."<br>GSTIN/UIN: {$sun_data[0]->GST}
               </td>";
               if($ponum == 0 )
               {
               $test_inv.=	"<td valign='top' style='border:1px solid black;'>Buyer's Order No.<br>&nbsp;</td>";

               }
               else
               {
               $test_inv.=	"<td valign='top' style='border:1px solid black;'>Buyer's Order No.<br><b>".$ponum."</b></td>";
               }
               if($podate == '0000-00-00' || $podate == '01-01-1970')
               {
               $test_inv.="<td valign='top' style='border:1px solid black;'>Dated<br>&nbsp;</td>";
               }
               else
               {
               $test_inv.="<td valign='top' style='border:1px solid black;'>Dated<br><b>".$podate."</b></td>";
               }
               $test_inv.="</tr>
               <tr>
               <td valign='top' style='border:1px solid black;'>Dispatch Document No.<br>&nbsp;</td>
               <td valign='top' style='border:1px solid black;'>Delivery Note Date.<br>&nbsp;</td>
               </tr>
               <tr>
               <td valign='top' style='border:1px solid black;font-size=5;'>Dispatched Through<br><b><font style='font-size: 7pt;'>".$transport."</font></b></td>
               <td valign='top' style='border:1px solid black;'>Destination<br><b>".$booking."</b></td>
               </tr>
               <tr>
               <td width='52%' rowspan='3' style='border:1px solid black;' valign='top'><font style='font-size: 7pt;'>Buyer/Dispatch to(If other than consiignee)</font><br>
               <b>{$sun_data[0]->party_name }</b><br>
               {$sun_data[0]->Address}<br>
               {$sun_data[0]->city},{$sun_data[0]->state} - {$sun_data[0]->pincode}, India<br>
               State Name :{$sun_data[0]->state}, Code : ".substr($gst_no,0,2)."<br>GSTIN/UIN: {$sun_data[0]->GST}<br>Place of Supply:{$sun_data[0]->state}
               </td>";

               if($inv_data[0]->lr == 0 )
               {
               $test_inv.="<td valign='top' style='border:1px solid black;'>Bill of Lading/LR-RR No.<br><b></b></td>";
               }
               else
               {
               $test_inv.="<td valign='top' style='border:1px solid black;'>Bill of Lading/LR-RR No.<br><b>{$inv_data[0]->lr}</b></td>";
               }

               $test_inv.="<td valign='top' style='border:1px solid black;'>Motor Vehicle No.<br><b>".$veh_no."</b></td>
               </tr>
               <tr >
               <td valign='top' rowspan='2' colspan='2' >Terms Of Delivery<br><b></b></td>
               </tr>
               <tr>
               </tr>
               </table>";

               $test_inv.= "<table width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;'>
                                  <tr>
                                  <td  valign='top' style='border:1px solid black;'><center>SI<br>No</center></td>
                                  <td  valign='top' style='border:1px solid black;'><center>No. & Kind<br>of Pkgs.</center></td>
                                  <td  valign='top' style='border:1px solid black;'><center>Description of Goods</center></td>
                                  <td valign='top' style='border:1px solid black;'><center>HSN/<br>SAC</center></td>
                                  <td  valign='top' style='border:1px solid black;'><center>Quantity</center></td>
                                  <td  valign='top' style='border:1px solid black;'><center>Rate</center></td>
                                  <td  valign='top' style='border:1px solid black;'><center>per</center></td>
                                  <td valign='top' style='border:1px solid black;'><center>Amount</center></td>
                                  </tr>
                                  </table>
                                  <table width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;'>";
                                  $tt=0;
                                  $test_inv .= "<tr>";
                                  $t1 = "<td width='28' height='200px' style='border:1px ridge black;' valign='top'><center>";
                                  $t2 = "<td width='79.5' style='border:1px ridge white;' valign='top'><center>";
                                  $t3 = "<td width='148' style='border:1px solid black;' valign='top'><b>";
                                  $t4 = "<td  width='50' style='border:1px solid black;' valign='top'>";
                                  $t5 = "<td width='76.5' style='border:1px solid black;' valign='top'><b>";
                                  $t6 = "<td width='41' style='border:1px solid black;' valign='top' align='right'>";
                                  $t7 = "<td width='29.5' style='border:1px solid black;' valign='top' align='center'>";
                                  $t8 = "<td style='border:1px solid black;' align='right' valign='top'><b>";


                                  $m = 0;

                                  $table_raw_qry_txt = "SELECT sales_orders.id , work_orders.Composition , sales_orders.size , sum(bun_data.net_wt) as qty , sales_orders.rate ,
                                  count(bun_data.id) as packeges , sum(bun_data.net_wt) * rate as subtotal
                                  FROM `bun_data`
                                  Left JOIN work_orders on bun_data.wo_id = work_orders.id
                                  left join sales_orders on work_orders.so_id = sales_orders.id
                                  WHERE bun_data.inv_no = ".$value." GROUP by sales_orders.id";

                                  $table_data = DB::select(DB::raw($table_raw_qry_txt));

                                  $tsrno = 1;
                                  foreach($table_data as $tkey => $tvalue)
                                  {
                                    $cvalue    = $table_data[$tkey]->Composition;
                                    $sizevalue = $table_data[$tkey]->size;
                                    $subtotal  = $table_data[$tkey]->subtotal;
                                    $sumqty       = $table_data[$tkey]->qty;

                                    $pro_code = ''; $pro = '';

                                    if (strpos($cvalue, 'CuZn') !== false)
                                    {
                                            if (strpos($sizevalue, 'X') !== false && strpos($cvalue, 'CuZn') !== false)
                                              {
                                                $pro = 'Brass strip';
                                                $pro_code= "740921";
                                              }
                                              if (strpos($sizevalue, 'X') == false && strpos($cvalue, 'CuZn') !== false)
                                              {
                                                $pro = "Brass Wire";
                                                $pro_code= "740821";
                                              }
                                    }
                                    elseif (strpos($cvalue, 'CuSn') !== false)
                                    {
                                          if (strpos($sizevalue, 'X') !== false && strpos($cvalue, 'CuSn') !== false)
                                          {
                                            $pro = 'Tin strip';
                                            $pro_code= "740829";
                                          }
                                          if (strpos($sizevalue, 'X') == false && strpos($cvalue, 'CuSn') !== false)
                                          {
                                            $pro = "Tin Wire";
                                            $pro_code= "740829";
                                          }
                                    }
                                  elseif(strpos($cvalue, 'CuSi') !== false)
                                    {
                                          if (strpos($sizevalue, 'X') !== false && strpos($cvalue, 'CuSi') !== false)
                                          {
                                            $pro = 'S Bronze strip';
                                            $pro_code= "740829";
                                          }
                                          if (strpos($sizevalue, 'X') == false && strpos($cvalue, 'CuSi') !== false)
                                          {
                                            $pro = "S Bronze Wire";
                                            $pro_code= "740829";
                                          }

                                    }

                                  elseif(strpos($cvalue, 'Cu') !== false)
                                    {
                                          if(strpos($sizevalue, 'X') !== false && strpos($cvalue, 'Cu') !== false)
                                          {
                                            $pro = 'Copper strip';
                                            $pro_code= "740819";
                                          }
                                          if(strpos($sizevalue, 'X') == false && strpos($cvalue, 'Cu') !== false)
                                          {
                                            $pro = "Copper Wire";
                                            $pro_code= "740819";
                                          }
                                    }


                                    $sizestring = '';

                                    if($sizevalue > 12)
                                    {
                                      $sizestring.= $table_data[$tkey]->size." TH";
                                    }

                                    else
                                    {
                                      $sizestring.= $table_data[$tkey]->size." MM";
                                    }

                                    $temp_subtotal =  round($subtotal);

                                    $t1.= $tsrno."<br><br>";
                                    $t2.= $table_data[$tkey]->packeges."<br><br>";
                                    $t3.= $pro."</b><br>&nbsp;&nbsp;&nbsp;".$table_data[$tkey]->Composition." ".$sizestring."<br><b>";
                                    $t4.= "<center>".$pro_code."</center><br><br>";
                                    $t5.= "<center>".$sumqty." Kgs</center><br><br>";
                                    $t6.= "<center>".$table_data[$tkey]->rate."</center><br><br>";
                                    $t7.= "Kgs<br><br>";
                                    $t8.= (new invoiceController)->moneyFormatIndia($temp_subtotal)."&nbsp;<br><br>";
                                    $tsrno++ ;
                                    $tt++;
                                  }


                  /*   foreach($compo_uni AS $ckey => $cvalue)
                      {
                          unset($wo_fid);
                          foreach($wo_compo AS $wwkey => $wwvalue)
                            {
                                    if($wwvalue == $cvalue)
                                    {
                                     $wo_fid[] = $wwkey;
                                    }
                            }
                         foreach($wo_fid AS $wo_key => $wo_value)
                            {
                                unset($size3);
                                foreach($wo_size AS $w_size => $w_size1)
                                     {
                                        if($wo_value == $w_size)
                                        {
                                          $size3[] = $w_size1;
                                        }
                                     }
                                     unset($sum1);

                                     foreach($wo_qty AS $w_sum => $w_sum1)
                                     {
                                       if($wo_value == $w_sum)
                                       {
                                         $sum1[] = $w_sum1;
                                       }
                                     }

                                     for($n=0; $n<count($sum1);$n++)
                                     {
                                       $m++;

                                       if (strpos($cvalue, 'CuZn') !== false)
                                       {

                                              if (strpos($size3[$n], 'X') !== false && strpos($cvalue, 'CuZn') !== false)
                                                {
                                                  //$cvalue = 'Brass strip';
                                                  $pro = 'Brass strip';
                                                  $pro_code= "740921";
                                                }
                                                if (strpos($size3[$n], 'X') == false && strpos($cvalue, 'CuZn') !== false)
                                                {
                                                  //$cvalue = 'Brass wire';
                                                  $pro = "Brass Wire";
                                                  $pro_code= "740821";
                                                }

                                       }
                                       elseif (strpos($cvalue, 'CuSn') !== false)
                                       {
                                            if (strpos($size3[$n], 'X') !== false && strpos($cvalue, 'CuSn') !== false)
                                            {
                                              //$cvalue = 'Tin strip';
                                              $pro = 'Tin strip';
                                              $pro_code= "740829";
                                            }
                                            if (strpos($size3[$n], 'X') == false && strpos($cvalue, 'CuSn') !== false)
                                            {
                                              //$cvalue = 'Tin wire';
                                              $pro = "Tin Wire";
                                              $pro_code= "740829";
                                            }
                                            //$pro = "Tin Wire";
                                            //$pro_code= "740829";
                                       }

                                       elseif (strpos($cvalue, 'CuSi') !== false)
                                       {
                                            if (strpos($size3[$n], 'X') !== false && strpos($cvalue, 'CuSi') !== false)
                                            {
                                              //$cvalue = 'S Bronze strip';
                                              $pro = 'S Bronze strip';
                                              $pro_code= "740829";
                                            }
                                            if (strpos($size3[$n], 'X') == false && strpos($cvalue, 'CuSi') !== false)
                                            {
                                              //$cvalue = 'S Bronze wire';
                                              $pro = "S Bronze Wire";
                                              $pro_code= "740829";
                                            }
                                         //$pro = "S Bronze Wire";
                                         //$pro_code= "740829";
                                       }
                                       elseif (strpos($cvalue, 'Cu') !== false)
                                       {
                                            if(strpos($size3[$n], 'X') !== false && strpos($cvalue, 'Cu') !== false)
                                            {
                                              //$cvalue = 'Copper strip';
                                              $pro = 'Copper strip';
                                              $pro_code= "740819";
                                            }
                                            if(strpos($size3[$n], 'X') == false && strpos($cvalue, 'Cu') !== false)
                                            {
                                              //$cvalue = 'Copper wire';
                                              $pro = "Copper Wire";
                                              $pro_code= "740819";
                                            }

                                          //$pro = "Copper Wire";
                                          //$pro_code= "740819";
                                       }


                                       if($size3[$n] > 12)
                                       {
                                         $size3[$n].= " TH";
                                       }

                                       else
                                       {
                                         $size3[$n].= " MM";
                                       }
                                       $Sub_total1[$m-1] = $this->moneyFormatIndia($Sub_total1[$m-1]);
                                       $t1.= $m."<br><br>";
                                       $t2.= $bundle[$m-1]."<br><br>";
                                       $t3.= $pro."</b><br>&nbsp;&nbsp;&nbsp;".$cvalue." ".$size3[$n]."<br><b>";
                                       $t4.= "<center>".$pro_code."</center><br><br>";
                                       $t5.= $Quantity1[$m-1]." Kgs<br><br>";
                                       $t6.= $Rate1[$m-1]."<br><br>";
                                       $t7.= "Kgs<br><br>";
                                       $t8.= $Sub_total1[$m-1]."<br><br>";
                                       $tt++;
                                      //print_r($bundle);
                                     }
                                    }

                        } */


                        if($tt > 1)
                          {
                           $t1.= "</center>";
                           $t2.= "</center>";
                           $t3.= "";
                           $t4.= "";
                           $t5.= "</b>";
                           $t6.= "";
                           $t7.= "";
                           $t8.= "</b>";
                          }
                        else
                          {
                                    $t1.= "</center>";
                                    $t2.= "</center>";
                                    $t3.= "";
                                    $t4.= "";
                                    $t5.= "</b>";
                                    $t6.= "";
                                    $t7.= "";
                                    $t8.= "</b><br>";
                          }
                          $final_d1 = $this->moneyFormatIndia($final_total);
                          if($tt > 1)
                                    {
                                    //$test_inv.= "<tr>";
                                    $t1.= "<br>&nbsp;";
                                    $t2.= "<br>&nbsp;";
                                    $t3.= "<br>&nbsp;";
                                    $t4.= "<br>&nbsp;";
                                    $t5.= "<br>&nbsp;";
                                    $t6.= "<br>&nbsp;";
                                    $t7.= "<br>&nbsp;";
                                    $t8.= "_______________<br><font align='right'>".$final_d1."&nbsp;<br>";
                                    //$test_inv.= "</tr>";
                                    }
                                    else
                                    {
                                    //$test_inv.= "<tr>";
                                    $t1.= "";
                                    $t2.= "";
                                    $t3.= "";
                                    $t4.= "";
                                    $t5.= "";
                                    $t6.= "";
                                    $t7.= "";
                                    $t8.= "";
                                    //$test_inv.= "</tr>";
                                    }

                          if($fr_paid > 0)
                                    {
                                      if($fetched_PaidType != 'Paid_Inclusive')
                                      {
                                          $t1.= "";
                                          $t2.= "";
                                          $t3.= "<br><b><i>S Freight Outward aa</i></b>";
                                          $t4.= "";
                                          $t5.= "";
                                          $t6.= "";
                                          $t7.= "";
                                          $t8.= "<b>".$fr_paid."<b>&nbsp;<br>";
                                      }
                                    }

                                    $space_t = "";
                                    for($i=0; $i<75;$i++)
                                    {
                                    $space_t.= "&nbsp;";
                                    }
                                    $i=0;
                                    $t3.="<br>";
                                    for($t=0;$t<count($gst);$t++)
                                    {
                                    //$test_inv.= "<tr>";
                                    $t1.= "<br>";
                                    $t2.= "<br>";
                                    $t3.= "<b><i>".$gname[$t]."</i></b><br>";
                                    $t4.= "<br>";
                                    $t5.= "<br>";
                                    $t6.= "<br>";
                                    $t7.= "<br>";
                                    $t8.= "<b>".$gst[$t]."</b>&nbsp;<br>";
                                    //$test_inv.= "</tr>";
                                    }
                                    //$test_inv.= "<tr>";
                                    $tcs_value = $inv_data[0]->tcs_on_sales;  
                                    if($tcs_value !='' && $tcs_value > 0)
                                      {
                                      $t1.= "<br>";
                                      $t2.= "<br>";
                                      $t3.= "TCS";
                                      $t4.= " ";
                                      $t5.= "<br> ";
                                      $t6.= "<br> ";
                                      $t7.= "<br> ";
                                      $t8.= "<b>".$tcs_value."</b><br>";
                                      }

                                    $t1.= "</td>";
                                    $t2.= "</td>";
                                    $t3.= "</td>";
                                    $t4.= "</td>";
                                    $t5.= "</td>";
                                    $t6.= "</td>";
                                    $t7.= "</td>";
                                    $t8.= "</td>";
                                    $test_inv.= $t1;
                                    $test_inv.= $t2;
                                    $test_inv.= $t3;
                                    $test_inv.= $t4;
                                    $test_inv.= $t5;
                                    $test_inv.= $t6;
                                    $test_inv.= $t7;
                                    $test_inv.= $t8;

                                    $test_inv.= "</tr>";
                                    //$test_inv.= "</tr>";
                                    $test_inv.= "</table>";
                                    $test_inv.= "<table width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;' width='100%'>";
                                    $test_inv.="<tr>";
                                    $test_inv.= "<td style='border:1px solid black;' width='5.5%'></td>";
                                    $test_inv.= "<td style='border:1px solid black;' width='15%'></td>";
                                    $test_inv.= "<td style='border:1px solid black;' width='28%' align='right' valign='top'>Total</td>";
                                    $test_inv.= "<td style='border:1px solid black;' width='9.5%' ></td>";
                                    $test_inv.= "<td style='border:1px solid black;' width='14.5%'><center><b>".$final_qty."Kgs</b></center></td>";
                                    $test_inv.= "<td style='border:1px solid black;' width='8%'></td>";
                                    $test_inv.= "<td style='border:1px solid black;' width='6%'></td>";
                                    $test_inv.= "<td style='border:1px solid black;' align='right'><b>Rs ".$final_amount."</b></td>";
                                    $test_inv.="</tr>";
                                    $test_inv.="<tr>";
                                    $test_inv.= "<td colspan='8' size=8>Amount Chargeable (in Words)".$space_t."".$space_t."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E & O.E</td>";
                                    $test_inv.="</tr>";
                                    $f_total1 = $final_amount;
                                    //$a="2,123";
                                    $b = str_replace( ',', '', $f_total1 );

                                    if( is_numeric( $b ) ) {
                                    $f_total1 = $b;
                                    }
                                    //echo $a;
                                    $word_total = (new invoiceController)->word_nu($f_total1);
                                    $test_inv.="<tr>";
                                    $test_inv.= "<td colspan='8'><b>INR ".$word_total." Only</b></td>";
                                    $test_inv.="</tr>";
                                    $test_inv.= "</table>";
                                    //tax section
                                    $test_inv.= "<table style='font-size: 8pt; border:1px solid black;border-collapse:collapse;' width='100%'>";
                                    $test_inv.="<tr>";
                                    $test_inv.= "<td width='241.5' style='border:1px solid black;' rowspan='2' align='center' valign='top'> HSN/SAC</td>";
                                    $test_inv.= "<td width='75' style='border:1px solid black;' align='center' valign='top' rowspan='2'>Taxable<br>Value</td>";
                                    foreach($tax AS $t1key => $t1value)
                                    {
                                    $test_inv.= "<td style='border:1px solid black;' align='center' valign='top' colspan='2'>".$t1value."</td>";
                                    }
                                    $test_inv.= "<td style='border:1px solid black;' align='center' valign='top' rowspan='2'>Total<br>Tax Amount</td>";
                                    $test_inv.="</tr>";
                                    $test_inv.="<tr>";
                                    foreach($tax AS $t1key => $t1value)
                                    {
                                    $test_inv.= "<td style='border:1px solid black;' align='center' valign='top'>Rate</td>";
                                    $test_inv.= "<td style='border:1px solid black;' align='center' valign='top'>Amount</td>";
                                    }
                                    $test_inv.="</tr>";
                                    $test_inv.="<tr>";
                                    $test_inv.= "<td style='border:1px solid black;' align='right' valign='top'>".$pro_code."</td>";
                                    $test_inv.= "<td style='border:1px solid black;' align='right'>".$final_d1."</td>";

                                    foreach($gst AS $t1key => $t1value)
                                    {
                                    $test_inv.= "<td style='border:1px solid black;' align='right'>".$rate_g."</td>";
                                    $test_inv.= "<td style='border:1px solid black;' align='right'>".$t1value."</td>";

                                    }
                                    $test_inv.= "<td style='border:1px solid black;' align='right'>".$rate_T."</td>";
                                    $test_inv.="</tr>";
                                    $test_inv.="<tr>";
                                    $test_inv.= "<td style='border:1px solid black;' valign='top' align='right'><b>Total</b></td>";
                                    $test_inv.= "<td style='border:1px solid black;' align='right'><b>".$final_d1."</b></td>";

                                    foreach($gst AS $t1key => $t1value)
                                    {
                                    $test_inv.= "<td style='border:1px solid black;' align='right'></td>";
                                    $test_inv.= "<td style='border:1px solid black;' align='right'><b>".$t1value."</b></td>";

                                    }
                                    $test_inv.= "<td style='border:1px solid black;' align='right'><b>".$rate_T."</b></td>";
                                    $test_inv.="</tr>";
                                    $test_inv.= "</table>";

                                    $t_space = $space_t;
                                    $t_space.= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                                    $f_space="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";


                                    $f_space1="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";

                                    $test_inv.= "<table  style='font-size: 8pt; border:1px solid black;border-collapse:collapse;' width='100%'>";
                                    $test_inv.= "<tr>";
                                    $test_inv.= "<td colspan='2'>Tax Amount (in words) : <b>INR ".$word_tax." Only</b>&nbsp;</td>";
                                    $test_inv.= "</tr>";

                                    $test_inv.= "<tr>";
                                    $test_inv.= "<td colspan='2'>".$t_space."Company's Bank Details</td>";
                                    $test_inv.= "</tr>";
                                    $test_inv.= "<tr>";
                                    $test_inv.= "<td colspan='2'>".$t_space."Bank Name".$f_space.": &nbsp;&nbsp;<b>HDFC BANK LTD</b></td>";
                                    $test_inv.= "</tr>";
                                    $test_inv.= "<tr>";
                                    $test_inv.= "<td colspan='2'>".$t_space."A/c No. & Type&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;<b>50200043607180 & CC</b></td>";
                                    $test_inv.= "</tr>";
                                    $test_inv.= "<tr>";
                                    $test_inv.= "<td colspan='2'>Company's PAN ".$f_space."&nbsp;&nbsp;&nbsp;&nbsp;:<b>&nbsp;&nbsp;ADZFS2704B</b>".$f_space."".$f_space."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Branch & IFS Code&nbsp;&nbsp;:&nbsp;&nbsp;<b>NARODA & HDFC0000958</b></td>";
                                    $test_inv.= "</tr>";
                                    $test_inv.= "<tr>";
                                    $test_inv.= "<td><u>Declaration</u><br>We declare that this invoice shows the actual price of the goods<br>described and that all particulars are true and correct.</td>";
                                    $test_inv.= "<td style='border:1px solid black;' width='325' align='right'><b>for Super Metal Industries</b><br><br><br>Authorised Signatory</td>";
                                    $test_inv.= "</tr>";
                                    $test_inv.= "</table>";
                                    $test_inv.= "<table style='font-size: 7pt;' width='100%'>";
                                    $test_inv.= "<tr>";
                                    $test_inv.= "<td align='center'>SUBJECT TO AHMEDABAD JURISDICTION<br><br>This is Computer Generated Invoice</td>";
                                    $test_inv.= "</tr>";
                                    $test_inv.= "</table>";
                                    echo "</div>";

        //close table formatting for invoice
        //combining header with invoice and create multiple copy of invoice
        $finalpdf1  = $test_inv_header1.$test_inv;



        $pdf_generate_flag = 1;
        $wo3 = $so = $uts_min = $uts_max = $elog_min = $elog_max = $uts1 = $uts = $elog = $fsize = [];
        $tc_result = DB::table('invoice_det')
                      ->where('inv_no',$value)
                      ->where('status','!=',"deleted")
                      ->get();

                                  //getting party data
        $date     = $tc_result[0]->date;
        $pname    = $tc_result[0]->party_name;
        $ponum    = $tc_result[0]->po_number;
        $podate   = $tc_result[0]->po_date;
        $compo    = $tc_result[0]->compo;
        $size     = $tc_result[0]->size;
        $quantity = $tc_result[0]->quantity;
        $wo_id    = $tc_result[0]->wo_id;

        //($sarray);
        $wo_id1    = explode(" & ", $wo_id);
        $compo1    = explode(" & ", $compo);
        $size1     = explode(" & ", $size);
        $quantity1 = explode(" & ", $quantity);

        $tc_bun_data = DB::table('bun_data')
                      ->where('inv_no',$value)
                      ->get();

        $uts1[] = $tc_bun_data;

        $tc_work_order = DB::table('work_orders')
        ->orderBy('id','DESC')
        ->get();

        $works = $tc_work_order;

        foreach($wo_id1 AS $wkey => $wvalue)
          {
            foreach($works AS $skey => $svalue)
              {
                                          //print_r($works[$skey]->id);
                if($wvalue == $works[$skey]->id)
                  {
                    $so[] = $works[$skey]->so_id;//getting sales order id for multiple work order number

                  }
              }

          }

        $so_wo  = array_combine($wo_id1,$so);//combing sales order no and wo number
        $so_uni = array_unique($so);//getting unique so id
        //print_r($wo_id1);
        //print_r($so);
        $m=0;

        foreach($so_uni AS $sskey => $ssvalue)//for loop for unique so id
          {
            $i   =0;
            $wo2 =0;
            $emptyflag = 1;

            foreach($so_wo AS $swkey => $swvalue)
              {
                 if($ssvalue == $swvalue)
                        {
                           $wo2 = $swkey;
                               foreach($tc_bun_data AS $key12 => $value12)
                                    {
                                            //wo_id wise uts and elongation
                                            if($tc_bun_data[$key12]->wo_id == $wo2)
                                            {
                                              $uts[] = $tc_bun_data[$key12]->uts;
                                              $elog[] = $tc_bun_data[$key12]->max_elog;
                                              $fsize[] = $tc_bun_data[$key12]->f_size;
                                            }
                                    }

                              foreach($uts AS $tempkey => $tempvalue)
                                    {
                                            if(empty($tempvalue))
                                            {
                                              $emptyflag = $emptyflag * 1;
                                            }
                                            else
                                            {

                                              $emptyflag = $emptyflag * 0;
                                            }
                                     }
                              if($emptyflag == 0)
                                    {

                                            $uts = array_filter($uts,'strlen');
                                            $elog = array_filter($elog,'strlen');
                                            $min_uts = min($uts);
                                            $max_uts = max($uts);
                                            $min_elog = min($elog);
                                            $max_elog = max($elog);
                                            $min_fsize = min($fsize);
                                            $max_fsize = min($fsize);
                                    }
                              else  {

                                            //if uts and elg not found then data fetched from the master record of party wise
                                            $result_m = DB::table('mst_rcd_uts')
                                                        ->where('party_name',$pname)
                                                        ->where('composition',$compo)
                                                        ->where('size',$size)
                                                        ->get();
                                          //print_r($result_m);
                                                $min_uts = $result_m[0]->min_uts;
                                                $max_uts =$result_m[0]->max_uts;
                                                $min_elog = $result_m[0]->min_elog;
                                                $max_elog = $result_m[0]->max_elog;
                                                $min_fsize = 0;
                                                $max_fsize = 0;

                                    }
                                  if($min_uts == "")
                                        {
                                                $flagg = $flagg * 0;
                                        }
                        }
                       $i++;
              }
              $wo3[] = $wo2;

              $uts_min[] = $min_uts;
              $uts_max[] = $max_uts;
              $elog_min[] = $min_elog;
              $elog_max[] = $max_elog;
              $fsize_max[] = $max_fsize;
              $fsize_min[] = $min_fsize;
              unset($uts);
              unset($min_uts);
              unset($max_uts);
              unset($min_elog);
              unset($max_elog);
              unset($elog);
              unset($fsize);
              unset($max_fsize);
              unset($min_fsize);
           }

           $wo_com = $this->array_combine_($compo1,$wo3);

           $wo_uts_min  = array_combine($wo3,$uts_min);
           $wo_uts_max  = array_combine($wo3,$uts_max);
           $wo_elog_min = array_combine($wo3,$elog_min);
           $wo_elog_max = array_combine($wo3,$elog_max);
           $wo_size     = array_combine($wo3,$size1);
           $wo_qty      = array_combine($wo3,$quantity1);
           $wo_compo    = array_combine($wo3,$compo1);

           $wo_fsize_min = array_combine($wo3,$fsize_min);
           $wo_fsize_max = array_combine($wo3,$fsize_max);


           $break = 0;
           $r_tc  = "";
           $n     = 0;
           $compo_uni = array_unique($compo1);

           $format = 'y';
           $date   = date_create(date('Y-m-d'));


         //======================================NEWTC generation  starts here // SMI-199//31-08-2023:- Anjali Omkar-redesign TC===================================

         $pdf_generate_flag = 1;
         $inv_data= DB::table('invoice_det')
                     ->where('inv_no','=',$value)
                     ->get();

                     $date = $inv_data[0]->date;
                     $pname = $inv_data[0]->party_name;
                     $ponum = $inv_data[0]->po_number;
                     $podate = $inv_data[0]->po_date;
                     $compo = $inv_data[0]->compo;
                     $size = $inv_data[0]->size;
                     $quantity = $inv_data[0]->quantity;

          //========================================================================================================================================================
          $format = 'y';
          $date   = date_create(date('Y-m-d'));

          if(date_format($date,"m") >= 4)
            {
               $current_fyear = (date_format($date,$format)).'-'.(date_format($date,$format)+1);
            }
            else
             {
                $current_fyear = (date_format($date,$format)-1).'-'.date_format($date,$format);
             }
          //  echo $current_fyear;exit;
          //======================================================================================================

         $distinct_melting_batch_qrytxt = "SELECT DISTINCT melting_batch_wt.batch_no AS MELTINGBATCHNO FROM `work_orders`
                                           left JOIN melting on melting.id = work_orders.batch_no
                                           left join melting_batch_wt ON melting.Batch_No = melting_batch_wt.batch_no
                                           WHERE inv_no =".$value." AND melting_batch_wt.batch_no !='' AND melting_batch_wt.batch_no > 0"  ;
        //$distinct_melting_batch_qrytxt; echo '<br>';
         $distinct_melting_batch_data = DB::select(DB::raw($distinct_melting_batch_qrytxt));

        //print_r($distinct_melting_batch_data);

        $r_tc = '';

         $sr_no = 0;
         $letters = array('A' , 'B' , 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M' , 'N', 'O' , 'P', 'Q', 'R','S','T','U','V','W','X','Y','Z');


         foreach($distinct_melting_batch_data as $mkey => $mvalue)
         {//$distinct_melting_batch_data foreach


           $current_melting_batch_no = $distinct_melting_batch_data[$mkey]->MELTINGBATCHNO;

           $casting_id_data = DB::table('melting')
                              ->where('Batch_No' , $current_melting_batch_no)
                              ->get();

           $annealing_id_data_qry_txt =  "SELECT DISTINCT annealing_id
                                         FROM `work_orders`
                                         LEFT JOIN melting ON melting.id = work_orders.batch_no
                                         WHERE inv_no = ".$value." and
                                         melting.Batch_No = ".$current_melting_batch_no."
                                         HAVING annealing_id > 0";

           $annealing_id_data    =   DB::select(DB::raw($annealing_id_data_qry_txt));

           //print_r($annealing_id_data);exit;


           $casting_compo = $casting_id_data[0]->Grade;

           $fetched_casting_id = $casting_id_data[0]->id;  // casting id 

           $current_melting_batch_spectro_data = DB::table('spectro_report') //fetch spectro details for current batch number
                                   ->where('batch_no',$current_melting_batch_no)
                                   ->orderby('Spectro_id', 'desc')
                                   ->take(1)
                                   ->get();

                                   $spectro_data=[];
                                   $cu = $current_melting_batch_spectro_data[0]->cu;
                                   $zn = $current_melting_batch_spectro_data[0]->zn;
                                   $sn = $current_melting_batch_spectro_data[0]->sn;
                                   $pb = $current_melting_batch_spectro_data[0]->pb;
                                   $ni = $current_melting_batch_spectro_data[0]->ni;
                                   $fe = $current_melting_batch_spectro_data[0]->fe;
                                   $p  = $current_melting_batch_spectro_data[0]->p;
                                   $al = $current_melting_batch_spectro_data[0]->al;
                                   $mn = $current_melting_batch_spectro_data[0]->mn;
                                   $bi = $current_melting_batch_spectro_data[0]->bi;
                                   $si = $current_melting_batch_spectro_data[0]->si;
                                   $ars = $current_melting_batch_spectro_data[0]->ars;
                                   $s = $current_melting_batch_spectro_data[0]->s;

                                   $spectro_data=array($cu,$zn,$sn,$pb,$ni,$fe,$p,$al,$mn,
                                                     $bi,$si,$ars,$s);

                                                     $inv_Date     = $inv_data[0]->date; ;//date("d-m-Y");
                                                     $tc_date      = $inv_data[0]->date; ;//date("d-m-Y");

                             //$annealing_id_data = DB::table('annealing')
                             $r_tc.="<br><br><br><div style='clear:both;width:100% ; page-break-after:always; '>";
                             $r_tc.= "<table width='100%' style='margin-top:0px' cellpadding='0' cellspacing='0' >";
                             $r_tc.= "<br><tr><td colspan='3' align='center' ><b>TEST CERTIFICATE</b></td></tr></table>";
                             //$r_tc.= "<br>";
                             $r_tc.= "<table width='100%' cellpadding='0' cellspacing='0'>";
                             $r_tc.= "<tr><td colspan='3' ><b>M/s.:- ".$pname."</b></td></tr>";
                             $r_tc.= "<tr><td width='15%'>Tc No.</td><td>: SMI/".$value.$letters[$sr_no]."/".$current_fyear."</td><td style='text-align:right'>TC Date: ".date('d-m-Y' , strtotime($inv_Date))."</td></tr>";
                             $r_tc.= "<tr><td>Invoice No.</td><td>: SMI/".$value."/".$current_fyear."</td><td style='text-align:right'>Invoice Date: ".date('d-m-Y' , strtotime($tc_date))."</td></tr>";

           $r_tc.= "<tr><td>Specification</td><td style='text-align:left'>: ".$casting_compo."</td><td style='text-align:right'>";


           $r_tc.= "Melting Batch No.: ".$current_melting_batch_no;

           $r_tc.="</td></tr>";

           $r_tc.="</td></tr>";



           $r_tc.= "<tr><td >";
           if(count($annealing_id_data) > 0  && $annealing_id_data[0] > 0)
           {
               $r_tc.= "Annealing No.:";
           }

           $r_tc.= "</td><td>";
           $i = 0;
           if(count($annealing_id_data) > 0 && $annealing_id_data[0] > 0)
             {
                 $r_tc.= ":";
               foreach($annealing_id_data as $ankey => $anvalue)
               {
                 $r_tc.=$annealing_id_data[$ankey]->annealing_id;

                   if($i <  count($annealing_id_data)-1)
                     {
                       $r_tc.= ' , ';
                     }

                     $i++;
               }
             }

           $r_tc.="</td>";

             $j = 0;
           //if(count($casting_id_data) > 0 && $casting_id_data[0] > 0)
           {
               $r_tc.= "<td style='text-align:right'>Melting Batch No.: ";
            //  foreach($casting_id_data as $cckey => $ccvalue)
            //  {
            //    $r_tc.=$casting_id_data[$cckey]->id;

            //      if($j <  count($casting_id_data)-1)
            //        {
            //          $r_tc.=' , ';
            //        }
            //        $j++;
            //  }
            $r_tc.=$current_melting_batch_no;
           }
           $r_tc.="</td></tr>";

           $r_tc.="</table><br>";

           //======================================== Chemical Analysis starts here==============================================================

           $r_tc.="<center><font style='text-align:center;font-weight:bold;padding:0px;margin:0px'>A. Chemical Analysis % </font></center>";
           $r_tc.="<table border='1' width='100%' cellpadding='3' cellspacing='0' style='padding-top:5px' >";

           $r_tc.= "<tr>";
           $r_tc.= "<td><b></b></td>";
           $r_tc.= "<td><b>Particulars</b></td>";
           $r_tc.= "<td><b>As Per Standard</b></td>";
           $r_tc.= "<td><b>Specification of material</b></td>";
           $r_tc.= "</tr>";

           $r_tc.= "<tr>";
           $r_tc.= "<td><b>A.</b></td>";
           $r_tc.= "<td><b>Chemical Composition % </b></td>";
           $r_tc.= "<td ><b>Specified Value</b></td>";
           $r_tc.= "<td ><b>Observed Value</b></td>";
           $r_tc.= "</tr>";

           $compo = DB::table('compositions')
                       ->where('compo_name',$casting_compo)
                       ->get();
                     $scu =$compo[0]->cumin.'-'.$compo[0]->cumax;
                     $szn =$compo[0]->znmin.'-'.$compo[0]->znmax;
                     $ssn =$compo[0]->snmin.'-'.$compo[0]->snmax;
                     $spb =$compo[0]->pbmin.'-'.$compo[0]->pbmax;
                     $sni =$compo[0]->nimin.'-'.$compo[0]->nimax;
                     $sfe =$compo[0]->femin.'-'.$compo[0]->femax;
                     $sp =$compo[0]->pmin.'-'.$compo[0]->pmax;
                     $sal =$compo[0]->almin.'-'.$compo[0]->almax;
                     $smn =$compo[0]->mnmin.'-'.$compo[0]->mnmax;
                     $sbi =$compo[0]->bimin.'-'.$compo[0]->bimax;
                     $ssi =$compo[0]->simin.'-'.$compo[0]->simax;
                     $sArs =$compo[0]->Arsmin.'-'.$compo[0]->Arsmax;
                     $ss =$compo[0]->smin.'-'.$compo[0]->smax;
                     $com_data=[];
                     $chem_name=[];
                     $com_data=array($scu,$szn,$ssn,$spb,$sni,$sfe,$sp,$sal,$smn,
                                       $sbi,$ssi,$sArs,$ss);
                     $chem_name=array('Copper (Cu)','Zinc (Zn)','Tin (Sn)','Lead (pb)','Nickel (Ni)','Iron (Fe)',
                                       'Phoshphor (P)','Aluminum (Al)','Manganese (Mn)','Bismuth (Bi)','Silicon (Si)',
                                     'Arsenic (as)','Sulphur (s)');


                     $chem_compo=[];
                     $final_chem_name=[];

                     for($i=0;$i<14;$i++)
                     {
                       if($com_data[$i] != '-')
                       {

                          $chem_compo[]=$com_data[$i];
                          $final_chem_name[]=$chem_name[$i];
                       }
                     }

                     for($i=0; $i < count($chem_compo) - 1;$i++)
                     {
                          //echo $chem_compo[$i];
                          if($chem_compo[$i] == 'Remaining-Remaining')
                          {
                            $chem_compo[$i] = '<b>Remaining</b>';
                            $spectro_data[$i] = '<b>Remaining</b>';

                          }
                          $j=$i+1;
                          $r_tc.= "<tr>";
                          $r_tc.= "<td>$j</td>";
                          $r_tc.= "<td>".$final_chem_name[$i]."</td>";
                          $r_tc.= "<td>".$chem_compo[$i]."</td>";
                          $r_tc.= "<td>".$spectro_data[$i]."</td>";
                          $r_tc.= "</tr>";
                    }
                        $r_tc.= "<tr>";
                        $r_tc.= "<td>".count($chem_compo)."</td>";
                        $r_tc.= "<td>Others</td>";
                        $r_tc.= "<td>0.0-0.10</td>";
                        $r_tc.= "<td>0.0-0.10</td>";
                        $r_tc.= "</tr>";

           $r_tc.="</table>";
           //========================================== Chemical Analysis ends here ===============================================================

           //========================================== Mechanical Analysis starts here ===========================================================

           $r_tc.="<center><P style='text-align:center;font-weight:bold;padding:0px;margin:0px;margin-top:5px'>B. Mechanical Properties </P></center>";



           $r_tc.="<table border='1' width='100%' style='margin-top:4px;font-size:13px' cellpadding='3' cellspacing='0'  >";
                     $r_tc.= "<tr>";
                     $r_tc.= "<th></th>";
                     $r_tc.= "<th colspan='2' style='text-align:center'><b>Size</b></th>";
                     $r_tc.= "<th colspan='2' style='text-align:center'><b>Uts (Kgf/mm2) </b></th>";
                     $r_tc.= "<th colspan='2' style='text-align:center'><b>% Elongation on 100 mm</b></th>";
                     $r_tc.= "<th style='text-align:center'><b>Qty</b></th>";
                     $r_tc.= "</tr>";

                     $r_tc.= "<tr>";
                     $r_tc.= "<th>Sr No.</th>";
                     $r_tc.= "<th style='text-align:left'><b>Order Size</b></th><th style='text-align:left'><b>Observed Size</b></th>";
                     $r_tc.= "<th style='text-align:left'><b>Required</b></th><th style='text-align:left'><b>Observed</b></th>";
                     $r_tc.= "<th style='text-align:left'><b>Required</b></th><th style='text-align:left'><b>Observed</b></th>";
                     $r_tc.= "<th style='text-align:left'><b>Kgs.</b></th>";
                     $r_tc.= "</tr>";

                     //$r_tc.="</table>";

                     /* $mech_anlys_qry = "SELECT sales_orders.size AS sosize , work_orders.batch_no AS castingid , melting_batch_wt.batch_no AS meltingid ,
                     min(f_size) AS MINFSIZE , MAX(f_size) AS MAXSIZE , MIN(uts) AS MINUTS , MAX(uts) AS MAXUTS ,
                     MIN(max_elog) AS MINELOG , MAX(max_elog) AS MAXELOG ,  SUM(bun_data.net_wt) AS quantity
                     FROM  `bun_data`
                     LEFT JOIN work_orders ON work_orders.id = bun_data.wo_id
                     LEFT JOIN sales_orders ON sales_orders.id = work_orders.so_id
                     LEFT JOIN melting on melting.id = work_orders.batch_no
                     LEFT JOIN melting_batch_wt ON melting.Batch_No = melting_batch_wt.batch_no
                     WHERE bun_data.inv_no = ".$value." AND melting_batch_wt.batch_no = ".$current_melting_batch_no."
                     GROUP BY sales_orders.id"; */

                     $mech_anlys_qry = "SELECT f_size , uts , max_elog ,sales_orders.size AS sosize , work_orders.batch_no AS castingid , melting_batch_wt.batch_no AS meltingid ,
                      MIN(NULLIF(f_size, 0)) AS MINFSIZE , MAX(NULLIF(f_size, 0)) AS MAXSIZE ,
                      MIN(NULLIF(uts, 0)) AS MINUTS , MAX(NULLIF(uts, 0)) AS MAXUTS ,
                      MIN(NULLIF(max_elog, 0)) AS MINELOG , MAX(NULLIF(max_elog, 0)) AS MAXELOG ,
                      SUM(NULLIF(bun_data.net_wt, 0)) AS quantity FROM `bun_data`
                      LEFT JOIN work_orders ON work_orders.id = bun_data.wo_id
                      LEFT JOIN sales_orders ON sales_orders.id = work_orders.so_id
                      LEFT JOIN melting on melting.id = work_orders.batch_no
                      LEFT JOIN melting_batch_wt ON melting.Batch_No = melting_batch_wt.batch_no
                      WHERE bun_data.inv_no = ".$value." AND melting_batch_wt.batch_no = ".$current_melting_batch_no." GROUP BY sales_orders.id";

                     $mech_anlys_data = DB::select(DB::raw($mech_anlys_qry));

                     $count_n = 1;
                     foreach($mech_anlys_data as $akey => $avalue)
                         {

                             $f_size       =  $mech_anlys_data[$akey]->sosize;

                             $number_fsize =  $f_size ;
                             if($f_size > 12)
                               {
                                 $f_size.= " TH";
                               }

                             else
                               {
                                 $f_size.= " MM";
                               }

                             $f_fsize_min  =  $mech_anlys_data[$akey]->MINFSIZE;
                             $f_fsize_max  =  $mech_anlys_data[$akey]->MAXSIZE;

                             $f_elog_min     = $mech_anlys_data[$akey]->MINELOG;
                             $f_elog_max     = $mech_anlys_data[$akey]->MAXELOG;

                             $f_uts_min      = $mech_anlys_data[$akey]->MINUTS;
                             $f_uts_max      = $mech_anlys_data[$akey]->MAXUTS;

                             $f_qty          = $mech_anlys_data[$akey]->quantity;

                             $mst_rcd_uts_data = DB::table('mst_rcd_uts')
                                               ->where('party_name',$pname)
                                               ->where('composition',$casting_compo)
                                               ->where('size',  $number_fsize)
                                               ->get();

                             $f_uts_min_req  =  $mst_rcd_uts_data[0]->min_uts ;
                             $f_uts_max_req  =  $mst_rcd_uts_data[0]->max_uts ;
                             $f_elog_min_req =  $mst_rcd_uts_data[0]->min_elog;
                             $f_elog_max_req =  $mst_rcd_uts_data[0]->max_elog;


                             $r_tc.= "<tr>";
                             $r_tc.= "<td>".$count_n."</td>";
                             $r_tc.= "<td style='text-align:left'>".$f_size."</td>";
                             $r_tc.= "<td style='text-align:left'>".$f_fsize_min." - ".$f_fsize_max."</td>";
                             $r_tc.= "<td style='text-align:left'>".$f_uts_min_req." - ".$f_uts_max_req."</td>";
                             $r_tc.= "<td style='text-align:left'>".$f_uts_min." - ".$f_uts_max."</td>";
                             $r_tc.= "<td style='text-align:left'>Minimum ".$f_elog_min_req."</td>";
                             $r_tc.= "<td style='text-align:left'>".$f_elog_min." - ".$f_elog_max."</td>"; //"(".$f_qty." Kgs)
                             $r_tc.= "<td style='text-align:left'>".$f_qty."</td>";
                             $r_tc.= "</tr>";

                             $count_n++;
                         }



           $r_tc.="</table>";
           //========================================= Mechanical Analysis ends here ==============================================================

           $r_tc.="<table>";
           $r_tc.="<tr><td style='font-weight:bold'>";
           $r_tc.= "For,<br>";
           $r_tc.= "<b>SUPER METAL INDUSTRIES<br>";
           $r_tc.= "<br><br>";
           $r_tc.= "QUALITY CHECKING</b></td></tr>";
           $r_tc.= "<br><br><br><br><br>";
           $r_tc.="</table>";

           $r_tc.="</div>";
           $final_tc = $r_tc;
           $tempr_tc = $r_tc;

             $sr_no++;


         }//$distinct_melting_batch_data foreach ends here



         //====================================== NEWTC generation  ends here =============================================  // SMI-199//Anjali Omkar


         //packing function start

         $pdf_generate_flag = 1;
         $array = DB::table('work_orders')//GETTING work order data
                  ->get();
         $utsarray = DB::table('bun_data')//fetching ivoice wise bundle data
                    ->where('inv_status','!=','yes')
                    ->where('inv_status','!=','deleted')
                    ->where('inv_no',$value)
                    ->orderBy('id','desc')
                    ->get();
                                          // print_r($utsarray);
         $inv_data= DB::table('invoice_det')//fetching dat from invoice_det table
                    ->where('inv_no','=',$value)
                    ->orderBy('invoice_det.id','desc')
                    ->get();

         $p_name = $inv_data[0]->party_name;
         $Composition = $inv_data[0]->compo;
         $Size = $inv_data[0]->size;
         $Rate = $inv_data[0]->rate;
         $quantity = $inv_data[0]->quantity;
         $booking = $inv_data[0]->booking;
         $wo_id = $inv_data[0]->wo_id;
         $date = $inv_data[0]->date;

         $Size1        = explode(" & ", $Size);//array of size
         $Composition1 = explode(" & ", $Composition);//array of composition
         $Rate1        = explode(" & ", $Rate);//array of rate
         $Quantity1    = explode(" & ", $quantity);//array of quantity
         $pieces       = explode(" & ", $wo_id);//array of work orders
         $store_so = $store = $store_size = $wo_store = [];
         $i = 0;
         $j = 0;

         foreach($pieces AS $pkey => $pvalue)//for loop of each work order wise
                                {
                                    foreach($array AS $wkey => $wvalue)//for loop for all work order data
                                    {
                                      //print_r($array[$wkey]->id);
                                        if($pvalue == $array[$wkey]->id)//condition for work order number present in work order table or no
                                        {
                                          $store[] = $array[$wkey]->Composition;
                                          $wo_store[] = $array[$wkey]->wo_id;
                                          $store_size[] = $array[$wkey]->Size;
                                          $store_so[] = $array[$wkey]->so_id;

                                        }
                                    }
                                }
        $wo_com = $so_uni=$so_wo=[];
        $wo_com = array_combine($wo_store,$store);//combining composition array and work order array
        $so_uni = array_unique($store_so);//get unique so_id
        $so_wo = array_combine($pieces,$store_so);//combining work order and sales order array
                                //print_r($so_uni);
        ?>

        <style>
        a {
           line-height:100%;
          }
        </style>


  <?php

  //===========================================Packing List Tables===================================================================

  $pdf_generate_flag = 1;
  $array = DB::table('work_orders')//GETTING work order data
        ->get();
  $utsarray =DB::table('bun_data')//fetching ivoice wise bundle data
                ->where('inv_status','!=','yes')
                ->where('inv_status','!=','deleted')
                ->where('inv_no',$value)
                ->orderBy('id','desc')
                ->get();
              // print_r($utsarray);
      $inv_data= DB::table('invoice_det')//fetching dat from invoice_det table

                    ->where('inv_no','=',$value)
                    ->orderBy('invoice_det.id','desc')
                    ->get();

                    $p_name = $inv_data[0]->party_name;
                    $Composition = $inv_data[0]->compo;
                    $Size = $inv_data[0]->size;
                    $Rate = $inv_data[0]->rate;
                    $quantity = $inv_data[0]->quantity;
                    $booking = $inv_data[0]->booking;
                    $wo_id = $inv_data[0]->wo_id;
                    $date = $inv_data[0]->date;
    $Size1 = explode(" & ", $Size);//array of size
    $Composition1 = explode(" & ", $Composition);//array of composition
    $Rate1 = explode(" & ", $Rate);//array of rate
    $Quantity1 = explode(" & ", $quantity);//array of quantity
    $pieces = explode(" & ", $wo_id);//array of work orders
    $store_so=$store=$store_size=$wo_store=[];
    $i=0;
    $j=0;
    foreach($pieces AS $pkey => $pvalue)//for loop of each work order wise
    {
        foreach($array AS $wkey => $wvalue)//for loop for all work order data
        {
          //print_r($array[$wkey]->id);
            if($pvalue == $array[$wkey]->id)//condition for work order number present in work order table or no
            {
              $store[] = $array[$wkey]->Composition;
              $wo_store[] = $array[$wkey]->wo_id;
              $store_size[] = $array[$wkey]->Size;
              $store_so[] = $array[$wkey]->so_id;

            }
        }
    }
    $wo_com=$so_uni=$so_wo=[];
    $wo_com = array_combine($wo_store,$store);//combining composition array and work order array
    $so_uni = array_unique($store_so);//get unique so_id
    $so_wo = array_combine($pieces,$store_so);//combining work order and sales order array
    //print_r($so_uni);
?>

    <style>
    a {
    line-height:14px;
    }
    </style>


<?php
    //=========================================================================================================
     $format = 'y';
     $date   = date_create(date('Y-m-d'));

     if(date_format($date,"m") >= 4)
      {
         $current_fyear = (date_format($date,$format)).'-'.(date_format($date,$format)+1);
      }
      else
       {
          $current_fyear = (date_format($date,$format)-1).'-'.date_format($date,$format);
       }
    //=======================================================================================================
    //packing list data formatting
    $pack_hed1 = "";
    $pack_hed1 = "<table style='font-size: 10.5pt;width:100%;vertical-align:top'  >";

    $pack_hed1.= "<tr>";
    $pack_hed1.= "<td>";
    $pack_hed1.= "</td>";
    $pack_hed1.= "<td align='center' style='font-size:18px' >";
    $pack_hed1.= "<b>Packing List</b><br>";
    $pack_hed1.= "</td>";
    $pack_hed1.= "<td >";
    $pack_hed1.= "</td>";
    $pack_hed1.= "</tr>";


    $pack_hed1.= "<tr>";
    $pack_hed1.= "<td >";
    $pack_hed1.= "</td>";
    $pack_hed1.= "<td align='center'>";
    $pack_hed1.= "<b>".$p_name."</b>";
    $pack_hed1.= "<br>";
    $pack_hed1.= "</td>";
    $pack_hed1.= "<td >";
    $pack_hed1.= "</td>";
    $pack_hed1.= "</tr>";

    $pack_hed1.= "<tr>";
    $pack_hed1.= "<td align='left'>";
    $pack_hed1.= "<b>Invoice No.:<br> "."SMI/".$value."/".$current_fyear."</b>";
    $pack_hed1.= "</td>";
    $pack_hed1.= "<td >";

    $pack_hed1.= "</td>";
    $pack_hed1.= "<td align='right'>";
    $pack_hed1.= "<b>&nbsp;&nbsp;Booking:".$booking."</b><br>";
    $pack_hed1.= "<b>Date:".date("d-m-Y")."</b>";
    $pack_hed1.= "</td>";
    $pack_hed1.= "</tr>";
    $pack_hed1.= "</table>";
    $final_total = 0;  //final total of all sales order
    $final_bun = 0;//total bundle
    $j=0;
    //print_r($so_uni);
    foreach($so_uni AS $sokey => $sovalue)//for each saless order wise fetching data
    {

          $sub_nw_total = 0; // sales order wise net_weight total
          $sub_gw_total = 0; //sales order wise gross_weight total
          $pack_hed1.= "<br>";
          $pack_hed1.= "<table cellspacing='0' style='font-size: 10pt; border:1px solid black;width:100%' border='1'  >";
          $pack_hed1.="<tr>";
          $pack_hed1.= "<td style='border:1px solid black;' valign='top' align='center'><b>WO_NO</b></td>";
          $pack_hed1.= "<td style='border:1px solid black;' valign='top' align='center'><b>GRADE</b></td>";
          $pack_hed1.= "<td style='border:1px solid black;'  valign='top' align='center'><b>SIZE</b></td>";
          $pack_hed1.= "<td style='border:1px solid black;'  valign='top' align='center'><b>RATE</b></td>";
          $pack_hed1.="</tr>";
          $pack_hed1.= "</table>";
          $combined_wo = "";// all workorder of sales order wise
          $i=0;
          $compo_so = "";//sales order wise composition
          $size_so =  "";//sales order wise size
          $rate_so = $Rate1[$j];//sales order wise rate
          foreach($so_wo AS $sokey_c => $sovalue_c)
          {
              if($sovalue == $sovalue_c)
              {
                  if($compo_so == "")
                  {
                    $compo_so = $store[$i];
                    $size_so = $store_size[$i];
                  }
                  if ( $combined_wo != "")
                  {
                    $combined_wo.= " & ";
                  }
                  $combined_wo.= $sokey_c % 1000;
              }
              $i++;
          }//end so_wo foreach
          $pack_hed1.= "<table cellspacing='0' border='1' style='font-size: 10pt; border:1px solid black;width:100%'>";
          $pack_hed1.="<tr>";
          $pack_hed1.= "<td width='98' style='border:1px solid black;'valign='top' align='center'><b>".$combined_wo."</b></td>";
          $pack_hed1.= "<td width='95' style='border:1px solid black; 'valign='top' align='center' ><b>".$compo_so."</b></td>";
          $pack_hed1.= "<td width='60' style='border:1px solid black;'  valign='top' align='center'><b>".$size_so."</b></td>";
          $pack_hed1.= "<td width='75' style='border:1px solid black;'  valign='top' align='center'><b>".$rate_so."+GST</b></td>";
          $pack_hed1.="</tr>";
          $pack_hed1.= "</table>";
          $pack_hed1.= "<table cellspacing='0' border='1' style='font-size: 12pt; border:1px solid black;width:100%'>";
          $pack_hed1.="<tr>";
          $pack_hed1.= "<th width='60px' style='border:1px solid black;'  align='center' valign='top'><b>B.No</b></th>";
          $pack_hed1.= "<th width='60px' style='border:1px solid black;'  align='center' valign='top'><b>Actual<br>Size</b></th>";
          $pack_hed1.= "<th  width='60px' style='border:1px solid black;' align='center' valign='top' ><b>Net<br>WT</b>&nbsp;&nbsp;</th>";
          $pack_hed1.= "<th  width='60px' style='border:1px solid black;' align='center' valign='top' ><b>Gross<br>WT</b></th>";
          $pack_hed1.= "<th  width='60px' style='border:1px solid black;'  align='center' valign='top'><b>Elong</b></th>";
          $pack_hed1.= "<th  width='60px' style='border:1px solid black;'  align='center' valign='top'><b>UTS</b></th>";
          $pack_hed1.="</tr>";
          $pack_hed1.= "</table>";
          $bun_sno = 1;

          foreach($pieces AS $ckey => $cvalue)//work order wise fetching data of bundle wise net,gross,uts,elogation
          {
                $utsarray =DB::table('bun_data')
                              ->where('inv_no',$value)
                              ->where('wo_id',$cvalue)
                              ->orderBy('id','desc')
                              ->get();

                foreach($utsarray AS $ukey => $uvalue)
                {

                     if($cvalue == $utsarray[$ukey]->wo_id)//checking work order present in bun_data table
                    {

                        if ($sovalue == $so_wo[$cvalue])//checking sales order number present in $so_wo array or not
                        {

                            if(is_array($cvalue))
                            {
                                  $pack_hed1.= "<table cellspacing='0' border='1' style='font-size: 11pt; border:1px solid black;width:100%'>";
                                  $pack_hed1.="<tr>";
                                  $pack_hed1.="<th width='60px'   align='center' valign='top'><b>&nbsp;&nbsp;&nbsp;".$bun_sno."&nbsp;&nbsp;</b></th>";
                                  $bun_sno++;
                                  $pack_hed1.="<th width='60px'  align='center' valign='top'><b>".$utsarray[$ukey]->f_size."&nbsp;</b></th>";
                                  $pack_hed1.="<th width='60px'   align='center' valign='top'><b>".$utsarray[$ukey]->net_wt."&nbsp;</b></th>";
                                  $pack_hed1.="<th width='60px'  align='center' valign='top'><b>".$utsarray[$ukey]->gross_weight."</b></th>";
                                  $pack_hed1.="<th width='60px'   align='center' valign='top'><b>".$utsarray[$ukey]->max_elog."&nbsp;</b></th>";
                                  $pack_hed1.="<th width='60px'  align='center' valign='top'><b>".$utsarray[$ukey]->uts."&nbsp;</b></th>";
                                  $pack_hed1.="</tr>";
                                  $pack_hed1.= "</table>";
                                  $sub_nw_total += $utsarray[$ukey]->net_wt;
                                  $sub_gw_total += $utsarray[$ukey]->gross_weight;


                            }
                            else
                            {

                                  $pack_hed1.= "<table cellspacing='0' border='1' style='font-size: 11pt; border:1px solid black;width:100%'>";
                                  $pack_hed1.="<tr>";
                                  $pack_hed1.="<th width='60px'  align='center' valign='top'><b>&nbsp;&nbsp;&nbsp;".$bun_sno."&nbsp;&nbsp;</b></th>";
                                  $bun_sno++;
                                  $pack_hed1.="<th width='60px'   align='center' valign='top'><b>".$utsarray[$ukey]->f_size."&nbsp;</b></th>";
                                  $pack_hed1.="<th width='60px' align='center' valign='top'><b>".$utsarray[$ukey]->net_wt."&nbsp;</b></th>";
                                  $pack_hed1.="<th width='60px'  align='center' valign='top'><b>".$utsarray[$ukey]->gross_weight."</b></th>";
                                  $pack_hed1.="<th width='60px' align='center' valign='top'><b>".$utsarray[$ukey]->max_elog."&nbsp;</b></th>";
                                  $pack_hed1.="<th width='60px' align='center' valign='top'><b>".$utsarray[$ukey]->uts."&nbsp;</b></th>";
                                  $pack_hed1.="</tr>";
                                  $pack_hed1.= "</table>";

                                  $sub_nw_total +=$utsarray[$ukey]->net_wt;
                                  $sub_gw_total += $utsarray[$ukey]->gross_weight;

                            }

                        }
                    }
              }

          }
          $pack_hed1.= "<table cellspacing='0' border='1' style='font-size: 11pt; border:1px solid black;width:100%'>";
          $pack_hed1.="<tr>";
          $pack_hed1.= "<th width='60px'  align='left' valign='top'><center>Total<br><b>".($bun_sno - 1) ."</b></center></th>";
          $pack_hed1.= "<th width='60px'  align='center' valign='top' ><b></b></th>";
          $pack_hed1.= "<th width='60px'  align='center' valign='top' ><b>".$sub_nw_total."</b></th>";
          $pack_hed1.= "<th width='60px' align='center' valign='top' ><b>".$sub_gw_total."</b></th>";
          $pack_hed1.= "<th width='60px'   align='center' valign='top' ><b></b></th>";
          $pack_hed1.= "<th width='60px' align='center' valign='top' ><b></b></th>";
          $final_total +=$sub_nw_total;
          $final_totaln +=$sub_gw_total;
          $final_bun +=($bun_sno - 1);
          $pack_hed1.="</tr>";
          $pack_hed1.= "</table>";
          $j++;
    }
    ///$pack_hed1.= "<br>";
    $pack_hed1.= "<table cellspacing='0' border='1' style='font-size: 11pt; border:1px solid black;width:100%'>";
    $pack_hed1.="<tr>";
    $pack_hed1.= "<th width='60px'  align='center' valign='top' ><b>Final<br><center>$final_bun</center></b></td>";
    $pack_hed1.= "<th width='60px'  align='center' valign='top' ><b></b></th>";
    $pack_hed1.= "<th width='60px'  align='center' valign='top' ><b>".$final_total."</b></th>";
    $pack_hed1.= "<th width='60px'  align='center' valign='top' ><b>".$final_totaln."</b></th>";
    $pack_hed1.= "<th width='60px'  align='center' valign='top' ><b></b></th>";
    $pack_hed1.= "<th width='60px'   align='center' valign='top' ><b></b></th>";
    $pack_hed1.="</tr>";
    $pack_hed1.= "</table>";
    ///$pack_hed1.= "<br>";
    //$final_pack = "";

    $final_pack = $pack_hed1;
//===========================================Packing List Tables end here===================================================================



    $pdf_generate_flag = 1;
    $inv_data= DB::table('invoice_det')
          ->where('inv_no',$value)
          ->orderBy('invoice_det.id','desc')
          ->get();
     $sun__env_data= DB::table('sundry_debtors')
            ->where('party_name','=',$inv_data[0]->party_name)
            ->get();

    $inv_no                 =$inv_data[0]->inv_no;
    $ebn_no                 = $inv_data[0]->ebn;
    $F_paid                 =$inv_data[0]->Frieght_paid;
    $party_name             =$inv_data[0]->party_name;
    $Booking                =$inv_data[0]->booking;
    $Bundle                 =$inv_data[0]->total_bundle;
    $final_qty              =$inv_data[0]->final_qty;
    $item_compo             =$inv_data[0]->compo;
    $ph_no                  =$sun__env_data[0]->Mobile;
    $item_trim              =substr($item_compo,0,4);
    //will be stored for trans_head
    $transporter_name_for_list = $inv_data[0]->transport;
    $date_for_list             = $inv_data[0]->date;

    if($item_trim=="CuZn")
     {
     $item_compo_final="Brass Wire";
     }
   elseif($item_trim=="CuSn")
     {
     $item_compo_final="Pb Wire";
     }
   elseif($item_trim=="CuSi")
     {
     $item_compo_final="Silicon Bronze Wire";
     }
   elseif($item_trim=="Copp")
     {
     $item_compo_final="Copper wire";
     }
  else
    {
    $item_compo_final="";
    }
    $trans_body.= "<table style='font-size: 10.5pt;' width='100%'>";
    $trans_body.="<tr>";
    $trans_body.= "<td width='60px' style='border:1px solid black;' align='center' valign='top' ><center>Sr No</center></td>";
    $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >$value</td>";
    $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >$ebn_no</td>";
    $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >$party_name</td>";
    $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >$Booking</td>";
    $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >$Bundle</td>";
    $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >$final_qty</td>";
    $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >$item_compo_final</b></td>";
    $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >$ph_no</td>";
    $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >$F_paid</td>";
    $trans_body.="</tr>";
    $trans_body.="</table>";

     //pdf generatting start
     $m = new Merger();//new class of merger for merging multiple pdf

     $view = view('invoice.invoice')->with(compact('final_tc','finalpdf1','final_pack'));
     $html = $view->render();//getting data of invoice and tc from view

     $pdf = PDF::loadHTML($html);//load data of invoice and tc into pdf
     $sheet = $pdf->setPaper('c','A4','','','19.5','14');//paper size for invoice and tc
     $m->addRaw($pdf->stream());//add data of invoice and tc into pdf
     $final_inv_no.= $value;

     $public_path = public_path();
     $filepath    = $public_path.'/Upload/email/email_invoice_'.$value.'.pdf';

     file_put_contents($filepath , $m->merge());

     //emailing part starts here
     $subject = "Invoice/Tc/Packing List of Invoice No "."SMI/".$value."/".$year;
     //$headers = "From: crmteam.smi@gmail.com" . "\r\n";
     $headers = "From: info@supermetalind.com" . "\r\n";
     $comment = "Dear Madam/Sir," . "<br>"."<br>"."

     Please find the following attachments " . "<br>"."<br>"."

     1)Invoice" . "<br>"."
     2)Test Certificate" . "<br>"."
     3)Packing List" . "<br>"."

     Please contact us in case you need any further information." . "<br>"."<br>"."

     Best regards, "." <br>"."
     SMI CRM Team" . "<br>"."
     Super Metal Industries" . "<br>"."
     B-114/115 Akshar Industrial Park," . "<br>"."
     Vasna Charcharvadi, Sarkhej-Bavla Rd," . "<br>"."
     opp. Zydus Cadila, Ahmedabad, Gujarat 382213" . "<br>"."
     Web :- www.supermetalind.com" . "<br>"."
     Mob:- +91 99794 47790" . "<br>"."

     <font color=\"blue\">"."
     <b>"."
     <br>Please note down the following changes related to our Bank Account and GSTIN no.
     <br>Bank Name : HDFC Bank Ltd
     <br>Account Number : 50200046841206
     <br>Account Type : CC
     <br>IFSC Code : HDFC0000958

     <br>GSTIN : - 24ADZFS2704B1Z4
     </font>"."
     </b>"."
     Note:- This reminder mail is being sent automatically.";

     $public_path = public_path();
     $file    = $public_path.'/Upload/email/email_invoice_'.$value.'.pdf';

     $data=array(
       'to_email'=>$sun_email_id,
       'messages'=>$comment,
       'subject'=>$subject,
       'a_file'=>$file
     );

       // code...
      Mail::send('invoice.msg_body',$data,function($message) use ($data)
       {
         //var_dump($message);
         $message->to($data['to_email']);
         $message->subject($data['subject']);
        // $message->from('crmteam.smi@gmail.com');
         $message->from('info@supermetalind.com');
         $message->attach($data['a_file']);
       });



        //Anjali Omkar : 14-05-2022 : Send email to customer with attached copy of invoice (1 n 2 page) , TEST CERTIFICATE code , packing list
        //code ends here
        //=====================================================================================================

//condition for redirecting the page on based total value
    if($distance > 50)
    {

          echo "<script>
          if(confirm('DO YOU WANT TO GENERATE EWAY BILL??') == true)
           {
             window.location.href='/ewaybill';
           }
           else
           {
            window.location.href='/invoice';
           }
          </script>";
    }
    else
    {
        echo"<script>window.location.href='/invoice/list'</script>";
    }
  }
 }

 //============================================================================================
 public function update_lrno(request $request)
 {
   $Pending_lrno_inv_data = DB::table('invoice_det')
                            ->where('lr', '0')
                            ->orwhere('ebn','0')
                            ->orderby('id', 'desc')
                            ->take(10)
                            ->get();

                            $from = '';
                            $to = '';

   if($request->isMethod('get'))
    {
      return view('invoice.update_lrno', compact('Pending_lrno_inv_data', 'from' , 'to'));
    }
   else
   {

    $main=$request->submit;

      $inv_arr = $request->lr;
      $ebn_arr = $request->ebn;

    if($main == 'Display')
      {
        //dd($request);
           $from = $request->from;
           $to   = $request->to;

           if( $from == '' && $to == '')
           {
            $Pending_lrno_inv_data = DB::table('invoice_det')
            ->where('lr', '0')
            ->where('ebn','!=' ,'-1')
            ->orderby('id', 'desc')
            ->get();
           }

           else if($from == '' && $to != '')
           {
            $Pending_lrno_inv_data = DB::table('invoice_det')
            ->where('lr', '0')
            ->where('ebn','!=' ,'-1')
            ->where('date' , $to)
            ->orderby('id', 'desc')
            ->get();
           }

           else if($from != '' && $to == '')
           {
            $Pending_lrno_inv_data = DB::table('invoice_det')
            ->where('lr', '0')
            ->where('ebn','!=' ,'-1')
            ->where('date' , $from)
            ->orderby('id', 'desc')
            ->get();
           }
           else
           {
            //echo 'in';
            $Pending_lrno_inv_data = DB::table('invoice_det')
            ->where('lr', '0')
            ->where('ebn','!=' ,'-1')
            ->whereBetween('date', array($from,$to))
            ->orderby('id', 'desc')
            ->get();

            //echo $Pending_lrno_inv_data ; exit;
           }


           return view('invoice.update_lrno', compact('Pending_lrno_inv_data', 'from' , 'to'));
      }
    else
      {
            foreach($inv_arr as $key =>$value )
            {
              DB::table('invoice_det')
              ->where('id',$key)
              ->update([
                      'lr' => (float)$value
                      ]);
            }
          foreach($ebn_arr as $nkey =>$nvalue )
            {
              DB::table('invoice_det')
              ->where('id',$nkey)
              ->update([
                      'ebn' => $nvalue
                      ]);
            }

            $Pending_lrno_inv_data = DB::table('invoice_det')
            ->where('lr', '0')
            ->orwhere('ebn','0')
            ->orderby('id', 'desc')
            ->take(10)
            ->get();


            echo '<script>alert("LR No(s) / EwayBill No(s) updated successfully");</script>';
            return view('invoice.update_lrno', compact('Pending_lrno_inv_data', 'from' , 'to'));
          //  return \App::make('redirect')->back();
      }





   }
 }

 //============================================================================================
}//end controller
