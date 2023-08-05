<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use iio\libmergepdf\Merger;
use App\Http\Controllers\Controller;
use App\Notifications\CustomEmail;
use DateTime;
use DateTimezone;
use Mail;
use Auth;
use Excel;
use PDF;
use Dompdf\Dompdf;
use Response;
include 'PHPExcel\Classes\PHPExcel\PHPExcel_IOFactory.php';
/*
        This controller is created for Annealing entry and showing record
        the functionality of this page are:

        - entry record of Annealing of material
        -datewise showing Annealing record
        -annealing Profile Detail

      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries*/

class paymentController extends Controller
{
  //==========================================================================================================

  public function payment_trs(request $request)
  {
     $sundry_data = DB::table('sundry_debtors')
    ->leftjoin('invoice_det', 'sundry_debtors.party_name', '=', 'invoice_det.party_name')
    ->where('payment_status', '!=' , 'received')
    ->select('sundry_debtors.id' ,'sundry_debtors.party_name', 'invoice_det.party_name') 
    ->groupby('sundry_debtors.party_name')
    ->get();

     if($request->isMethod('get'))
     {          
          $posted_party_id = '';   
          $pending_bill_no = '-1';
          $sale_amt_arr    = '';
          $flag = 0;
          $date_arr = '';
          return view('payment.payment_trs', compact('sundry_data', 'posted_party_id', 'pending_bill_no' , 'sale_amt_arr' , 'flag' , 'date_arr'));
     }
     else
     {  
         $main = $request->submit;
         $flag = 1;  

          if($main == 'Save')
          {
                  $posted_party_id        = $request->partycmb;
                  $party_data = DB::table('sundry_debtors')  
                                ->where('id', $posted_party_id) 
                                ->get();

                  $NoOfPaymentDays = $party_data[0]->NoOfPaymentDays;   
                  
                  if($NoOfPaymentDays <= 0)
                  {
                    $NoOfPaymentDays = 15;
                  }

                  $file = Input::file('file');
                  $uploadname = $_FILES["file"]["name"];
                  $uploadtmp  = $_FILES["file"]["tmp_name"];
                  $uploadtype = $_FILES["file"]["type"];     
                  move_uploaded_file($uploadtmp,"Upload/pay_xls/$uploadname");
                  $uploadname = $_FILES["file"]["name"];
                  
                  //fetching uploaded file data
                  $inputFileName=public_path().'/Upload/pay_xls/'.$uploadname;

                  //  Read excel file
                  try
                  {
                    $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
                    $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                    $objReader->setReadDataOnly(true);
                    $objPHPExcel = $objReader->load($inputFileName);
                    $objWorksheet = $objPHPExcel->getActiveSheet();
                  }
                  catch(Exception $e)
                  {
                    die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
                  }

                  $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
                  $arrayCount = count($allDataInSheet); // Here get total count of row in that Excel sheet

                  $header_row_number = 0;
                  $valid_headers = 0;
                  for($i=2;$i<=$arrayCount;$i++)
                        {
                          if($allDataInSheet[$i]["A"] == 'Date')
                          {
                            $header_row_number = $i;
                          } 
                        }

                      $data_row =  $header_row_number + 1;
              
                  if(($allDataInSheet[$header_row_number]["A"] == '' || $allDataInSheet[$header_row_number]["B"] ==''  || $allDataInSheet[$header_row_number]["D"] == '' || $allDataInSheet[$header_row_number]["E"] == ''  || $allDataInSheet[$header_row_number]["F"] == '' || $allDataInSheet[$header_row_number]["G"] == ''  || $allDataInSheet[$header_row_number]["H"] == '') )
                      {
                        $this->fun_formaterror();
                      }
                  
                  if(($allDataInSheet[$header_row_number]["A"] != 'Date' || $allDataInSheet[$header_row_number]["B"] !='Particulars'  ||  $allDataInSheet[$header_row_number]["D"] != 'Vch Type' ||  $allDataInSheet[$header_row_number]["E"] != 'Vch No.' ||  $allDataInSheet[$header_row_number]["F"] != 'Debit' ||  $allDataInSheet[$header_row_number]["G"] != 'Credit'  ||  $allDataInSheet[$header_row_number]["H"] != 'Balance'  ) )
                      {
                        $this->fun_formaterror();
                      }   
                  else{
                        $valid_headers = 1;
                      }     

                
                      $closing_balance_row_number = 0;
                      
                      //-----------------fetch opening balance------------------------
                      $opening_balance = $allDataInSheet[$data_row]["F"];

                      for($i=2;$i<=$arrayCount;$i++)
                          {
                            if($allDataInSheet[$i]["C"] == 'Closing Balance')
                            {
                              $closing_balance_row_number = $i;
                            } 
                          } 
                          
                        
                    //------------------fetch closing balance-------------------------

                      $closing_balance = $allDataInSheet[$closing_balance_row_number]["G"];    
                    
                      $rowno_arr = array();

                      for($i=$data_row;$i<=$arrayCount;$i++)
                          {
                            if($allDataInSheet[$i]["D"] == 'Sale - GST')
                            {
                              array_push($rowno_arr, $i);
                            } 
                          }   

                        $MAxSalesRowNo = count($rowno_arr);  
                
                        $last_Sales_GST_row_No = $rowno_arr[$MAxSalesRowNo-1] ;
                      
                        $sale_amt_arr = array();
                        $date_arr     = array();
                        $bill_arr     = array();
                      
                      for($i = $last_Sales_GST_row_No ; $i >= $data_row+1 ; $i--)
                          {
                            $voucher_type = $allDataInSheet[$i]["D"];  
                            $temp_date    = $allDataInSheet[$i]["A"];
                            $voucher_no   =  $allDataInSheet[$i]["E"];
                            $voucher_arr  = explode("/", $voucher_no);
                            if($voucher_type == 'Sale - GST')
                              {
                                  $stringDate       = \PHPExcel_Style_NumberFormat::toFormattedString($temp_date, 'YYYY-MM-DD');                      
                                  $date             = new DateTime($stringDate);//print_r($date);echo '---';
                                  //$date->modify('+2 week');
                                  $date->modify('+'.$NoOfPaymentDays.' day');
                                  $limit_date       = $date->format('Y-m-d');// echo '<br><br>';
                                  
                                  $today = date("Y-m-d");
                                  $today_time = strtotime($today);

                                  $converted_limit_date =  strtotime($limit_date); 

                                  if($today_time > $converted_limit_date)
                                  {
                                    $amount_tobe_paid = (float)$allDataInSheet[$i]["F"];                      
                                    //array_push($sale_amt_arr, $amount_tobe_paid);                      
                                    $bill_no = $voucher_arr[1];
                                    $bill_arr[$bill_no] =   $amount_tobe_paid;
                                    $date_arr[$bill_no] =   $limit_date;
                                  }
                                  else
                                  {
                                    $amount_tobe_paid = (float)$allDataInSheet[$i]["F"];  
                                    $closing_balance = $closing_balance - $amount_tobe_paid;
                                  }
                              
                              }
                          }      

                          $counter = 1;

                          $pending_bill_no = array();

                          //echo '$closing_balance'.$closing_balance;echo '<br>'; echo '<br>'; echo '<br>';
                          $remaining_balance = 0; $final_amount_tobe_paid = 0; $current_balance = 0;
                        foreach($bill_arr as $key=>$value)
                          {
                          
                            if($counter == 1)  
                            {                   
                            
                                $current_balance = $closing_balance;
                                if((int)$closing_balance > (int)$value)
                                  {
                                    $remaining_balance =  $current_balance - $value;
                                    array_push($pending_bill_no , $key);
                                    $sale_amt_arr[$key] = round($value , 2);
                                    
                                  }
                                else
                                  {
                                
                                    $remaining_balance = 0;
                                    $final_amount_tobe_paid = $value -  $current_balance;
                                    array_push($pending_bill_no , $key);
                                    $sale_amt_arr[$key] =  round($final_amount_tobe_paid , 2);
                                  }  
                            }
                            else
                            {
                                  if($remaining_balance > 0)
                                  {
                                    
                                    $current_balance = $remaining_balance;
                                    $difference = (float)$value - (float)$remaining_balance;
                                    if($difference <= 5)
                                  // if((float)$remaining_balance > (float)$value)
                                      {
                                        //echo 'yes';
                                        $remaining_balance =  $current_balance - $value;
                                        array_push($pending_bill_no , $key);
                                        $sale_amt_arr[$key] = round($value , 2);
                                      }
                                    else
                                      {
                                        $remaining_balance = 0;
                                        $final_amount_tobe_paid = $value -  $current_balance;   
                                        array_push($pending_bill_no , $key);
                                        $sale_amt_arr[$key] = round($final_amount_tobe_paid , 2);                            
                                        break;                       
                                      }          
                                  }        
                                              
                            }
                            
                            $counter++;
                          }
            
                    
                    //    
                    sort($pending_bill_no);

                    //===================================generate pdf to send to client=======================================

                    $CurrentYrRef = date('Y');
                    $NextYrRef    = date('Y' , strtotime('+1  year'));
                    $MonthNo      = date('n');
                    $PrevYrRef    = date('Y' , strtotime('-1  year'));

                    if($MonthNo >= 4)
                      {
                        $YrRef = substr($CurrentYrRef,2,2).'_'.substr($NextYrRef,2,2);
                      }
                    else
                      {
                        $YrRef = substr($PrevYrRef,2,2).'_'.substr($CurrentYrRef,2,2);
                      }
                   
                    
                    $temppath = \Config::get('globals.public_path');
                    $src = $temppath.'/images/super-metal-industries-logo.png';


                    $payment_ovrdw = '';

                    $payment_ovrdw.= "<table width='100%' style='font-size: 10pt; solid black;border-collapse:collapse;'>

            				<tr>
            					<td width='3%' rowspan='2'><img src='.$src.'></td>
            					<td valign='top' style='border:1px solid black;' bgcolor='gray'><center>Company Name</center></td>
            					<td></td>
            					<td valign='top' style='border:1px solid black;' bgcolor='gray'><center>Yr Ref:".$YrRef."</center></td>
            				</tr>
            				<tr>

            					<td valign='top' style='border:1px solid black;'><center><b>".$party_data[0]->party_name."</b></center></td>
            					<td></td>
            					<td valign='top' style='border:1px solid black;'>Date : ".date('d-M-Y')."</td>
            				</tr>
            			</table>
            			<table width='100%' style='font-size: 11pt; solid black;border-collapse:collapse;'>
            				<tr>
            					<td width='40%'>Super Metal Industries</td>
            				</tr>
            				<tr>
            					<td>B-114/115, Akshar Industrial Park, Vasna Charcharvadi, Sarkhej-Bavla Rd </td>
            				</tr>
            				<tr>
            					<td>Ahmedabad,Gujarat</td>
            				</tr>
            				<tr>
            					<td>India-382213<br>Phone1 :(+91)9979447790 <br>Phone2 : (+91)8866902281<br></td>
            				</tr>
            			</table><br><br>";

                  if($flag > 0)
                  {
                    
                    $payment_ovrdw.="<table width='100%' style='font-size: 10pt; ' border='1' cellspacing='0' cellpadding='5'>
                    <thead>
                        <tr>
                            <th style='width:50px;'>Bill.No</th>
                            <th style='width:100px'>Due Date</th>
                            <th style='width:150px;text-align:right'>Amount To be Paid(INR)</th>
                            
                        </tr>
                    </thead>
                    <tbody>";

                    $total_amount_tobe_paid = 0;

                    foreach($pending_bill_no as $k=>$v)
                        {
                              foreach( $sale_amt_arr as $billno => $billamt)
                              {
                                      foreach($date_arr as $dkey => $dvalue)
                                      {
                                            if($v == $billno && $v == $dkey)
                                            {      
                                              
                                              $date1   = date_create($dvalue);
                                              $date2   = date_create(date('Y-m-d'));
                                              $diff    = date_diff($date1,$date2);
                                              $delay   = $diff->format("%R%a days");
                                              $span    = $diff->format("%R%a");
                                              $intspan = (int)$span;

                                              if($intspan <= 5)
                                              $color = 'background:yellow';
                                              else if($intspan >= 6 && $intspan < 10)
                                              $color = 'background:orange';
                                              else if($intspan >= 10)
                                              $color = 'background:red';
                                              else
                                              $color = 'background:green'; 

                                              $payment_ovrdw.="<tr>";
                                              $payment_ovrdw.="<td style=".$color.">".$v."</td>";
                                              $payment_ovrdw.="<td>".date('d-m-Y' , strtotime($dvalue))."   (delayed by ".abs($delay)." days)</td>";  
                                              $payment_ovrdw.="<td style='text-align:right'>".number_format( $billamt, 2)."</td>";                                            
                                              $payment_ovrdw.="</tr>";

                                              $total_amount_tobe_paid = $total_amount_tobe_paid + $billamt ;
                                            }
                                      }  
                              }
                        }  
                        
                        $payment_ovrdw.="<tr><td colspan='2' style='text-align:right;font-weight:bold'>Total Amount To be Paid</td><td style='text-align:right;font-weight:bold'>".number_format( $total_amount_tobe_paid, 2)."</td></tr>";
                        $payment_ovrdw.="</></table>";

                        $payment_ovrdw.="<div style='position: fixed;bottom: 0cm;left: 0cm; right: 0cm;
                        height: 2cm; text-align: center; line-height: 1.5cm;'>
              _______________________________________________________________________________________________<br><center><i>www.supermetalind.com</i></center>
              </div>";

                  }  

                  $m = new Merger();//new class of merger for merging multiple pdf
                  $html = '';
                  error_reporting(0);
                  $view = view('DispatchMail.payment_overdue')->with(compact('payment_ovrdw'));//data pass to view for invoice and tc
                  $html.= $view->render();
                  $pdf = PDF::loadHTML($html);
                  $sheet = $pdf->setPaper('c','A4','','','5','5');
                  $m->addRaw($pdf->stream());
                  ob_start();
                  ob_clean();

                  $public_path = public_path();

                  $filepath    = $public_path.'\Upload\pay_xls\PO_'.$YrRef.'_'.$party_data[0]->party_name.'.pdf';
                  // file_put_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\Quote\Quote_'.$q_no.'.pdf', $m->merge());
                  file_put_contents($filepath, $m->merge());

                  //getting file
                   $content = file_get_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\Quote\Quote_'.$q_no.'.pdf');
                  $content = file_get_contents($filepath);

                  //open pdf
                 // return Response::make($content, 200, array('content-type'=>'application/pdf'));
                  //return \App::make('redirect')->back();

                //  echo $payment_ovrdw; exit;
                    //=====================================pdf code ends here=================================================
                  

                    //=====================================Send mail to client================================================

                           //  $myemailid = 'officialanjaliomkar2016@gmail.com';

                            $comment = "Dear Madam/Sir,<br>";
                            $comment.= "Payment for following transactions is due from your side.<br><br> ";
                            $comment.= "<table border='1'><thead><tr><th>Trs.No</th><th>Amount To be Paid</th></tr></thead><tbody>";
                              foreach($pending_bill_no as $k=>$v)
                                {
                                  foreach( $sale_amt_arr as $billno => $billamt)
                                  {
                                    if($v == $billno){
                                      $comment.="<tr><td>".$v."</td><td>". $billamt."</td></tr>";
                                    }
                                    
                                  }
                                
                                }
                            $comment.= "</tbody></table>";

                            $comment.="<br><br>Note:- This reminder mail is being sent automatically.";

                            //echo $comment; exit;

                              
                            $subject = "Payment Overdue Reminder";
                            //	$headers = "From: crmteam.smi@gmail.com" . "\r\n";
                            //  $file = 'C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice'.$key1.'.pdf';
                            $headers = "From: info@supermetalind.com" . "\r\n";
                              $data=array(
                                'to_email'=>'info@supermetalind.com',
                                'messages'=>$comment,
                                'subject'=>$subject,
                                'a_file'=>$filepath
                              );


                              try {
                                Mail::send('DispatchMail.post_mail_body',$data,function($message) use ($data)
                                {
                                
                                  $message->to('info@supermetalind.com');
                                  $message->subject($data['subject']);                
                                  $message->from('info@supermetalind.com');
                                  $message->attach($data['a_file']);
                                });
                              } catch (\Exception $e) {
                                echo"<script>alert('SMTP error')</script>";
                              }   
                              echo "<script>alert('Email sent successfully to  party for pending bills');</script>";
                              //echo "<script>window.location.replace('/payment')</script>"; 

                              $posted_party_id = '';   
                              $pending_bill_no = '-1';
                              $sale_amt_arr    = '';
                              $flag = 0;
                              $date_arr = '';
                              return view('payment.payment_trs', compact('sundry_data', 'posted_party_id', 'pending_bill_no' , 'sale_amt_arr' , 'flag' , 'date_arr'));
                      //Save button code ends here
             ////=========================================================================================================         

          }    
          else
          {
             // view pending bills code starts here

             $posted_party_id        = $request->partycmb;
             $party_data = DB::table('sundry_debtors')  
                           ->where('id', $posted_party_id) 
                           ->get();

             $NoOfPaymentDays = $party_data[0]->NoOfPaymentDays;   
             
             if($NoOfPaymentDays <= 0)
             {
               $NoOfPaymentDays = 15;
             }

             $file = Input::file('file');
             $uploadname = $_FILES["file"]["name"];
             $uploadtmp  = $_FILES["file"]["tmp_name"];
             $uploadtype = $_FILES["file"]["type"];  
             
             
            
             if(!file_exists('Upload/temp_xls'))
              {
                mkdir('Upload/temp_xls', 0777, true);
              }
            else
              {
                $files = glob('Upload/temp_xls/*'); // get all file names
                    foreach($files as $file){ // iterate files
                      if(is_file($file)) {
                        unlink($file); // delete file
                      }
                    }
              }  
             move_uploaded_file($uploadtmp,"Upload/temp_xls/$uploadname");
             $uploadname = $_FILES["file"]["name"];
             
             //fetching uploaded file data
             $inputFileName=public_path().'/Upload/temp_xls/'.$uploadname;

             //  Read excel file
             try
             {
               $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
               $objReader = PHPExcel_IOFactory::createReader($inputFileType);
               $objReader->setReadDataOnly(true);
               $objPHPExcel = $objReader->load($inputFileName);
               $objWorksheet = $objPHPExcel->getActiveSheet();
             }
             catch(Exception $e)
             {
               die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
             }

             $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
             $arrayCount = count($allDataInSheet); // Here get total count of row in that Excel sheet

             $header_row_number = 0;
             $valid_headers = 0;
             for($i=2;$i<=$arrayCount;$i++)
                   {
                     if($allDataInSheet[$i]["A"] == 'Date')
                     {
                       $header_row_number = $i;
                     } 
                   }

                 $data_row =  $header_row_number + 1;
         
             if(($allDataInSheet[$header_row_number]["A"] == '' || $allDataInSheet[$header_row_number]["B"] ==''  || $allDataInSheet[$header_row_number]["D"] == '' || $allDataInSheet[$header_row_number]["E"] == ''  || $allDataInSheet[$header_row_number]["F"] == '' || $allDataInSheet[$header_row_number]["G"] == ''  || $allDataInSheet[$header_row_number]["H"] == '') )
                 {
                   $this->fun_formaterror();
                 }
             
             if(($allDataInSheet[$header_row_number]["A"] != 'Date' || $allDataInSheet[$header_row_number]["B"] !='Particulars'  ||  $allDataInSheet[$header_row_number]["D"] != 'Vch Type' ||  $allDataInSheet[$header_row_number]["E"] != 'Vch No.' ||  $allDataInSheet[$header_row_number]["F"] != 'Debit' ||  $allDataInSheet[$header_row_number]["G"] != 'Credit'  ||  $allDataInSheet[$header_row_number]["H"] != 'Balance'  ) )
                 {
                   $this->fun_formaterror();
                 }   
             else{
                   $valid_headers = 1;
                 }     

           
                 $closing_balance_row_number = 0;
                 
                 //-----------------fetch opening balance------------------------
                 $opening_balance = $allDataInSheet[$data_row]["F"];

                 for($i=2;$i<=$arrayCount;$i++)
                     {
                       if($allDataInSheet[$i]["C"] == 'Closing Balance')
                       {
                         $closing_balance_row_number = $i;
                       } 
                     } 
                     
                   
               //------------------fetch closing balance-------------------------

                 $closing_balance = $allDataInSheet[$closing_balance_row_number]["G"];    
               
                 $rowno_arr = array();

                 for($i=$data_row;$i<=$arrayCount;$i++)
                     {
                       if($allDataInSheet[$i]["D"] == 'Sale - GST')
                       {
                         array_push($rowno_arr, $i);
                       } 
                     }   

                   $MAxSalesRowNo = count($rowno_arr);  
           
                   $last_Sales_GST_row_No = $rowno_arr[$MAxSalesRowNo-1] ;
                 
                   $sale_amt_arr = array();
                   $date_arr     = array();
                   $bill_arr     = array();
                 
                 for($i = $last_Sales_GST_row_No ; $i >= $data_row+1 ; $i--)
                     {
                       $voucher_type = $allDataInSheet[$i]["D"];  
                       $temp_date    = $allDataInSheet[$i]["A"];
                       $voucher_no   =  $allDataInSheet[$i]["E"];
                       $voucher_arr  = explode("/", $voucher_no);
                       if($voucher_type == 'Sale - GST')
                         {
                             $stringDate       = \PHPExcel_Style_NumberFormat::toFormattedString($temp_date, 'YYYY-MM-DD');                      
                             $date             = new DateTime($stringDate);//print_r($date);echo '---';
                             //$date->modify('+2 week');
                             $date->modify('+'.$NoOfPaymentDays.' day');
                             $limit_date       = $date->format('Y-m-d'); //echo '<br><br>';
                             
                             $today = date("Y-m-d");
                             $today_time = strtotime($today);

                             $converted_limit_date =  strtotime($limit_date); 

                             if($today_time > $converted_limit_date)
                             {
                               $amount_tobe_paid = (float)$allDataInSheet[$i]["F"];                      
                               //array_push($sale_amt_arr, $amount_tobe_paid);                      
                               $bill_no = $voucher_arr[1];
                               $bill_arr[$bill_no] =   $amount_tobe_paid;
                               $date_arr[$bill_no] =   $limit_date;
                             }
                             else
                             {
                               $amount_tobe_paid = (float)$allDataInSheet[$i]["F"];  
                               $closing_balance = $closing_balance - $amount_tobe_paid;
                             }
                         
                         }
                     }      

                     $counter = 1;

                     $pending_bill_no = array();
                     $pending_bill_date = array();

                    // print_r($date_arr); exit;

                     //echo '$closing_balance'.$closing_balance;echo '<br>'; echo '<br>'; echo '<br>';
                     $remaining_balance = 0; $final_amount_tobe_paid = 0; $current_balance = 0;
                   foreach($bill_arr as $key=>$value)
                     {
                     
                       if($counter == 1)  
                       {                   
                       
                           $current_balance = $closing_balance;
                           if((int)$closing_balance > (int)$value)
                             {
                               $remaining_balance =  $current_balance - $value;
                               array_push($pending_bill_no , $key);
                               $sale_amt_arr[$key] = round($value , 2);
                               
                             }
                           else
                             {
                           
                               $remaining_balance = 0;
                               $final_amount_tobe_paid = $value -  $current_balance;
                               array_push($pending_bill_no , $key);
                               $sale_amt_arr[$key] =  round($final_amount_tobe_paid , 2);
                             }  
                       }
                       else
                       {
                             if($remaining_balance > 0)
                             {
                               
                               $current_balance = $remaining_balance;
                               $difference = (float)$value - (float)$remaining_balance;
                               if($difference <= 5)
                             // if((float)$remaining_balance > (float)$value)
                                 {
                                   //echo 'yes';
                                   $remaining_balance =  $current_balance - $value;
                                   array_push($pending_bill_no , $key);
                                   $sale_amt_arr[$key] = round($value , 2);
                                 }
                               else
                                 {
                                   $remaining_balance = 0;
                                   $final_amount_tobe_paid = $value -  $current_balance;   
                                   array_push($pending_bill_no , $key);
                                   $sale_amt_arr[$key] = round($final_amount_tobe_paid , 2);                            
                                   break;                       
                                 }          
                             }        
                                         
                       }
                       
                       $counter++;
                     }
       
               
               //    
               sort($pending_bill_no);

              // print_r($pending_bill_no); exit;

              
              
               return view('payment.payment_trs', compact('date_arr','sundry_data', 'posted_party_id', 'pending_bill_no' , 'sale_amt_arr' , 'flag'));

             // code of view pending bill ends here
          }           
     }
  }


//================================================================================================================
  public function fun_formaterror()
  {
    return redirect()->back()->with('success','Invalid Excel Format');
  }
//================================================================================================================
public function view_pendingbills()
{

}
  
} 
