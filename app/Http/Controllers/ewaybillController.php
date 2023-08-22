<?php
namespace App\Http\Controllers;
use App\Http\Controllers\invoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use PDF;
use Dompdf\Dompdf;
use iio\libmergepdf\Merger;
use Symfony\Component\Finder\Finder;
use Response;
use Mail;
use Auth;
//include 'C:\xampp\htdocs\laraSMI_APP\App\Http\Controllers\PHPExcel\Classes\PHPExcel\PHPExcel_IOFactory.php';

include 'PHPExcel/Classes/PHPExcel/PHPExcel_IOFactory.php';

/*
        This controller is created for Generating Eway bill,invoice pdf,tc pdf,envelop pdf,packing list pdf:
        the functionality of this page are:

        - generating Eway bill json
        - updating ewaybill number
        -generating pdf for tc,invoice,envelope and packing list

      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries

*/
class ewaybillController extends Controller
{
    //Anjali Omkar : 07-09-2022 : Display cumulative invoice screen
     public function c_invoice_data(Request $request)
    {
      $pending_mso = 0;
      $sundry_data=DB::table('sundry_debtors')
                         // ->where('tencrclub','no')
                          ->orderBy('party_name')
                          ->get();

      if ($request->isMethod('get'))
      {

        $pname = '';
        $sales_data ='';


         return view('invoice.cu_invoice' , compact('sales_data' , 'pending_mso', 'sundry_data' ,  'pname'));
      }
      else
      {

             $pname  = $request->p_name;

             $qry_txt = "SELECT * FROM  customer_cumulative_invoice
                         LEFT JOIN sundry_debtors ON customer_cumulative_invoice.id = sundry_debtors.id
                         WHERE 1 ";


               if($pname !='')
               {
                $qry_txt.= " AND party_name ='".$pname."'";
               }

               $qry_txt.= " ORDER BY customer_cumulative_invoice.id DESC";

               $sales_data = DB::select(DB::raw($qry_txt));

               return view('invoice.cu_invoice' , compact('qry_txt','sales_data','pending_mso', 'sundry_data' , 'pname'));

      }

    }
    //------------------------------------------------------------------------------------------------------

    //display ewaybill data function start
    public function index(Request $request)
    {
      $pending_mso = 0;

      $mso_data=DB::table('main_sales_orders')
                      ->where('SO_status','pending')
                      ->get();
      if(count($mso_data) > 0)
      {
        $pending_mso = 1;
      }

      $yesterday = date('Y-m-d',strtotime("-1 days"));
      if (date('m') > 3) {
        $year = date('y')."-".(date('y') +1);
        $year_wo_hyphen = date('y').(date('y') +1);
      }
      else {
        $year = (date('y')-1)."-".date('y');
        $year_wo_hyphen = (date('y')-1).date('y');
      }
      $flag=0;
      $eway_datas= DB::table('invoice_det')
                  ->where('eb_status','=',0)
                  ->where('ebn','=',0)
                  ->where('date','>=',$yesterday)
                  ->orderBy('invoice_det.id','desc')
                  ->get();

        if (count($eway_datas) > 0)
        {
            foreach($eway_datas as $key=> $value)
            {
              /*$eway_datas is a single dimensional array which is being assigned as an element of a two dimensional array, 'invoice_Array */
              $invoice_array[] = $value;
              $invoice_list[] = array();
              $invoice_list[$value->inv_no]['doc_no'] = 'SMI/'.$value->inv_no.'/'.$year;
              $invoice_list[$value->inv_no]['doc_date'] = $value->date;
							$invoice_list[$value->inv_no]['other_party_name'] = $value->party_name;
              $invoice_list[$value->inv_no]['trans_name'] = $value->transport;
				$invoice_list[$value->inv_no]['qty'] = $value->quantity;
				$invoice_list[$value->inv_no]['final_qty'] = $value->final_qty;
				$invoice_list[$value->inv_no]['rate'] = $value->rate;
				$invoice_list[$value->inv_no]['compo'] = $value->compo;
				$invoice_list[$value->inv_no]['quantity'] = $value->quantity;
				$invoice_list[$value->inv_no]['sub_total'] = $value->sub_total;
				$invoice_list[$value->inv_no]['final_total'] = $value->final_total;
			  $invoice_list[$value->inv_no]['Frieght_paid'] = $value->Frieght_paid;
              $invoice_list[$value->inv_no]['gst'] = $value->gst;
              $flag=1;

            }
					}

          $result_sundry[] = DB::table('sundry_debtors')
                              ->get();
            if (count($result_sundry) > 0)
            {

                  foreach($result_sundry[0] as $key=> $svalue)
                  {
        							$sundry_array[] = $svalue;
        							$sundry_list[$svalue->party_name]['name'] = $svalue->party_name;
        							$sundry_list[$svalue->party_name]['GST'] = $svalue->GST;
        							$sundry_list[$svalue->party_name]['Address'] = $svalue->Address;
        							$sundry_list[$svalue->party_name]['place'] = $svalue->city;
        							$sundry_list[$svalue->party_name]['pincode'] = $svalue->pincode;
        							$sundry_list[$svalue->party_name]['state'] = $svalue->state;
        							$sundry_list[$svalue->party_name]['distance_level'] = $svalue->distance;
                      $sundry_list[$svalue->party_name]['tencrclub'] = $svalue->tencrclub;
        							$gstcode=substr($svalue->GST,0,2);

    						}

					   }

          //fetching transporter data according to invoice number
          $result_transporter[] = DB::table('transporter_details')
                              ->get();
            if (count($result_transporter) > 0)
              {

                  foreach($result_transporter[0] as $key=> $tvalue)
                  {
                    $transporter_array[] = $tvalue;
                    $trans_list[$tvalue->name]['trans_name'] = $tvalue->name;
                    $trans_list[$tvalue->name]['trans_id'] = $tvalue->GST;
                    $trans_list[$tvalue->name]['mode'] = $tvalue->mode;

    						}

					}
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
          if ($request->isMethod('get'))
          {

              return view('ewaybill.index',compact('eway_datas','access_pages','sub_type' , 'pending_mso' ));//display invoice detail in form

          }
          else
          {

            $main = $request->submit;


//generating json file code start
            if($main == 'Generate Json File')
            {
                error_reporting(0);
                            //code according to state
                            $returnstatecode = array (
                                  "OTHER COUNTRIES" => 0,
                                  "JAMMU AND KASMIR" => 1,
                                  "HIMACHAL PRADESH" => 2,
                                  "PUNJAB" => 3,
                                  "CHANDIGARH" => 4,
                                  "UTTARAKHAND" => 5,
                                  "HARYANA" => 6,
                                  "DELHI" => 7,
                                  "RAJASTHAN" => 8,
                                  "UTTAR PRADESH" => 9,
                                  "BIHAR" => 10,
                                  "SIKKIM" => 11,
                                  "ARUNACHAL PRADESH" => 12,
                                  "NAGALAND" => 13,
                                  "MANIPUR" => 14,
                                  "MIZORAM" => 15,
                                  "TRIPURA" => 16,
                                  "MEGHALAYA" => 17,
                                  "ASSAM" => 18,
                                  "WEST BENGAL" => 19,
                                  "JHARKHAND" => 20,
                                  "ORISSA" => 21,
                                  "CHHATTISGARH" =>22,
                                  "MADHYA PRADESH" => 23,
                                  "GUJARAT" => 24,
                                  "DAMAN AND DIU" => 25,
                                  "DADAR AND NAGAR HAVELI" => 26,
                                  "MAHARASHTRA" => 27,
                                  "ANDHRA PRADESH" => 28,
                                  "KARNATAKA" => 29,
                                  "GOA" => 30,
                                  "LAKSHADWEEP" => 31,
                                  "KERALA" => 32,
                                  "TAMIL NADU" => 33,
                                  "PONDICHERRY" => 34,
                                  "ANDAMAN AND NICOBAR" => 35,
                                  "TELENGANA" => 36
                                  );
                              //transport mode
                            $returnmode = array (
                                  "ROAD" => 1,
                                  "RAIL" => 2,
                                  "AIR" => 3,
                                  "SHIP" => 4
                                  );

                                  //condition on checkbox if checked then perform below condition
                            if(isset($request->chklistdel))
                            {
                              $inv_id = $request->chklistdel;

                              $allinvoicedata=array();
                                //print_r($invoice_list);
                                //invoice wise get data
                              foreach($inv_id AS $ikey => $ivalue)
                              {
                              //  print_r($invoice_list[$ivalue]['other_party_name']);
                                $allitemdata = array();

                               $party = strtoupper($invoice_list[$ivalue]['other_party_name']);
                                $transport = strtoupper($invoice_list[$ivalue]['trans_name']);

                                $compo = (string)$invoice_list[$ivalue]['compo'];
                                $compo_explode = explode("&", $compo);
                                $count_of_item = count($compo_explode);

                                $quantity = (string)$invoice_list[$ivalue]['quantity'];
                                $quan_explode = explode("&", $quantity);

                                $amount = (string)$invoice_list[$ivalue]['sub_total'];
                                $amount_explode = explode("&", $amount);

                               if(!strcmp(strtoupper($sundry_list[$party]['state']), "GUJARAT"))
							   {
								 $cgst = 9;
								 $cgst_value =$invoice_list[$ivalue]['gst']/2;
								 $sgst = 9;
								 $sgst_value =$invoice_list[$ivalue]['gst']/2;
								 $igst = 0;
								 $igst_value =0;
							   }
							   else{
								 $cgst = 0;
								 $cgst_value =0;
								 $sgst = 0;
								 $sgst_value =0;
								 $igst = 18;
								 $igst_value  = $invoice_list[$ivalue]['gst'];
                                }
                                $total_value = $invoice_list[$ivalue]['final_total'] +  $invoice_list[$ivalue]['Frieght_paid'] ;
                                for($i=0 ; $i<$count_of_item ; $i++)
                                {
                                  $item = substr($compo_explode[$i], 0, 4);
                                  switch($item){
                                  case "CuZn":
                                    $product_name = "Brass wire";
                                    $hsn_code = "740821";
                                    break;
                                  case "CuSn":
                                    $product_name = "Bronze wire";
                                    $hsn_code = "740829";
                                    break;
                                  case "Copp":
                                    $product_name = "Copper wire";
                                    $hsn_code = "740819";
                                    break;
                                  default:
                                    $product_name = "Brass wire";
                                    $hsn_code = "740821";
                                  }
                                  $itemdata = array(
                                        "itemNo" => $i +1,
                                        "productName" => $product_name,
                                        "productDesc" => $compo_explode[$i],
                                        "hsnCode" => $hsn_code,
                                        "quantity" => (float)$quan_explode[$i],
                                        "qtyUnit" => "KGS",
                                        "taxableAmount"=>(float)$amount_explode[$i],
                                        "sgstRate" => $sgst,
                                        "cgstRate" => $cgst,
                                        "igstRate" => $igst,
                                        "cessRate" => 0,
                                        "cessNonAdvol" => 0
                                        );
                                  array_push($allitemdata,$itemdata);
                                }
                                 echo $trans_list[$transport]['trans_name'];
                                $invoicedata = array(
                                      "genMode"=>"Excel",
                                      "userGstin"=>"24ADZFS2704B1Z4",
                                      "supplyType"=>"O",
                                      "subSupplyType"=>1,
                                      "subSupplyDesc"=>"",
                                      "docType"=>"INV",
                                      "docNo"=>$invoice_list[$ivalue]['doc_no'],
                                      "docDate"=>(date('d/m/Y', strtotime($invoice_list[$ivalue]['doc_date']))),
                                      "transType"=>1,
                                      "fromGstin"=>"24ADZFS2704B1Z4",
                                      "fromTrdName"=>"SUPER METAL INDUSTRIES",
                                      "fromAddr1"=>"B-114/115 Akshar Industrial Park,",
                                      "fromAddr2"=>"Vasna Charcharvadi, Sarkhej-Bavla Rd,opp. Zydus Cadila, ",
                                      "fromPlace"=>"AHMEDABAD",
                                      "fromPincode"=>382213,
                                      "fromStateCode"=>24,
                                      "actualFromStateCode"=>24,
                                      "toGstin" => $sundry_list[$party]['GST'],
                                      "toTrdName"=>$sundry_list[$party]['name'],
                                      "toAddr1"=>$sundry_list[$party]['Address'],
                                      "toAddr2"=>$sundry_list[$party]['Address2'],
                                      "toPlace"=>$sundry_list[$party]['place'],
                                      "toPincode"=>(int)$sundry_list[$party]['pincode'],
                                      "toStateCode"=>(int)$returnstatecode[strtoupper($sundry_list[$party]['state'])],

                                      "actualToStateCode"=>(int)$returnstatecode[strtoupper($sundry_list[$party]['state'])],
                                      "totalValue"=> round($total_value),
                                      "cgstValue"=> round($cgst_value),
                                      "sgstValue"=> round($sgst_value),
                                      "igstValue"=> round($igst_value),
                                      "cessValue"=>0,
                                      "TotNonAdvolVal"=>0,
											                "OthValue"=>0,
                                      "totInvValue"=>round($total_value) + round($cgst_value) +  round($sgst_value) + round($igst_value),
                                      "transMode"=>$returnmode[strtoupper($trans_list[$transport]['mode'])],
                                      "transDistance"=>(int)$sundry_list[$party]['distance_level'],
                                      "transporterName"=>$trans_list[$transport]['trans_name'],
                                      "transporterId"=>$trans_list[$transport]['trans_id'],
                                      "transDocNo"=>"",
                                      "transDocDate"=>"",
                                      "vehicleNo"=>"",
                                      "vehicleType"=>"R",
                                      "mainHsnCode"=>$hsn_code,
                                      "itemList"=> $allitemdata);
                                      array_push($allinvoicedata,$invoicedata);
                                      //$sql3 = "UPDATE `invoice_det` SET `eb_status`= 1 WHERE inv_no = ".$ivalue;
                                      $sdel = $request->chklistdel;
                                      $a=count($sdel);
                                      session_start(); // DO CALL ON TOP OF BOTH PAGES
                                      $_SESSION['chklistdel'] = $sdel;
                                     //print_r($sdel);
                                      $redirect_flag=1;
                                   error_reporting(0);
                                      $inv_filename = $inv_filename.'-'.$ivalue;
                              }//end foreach of invoice wise data
                               //$jsonObj = new stdClass();
								 if (date('m') > 3) {
								$year = date('y')."-".(date('y') +1);
								$year_wo_hyphen = date('y').(date('y') +1);
							  }
							  else {
								$year = (date('y')-1)."-".date('y');
								$year_wo_hyphen = (date('y')-1).date('y');
							  }
                              $inv_filename = $inv_filename.'-'.$year;
                              $jsonObj->version = "1.0.0621";
                              $jsonObj->billLists = $allinvoicedata;
                              $json = json_encode($jsonObj);
                              $filepath = 'Upload/json/'.$inv_filename.'.json';
                              $fp = fopen($filepath, 'w+');
                              fwrite($fp, $json);
                              fclose($fp);
                              header('Content-Description: File Transfer');
                              header('Content-Type: application/octet-stream');
                              header('Content-Disposition: attachment; filename='.basename($filepath));
                              header('Expires: 0');
                              header('Cache-Control: must-revalidate');
                              header('Pragma: public');
                              ob_clean();
                              flush(); //Modify flush() to ob_end_flush();
                              readfile($filepath);
                              $redirect_flag = 1;
                        }//checkbox if condition close
                        else
                        {
                            echo "<script>alert('select invoice number(s)');
                            window.location.replace('/ewaybill')</script>";
                        }
            }//end json generate function
            // for updating ewaybill number redirection of page
            if($main == 'Next')
            {
              if($request->chklistdel != "")
                {
                    $sdel = $request->chklistdel;
										$a=count($sdel);
										session_start(); // DO CALL ON TOP OF BOTH PAGES
										$_SESSION['chklistdel'] = $sdel;
                  return Redirect::to('/ewaybill/update');
                }
                else {
                  echo"<script type='text/javascript'>
                  alert('select invoice number')
                  location='/ewaybill';
                  </script>";
                }
            }
          }
  }


//updating ewaybill number function start
  public function ewbupdate(request $request)
  {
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
    error_reporting(0);
    session_start();
    $inv_no=$_SESSION['chklistdel'];
    $eflag=1;
    $_SESSION['eflag']=$eflag;
  // print_r($inv_no);
  foreach($inv_no AS $key => $value)
   {
      $eway_datas[]= DB::table('invoice_det')
                  ->where('eb_status','=',0)
                  ->where('ebn','=',0)
                  ->where('date','>=',date(Y-m-d))
                  ->where('inv_no','=',$value)
                  ->orderBy('invoice_det.id','desc')
                  ->get();

    }
    if ($request->isMethod('get'))
    {

            //print_r($eway_datas);
            return view('ewaybill.ewaybill_update',compact('eway_datas','access_pages','sub_type'));//display selected invoice for updating ewb number in form

    }//get Method close
//post method start
    else
    {
          $main = $request->submit;
          //echo $main;

          //uploading excel file and updating EWB number code start
					if($main == 'Update')
					{

            //fetching data of uploaded file
            $uploadname = $_FILES["fileToUpload"]["name"];
					 $uploadtmp = $_FILES["fileToUpload"]["tmp_name"];
					 $uploadtype = $_FILES["fileToUpload"]["type"];
					 //$uploadname = preg_replace("#[^a-z0-9.]#i","",$uploadname);
        //  echo $uploadtype;
        //  echo "<script>alert('$uploadtype ')</script>";

             if(empty($uploadname) || ($uploadtype !='application/vnd.ms-excel' && $uploadtype !='application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'))
             {

               echo "<script>alert('choose excel format file ')
                              window.location.replace('/ewaybill/update');
                    </script>";
             }
             else
             {
               // code...
               if(!$uploadtmp)
    					 {
    						//echo"<script>alert('No File Selected,Please Select Again')</script>";
                    if(!$uploadtmp && $request->textid != '')
                   {

                     foreach($eway_datas as $eway_data)
                     {
                          foreach($eway_data as $final_data)
                          {
                            for($i=0;$i<=count($final_data);$i++)
            								{
                              $inv_no = $final_data->inv_no;
                              $eb_no = $request->textid[$i];
                             //echo $inv_no;
                             //echo "   ";
                             //echo $eb_no;
                             //echo "  --- ";
                             DB::table('invoice_det')
                               ->where('inv_no',$inv_no)
                               ->update([
                                       'ebn' => $eb_no,
                                       'eb_status' => 'yes'
                                       ]);
                                     }
                          }
                     }
                   }
              //  return Redirect::to('/ewaybill/update');
    					 }
    					 else
    					 {
                 //move uploaded file to server

               move_uploaded_file($uploadtmp,"Upload/eway_xls/$uploadname");
              $uploadname = $_FILES["fileToUpload"]["name"];
             $inputFileName = 'Upload/eway_xls/'.$uploadname;

                            // echo $inputFileName;
    							//  Read excel file
    								try
    								{
    									$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
    									$objReader = PHPExcel_IOFactory::createReader($inputFileType);
    									$objPHPExcel = $objReader->load($inputFileName);
    									$objWorksheet = $objPHPExcel->getActiveSheet();
    								} catch(Exception $e)
    								  {
    									die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
    								  }
    					      $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
    								$arrayCount = count($allDataInSheet); // Here get total count of row in that Excel sheet
    								//echo $arrayCount;
                    foreach($eway_datas as $eway_data)
                    {
                         foreach($eway_data as $final_data)
                         {
                             $inv_no_old[] = $final_data->inv_no;

                         }
                    }
                    //print_r($inv_no_old);
    								for($i=2;$i<=$arrayCount;$i++)
    								{
                      //getting invoice number and EWB no from the excelsheet

                       $inv_no = trim($allDataInSheet[$i]["C"]);
                       //Nagashree 21092021: assumption that SMI/ is the only prefix
					   $inv_no = substr($inv_no,4);
					   $inv_no = strtok($inv_no, '/');

					   $eb_no = trim($allDataInSheet[$i]["I"]);
                       $d_inv_no = $inv_no_old[$i-2];
                       //echo $allDataInSheet[$i]["C"];
                       //echo $d_inv_no;
                       //echo $inv_no;
                          if($d_inv_no != $inv_no)
                          {
                            if($d_inv_no != '')
                            {
                              echo "<script>alert('$d_inv_no invoice number is not in this excel sheet')
                                            window.location.replace('/ewaybill/update');
                                    </script>";
                            }

                          }

                    //  echo $inv_no;
    									//echo "   ";
    									//echo $eb_no;
    									//echo "  --- ";
                      DB::table('invoice_det')
                        ->where('inv_no',$inv_no)
                        ->update([
                                'ebn' => $eb_no,
                                'eb_status' => 'yes'
                                ]);
    								}

                  }
                  echo "<script>
                                window.location.replace('/invoice/list');
                        </script>";
             }

          }

      if($main == 'Back')
      {

            return Redirect::to('/ewaybill');

      }
        //return Redirect::to('/invoice/list');
    }
}
  /* listing of invoices*/
    public function inv_list(request $request)
    {
           error_reporting(0);
            session_start();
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
            $inv_no=$_SESSION['chklistdel'];
            $eflag=$_SESSION['eflag'];
            //print_r($eflag);
            $sundry_data=DB::table('sundry_debtors')
                          ->orderBy('party_name')
                          ->get();
            if ($request->isMethod('get'))
            {
              if($eflag == 1 )
              {
                foreach($inv_no AS $key => $value)
                 {

                     $eway_datas[]= DB::table('invoice_det')
                                 ->where('inv_no','=',$value)
                                 ->orderBy('invoice_det.id','desc')
                                 ->get();

                }//end foreach
                      //print_r($eway_datas);
                        //return view('invoice.list',compact('eway_datas'));//display invoice detail in form
                      //flag for direct invoice page 0 means direct goto page
                      $_SESSION['eflag'] = 0;

                      return view('invoice.list',compact('sundry_data','eflag','eway_datas','access_pages','sub_type'));
            } //flag end
            else
            {
              //$_SESSION['eflag'] = 1;
                $eway_datas  = array();
                $sundry_data=DB::table('sundry_debtors')
                              ->orderBy('party_name')
                              ->get();

                return view('invoice.list',compact('eflag','sundry_data','access_pages','sub_type','eway_datas'));

            }

        }//get method over
        else // from 759 to 3537
        {
              //dd($request);
              $main=$request->submit;
              $from=$request->from;
              $to=$request->to;
              $inv=$request->invno;
              $pname=$request->p_name;

              if($main == 'Back')
              {
                    return Redirect::to('/ewaybill');
              }//end back if
              //===============================================================================

              if($main == 'Display')
              {
                    $eway_datas = DB::table('invoice_det'); // returns a query builder
                    if ($from!= "" && $to!= "")
                    {
                        $eway_datas->whereBetween('date', array("$request->from","$request->to"));
                    }
                    else
                    {
                        if ($to!="")
                        {
                            $eway_datas->where('date', 'like', $to);
                        }
                        if ($from!="")
                        {
                            $eway_datas->where('date', 'like', $from);
                        }
                    }

                    if ($inv!="")
                    {
                        $eway_datas->where('inv_no',$inv);
                    }
                    if ($pname!="")
                    {
                        $eway_datas->where('party_name',$pname);
                    }
                    if($from=="" && $to=="" && $inv=="" && $pname=="")
                    {
                        $date=date('Y-m-d');
                        $eway_datas->where('date', 'like',$date);
                    }
                    $eway_datas = $eway_datas->get();

                    $_SESSION['eway_datas'] = $eway_datas;
                    if($from=="" && $to=="" && $inv!="" && $pname=="") // for updating invoice
                    {
                          $invoice_data = DB::table('invoice_det')
                                      ->get();
                          $invoice_not_present_flag = 0;
                          for($i = 0;$i < count($invoice_data);$i++)
                          {
                            if($invoice_data[$i]->inv_no == $inv)
                            {

                              return Redirect::to('/invoice/list/update/'.$inv);
                            }
                            else
                            {
                              // code...
                              $invoice_not_present_flag = 1;

                            }
                          }
                          if($invoice_not_present_flag == 1)
                          {
                            echo "<script>alert('Invoice number is incorrect')
                                          window.location.replace('/invoice/list');
                            </script>";
                          }

                    }
                    //print_r($sundry_data);
                    return view('invoice.list',compact('eflag','sundry_data','eway_datas','from','to','inv_no','pname','access_pages','sub_type'));
            }

           //=========================================generate xml code starts here==========================
           if($main == 'generate XML')
           {          
              $textallxml = $request->textallxml;
              foreach ($textallxml as  $value)
                {
                  $inv_noarr[]= $value;
                }
                for ($i = 0; $i < count($inv_noarr); $i++)
                {//1 foreach
                 //$value = 1;
                 //===================================================================================
                   //echo "<script>alert('select data')</script>";
                   $invoice_data = DB::table('invoice_det')
                              ->where('inv_no',$inv_noarr[$i])
                              ->get();
                   $inv       = $inv_noarr[$i] ;
                   $date      = $invoice_data[0]->date;
                   $veh_no    = $invoice_data[0]->auto_no;
                   $booking   = $invoice_data[0]->booking;
                   $final_tot = $invoice_data[0]->final_total;
                   $paid      = $invoice_data[0]->Frieght_paid;
                   $tcs_value = $invoice_data[0]->tcs_on_sales;
                   $paid_type = $invoice_data[0]->freight_type;

                   

                   $transport     = $invoice_data[0]->transport;

                   $fetch_transport_id = DB::table('transporter_details')
                   ->where('name', $transport)
                   ->get();


                   $wo_id_Combo     =  trim($invoice_data[0]->wo_id);
                   $compo_Combo     =  trim($invoice_data[0]->compo);
                   $size_Combo      =  trim($invoice_data[0]->size);
                   $qty_Combo       =  trim($invoice_data[0]->quantity);
                   $rate_Combo      =  trim($invoice_data[0]->rate);
                   $sub_total_combo =  $invoice_data[0]->sub_total;

                   if (strpos($wo_id_Combo, ' & ') !== false)
                   {
                   $WOSArr       = explode(' & ' , $wo_id_Combo);
                   }
                   else
                   {
                   $WOSArr       = (int)$wo_id_Combo;
                   }
                  
                   //=================================================
                   if (strpos($compo_Combo, ' & ') !== false)
                   {
                   $COMPOArr      = explode(' & ' , $compo_Combo);
                   }
                   else
                   {
                   $COMPOArr[0]       =  $compo_Combo;
                   }

                   if (strpos($size_Combo, ' & ') !== false)
                   {
                     $SIZEArr      = explode(' & ' , $size_Combo);
                   }
                   else
                   {
                     $SIZEArr[0]      =  (float)$size_Combo;
                   }

                   if (strpos($qty_Combo, ' & ') !== false)
                   {
                     $QTYArr      = explode(' & ' , $qty_Combo);
                   }
                   else
                   {
                     $QTYArr[0]      = (float)$qty_Combo;
                   }

                   if (strpos($rate_Combo, ' & ') !== false)
                   {
                     $RATEArr     = explode(' & ' , $rate_Combo);
                   }
                   else
                   {
                     $RATEArr[0]      = (float)$rate_Combo;
                   }

                   if (strpos($sub_total_combo , ' & ') !== false)
                   {
                     $SUBTOTALArr     = explode(' & ' , $sub_total_combo);
                   }
                   else
                   {
                     $SUBTOTALArr[0]      = (float)$sub_total_combo;
                   }


                   //$SUBTOTALArr   = explode(' & ' , $sub_total_combo);


                   $sun_data  = DB::table('sundry_debtors')
                              ->where('party_name', $invoice_data[0]->party_name)
                              ->get();

                              $codeg    = substr($sun_data[0]->GST,0,2);
                              $distance =$sun_data[0]->distance;
                              $ncompo   = "";
                              $len      = count($compo);
                              $space    = 1;
                     
                     //echo $temp_woid ; exit;
                    //=================================================
                    //for old entries
                    if($paid_type == '')
                    {
                     
                     $fetch_so_id_data = DB::table('work_orders')
                                             ->where('id', $temp_woid)
                                             ->get();
                     $fetched_so_id  =   $fetch_so_id_data[0]->so_id;                      
 
                     $paid_type_data = DB::table('sales_orders')
                                             ->where('id', $fetched_so_id )
                                             ->get();
                     $paid_type = $fetchpaidstatus[0]->paid;
                         
                    }            

                             
                              //=============================================================
                              //Anjali Omkar : 19-06-2023 : Error reported by Priyanshu G. : 0 value of gst printed in xml file  
                              $final = $invoice_data[0]->final_total;
                              if($paid > 0 &&  $paid_type != 'Paid_Inclusive')
                              {
                                $final = $final + $paid;
                              }
                              else
                              {
                                $final = $final ;
                              }
                               //=============================================================

                              if($codeg == '24')
                               {
                                
                                 $rate_g = "9%";
                                 $tax1 = (9 * $final) / 100;
                                 $tax1 = round($tax1);
                                 $rate_T = $tax1 + $tax1;
                                 $rate_T1 = $tax1 + $tax1;
                                 $tax1 = (new invoiceController)->moneyFormatIndia($tax1);
                                 $rate_T =  (new invoiceController)->moneyFormatIndia($rate_T);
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
                                    $tax1 = round($tax1);
                                    $rate_T = $tax1;
                                    $rate_T1 = $tax1;
                                    $tax1 =  (new invoiceController)->moneyFormatIndia($tax1);
                                    $rate_T =  (new invoiceController)->moneyFormatIndia($rate_T);
                                    $gst = array($tax1);
                                    $gname = array("IGST");
                                    $tax = array("Integrated Tax");
                                    $pers =0;
                                               $perc =0;
                                   $peri =  round(($final * 18) / 100);
                                   $final_tot = ($final +   $pers +   $perc + $peri);
                              }



                             // print_r($gst);
                             // exit;
                              //==============================================================
                              if(strtoupper($sun_data[0]->country) == 'INDIA')
                              {
                                $aftergstamt = $final_tot + $tcs_value;
                              }
                              else
                              {
                                $aftergstamt = $final;
                              }
                              //==============================================================
                              if (date('m') > 3) {
                                $year = date('y')."-".(date('y') +1);
                                $year_wo_hyphen = date('y').(date('y') +1);
                              }
                              else {
                                $year = (date('y')-1)."-".date('y');
                                $year_wo_hyphen = (date('y')-1).date('y');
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
                   <VOUCHER REMOTEID="16478ad1-907c-4359-829a-5ea7afaf6471-000070b8-'.$r_id.'" VCHKEY="16478ad1-907c-4359-829a-5ea7afaf6471-0000af4e:0000001c-'.$r_id.'" VCHTYPE="Sale - GST" ACTION="Create" OBJVIEW="Invoice Voucher View">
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

                        //if(strtoupper($paid_type) == 'PAID')  //Anjali Omkar : 09-05-2023 : if paid status is 'paid' then display these tags
                        //if($paid > 0) //Commented by Anjali Omkar : 09-05-2023
                        if($paid > 0 && $paid_type != 'Paid_Inclusive')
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

                        if(strtoupper($sun_data[0]->country) == 'INDIA')
                        {
                          for($t=0;$t<count($gst);$t++)
                          {
                          $request_xml.='<LEDGERENTRIES.LIST>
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
                       //=======================================================================
                         $CO_count = count($COMPOArr);

                        for($j = 0 ; $j < $CO_count ; $j++)
                         {
                           $cvalue =  $COMPOArr[$j] ;
                           $size   =  $SIZEArr[$j];
                           $rate   =  $RATEArr[$j];  //$SUBTOTALArr
                           $sub    =  $SUBTOTALArr[$j];
                           $sum1   =  $QTYArr[$j];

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
                           elseif (strpos($cvalue, 'Cop') !== false || strpos($cvalue, 'COP') !== false)
                           {
                             $pro = "Copper Wire";
                             $pro_code= "740819";
                           }

                           if($size > 12)
                           {
                             $size.= " TH";
                           }

                           else
                           {
                             $size.= " MM";
                           }

                           //21-06-2023 : Commented by Anjali Omkar : In <BASICUSERDESCRIPTION> tag display only size

                          /*  $request_xml.='<ALLINVENTORYENTRIES.LIST>
                           <BASICUSERDESCRIPTION.LIST TYPE="String">
                            <BASICUSERDESCRIPTION>'.$cvalue.' '.$size.'</BASICUSERDESCRIPTION> */
                           
                            $request_xml.='<ALLINVENTORYENTRIES.LIST>
                            <BASICUSERDESCRIPTION.LIST TYPE="String">
                             <BASICUSERDESCRIPTION>'.$cvalue.' '.$size.'</BASICUSERDESCRIPTION> 
                           </BASICUSERDESCRIPTION.LIST>
                           <STOCKITEMNAME>'.$pro.'</STOCKITEMNAME>
                           <BASICNUMPACKAGES></BASICNUMPACKAGES>
                           <ISDEEMEDPOSITIVE>No</ISDEEMEDPOSITIVE>
                           <ISLASTDEEMEDPOSITIVE>No</ISLASTDEEMEDPOSITIVE>
                           <ISAUTONEGATE>No</ISAUTONEGATE>
                           <ISCUSTOMSCLEARANCE>No</ISCUSTOMSCLEARANCE>
                           <ISTRACKCOMPONENT>No</ISTRACKCOMPONENT>
                           <ISTRACKPRODUCTION>No</ISTRACKPRODUCTION>
                           <ISPRIMARYITEM>No</ISPRIMARYITEM>
                           <ISSCRAP>No</ISSCRAP>
                           <RATE>'.$rate.'/kgs</RATE>
                           <AMOUNT>'.$sub.'</AMOUNT>
                           <ACTUALQTY>'.$sum1.' kgs</ACTUALQTY>
                           <BILLEDQTY>'.$sum1.' kgs</BILLEDQTY>
                           <BATCHALLOCATIONS.LIST>
                            <GODOWNNAME>Main Location</GODOWNNAME>
                            <BATCHNAME>Primary Batch</BATCHNAME>
                            <INDENTNO/>
                            <ORDERNO/>
                            <TRACKINGNUMBER/>
                            <DYNAMICCSTISCLEARED>No</DYNAMICCSTISCLEARED>
                            <AMOUNT>'.$sub.'</AMOUNT>
                            <ACTUALQTY>'.$sum1.' kgs</ACTUALQTY>
                            <BILLEDQTY>'.$sum1.' kgs</BILLEDQTY>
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
                            <AMOUNT>'.$sub.'</AMOUNT>';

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
                         }
                         $request_xml.='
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

                     $public_path  = public_path();
                     $file_name    = $public_path.'\Upload\xml\invoice_'.$inv.'.xml';
                    
                     $file_name; 
                     $request_xml; 

                     //$file_name    = 'C:\Users\Dell\Downloads\invoice_'.$inv.'.xml';
                     file_put_contents($file_name, $request_xml);

                     header("Content-disposition: attachment; filename=\"" . basename($file_name) . "\"");
                     header('Content-type: "text/xml"; charset="utf8"');
                     readfile($file_name);

                     /*  header('Content-Type: application/octet-stream');
                      header("Content-Transfer-Encoding: Binary");
                      header("Content-disposition: attachment; filename=\"" . basename($file_name) . "\"");
                      readfile($file_name); */
                       //=======================================================================
                   //xml ends here

                }//foreach

                 $inv        = $request->invno;
                 $eway_datas = $_SESSION['eway_datas'];

                   //print_r($sundry_data);
                 //  return view('invoice.list',compact('request_xml','eflag','sundry_data','eway_datas','from','to','inv_no','pname','access_pages','sub_type'));
              }
           //========================================generate xml code ends here=============================

           $content="";
            if($main == 'generate pdf' || $main == 'Email' ||  $main== 'generate transporter list') // 1499 to 3524
              {
               // dd($request);
                //echo 'in1';exit;
                    $eway_datas =$_SESSION['eway_datas'];

                    //print_r($eway_datas); exit;

                    if(!empty($eway_datas))
                    {
                      $inv_no=null;
                      foreach ($eway_datas as $key => $value)
                      {

                        $inv_no[]=$eway_datas[$key]->inv_no;
                        // code...
                      }

                    }

                    print_r($inv_no);
                    //    echo "<script>alert('select data')</script>";

                    $text_inv_no  = $request->textallinv;//store all selected invoice for invoice pdf
                    $tc           = $request->textalltc;//store all selected invoice for tc pdf
                    $pack_list    = $request->textallpack;//store all selected invoice for packing list pdf
                    $envelop      = $request->textallenve;//store all selected invoice for envelope pdf
                    $transporter_list = $request->textalltrans;
                    $transporter_name_for_list = "";
                    $date_for_list             = "";

                    print_r($tc);
                    print_r($envelop);
                    //exit;
                      $_SESSION['eway_datas']  ="";
                      ?>
                      <style>
                      .page-break {
                          page-break-after: always;
                      }
                      </style>
                    <?php
                    //$content="";
                    //invoice number wise invoice,tc,packing list and envelop pdf generate
                    $munk = new Merger();
                    $finaltrans = "";
                    $trans_head = "";
                    $trans_body = "";
                    foreach($inv_no AS $key => $value)
                    {
                        $part_name = DB::table('invoice_det')
                                    ->where('inv_no',$value)
                                    ->get();
                        $sun_email = DB::table('sundry_debtors')
                                    ->where('party_name',$part_name[0]->party_name)
                                    ->get();
                        $sun_email_id = $sun_email[0]->email_id;
                   
                        $finalpdf1  = "";
                        $finalpdf2  = "";
                        $finalpdf3  = "";
                        $final_tc = "";
                        $final_pack = "";
                        $final_env = "";
                        $pdf_generate_flag =0;
                        //code for invoice pdf
                        if(in_array($value,$text_inv_no))
                        {                         
                          $pdf_generate_flag = 1;
                          $inv_data=$array=$fr_paid=$p_name=$Composition=$Size="";
                          $Rate=$quantity=$booking=$veh_no=$transport=$ebno=$ponum="";

                                 $inv_data= DB::table('invoice_det')
                                             ->where('inv_no','=',$value)
                                             ->orderBy('invoice_det.id','desc')
                                             ->get();

                                             $array = DB::table('work_orders')
                                                         ->where('inv_no',$value)
                                                           ->get();
                                             $fr_paid = $inv_data[0]->Frieght_paid;

                                             $p_name = $inv_data[0]->party_name;
                                             $Composition = $inv_data[0]->compo;
                                             $Size = $inv_data[0]->size;
                                             $Rate = $inv_data[0]->rate;
                                             $quantity = $inv_data[0]->quantity;
                                             $booking = $inv_data[0]->booking;
                                             $veh_no = $inv_data[0]->auto_no;
                                             $transport = $inv_data[0]->transport;
                                             $ebno = $inv_data[0]->ebn;
                                             $ponum = $_POST['ponumber'];
                                             $podate =$_POST['podate'];
                                             $podate_insert =(date("Y-m-d", strtotime($_POST['podate']))) ;
                                             $final_qty = $inv_data[0]->final_qty;
                                             $total_bundle = $inv_data[0]->total_bundle;
                                             $sub_total = $inv_data[0]->sub_total;
                                             $final_total = $inv_data[0]->final_total;
                                             $gst_value = $inv_data[0]->gst;
                                             $tcs_value = $inv_data[0]->tcs_on_sales;
                                             $final_amount = $inv_data[0]->final_amount;
                                             $wo_id = $inv_data[0]->wo_id;
                                             $timestamp = strtotime($inv_data[0]->date);
                                             $lr=$inv_data[0]->lr;

                                             $fetch_transport_id = DB::table('transporter_details')
                                                                   ->where('name', $transport)
                                                                   ->get();





                                   //$compo_uni = array_unique($Composition1);
                                   $Size1=$Composition1=$Rate1=$Quantity1=$Sub_total1="";
                                   $date=$pieces="";
                                   $store=$wo_store=$store_size=$store_so=[];
                                   $Size1 = explode(" & ", $Size);
                                   $Composition1 = explode(" & ", $Composition);
                                   $Rate1 = explode(" & ", $Rate);
                                   $Quantity1 = explode(" & ", $quantity);
                                   $Sub_total1 = explode(" & ", $sub_total);
                                   $date = date('d-m-Y', $timestamp);

                                  //$compo_uni = array_unique($Composition1);
                                  $pieces = explode(" & ", $wo_id);//getting workorder number invoice wise


                                  $salesorders_id = $array[0]->so_id;
                                  $fetch_freightType =  DB::table('sales_orders')
                                                        ->where('id',$salesorders_id)
                                                          ->get();
                                  $fetched_PaidType  =  $fetch_freightType[0]->paid;

                                  foreach($pieces AS $pkey => $pvalue)
                                  {

                                      foreach($array AS $wkey => $wvalue)
                                      {

                                         if($pvalue == $array[$wkey]->id)
                                         {
                                           //store invoice wise size,sales id,composition and work order number
                                           $store[] = $array[$wkey]->Composition;
                                           $wo_store[] = $array[$wkey]->id;
                                           $store_size[] = $array[$wkey]->Size;
                                           $store_so[] = $array[$wkey]->so_id;

                                         }//ifend

                                      }// array foreach
                                  }// pieces
                                  $wo_com=$so_uni=$so_wo=$sum1=$compos1=$size3=$wo3=$bundle=[];
                                  $wo_com = array_combine($wo_store,$store);//combining work order and compositon
                                  $so_uni = array_unique($store_so);//get unique sales order id
                                  $so_wo = array_combine($pieces,$store_so);//combining so_id and wo_id

                                  foreach($so_uni AS $sskey => $ssvalue)
                                  {
                                  $sum=0;
                                  $i=0;
                                  $wo2=0;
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

                                      //   $bundle_no = DB::select(DB::raw("SELECT MAX(`bundle_no`) as 'count' FROM `bun_data` WHERE `inv_no`=".$value." and`wo_id`=".$wo2));
                                         //print_r($bundle_no[0]->count
                                         $bun  = $bun + $bundle_no[0]->count;
                                    }
                                    //$bundle[] = $bundle_no[0]->count;
                                    $i++;

                                  }

                                     $sum1[] = $sum;//sales order wise total amt
                                     $compos1[] = $compos;//sales order wise compositon
                                     $size3[] = $size2;//sales order wise size
                                     $wo3[] = $wo2;////sales order wise work order no
                                     //$bundle[] = $bundle_no[0]->count;//sales wise  total bundle
                                     $bundle[] = $bun;
                                   //  print_r($bundle[0]);
                                   }
                                   $wo_compo = array_combine($wo3,$compos1);//combining work order and Composition
                                   $wo_size = array_combine($wo3,$size3);//combining work order and size
                                   $wo_qty = array_combine($wo3,$sum1);//combining work order and total amt
                                   $compo_uni = array_unique($compos1);//getting unique composition
                                   $sun_data= DB::table('sundry_debtors')
                                               ->where('party_name','=',$inv_data[0]->party_name)
                                                 ->get();

                                                        //getting party detail
                                                         $address = $sun_data[0]->Address;
                                                         $gst_no = $sun_data[0]->GST;
                                                         $city = $sun_data[0]->city;
                                                         $state = $sun_data[0]->state;
                                                         $pin = $sun_data[0]->pincode;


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
                                  $word_tax = (new invoiceController)->word_nu($rate_T);
                                  $tax1 = (new invoiceController)->moneyFormatIndia($tax1);
                                  $rate_T = (new invoiceController)->moneyFormatIndia($rate_T);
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
                                  $word_tax = (new invoiceController)->word_nu($rate_T);
                                  $tax1 = (new invoiceController)->moneyFormatIndia($tax1);
                                  $rate_T = (new invoiceController)->moneyFormatIndia($rate_T);
                                  $gst = array($tax1);
                                  $gname = array("IGST");
                                  $tax = array("Integrated Tax");
                                  }
                                  //end calculation for gst

                                  //invoice table format start
                                  //header of invoices
                                  $test_inv_header1 = "<table width='100%'><tr><td><center><b><br><br><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tax Invoice &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(ORIGINAL FOR RECEIVER) </b></center></td></tr></table>";

                                  $test_inv_header2 = "<table width='100%'><tr><td><center><b><br><br><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tax Invoice &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(DUPLICATE FOR TRANSPORTER) </b></center></td></tr></table>";

                                  $test_inv_header3 = "<table width='100%'><tr><td><center><b><br><br><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tax Invoice &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(TRIPLICATE FOR SUPPLIER) </b></center></td></tr></table>";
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

                                  if ($fr_paid > 0)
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

                                  $test_inv.= "
                                  <table width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;'>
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
                                  //$test_inv.= "</tr>";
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
                                     $Sub_total1[$m-1] = (new invoiceController)->moneyFormatIndia($Sub_total1[$m-1]);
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

                                  }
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
                                  $final_d1 = (new invoiceController)->moneyFormatIndia($final_total);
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
                                  $t8.= "_______________<br><font align='right'>".$final_d1."<br>";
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
                                            $t8.= "<b>".$fr_paid."<b><br>";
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
                                  $t8.= "<b>".$gst[$t]."</b><br>";
                                  //$test_inv.= "</tr>";
                                  }
                                  //$test_inv.= "<tr>";

                                  ////Display $tcs_value here
                                  ///Anjali Omkar : 07/09/2022 : Display TCS amount if sell for non 10 crore party is more than 50lacs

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
                                  $finalpdf2  = $test_inv_header2.$test_inv;
                                  $finalpdf3  = $test_inv_header3.$test_inv;


                      }//endinvoice if



                      //tc function start
                      if (in_array($value,$tc))
                      {
                        echo 'in_array($value,$tc)';
                        $pdf_generate_flag = 1;
                        $wo3=$so=$uts_min=$uts_max=$elog_min=$elog_max=$uts1=$uts=$elog=[];
                              $tc_result = DB::table('invoice_det')
                                            ->where('inv_no',$value)
                                            ->where('status','!=',"deleted")
                                            ->get();
                                            print_r($value);
                                  //getting party data
                                  $date = $tc_result[0]->date;
                                  $pname = $tc_result[0]->party_name;
                                  $ponum = $tc_result[0]->po_number;
                                  $podate = $tc_result[0]->po_date;
                                  $compo = $tc_result[0]->compo;
                                  $size = $tc_result[0]->size;
                                  $quantity = $tc_result[0]->quantity;
                                  $wo_id = $tc_result[0]->wo_id;

                              //($sarray);
                              $wo_id1 = explode(" & ", $wo_id);
                              $compo1 = explode(" & ", $compo);
                              $size1 = explode(" & ", $size);
                              $quantity1 = explode(" & ", $quantity);

                              //bundle data for tc
                              $tc_bun_data = DB::table('bun_data')
                                            ->where('inv_no',$value)
                                            ->get();

                                  $uts1[] = $tc_bun_data;

                              //work order of invoice number wise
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
                                    $so_wo = array_combine($wo_id1,$so);//combing sales order no and wo number
                                    $so_uni = array_unique($so);//getting unique so id
                                    //print_r($wo_id1);
                                    //print_r($so);
                                    $m=0;
                                    foreach($so_uni AS $sskey => $ssvalue)//for loop for unique so id
                                    {
                                      //$sum=0;
                                      $i=0;
                                      $wo2=0;
                                      $emptyflag = 1;

                                      foreach($so_wo AS $swkey => $swvalue)
                                      {
                                        //unset($uts);
                                        //unset($elog);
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
                                          }
                                          else
                                          {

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
                                      unset($uts);
                                      unset($min_uts);
                                      unset($max_uts);
                                      unset($min_elog);
                                      unset($max_elog);
                                      unset($elog);
                                    }
                                    $wo_com = (new invoiceController)->array_combine_($compo1,$wo3);

                                    //print_r($wo3);
                                    $wo_uts_min = array_combine($wo3,$uts_min);
                                    $wo_uts_max = array_combine($wo3,$uts_max);
                                    $wo_elog_min = array_combine($wo3,$elog_min);
                                    $wo_elog_max = array_combine($wo3,$elog_max);
                                    $wo_size = array_combine($wo3,$size1);
                                    $wo_qty = array_combine($wo3,$quantity1);
                                    $wo_compo = array_combine($wo3,$compo1);
                                    //print_r($wo_compo);
                                    $break = 0;
                                    $r_tc="";
                                    $n=0;
                                    $compo_uni = array_unique($compo1);
                                    foreach($wo_com AS $ckey => $cvalue)
                                    {
                                      $melting_id_cart = array();
                                      $casting_id_cart = array();
                                      $annealing_id_cart = array();
                                      $batch=0;
                                      // Priyanshu : 03-09-2019 : commented below line as TC was spreading in another page if more than 3 sizes in once TC
                                      //$r_tc.= "<div><table><tr><td><br><br></td></tr><tr><td><br></td></tr><tr><td><br></td></tr><tr><td><br></td></tr></table>";
                                      $r_tc.= "<div><table><tr><td></td></tr><tr><td></td></tr><tr><td><br></td></tr><tr><td><br></td></tr></table>";
                                      if(is_array($cvalue))
                                      {
                                        foreach($cvalue AS $cckey => $ccvalue)
                                        {
                                          $s= $ccvalue;
                                        }
                                      }
                                      else
                                      {
                                        $s = $cvalue;
                                      }

                                      //Anjali Omkar :fetch annealing ids
                                      $annealing_data = DB::table('work_orders')
                                                        ->where('id',$s)
                                                        ->pluck('annealing_id');

                                      $batch = DB::table('work_orders')
                                                ->where('id',$s)
                                                ->pluck('batch_no'); // now in batch number column casting_id is saved


                                                //Anjali Omkar :13-05-2023 :SMI-182: fetch melting id from casting table
                                        $fetched_casting_id = $batch[0];
                                        if($fetched_casting_id == '')
                                        {
                                          $fetched_casting_id = 0;
                                        }

                                        $fetch_melting_batch_no = DB::table('melting')  //fetch_melting_id
                                                                  ->where('id', $fetched_casting_id)
                                                                  ->get();
                                        //print_r($fetch_melting_batch_no);
                                        $fetched_melting_batch_no = $fetch_melting_batch_no[0]->Batch_No; //exit;

                                        if($fetched_melting_batch_no == '')
                                          {
                                            $fetched_melting_batch_no = 0;
                                          }

                                                  //fetching spectro data for tc
                                        $result_b = DB::table('spectro_report')
                                                    //->where('Spectro_id',$batch[0]) // commented by Anjali Omkar
                                                    ->where('batch_no', $fetched_melting_batch_no)
                                                    ->orderby('Spectro_id', 'desc')
                                                    ->take(1)
                                                    ->get();

                                                 // fetching spectro data for tc
                                                 // $result_b = DB::table('spectro_report')
                                                 //  ->where('id', $melting_id_data[0]->Batch_No)//Added by Anjali Omkar
                                                 // ->where('Spectro_id',$batch[0]) // Commented by Anjali Omkar
                                                 // ->get();

                                                 //print_r($result_b);

                                          $spectro_data=[];
                                          $cu = $result_b[0]->cu;
                                          $zn = $result_b[0]->zn;
                                          $sn = $result_b[0]->sn;
                                          $pb = $result_b[0]->pb;
                                          $ni = $result_b[0]->ni;
                                          $fe = $result_b[0]->fe;
                                          $p = $result_b[0]->p;
                                          $al = $result_b[0]->al;
                                          $mn = $result_b[0]->mn;
                                          $bi = $result_b[0]->bi;
                                          $si = $result_b[0]->si;
                                          $ars = $result_b[0]->ars;
                                          $s = $result_b[0]->s;
                                          $spectro_data=array($cu,$zn,$sn,$pb,$ni,$fe,$p,$al,$mn,
                                                            $bi,$si,$ars,$s);
                                        $newDate = date("d-m-Y", strtotime($date));
                                        $final_podate = date("d-m-Y", strtotime($podate));

                                        array_push($melting_id_cart, $fetched_melting_batch_no); //array($result_b[0]->batch_no);
                                        array_push($casting_id_cart, $fetched_casting_id);
                                        array_push($annealing_id_cart , $annealing_data[0]);

                                        $format = 'y';
                                         $date   = date_create(date('Y-m-d'));

                                         if (date_format($date,"m") >= 4) {
                                             $current_fyear = (date_format($date,$format)).(date_format($date,$format)+1);
                                         } else {
                                             $current_fyear = (date_format($date,$format)-1).date_format($date,$format);
                                         }

                                        //print_r($casting_id_cart); //exit;

                                        //tc data format start
                                      $r_tc.= "<table width='100%'>";
                                      $r_tc.= "<br><tr><td colspan='3' align='center' style=bold><b>TEST CERTIFICATE</b></td></tr></table>";
                                      $r_tc.= "<br>";
                                      $r_tc.= "<table width='120%' left-margin='30%' ><tr><td colspan='3' style=bold><b>M/s.:- ".$pname."</b></td></tr>";
                                      $r_tc.= "<tr><td width='15%'>Tc No.</td><td>: ".$value."</td><td>Date: ".$newDate."</td></tr>";
                                      $r_tc.= "<tr><td>Invoice No.</td><td>: "."SMI/".$value."/".$current_fyear."</td><td>Date: ".$newDate."</td></tr>";
                                      // if($ponum == '0' )
                                      // {
                                      // $r_tc.= "<tr><td>Po No:</td><td>&nbsp;</td>";
                                      // }
                                      // elseif($ponum != '0' )
                                      // {
                                      //   $r_tc.= "<tr><td>Po No::</td><td>".$ponum."</td>";
                                      // }
                                      //   if($podate == '0000-00-00' || $final_podate == '01-01-1970')
                                      //   {
                                      //     $r_tc.="<td>Po Date:&nbsp;</td></tr>";
                                      //   }
                                      //
                                      //   else
                                      //     {
                                      //     $r_tc.="<td>Po Date:".$final_podate."</td></tr>";
                                      //     }
                                      $r_tc.= "<tr><td>Specification</td><td>: ".$ckey."</td><td>";




                                      if(count($melting_id_cart) > 0 && $melting_id_cart[0] > 0)
                                      {
                                        $r_tc.= "Melting Batch No: ";
                                        for($i =0 ; $i < count($melting_id_cart) ;$i++)
                                        {
                                          $r_tc.=$melting_id_cart[$i];

                                            if($i <  count($melting_id_cart) -1)
                                              {
                                                $r_tc.=' , ';
                                              }

                                        }
                                      }


                                      $r_tc.="</td></tr>";
                                      $r_tc.= "<tr><td>";
                                      if(count($annealing_id_cart) > 0  && $annealing_id_cart[0] > 0)
                                      {
                                          $r_tc.= "Heat Nos.";
                                      }

                                      $r_tc.= "</td><td>";
                                      if(count($annealing_id_cart) > 0 && $annealing_id_cart[0] > 0)
                                        {
                                            $r_tc.= ":";
                                          for($i =0 ; $i < count($annealing_id_cart) ;$i++)
                                          {
                                            $r_tc.=$annealing_id_cart[$i];

                                              if($i <  count($annealing_id_cart) -1)
                                                {
                                                  $r_tc.= ' , ';
                                                }

                                          }
                                        }

                                      $r_tc.="</td>";


                                      if(count($casting_id_cart) > 0 && $casting_id_cart[0] > 0)
                                      {
                                          $r_tc.= "<td>Casting Nos: ";
                                        for($i = 0 ; $i < count($casting_id_cart) ;$i++)
                                        {
                                          $r_tc.=$casting_id_cart[$i];

                                            if($i <  count($casting_id_cart) -1)
                                              {
                                                $r_tc.=' , ';
                                              }
                                        }
                                      }


                                      $r_tc.="</td></tr>";
                                      $r_tc.="</table>";
                                      //$r_tc.= "<br>";
                                      $r_tc.="<table border='1' width='90%' cellpadding='0' >";
                                      $r_tc.= "<tr>";
                                      $r_tc.= "<td style=bold><b>Sr No</b></td>";
                                      $r_tc.= "<td style=bold><b>Particulars</b></td>";
                                      $r_tc.= "<td style=bold><b>As Per Standard</b></td>";
                                      $r_tc.= "<td style=bold><b>Specification of material</b></td>";
                                      $r_tc.= "</tr>";
                                      $r_tc.= "<tr>";
                                      $r_tc.= "<td style=bold><b>A.</b></td>";
                                      $r_tc.= "<td style=bold><b>Chemical Composition</b></td>";

                                      //Commented by Anjali Omkar SMI-183:design change in test certificate
                                      /*   $r_tc.= "<td style=bold><b>".$ckey."</b></td>";
                                      $r_tc.= "<td style=bold><b>".$ckey."</b></td>"; */

                                      $r_tc.= "<td style=bold><b>Specified Value</b></td>";
                                      $r_tc.= "<td style=bold><b>Observed Value</b></td>";


                                      $r_tc.= "</tr>";

                                      $compo = DB::table('compositions')
                                        ->where('compo_name',$ckey)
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
                                      $chem_name=array('Copper (Cu)%','Zinc (Zn)%','Tin (Sn)%','Lead (pb)%','Nickel (Ni)%','Iron (Fe)%',
                                                        'Phoshphor (P)%','Aluminum (Al)%','Manganese (Mn)%','Bismuth (Bi)%','Silicon (Si)%',
                                                      'Arsenic (as)%','Sulphur (s)%');

                                      //print_r($chem_name);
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

                                         //  print_r(count($chem_compo));
                                      $r_tc.="<table border='1' width='90%' style='margin-top:8px' cellpadding='0' >";
                                      $r_tc.= "<tr>";
                                      $r_tc.= "<td style=bold><b>B.<b></td>";
                                      $r_tc.= "<td style=bold><b>Mechanical Properties</b></td>";
                                      /* $r_tc.= "<td style=bold><b>".$ckey."</b></td>";
                                      $r_tc.= "<td style=bold><b>".$ckey."</b></td>"; */

                                      $r_tc.= "<td style=bold><b>Observed Value</b></td>";
                                      $r_tc.= "<td style=bold><b>Observed Value</b></td>";

                                      $r_tc.= "</tr>";
                                      $r_tc.= "<tr>";
                                      $r_tc.= "<td></td>";
                                      $r_tc.= "<td style='vertical-align:top;'>Size (Qty)</td>";
                                      $r_tc.= "<td style='vertical-align:top'>Uts (Kgf/mm2) <br>(Test Method 1608:2022) </td>";
                                      $r_tc.= "<td style='vertical-align:top'>% Elongation on 100 mm <br>(Test Method 1608:2022) </td>";
                                      $r_tc.= "</tr>";
                                      $count_n=0;
                                      if(is_array($cvalue))
                                      {
                                        foreach($cvalue AS $cckey => $ccvalue)
                                        {
                                          foreach($wo_size AS $s_key => $s_value)
                                          {

                                            if($s_key == $ccvalue)
                                            {
                                              //echo "here";
                                              $f_size = $s_value;
                                            }
                                          }

                                          foreach($wo_qty AS $s_key => $s_value)
                                          {
                                            if($s_key == $ccvalue)
                                            {

                                              $f_qty = $s_value;
                                            }
                                          }
                                          foreach($wo_uts_min AS $s_key => $s_value)
                                          {
                                            if($s_key == $ccvalue)
                                            {
                                              $f_uts_min = $s_value;
                                            }
                                          }
                                          foreach($wo_uts_max AS $s_key => $s_value)
                                          {
                                            if($s_key == $ccvalue)
                                            {
                                              $f_uts_max = $s_value;
                                            }
                                          }
                                          foreach($wo_elog_min AS $s_key => $s_value)
                                          {
                                            if($s_key == $ccvalue)
                                            {
                                              $f_elog_min = $s_value;
                                            }
                                          }
                                          foreach($wo_elog_max AS $s_key => $s_value)
                                          {
                                            if($s_key == $ccvalue)
                                            {
                                              $f_elog_max = $s_value;
                                            }
                                          }
                                            if($f_size > 12)
                                            {
                                              $f_size.= " TH";
                                            }
                                            else
                                            {
                                              $f_size.= " MM";
                                            }
                                            $count_n++;
                                            $r_tc.= "<tr>";
                                            $r_tc.= "<td>".$count_n."</td>";
                                            $r_tc.= "<td>".$f_size."(".$f_qty." Kgs)</td>";
                                            $r_tc.= "<td>".$f_uts_min." - ".$f_uts_max."</td>";
                                            $r_tc.= "<td>".$f_elog_min." - ".$f_elog_max."</td>";
                                            $r_tc.= "</tr>";
                                        }
                                      }
                                      else
                                      {
                                        foreach($wo_size AS $s_key => $s_value)
                                        {
                                          if($s_key == $cvalue)
                                          {
                                            $f_size = $s_value;
                                          }
                                        }
                                        foreach($wo_qty AS $s_key => $s_value)
                                        {
                                          if($s_key == $cvalue)
                                          {
                                            $f_qty = $s_value;
                                          }
                                        }
                                        foreach($wo_uts_min AS $s_key => $s_value)
                                        {
                                          if($s_key == $cvalue)
                                          {
                                            $f_uts_min = $s_value;
                                          }
                                        }
                                        foreach($wo_uts_max AS $s_key => $s_value)
                                        {
                                          if($s_key == $cvalue)
                                          {
                                            $f_uts_max = $s_value;
                                          }
                                        }
                                        foreach($wo_elog_min AS $s_key => $s_value)
                                        {
                                          if($s_key == $cvalue)
                                          {
                                            $f_elog_min = $s_value;
                                          }
                                        }
                                        foreach($wo_elog_max AS $s_key => $s_value)
                                        {
                                          if($s_key == $cvalue)
                                          {
                                            $f_elog_max = $s_value;
                                          }
                                        }
                                                if($f_size > 12)
                                          {
                                            $f_size.= " TH";
                                          }

                                          else
                                          {
                                            $f_size.= " MM";
                                          }
                                        $count_n++;
                                        $r_tc.= "<tr>";
                                        $r_tc.= "<td>".$count_n."</td>";
                                        $r_tc.= "<td>".$f_size."(".$f_qty." Kgs)</td>";
                                        $r_tc.= "<td>".$f_uts_min." - ".$f_uts_max."</td>";
                                        $r_tc.= "<td>".$f_elog_min." - ".$f_elog_max."</td>";
                                        $r_tc.= "</tr>";
                                      }
                                      $r_tc.="</table>";
                                      $r_tc.="<table>";
                                      $r_tc.="<tr><td style=bold>";
                                      $r_tc.= "For,<br>";
                                      $r_tc.= "<b>SUPER METAL INDUSTRIES<br>";
                                      $r_tc.= "<br><br>";
                                      $r_tc.= "QUALITY CHECKING</b></td></tr>";
                                      $r_tc.= "<br><br><br><br><br>";
                                      $r_tc.="</table>";
                                      if($break < count($compo_uni))
                                      {
                                        $r_tc.="<table>";
                                        $r_tc.="<tr><td>";
                                        $r_tc.="<br>&nbsp;</td></tr>";
                                        $r_tc.="</table>";
                                        $r_tc.="</div>";
                                        $break ++;
                                      }
                                      //tc table formatting end
                                        $final_tc = $r_tc;
                                        $tempr_tc = $r_tc;
                            }//end foreach of wo_com
                      }//end if of tc function
                      //tc function end

//print_r($final_tc);
                      //packing function start
                      if (in_array($value,$pack_list))
                      {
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
                                line-height:100%;
                                }
                                </style>

                  <?php
                                //packing list data formatting
                                $pack_hed1 = "";
                                $pack_hed1.= "<table style='font-size: 10.5pt;' width='100%'>";

                                $pack_hed1.= "<tr>";
                                $pack_hed1.= "<td>";
                                $pack_hed1.= "</td>";
                                $pack_hed1.= "<td align='center' style='font-size:18px' >";
                                $pack_hed1.= "<b>Packing List</b>";
                                //$pack_hed1.= "<br>";
                                $pack_hed1.= "</td>";
                                //$pack_hed1.= "<td>";
                                //$pack_hed1.= "</td>";
                                $pack_hed1.= "</tr>";


                                $pack_hed1.= "<tr>";
                                $pack_hed1.= "<td>";
                                $pack_hed1.= "</td>";
                                $pack_hed1.= "<td>";
                                $pack_hed1.= "</td>";
                                $pack_hed1.= "<td align='right'>";
                                $pack_hed1.= "<b>Date:".date("d-m-Y", strtotime($date))."</b><br><br>";
                                $pack_hed1.= "</td>";
                                $pack_hed1.= "</tr>";
                                $pack_hed1.= "<tr>";
                                $pack_hed1.= "<td>";
                                $pack_hed1.= "</td>";
                                $pack_hed1.= "<td align='center'>";
                                $pack_hed1.= "<b>M/s. ".$p_name."</b>";
                                //$pack_hed1.= "<br>";
                                $pack_hed1.= "</td>";
                                //$pack_hed1.= "<td>";
                                //$pack_hed1.= "</td>";
                                $pack_hed1.= "</tr>";
                                $pack_hed1.= "<tr>";
                                $pack_hed1.= "<td align='left'>";
                                $pack_hed1.= "<b>Invoice No."."SMI/".$value."/".$year."</b>";
                                $pack_hed1.= "</td>";
                                $pack_hed1.= "<td>";
                                $pack_hed1.= "</td>";
                                $pack_hed1.= "<td align='left'>";
                                $pack_hed1.= "<b>&nbsp;&nbsp;Booking:".$booking."</b>";
                                $pack_hed1.= "</td>";
                                $pack_hed1.= "</tr>";
                                $pack_hed1.= "</table>";
                                $final_total = 0;  //final total of all sales order
                                $final_bun = 0;//total bundle
                                $j=0;
                                //print_r($so_uni);
                                foreach($so_uni AS $sokey => $sovalue)//for each sales order wise fetching data
                                {

                                      $sub_nw_total = 0; // sales order wise net_weight total
                                      $sub_gw_total = 0; //sales order wise gross_weight total
                                      ///$pack_hed1.= "<br>";
                                      $pack_hed1.= "<div>";
                                      $pack_hed1.= "<table style='font-size: 10pt; border:1px solid black;' width='100%' cellspadding='0'>";
                                      $pack_hed1.="<tr>";
                                      $pack_hed1.= "<td style='border:1px solid black;' valign='top' align='center'><b>WO_NO</b></td>";
                                      $pack_hed1.= "<td style='border:1px solid black;' valign='top' align='center'><b>GRADE</b></td>";
                                      $pack_hed1.= "<td style='border:1px solid black;'  valign='top' align='center'><b>SIZE</b></td>";
                                      $pack_hed1.= "<td style='border:1px solid black;'  valign='top' align='center'><b>RATE</b></td>";
                                      $pack_hed1.="</tr>";
                                      $pack_hed1.= "</table>";
                                      $pack_hed1.= "</div>";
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
                                      $pack_hed1.= "<div>";
                                      $pack_hed1.= "<table style='font-size: 10pt; border:1px solid black;' width='100%'  cellspadding='0'>";
                                      $pack_hed1.="<tr>";
                                      $pack_hed1.= "<td width='98' style='border:1px solid black;'valign='top' align='center'><b>".$combined_wo."</b></td>";
                                      $pack_hed1.= "<td width='95' style='border:1px solid black; 'valign='top' align='center' ><b>".$compo_so."</b></td>";
                                      $pack_hed1.= "<td width='60' style='border:1px solid black;'  valign='top' align='center'><b>".$size_so."</b></td>";
                                      $pack_hed1.= "<td width='75' style='border:1px solid black;'  valign='top' align='center'><b>".$rate_so."+GST</b></td>";
                                      $pack_hed1.="</tr>";
                                      $pack_hed1.= "</table>";
                                      $pack_hed1.= "</div>";
                                      $pack_hed1.= "<div>";
                                      $pack_hed1.= "<table style='font-size: 12pt; border:1px solid black;' width='100%'  cellspadding='0'>";
                                      $pack_hed1.="<tr>";
                                      $pack_hed1.= "<th width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>B.No</b></th>";
                                      $pack_hed1.= "<th width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>Actual<br>Size</b></th>";
                                      $pack_hed1.= "<th  width='60px' style='border:1px solid black;' align='center' valign='top' rowspan='2'><b>Net<br>WT</b>&nbsp;&nbsp;</th>";
                                      $pack_hed1.= "<th  width='60px' style='border:1px solid black;' align='center' valign='top' rowspan='2'><b>Gross<br>WT</b></th>";
                                      $pack_hed1.= "<th  width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>Elong</b></th>";
                                      $pack_hed1.= "<th  width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>UTS</b></th>";
                                      $pack_hed1.="</tr>";
                                      $pack_hed1.= "</table>";
                                      $pack_hed1.= "</div>";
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
                                                              $pack_hed1.= "<div>";
                                                              $pack_hed1.= "<table style='font-size: 11pt; border:1px solid black; ' width='100%' cellspadding='0'>";
                                                              $pack_hed1.="<tr>";
                                                              $pack_hed1.="<th width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>&nbsp;&nbsp;&nbsp;".$bun_sno."&nbsp;&nbsp;</b></th>";
                                                              $bun_sno++;
                                                              $pack_hed1.="<th width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>".$utsarray[$ukey]->f_size."&nbsp;</b></th>";
                                                              $pack_hed1.="<th width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>".$utsarray[$ukey]->net_wt."&nbsp;</b></th>";
                                                              $pack_hed1.="<th width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>".$utsarray[$ukey]->gross_weight."</b></th>";
                                                              $pack_hed1.="<th width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>".$utsarray[$ukey]->max_elog."&nbsp;</b></th>";
                                                              $pack_hed1.="<th width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>".$utsarray[$ukey]->uts."&nbsp;</b></th>";
                                                              $pack_hed1.="</tr>";
                                                              $pack_hed1.= "</table>";
                                                              $pack_hed1.= "</div>";
                                                              $sub_nw_total += $utsarray[$ukey]->net_wt;
                                                              $sub_gw_total += $utsarray[$ukey]->gross_weight;


                                                        }
                                                        else
                                                        {
                                                              $pack_hed1.= "<div>";
                                                              $pack_hed1.= "<table style='font-size: 11pt; border:1px solid black;' width='100%' cellspadding='0'>";
                                                              $pack_hed1.="<tr>";
                                                              $pack_hed1.="<th width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>&nbsp;&nbsp;&nbsp;".$bun_sno."&nbsp;&nbsp;</b></th>";
                                                              $bun_sno++;
                                                              $pack_hed1.="<th width='60px' style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>".$utsarray[$ukey]->f_size."&nbsp;</b></th>";
                                                              $pack_hed1.="<th width='60px'style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>".$utsarray[$ukey]->net_wt."&nbsp;</b></th>";
                                                              $pack_hed1.="<th width='60px'style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>".$utsarray[$ukey]->gross_weight."</b></th>";
                                                              $pack_hed1.="<th width='60px'style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>".$utsarray[$ukey]->max_elog."&nbsp;</b></th>";
                                                              $pack_hed1.="<th width='60px'style='border:1px solid black;' rowspan='2' align='center' valign='top'><b>".$utsarray[$ukey]->uts."&nbsp;</b></th>";
                                                              $pack_hed1.="</tr>";
                                                              $pack_hed1.= "</table>";
                                                              $pack_hed1.= "</div>";
                                                              $sub_nw_total +=$utsarray[$ukey]->net_wt;
                                                              $sub_gw_total += $utsarray[$ukey]->gross_weight;

                                                        }

                                                    }
                                                }
                                          }

                                      }
                                      $pack_hed1.= "<div>";
                                      $pack_hed1.= "<table style='font-size: 11pt; border:1px solid black;' width='100%' cellspadding='0'>";
                                      $pack_hed1.="<tr>";
                                      $pack_hed1.= "<th width='60px'  style='border:1px solid black;'rowspan='2' align='left' valign='top'><center>Total<br><b>".($bun_sno - 1) ."</b></center></th>";
                                      $pack_hed1.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'><b></b></th>";
                                      $pack_hed1.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'><b>".$sub_nw_total."</b></th>";
                                      $pack_hed1.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'><b>".$sub_gw_total."</b></th>";
                                      $pack_hed1.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'><b></b></th>";
                                      $pack_hed1.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'><b></b></th>";
                                      $final_total +=$sub_nw_total;
                                      $final_totaln +=$sub_gw_total;
                                      $final_bun +=($bun_sno - 1);
                                      $pack_hed1.="</tr>";
                                      $pack_hed1.= "</table>";
                                      $pack_hed1.= "</div>";
                                      //$pack_hed1.= "</div>";
                                      $j++;
                            }
                            ///$pack_hed1.= "<br>";
                            $pack_hed1.= "<br><table style='font-size: 11pt; border:1px solid black;' width='100%' cellspadding='0'>";
                            $pack_hed1.="<tr>";
                            $pack_hed1.= "<th width='60px' style='border:1px solid black;' align='center' valign='top' rowspan='2'><b>Final<br><center>$final_bun</center></b></td>";
                            $pack_hed1.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'><b></b></th>";
                            $pack_hed1.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'><b>".$final_total."</b></th>";
                            $pack_hed1.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'><b>".$final_totaln."</b></th>";
                            $pack_hed1.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'><b></b></th>";
                            $pack_hed1.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'><b></b></th>";
                            $pack_hed1.="</tr>";
                            $pack_hed1.= "</table>";
                            ///$pack_hed1.= "<br>";
                            //$final_pack = "";
                            $final_pack = $pack_hed1;
                      }
                      //packing function end

                      //nagashree 220921: adding row to transporter list
						if(in_array($value, $transporter_list))
						{
						  $pdf_generate_flag = 1;
							$inv_data= DB::table('invoice_det')
										->where('inv_no','=',$value)
										->orderBy('invoice_det.id','desc')
										->get();
						   $sun__env_data= DB::table('sundry_debtors')
											->where('party_name','=',$inv_data[0]->party_name)
											->get();

						  $inv_no=$inv_data[0]->inv_no;
						  $ebn_no = $inv_data[0]->ebn;
						  $F_paid=$inv_data[0]->Frieght_paid;
						  $party_name=$inv_data[0]->party_name;
						  $Booking=$inv_data[0]->booking;
						  $Bundle=$inv_data[0]->total_bundle;
						  $final_qty=$inv_data[0]->final_qty;
						  $item_compo=$inv_data[0]->compo;
						  $ph_no=$sun__env_data[0]->Mobile;
						  $item_trim=substr($item_compo,0,4);
						  //will be stored for trans_head
						  $transporter_name_for_list = $inv_data[0]->transport; 
						  $date_for_list  = $inv_data[0]->date;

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
						  $trans_body.= "<td width='60px' style='border:1px solid black;' align='center' valign='top' rowspan='2'><center>Sr No</center></td>";
						  $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'>$value</td>";
						  $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'>$ebn_no</td>";
						  $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'>$party_name</td>";
						  $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'>$Booking</td>";
						  $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'>$Bundle</td>";
						  $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'>$final_qty</td>";
						  $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'>$item_compo_final</b></td>";
						  $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'>$ph_no</td>";
						  $trans_body.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' rowspan='2'>$F_paid</td>";
						  $trans_body.="</tr>";
						  $trans_body.="</table>";
                      }

                      //envelope  function start
                      if (in_array($value,$envelop))
                      {
                        $pdf_generate_flag = 1;
                          $inv_data= DB::table('invoice_det')
                                      ->where('inv_no','=',$value)
                                      ->orderBy('invoice_det.id','desc')
                                      ->get();
                         $sun__env_data= DB::table('sundry_debtors')
                                          ->where('party_name','=',$inv_data[0]->party_name)
                                          ->get();

                        $inv_no=$inv_data[0]->inv_no;
                        $ebn_no = $inv_data[0]->ebn;
                        $F_paid=$inv_data[0]->Frieght_paid;
                        $party_name=$inv_data[0]->party_name;
                        $Booking=$inv_data[0]->booking;
                        $Bundle=$inv_data[0]->total_bundle;
                        $final_qty=$inv_data[0]->final_qty;
                        $item_compo=$inv_data[0]->compo;
                        $ph_no=$sun_data[0]->Mobile;
                        $item_trim=substr($item_compo,0,4);

                        $newinvoiceitem = $inv_data[0]->size;

                        if($item_trim=="CuZn")
                         {
                              //code changed by anjali omkar:25/02/2022:SMI-97 : starts here
                              if (strpos($newinvoiceitem , 'X') !== false)
                              {
                                $item_compo_final = "Brass strip";

                              }
                              else
                              {
                                $item_compo_final = "Brass Wire";

                              } //code changed by anjali omkar:25/02/2022:SMI-97 :ends here

                              //$item_compo_final="Brass Wire"; //old code commented by anjali omkar:25/02/2022:SMI-97
                         }
                       elseif($item_trim=="CuSn")
                         {
                           // $item_compo_final="Pb Wire";
                           if (strpos($newinvoiceitem , 'X') !== false)
                           {
                             $item_compo_final = "Pb strip";

                           }
                           else
                           {
                             $item_compo_final = "Pb Wire";

                           }
                         }
                       elseif($item_trim=="CuSi")
                         {
                          if (strpos($newinvoiceitem , 'X') !== false)
                          {
                            $item_compo_final = "Silicon Bronze strip";

                          }
                          else
                          {
                            $item_compo_final = "Silicon Bronze Wire";

                          }
                           //$item_compo_final="Silicon Bronze Wire";
                         }
                       elseif($item_trim=="Copp")
                         {
                           //$item_compo_final="Copper wire";
                           if (strpos($newinvoiceitem , 'X') !== false)
                           {
                             $item_compo_final = "Copper strip";

                           }
                           else
                           {
                             $item_compo_final = "Copper Wire";

                           }
                            //$item_compo_final="Silicon Bronze Wire";

                         }
                      else
                        {
                          $item_compo_final="";
                        }

                  //formatting for envelope start
                  $contain="";
                                     $contain="<font size='20px'><b>To,</b>";
                                    if($F_paid > 0 && $fetched_PaidType !='To_Pay')
                                    {
                                      $contain.="
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                &nbsp;&nbsp;&nbsp;<b>Paid: ".$F_paid;
                                    }
                                    else
                                    {
                                      $contain.="
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                &nbsp;&nbsp;&nbsp;<b>To Pay: ".$F_paid;
                                    }

                                    $contain.="</b>
                                    <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Invoice No : "."SMI/".$value."/".$year."
                                    <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>EWB No : ".$ebn_no."
                                    <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Party Name: ".$party_name."
                                    <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Booking: ".$Booking."
                                    <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Bundle: ".$Bundle."
                                    <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Net Weight: ".$final_qty."
                                    <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Item: ".$item_compo_final."
                                    <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Mobile Number: ".$ph_no."</b></font>";
                                    $final_env=$contain;
                              //data formatting end

                      }//end envelope function

                  //pdf generatting start
                    $m = new Merger();//new class of merger for merging multiple pdf

                    if($main == 'Email')
                    {
                        $view = view('invoice.invoice')->with(compact('final_tc','finalpdf1','finalpdf2','finalpdf3','final_pack'));
                        $html = $view->render();//getting data of invoice and tc from view
                    }
                    else
                    {
                        $view = view('invoice.invoice')->with(compact('final_tc','finalpdf1','finalpdf2','finalpdf3','final_pack','final_env'));
                        $html .= $view->render();//getting data of invoice and tc from view

                    }

                    $pdf = PDF::loadHTML($html);//load data of invoice and tc into pdf
                    $sheet = $pdf->setPaper('c','A4','','','19.5','14');//paper size for invoice and tc
                    $m->addRaw($pdf->stream());//add data of invoice and tc into pdf
                    $final_inv_no.= $value;
                    if($pdf_generate_flag == 1)
                    { // if($pdf_generate_flag == 1) starts
                      //ob_start();
                      //ob_clean();
                      $public_path = public_path();
                      $filepath    = $public_path.'\Upload\invoice'.$value.'.pdf';

                     // file_put_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice'.$value.'.pdf',$m->merge());
                     file_put_contents($filepath , $m->merge());

                     if($main == 'Email')
                      {

                        //getting file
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
                        $file    = $public_path.'\Upload\invoice'.$value.'.pdf';

                       // $file = 'C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice'.$value.'.pdf';
                        $data=array(
                          'to_email'=>$sun_email_id,
                          'messages'=>$comment,
                          'subject'=>$subject,
                          'a_file'=>$file
                        );
                        if($text_inv_no == '' && $tc == '' && $pack_list == '')
                        {
                          echo "<script>alert('Please select any invoice number')
                                        window.location.replace('/invoice/list');
                                </script>";
                        }
                        else
                        {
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
                        }

                        //print_r($email[0]->email_id);
                      //  echo "<script>window.location.replace('/invoice/list')</script>";

                      }
                      //echo "<script>alert('$value')</script>";
                      //putting file into given path
                      if($main == 'generate pdf')
                      {
                        //file_put_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice'.$final_inv_no.'.pdf', $m->merge());
                        //getting file
                        //nagashree $content .= file_get_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice'.$value.'.pdf');
                        //$content .= file_get_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice'.$value.'.pdf');

                        //echo 'in';exit;
                        $public_path = public_path();
                        $filepath    = $public_path.'\Upload\invoice'.$value.'.pdf';

                        $content.= file_get_contents($filepath);


                        ///$temp_content = file_get_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice'.$value.'.pdf');
                        ///$content = $content.$temp_content;

                        ///$munk->addFromFile('C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice'.$value.'.pdf');

                      }

                    } // if($pdf_generate_flag == 1) ends

                  } //endforeach

                        if($main == "generate transporter list")
		                    {
                          $pdf_generate_flag = 1;
                          $temp_arr = $request->textalltrans;
                          $count = count($temp_arr);
                          $finaltrans = '';
                          $html = '';

                          for($i=0; $i<$count; $i++){
                              $where_arr[$i] = '	inv_no  ='.$temp_arr[$i];
                          }

                          $fetch_distinct_transport_qry_txt = "SELECT DISTINCT transport FROM `invoice_det` WHERE ".implode(" or ",$where_arr);
                          $distinct_transport_data = DB::select(DB::raw($fetch_distinct_transport_qry_txt));

                         
                        
                         
                           $finaltrans = '';

                          foreach ($distinct_transport_data as $key => $tvalue)
                          {
                            $temp_transport = $distinct_transport_data[$key]->transport;                                                       
                            

                            $trans_head = ""; 
                            $finaltrans.= "<table style='font-size: 10.5pt;' width='100%'>";
                            $finaltrans.= "<tr>";
                            $finaltrans.= "<td>";
                            $finaltrans.= "</td>";
                            $finaltrans.= "<td>";
                            $finaltrans.= "</td>";
                            $finaltrans.= "<td align='right'>";
                            $finaltrans.= "<b>Date:".date("d-m-Y");
                            $finaltrans.= "</td>";
                            $finaltrans.= "</tr>";
                            $finaltrans.= "<tr>";
                            $finaltrans.= "<td align='center'>";
                            $finaltrans.= "<b>From: M/s. SUPER METAL INDUSTRIES </b>";
                            $finaltrans.= "</td>";
                            $finaltrans.= "<td>";
                            $finaltrans.= "</td>";
                            $finaltrans.= "<td>";
                            $finaltrans.= "</td>";
                            $finaltrans.= "</tr>";
                            $finaltrans.= "<tr>";
                            $finaltrans.= "<td align='center'>";
                            $finaltrans.= "<b>To:&nbsp; &nbsp;".$temp_transport."</b>";
                            $finaltrans.= "</td>";
                            $html.= "<td>";
                            $finaltrans.= "</td>";
                            $finaltrans.= "<td>";
                            $finaltrans.= "</td>";
                            $finaltrans.= "</tr>";
                            $finaltrans.= "</table>";

                            $finaltrans.= "<table style='font-size:12px;page-break-after:always;width:100%' border='1' cellspacing='0' cellpadding='5'>";
                            $finaltrans.="<thead><tr>";
                            $finaltrans.= "<th width='60px' style='border:1px solid black;' align='center' valign='top'><b><center>Sr No.</center></b></th>";
                            $finaltrans.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' ><b></b>Inv No</b></th>";
                            $finaltrans.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top'><b>EWB No</b></th>";
                            $finaltrans.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top'><b>Party Name</b></th>";
                            $finaltrans.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' ><b>Booking</b></th>";
                            $finaltrans.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top'><b>No. Of Bundles</b></th>";
                            $finaltrans.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' ><b>Net Weight</b></th>";
                            $finaltrans.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top'><b>Item</b></th>";
                            $finaltrans.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top' ><b>Mobile Number</b></th>";
                            $finaltrans.= "<th width='60px'  style='border:1px solid black;' align='center' valign='top'><b>Paid Value</b></th>";
                            $finaltrans.="</tr></thead>";
                            //  $trans_head.= "</table>";
  
                          //$finaltrans.= $trans_head;

                         
                          $SrNo = 0;
                          foreach ($temp_arr as $value) 
                          {
                            
                              $trans_body = '';                       
                           
                            $inv_data= DB::table('invoice_det')
                            ->where('inv_no', $value)
                            ->orderBy('invoice_det.id','desc')
                            ->get();
                            $transporter_name_for_list = $inv_data[0]->transport; 

                            if($temp_transport == $transporter_name_for_list)
                            {
                              $SrNo++; 
                                  $transporter_name_for_list = $inv_data[0]->transport; 
                                  $date_for_list  = $inv_data[0]->date;                              
                    
                                  $sun__env_data= DB::table('sundry_debtors')
                                          ->where('party_name',$inv_data[0]->party_name)
                                          ->get();

                                  $inv_no = $inv_data[0]->inv_no;
                                  $ebn_no = $inv_data[0]->ebn;
                                  $F_paid = $inv_data[0]->Frieght_paid;
                                  $party_name = $inv_data[0]->party_name;
                                  $Booking    = $inv_data[0]->booking;
                                  $Bundle     = $inv_data[0]->total_bundle;
                                  $final_qty  = $inv_data[0]->final_qty;
                                  $item_compo = $inv_data[0]->compo;
                                  $ph_no      = $sun__env_data[0]->Mobile;
                                  $item_trim  = substr($item_compo,0,4);
                                    //will be stored for trans_head
                                    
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

                                    //  $trans_body.= "<table style='font-size: 10.5pt;' width='100%'>";
                                    $finaltrans.="<tbody><tr>";
                                    $finaltrans.= "<td width='60px' style='border:1px solid black;' align='center' valign='top'><center>".$SrNo."</center></td>";
                                    $finaltrans.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >".$value."</td>";
                                    $finaltrans.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >".$ebn_no."</td>";
                                    $finaltrans.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top'>".$party_name."</td>";
                                    $finaltrans.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >".$Booking."</td>";
                                    $finaltrans.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >".$Bundle."</td>";
                                    $finaltrans.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >".$final_qty."</td>";
                                    $finaltrans.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >".$item_compo_final."</td>";
                                    $finaltrans.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >".$ph_no."</td>";
                                    $finaltrans.= "<td width='60px'  style='border:1px solid black;' align='center' valign='top' >".$F_paid."</td>";
                                    $finaltrans.="</tr></tbody>";
                                                                            

                            }   
                           
                            //$finaltrans.= $trans_body;
                           
                          }
                          $finaltrans.="</table>";
                          
                        }
                        //echo $finaltrans; exit;
                          //$finaltrans = $trans_head.$trans_body; exit;
		                        //echo "<script>alert('select data')</script>";
		                        $m = new Merger();//new class of merger for merging multiple pdf
		                        $view = view('invoice.invoice')->with(compact('finaltrans'));
		                        $html = $view->render();//getting data of invoice and tc from view
		                        $pdf = PDF::loadHTML($html);//load data of invoice and tc into pdf
		                        $sheet = $pdf->setPaper('c','A4','','','19.5','14');//paper size for invoice and tc
		                        $m->addRaw($pdf->stream());//add data of invoice and tc into pdf

                            
                            
                            file_put_contents($public_path.'\Upload\transporter.pdf',$m->merge());
		                        $content .= file_get_contents($public_path.'\Upload\transporter.pdf');
                             
		                        /*file_put_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\transporter.pdf',$m->merge());
		                        $content .= file_get_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\transporter.pdf');*/
		                        $filename = 'print.pdf';
		                        return response()->make($content, 200, ['Content-Type' => 'application/pdf',
		                        'Content-Disposition' => 'inline; filename="'. $filename.'"']);

                          

              }

                  if($text_inv_no == '' && $tc == '' && $pack_list == '' && $envelop == '')
                  {
                    echo "<script>alert('Please select any invoice number')
                                  window.location.replace('/invoice/list');
                          </script>";
                  }
                  else
                  {
                    if($main == 'generate pdf')
                    {
                      //file_put_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\print.pdf',$content);
                      $filename = 'print.pdf';
                      return response()->make($content, 200, ['Content-Type' => 'application/pdf',
                      'Content-Disposition' => 'inline; filename="'. $filename.'"']);
                    }
                  }
                  echo "<script>window.location.replace('/invoice/list');</script>";
          } //end ok if
} //end else inv list

    } //end function

//==================================================================================================================================

//==================================================================================================================================

}//end controller
