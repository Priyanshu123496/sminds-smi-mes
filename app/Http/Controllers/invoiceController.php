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

            $main=$request->submit;
            if($main == 'Back')
            {
              return Redirect::to('/invoice/list');
            }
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

  $inv = 0;

  $inv = DB::table('invoice_det')
  ->orderBy('id','desc')
  ->take(1)
  ->pluck('inv_no')
  ;
              $paid_status=$request->paid;
              $ent_inv_no=$request->inv_no;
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
                       $_SESSION['f_paid'] = $paid_status;
  										foreach($sdel AS $key => $value)
  										{
  											$work=$value;
                        $work_orders = DB::table('work_orders')//getting batch number
                                      ->where('id', '=', $work)
                                      ->pluck('batch_no');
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
                          if(empty($unlink_wo_id))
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
                            $alert_msg2= "Melting Batch Number is Missing";
                            $alert_msg=$alert_msg1.$alert_msg2;
                            echo"<script type='text/javascript'>
                            alert('".$alert_msg."')
                            location='/invoice';
                            </script>";

                          }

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
    if($request->gwt > ($request->nwt+0.200))
    {
      echo "<script>alert('gross weight is more than 200 kgs')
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
        if ($request->isMethod('get'))
        {
            $transport = DB::table('transporter_details')//getting transport detail
                    ->get();

                    for($i=0; $i<count($woid); $i++)//getting bundles of selected work order
                    {
                        $uts = DB::table('bun_data')
                                  ->where('inv_status', '!=' ,'yes')
                                  ->where('inv_status', '!=' ,'deleted')
                                  ->get();
              }


       return view('invoice.generate_bun',compact('transport','uts','woid','f_paid','inv','access_pages','sub_type','pending_mso'));
        }
        else {

                if($request->chklistdel != "")
                {
                      //  echo "hello";
                        $date = $request->date;
                        $trans = $request->trans;
                        $veh_no = $request->veh_no;
                        $sdel = $request->chklistdel;
                        $f_paid = $request->fri_paid;
                        $net_wt = $request->netwt;
                        $_SESSION['chklistbun'] = $sdel;
                        $_SESSION['wo'] = $woid;
                        $_SESSION['fri_paid'] = $f_paid;
                        $_SESSION['date'] = $date;
                        $_SESSION['trans'] = $trans;
                        $_SESSION['veh_no'] = $veh_no;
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
          $woid      = $_SESSION['chklistbun'];

          //print_r($woid);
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
                  //  print_r($pieces);
                error_reporting(0);

                      $i=0;
                      $j=0;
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
                    $final = $final + $paid;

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
        $t5.= $rate[$m-1].".00<br><br>";
        $t6.= $sub[$m-1].".00<br><br>";
        $tt++;
      }
    }

}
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
  $t6.= "_______________<br><font align='right'><b>".$final_d1.".00</b><br>";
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
if($paid > 0)
{
  $t3.= "<b><i><br>S Freight Outward"."</i></b><br>";
  $t6.="<b>".$paid.".00</b><br>";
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

    $t6.= "<b>".$gst[$t].".00</b><br>";
    //$test_inv.= "</tr>";
  }
}

//SMI-126 06042022 Nagashree : Addition of TCS on Sales tax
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
  $t6.= "<b>".$tcs_value.".00</b><br>";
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
$test_inv.= "<td style='border:1px solid black;' align='right'><b>Rs ".$final_tot.".00</b></td>";
}
else
{
  $test_inv.= "<td style='border:1px solid black;' align='right'><b>Rs ".$final.".00</b></td>";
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
            return view('invoice.invoice_detail',compact('date','transport','veh_no','inv','year','paid','test_inv','ponum','podate','booking','pname','access_pages','sub_type','pending_mso'));//display invoice detail in form
        }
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
          $request_xml='<ENVELOPE>
                         <HEADER>
                          <TALLYREQUEST>Import Data</TALLYREQUEST>
                         </HEADER>
                         <BODY>
                          <IMPORTDATA>
                           <REQUESTDESC>
                            <REPORTNAME>Vouchers</REPORTNAME>
                            <STATICVARIABLES>
                             <SVCURRENTCOMPANY>Dummy SMI</SVCURRENTCOMPANY>
                            </STATICVARIABLES>
                           </REQUESTDESC>
                           <REQUESTDATA>
                            <TALLYMESSAGE xmlns:UDF="TallyUDF">
                             <VOUCHER REMOTEID="16478ad1-907c-4359-829a-5ea7afaf6471-'.$r_id.'" VCHKEY="16478ad1-907c-4359-829a-5ea7afaf6471-'.$r_id.'" VCHTYPE="Sale - GST" ACTION="Create" OBJVIEW="Invoice Voucher View">
                              <ADDRESS.LIST TYPE="String">
                               <ADDRESS>'.$sun_data[0]->Address.'</ADDRESS>
                               <ADDRESS>'.$sun_data[0]->city.'</ADDRESS>
                               <ADDRESS>'.$sun_data[0]->state.'-'.$sun_data[0]->pincode.'</ADDRESS>
                               <ADDRESS>'.$sun_data[0]->country.'</ADDRESS>
                              </ADDRESS.LIST>
                              <BASICBUYERADDRESS.LIST TYPE="String">
                               <BASICBUYERADDRESS>'.$sun_data[0]->Address.'</BASICBUYERADDRESS>
                               <BASICBUYERADDRESS>'.$sun_data[0]->city.'</BASICBUYERADDRESS>
                               <BASICBUYERADDRESS>'.$sun_data[0]->state.'-'.$sun_data[0]->pincode.'</BASICBUYERADDRESS>
                               <BASICBUYERADDRESS>'.$sun_data[0]->country.'</BASICBUYERADDRESS>
                              </BASICBUYERADDRESS.LIST>
                              <OLDAUDITENTRYIDS.LIST TYPE="Number">
                               <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                              </OLDAUDITENTRYIDS.LIST>
                              <DATE>'.date('Ymd',strtotime($date)).'</DATE>
                              <GUID>16478ad1-907c-4359-829a-5ea7afaf6471-'.$r_id.'</GUID>
                              <STATENAME>'.$sun_data[0]->state.'</STATENAME>
                              <COUNTRYOFRESIDENCE>'.$sun_data[0]->country.'</COUNTRYOFRESIDENCE>
                              <PARTYGSTIN>'.$sun_data[0]->GST.'</PARTYGSTIN>
                              <CLASSNAME>Default Voucher Class</CLASSNAME>
                              <PARTYNAME>'.$sun_data[0]->party_name.'</PARTYNAME>
                              <VOUCHERTYPENAME>Sale - GST</VOUCHERTYPENAME>
                              <REFERENCE>SMI/'.$inv.'/'.$year.'</REFERENCE>
                              <VOUCHERNUMBER>SMI/'.$inv.'/'.$year.'</VOUCHERNUMBER>
                              <PARTYLEDGERNAME>'.$sun_data[0]->party_name.'</PARTYLEDGERNAME>
                              <BASICBASEPARTYNAME>'.$sun_data[0]->party_name.'</BASICBASEPARTYNAME>
                              <CSTFORMISSUETYPE/>
                              <CSTFORMRECVTYPE/>
                              <PERSISTEDVIEW>Invoice Voucher View</PERSISTEDVIEW>
                              <PLACEOFSUPPLY>'.$sun_data[0]->state.'</PLACEOFSUPPLY>
                              <CONSIGNEEGSTIN>'.$sun_data[0]->GST.'</CONSIGNEEGSTIN>
                              <BASICSHIPPEDBY>'.$transport.'</BASICSHIPPEDBY>
                              <BASICBUYERNAME>'.$sun_data[0]->party_name.'</BASICBUYERNAME>
                              <BASICFINALDESTINATION>'.$booking.'</BASICFINALDESTINATION>
                              <BASICSHIPVESSELNO>'.$veh_no.'</BASICSHIPVESSELNO>
                              <BASICDATETIMEOFINVOICE>'.date('d-M-Y',strtotime($date)).' at'.date('H:i').'</BASICDATETIMEOFINVOICE>
                              <BASICDATETIMEOFREMOVAL>'.date('d-M-Y',strtotime($date)).' at'.date('H:i').'</BASICDATETIMEOFREMOVAL>
                              <VCHGSTCLASS/>
                              <CONSIGNEEPINNUMBER>'.$sun_data[0]->pincode.'</CONSIGNEEPINNUMBER>
                              <CONSIGNEESTATENAME>'.$sun_data[0]->state.'</CONSIGNEESTATENAME>
                              <ENTEREDBY>super</ENTEREDBY>
                              <DIFFACTUALQTY>No</DIFFACTUALQTY>
                              <ISMSTFROMSYNC>No</ISMSTFROMSYNC>
                              <ASORIGINAL>No</ASORIGINAL>
                              <AUDITED>No</AUDITED>
                              <FORJOBCOSTING>No</FORJOBCOSTING>
                              <ISOPTIONAL>No</ISOPTIONAL>
                              <EFFECTIVEDATE>'.date('Ymd',strtotime($date)).'</EFFECTIVEDATE>
                              <USEFOREXCISE>No</USEFOREXCISE>
                              <ISFORJOBWORKIN>No</ISFORJOBWORKIN>
                              <ALLOWCONSUMPTION>No</ALLOWCONSUMPTION>
                              <USEFORINTEREST>No</USEFORINTEREST>
                              <USEFORGAINLOSS>No</USEFORGAINLOSS>
                              <USEFORGODOWNTRANSFER>No</USEFORGODOWNTRANSFER>
                              <USEFORCOMPOUND>No</USEFORCOMPOUND>
                              <USEFORSERVICETAX>No</USEFORSERVICETAX>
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
                              <ISVATPRINCIPALACCOUNT>No</ISVATPRINCIPALACCOUNT>
                              <ISBOENOTAPPLICABLE>No</ISBOENOTAPPLICABLE>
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
                              <ISONHOLD>No</ISONHOLD>
                              <ORDERLINESTATUS>No</ORDERLINESTATUS>
                              <VATISAGNSTCANCSALES>No</VATISAGNSTCANCSALES>
                              <VATISPURCEXEMPTED>No</VATISPURCEXEMPTED>
                              <ISVATRESTAXINVOICE>No</ISVATRESTAXINVOICE>
                              <VATISASSESABLECALCVCH>No</VATISASSESABLECALCVCH>
                              <ISVATDUTYPAID>Yes</ISVATDUTYPAID>
                              <ISDELIVERYSAMEASCONSIGNEE>No</ISDELIVERYSAMEASCONSIGNEE>
                              <ISDISPATCHSAMEASCONSIGNOR>No</ISDISPATCHSAMEASCONSIGNOR>
                              <ISDELETED>No</ISDELETED>
                              <CHANGEVCHMODE>No</CHANGEVCHMODE>
                              <EWAYBILLDETAILS.LIST>
                               <CONSIGNORADDRESS.LIST TYPE="String">
                                <CONSIGNORADDRESS>B-114/115, Akshar Industrial Park,Vasna Charcharvadi, Sarkhej-Bavla Rd,opp. Zydus Cadila, Ahmedabad, Gujarat - 382213</CONSIGNORADDRESS>
                               </CONSIGNORADDRESS.LIST>
                               <CONSIGNEEADDRESS.LIST TYPE="String">
                                <CONSIGNEEADDRESS>'.$sun_data[0]->Address.','.$sun_data[0]->city.','.$sun_data[0]->state.'-'.$sun_data[0]->pincode.','.$sun_data[0]->country.'</CONSIGNEEADDRESS>
                               </CONSIGNEEADDRESS.LIST>
                               <DOCUMENTTYPE> Tax Invoice </DOCUMENTTYPE>
                               <CONSIGNEEGSTIN>'.$sun_data[0]->GST.'</CONSIGNEEGSTIN>
                               <CONSIGNEESTATENAME>'.$sun_data[0]->state.'</CONSIGNEESTATENAME>
                               <CONSIGNEEPINCODE>'.substr($sun_data[0]->pincode, -1).'</CONSIGNEEPINCODE>
                               <SUBTYPE>Supply</SUBTYPE>
                               <CONSIGNORNAME>Super Metal Industries</CONSIGNORNAME>
                               <CONSIGNORPINCODE>382330</CONSIGNORPINCODE>
                               <CONSIGNORGSTIN>24ADZFS2704B1Z4</CONSIGNORGSTIN>
                               <CONSIGNORSTATENAME>Gujarat</CONSIGNORSTATENAME>
                               <CONSIGNEENAME>'.$sun_data[0]->party_name.'</CONSIGNEENAME>
                               <SHIPPEDFROMSTATE>Gujarat</SHIPPEDFROMSTATE>
                               <SHIPPEDTOSTATE>'.$sun_data[0]->state.'</SHIPPEDTOSTATE>
                               <IGNOREGSTINVALIDATION>No</IGNOREGSTINVALIDATION>
                               <TRANSPORTDETAILS.LIST>
                                <TRANSPORTMODE>Road</TRANSPORTMODE>
                                <VEHICLENUMBER>'.$veh_no.'</VEHICLENUMBER>
                                <VEHICLETYPE>Regular</VEHICLETYPE>
                                <IGNOREVEHICLENOVALIDATION>No</IGNOREVEHICLENOVALIDATION>
                               </TRANSPORTDETAILS.LIST>
                              </EWAYBILLDETAILS.LIST>
                            <LEDGERENTRIES.LIST>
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
                               <AMOUNT>-'.$aftergstamt.'.00</AMOUNT>
                               <BILLALLOCATIONS.LIST>
                                <NAME>SMI/'.$inv.'/'.$year.'</NAME>
                                <BILLTYPE>New Ref</BILLTYPE>
                                <TDSDEDUCTEEISSPECIALRATE>No</TDSDEDUCTEEISSPECIALRATE>
                                <AMOUNT>-'.$aftergstamt.'.00</AMOUNT>
                              </BILLALLOCATIONS.LIST>
                              </LEDGERENTRIES.LIST>';
                              // Nagashree 23-09-2021 : following if condition is added to add S Freight Outward tag in XML
                              if($paid > 0)
                              {
                                $request_xml .= '<LEDGERENTRIES.LIST>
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
                                 <AMOUNT>'.$paid.'.00</AMOUNT>
                                 <VATEXPAMOUNT>'.$paid.'.00</VATEXPAMOUNT>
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
                                 <AMOUNT>'.$gst[$t].'.00</AMOUNT>
                                 <VATEXPAMOUNT>'.$gst[$t].'.00</VATEXPAMOUNT>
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
                                     <SERVICETAXDETAILS.LIST>       </SERVICETAXDETAILS.LIST>
                                     <BANKALLOCATIONS.LIST>       </BANKALLOCATIONS.LIST>
                                     <BILLALLOCATIONS.LIST>       </BILLALLOCATIONS.LIST>
                                     <INTERESTCOLLECTION.LIST>       </INTERESTCOLLECTION.LIST>
                                     <OLDAUDITENTRIES.LIST>       </OLDAUDITENTRIES.LIST>
                                     <ACCOUNTAUDITENTRIES.LIST>       </ACCOUNTAUDITENTRIES.LIST>
                                     <AUDITENTRIES.LIST>       </AUDITENTRIES.LIST>
                                     <INPUTCRALLOCS.LIST>       </INPUTCRALLOCS.LIST>
                                     <DUTYHEADDETAILS.LIST>       </DUTYHEADDETAILS.LIST>
                                     <EXCISEDUTYHEADDETAILS.LIST>       </EXCISEDUTYHEADDETAILS.LIST>
                                     <RATEDETAILS.LIST>       </RATEDETAILS.LIST>
                                     <SUMMARYALLOCS.LIST>       </SUMMARYALLOCS.LIST>
                                     <STPYMTDETAILS.LIST>       </STPYMTDETAILS.LIST>
                                     <EXCISEPAYMENTALLOCATIONS.LIST>       </EXCISEPAYMENTALLOCATIONS.LIST>
                                     <TAXBILLALLOCATIONS.LIST>       </TAXBILLALLOCATIONS.LIST>
                                     <TAXOBJECTALLOCATIONS.LIST>       </TAXOBJECTALLOCATIONS.LIST>
                                     <TDSEXPENSEALLOCATIONS.LIST>       </TDSEXPENSEALLOCATIONS.LIST>
                                     <VATSTATUTORYDETAILS.LIST>       </VATSTATUTORYDETAILS.LIST>
                                     <COSTTRACKALLOCATIONS.LIST>       </COSTTRACKALLOCATIONS.LIST>
                                     <REFVOUCHERDETAILS.LIST>       </REFVOUCHERDETAILS.LIST>
                                     <INVOICEWISEDETAILS.LIST>       </INVOICEWISEDETAILS.LIST>
                                     <VATITCDETAILS.LIST>       </VATITCDETAILS.LIST>
                                     <ADVANCETAXDETAILS.LIST>       </ADVANCETAXDETAILS.LIST>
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
                                     elseif (strpos($cvalue, 'CuSn') !== false)
                                     {
                                       $pro = "Tin Wire";
                                       $pro_code= "740829";
                                     }
                                     elseif (strpos($cvalue, 'Cop') !== false)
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
                                     $request_xml .='<ALLINVENTORYENTRIES.LIST>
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
                                      <RATE>'.$rate[$m-1].'.00/kgs</RATE>
                                      <AMOUNT>'.$sub[$m-1].'.00</AMOUNT>
                                      <ACTUALQTY> '.$sum1[$n].' kgs</ACTUALQTY>
                                      <BILLEDQTY> '.$sum1[$n].' kgs</BILLEDQTY>
                                      <BATCHALLOCATIONS.LIST>
                                       <GODOWNNAME>Main Location</GODOWNNAME>
                                       <BATCHNAME>Primary Batch</BATCHNAME>
                                       <INDENTNO/>
                                       <ORDERNO/>
                                       <TRACKINGNUMBER/>
                                       <DYNAMICCSTISCLEARED>No</DYNAMICCSTISCLEARED>
                                       <AMOUNT>'.$sub[$m-1].'.00</AMOUNT>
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
                                       <AMOUNT>'.$sub[$m-1].'.00</AMOUNT>
                                       </ACCOUNTINGALLOCATIONS.LIST>
                                      </ALLINVENTORYENTRIES.LIST>';
                                     $tt++;
                                   }
                                 }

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
          $headers = "From: crmteam.smi@gmail.com" . "\r\n";
          $comment = "Please Find Attached the xml file for upload";
          $email = "officestaff.smi@gmail.com";
          $data=array(
            'to_email'=>$email,
            'messages'=>$comment,
            'subject'=>$subject,
            'a_file'=>$file_name
          );
          try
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
          }

          //insert data in invoice_det table
         DB::insert('insert into invoice_det ( inv_no,date,transport,
                                                Frieght_paid,auto_no,
                                                party_name,booking,
                                                po_number,po_date,
                                                compo,size,quantity,
                                                rate,final_qty,total_bundle,
                                                sub_total,final_total,gst,tcs_on_sales,final_amount,wo_id)
                                                values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                [$inv,$date,$transport,$paid,
                                                $veh_no,$pname,$booking,$ponum,$podate,
                                                $ncompo,$nsize,$nabc,$nrate,$t_qty,$t_bun,
                                                $nsub,$sub_total_display,$rate_T1,$tcs_value,$final_tot,$nwo]);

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
  			}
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
}//end controller
