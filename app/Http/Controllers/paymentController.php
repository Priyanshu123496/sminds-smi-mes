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

include 'PHPExcel/Classes/PHPExcel/PHPExcel_IOFactory.php';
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

  public function payment_trs(request $request) // for payment overdue 
  {
     $sundry_data = DB::table('sundry_debtors')
   // ->leftjoin('invoice_det', 'sundry_debtors.party_name', '=', 'invoice_det.party_name')
   // ->where('payment_status', '!=' , 'received')
   // ->select('sundry_debtors.id' ,'sundry_debtors.party_name', 'invoice_det.party_name')
   // ->groupby('sundry_debtors.party_name')
    ->get();

     if($request->isMethod('get'))
     {
          $posted_party_id = '';
          $pending_bill_no = '-1';
          $sale_amt_arr    = '';
          $flag = 0;
          $date_arr = '';
          $pname = '';
          return view('payment.payment_trs', compact('pname','sundry_data', 'posted_party_id', 'pending_bill_no' , 'sale_amt_arr' , 'flag' , 'date_arr'));
     }
     else
     {
         $main = $request->submit;
         $flag = 1;

         $pname = $request->p_name;

         
          if($main == 'Send Mail')
          {
                  $posted_party_id  = $request->partycmb;
                  $party_data = DB::table('sundry_debtors')
                                ->where('id', $posted_party_id)
                                ->get();

                  $temp_party_name = trim($party_data[0]->party_name);

                  $filepath    = $party_data[0]->PO_filepath;
                  // file_put_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\Quote\Quote_'.$q_no.'.pdf', $m->merge());
                  //file_put_contents($filepath, $m->merge());                 

                  $new_pending_bill_arr = DB::table('pending_bills_temp')
                                          ->where('party_id', $posted_party_id)
                                          ->orderby('id', 'desc')
                                          ->get();

                                         // print_r($new_pending_bill_arr);exit;
                    //=====================================Send mail to client================================================

                    if(count($new_pending_bill_arr) > 0)
                          {
                            $comment = "Dear Madam/Sir,<br>";
                            $comment.= "Payment for following transactions is due from your side.<br>";
                            $comment.= "We request you to make payment immediately.<br><br>";
                           

                            $comment.= "<table border='1' cellpadding='3'><thead><tr><th>Bill No.</th><th>Amount To be Paid(IN INR)</th></tr></thead><tbody>";

                            $total = 0;

                            
                            foreach ($new_pending_bill_arr as $key=>$value)
                                {
                                  
                                  $temp_amount = $new_pending_bill_arr[$key]->amount;
                                  $comment.="<tr><td>".$new_pending_bill_arr[$key]->bill_no."</td><td style='text-align:right'>".number_format( $new_pending_bill_arr[$key]->amount , 2)."</td></tr>";
                                  $total  = (float)$total + (float)$temp_amount;
                                }
                                $comment.="<tr><td style='text-align:right;font-weight:bold'>Total Amount To be Paid</td><td style='text-align:right;font-weight:bold'>".number_format($total , 2)."</td></tr>";
                              
                            $comment.= "</tbody></table><br>";

                            $comment.= "Please find the account ledger for your reference.<br> ";

                            $comment.= "For any queries , please contact us at below mentioned contact.<br>";
                            $comment.= "Best Regards, <br> Accounts Team <br> Super Metal Industries<br><br>";
                          
                            $comment.= "Company website : www.supermetalind.com<br>";
                            $comment.= "Contact : +91 9979447790 <br>";

                            //echo $comment; exit;


                            $subject = "Payment Overdue Reminder";

                            $party_email_id = $party_data[0]->email_id ;
                          
                            $headers = "From: info@supermetalind.com" . "\r\n";
                              $data=array(
                                'to_email'=>$party_email_id,
                                'messages'=>$comment,
                                'subject'=>$subject,
                                'a_file'=>$filepath
                              );

                              $mail_Sent = 1;

                              try {
                                Mail::send('DispatchMail.post_mail_body',$data,function($message) use ($data)
                                {

                                  $message->to($data['to_email']);
                                  $message->subject($data['subject']);
                                  $message->from('info@supermetalind.com');
                                  $message->attach($data['a_file']);
                                 
                                });
                              } catch (\Exception $e) {
                                
                                $mail_Sent = 0;
                                echo '<script>alert("Something went wrong!")</script>';
                               // echo $e->getMessage(); 
                              }

                              if($mail_Sent == 1)
                              {
                                echo '<script>alert("Mail sent successfully to client!")</script>';
                              }

                          }  
                          else
                          {
                            echo '<script>alert("No Pending bills found for selected party!");</script>';
                          }
                           
                             

                              $posted_party_id = '';
                              $pending_bill_no = '-1';
                              $sale_amt_arr    = '';
                              $flag = 0;
                              $date_arr = '';
                              $pname='';
                              //return \App::make('redirect')->back();
                              return view('payment.payment_trs', compact('pname' , 'sundry_data', 'posted_party_id', 'pending_bill_no' , 'sale_amt_arr' , 'flag' , 'date_arr'));
                      //Save button code ends here
             ////=========================================================================================================

          }
          else if($main ==  'View Pending Bills')
          {
             // view pending bills code starts here

             //dd($request);
             $posted_party_id  = $request->partycmb;
             $party_data = DB::table('sundry_debtors')
                           ->where('id', $posted_party_id)
                           ->get();


             $NoOfPaymentDays = $party_data[0]->NoOfPaymentDays;

             if($NoOfPaymentDays <= 0)
             {
               $NoOfPaymentDays = 15;
             }

           //  echo $NoOfPaymentDays  ; exit;

             $file = Input::file('file');
             $uploadname = $_FILES["file"]["name"];
             $uploadtmp  = $_FILES["file"]["tmp_name"];
             $uploadtype = $_FILES["file"]["type"];
           //  copy($_FILES['file']['tmp_name'], "Upload/pay_xls/$uploadname");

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
             $fetched_party_name =  trim(strtoupper($party_data[0]->party_name)) ; echo '<br>';
             $excel_party_name = trim(strtoupper($allDataInSheet[6]["A"]));
              $invalid_data=0;

             // exit;
             if($fetched_party_name != $excel_party_name)
             {
                
                 $invalid_data = 1;                
                 echo '<script>window.close();alert("Selected party name and excel file party name are not matching");</script>';
                 
             }
             else
             {

             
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
                 $span_row_number = $header_row_number - 1;

                 //fetch date span text
                 $span_text = $allDataInSheet[$span_row_number]["A"]; 

             if(($allDataInSheet[$header_row_number]["A"] == '' || $allDataInSheet[$header_row_number]["B"] ==''  || $allDataInSheet[$header_row_number]["D"] == '' || $allDataInSheet[$header_row_number]["E"] == ''  || $allDataInSheet[$header_row_number]["F"] == '' || $allDataInSheet[$header_row_number]["G"] == ''  || $allDataInSheet[$header_row_number]["H"] == '') )
                 {
                     $invalid_data = 1;
                   //$this->fun_formaterror();
                   echo '<script>alert("Please enter all headings(A-H columns in excel sheet);");window.close();</script>';
                 }

             if(($allDataInSheet[$header_row_number]["A"] != 'Date' || $allDataInSheet[$header_row_number]["B"] !='Particulars'  ||  $allDataInSheet[$header_row_number]["D"] != 'Vch Type' ||  $allDataInSheet[$header_row_number]["E"] != 'Vch No.' ||  $allDataInSheet[$header_row_number]["F"] != 'Debit' ||  $allDataInSheet[$header_row_number]["G"] != 'Credit'  ||  $allDataInSheet[$header_row_number]["H"] != 'Balance'  ) )
                 {
                     $invalid_data = 1;
                   //$this->fun_formaterror();
                   echo '<script>alert("Please enter all headings(A-H columns in excel sheet);");window.close();</script>';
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
                   $voucher_no_arr = array();

                 //fetching PENDING OVERDUE BILLS here
                 for($i = $last_Sales_GST_row_No ; $i >= $data_row+1 ; $i--)
                     {
                       $voucher_type = $allDataInSheet[$i]["D"];
                       $temp_date    = $allDataInSheet[$i]["A"];
                       $voucher_no   =  $allDataInSheet[$i]["E"];
                       $voucher_arr  = explode("/", $voucher_no);
                       if($voucher_type == 'Sale - GST' )
                         {
                             $stringDate       = \PHPExcel_Style_NumberFormat::toFormattedString($temp_date, 'YYYY-MM-DD');
                             $date             = new DateTime($stringDate);//print_r($date);echo '---';
                             //$date->modify('+2 week');
                             $date->modify('+'.$NoOfPaymentDays.' day');
                             $limit_date       = $date->format('Y-m-d');

                            $today = date("Y-m-d"); 
                            $amount_tobe_paid = (float)$allDataInSheet[$i]["F"];
                                                      

                             if($today > $limit_date )
                             {
                               $bill_no = $voucher_arr[1];
                               $bill_arr[$bill_no] =   $amount_tobe_paid;
                               $date_arr[$bill_no] =   $limit_date;
                               $voucher_no_arr[$bill_no]= $voucher_no;
                               $main_remaining_balance = $closing_balance - $amount_tobe_paid;
                             }
                            // else
                             {
                               $amount_tobe_paid = (float)$allDataInSheet[$i]["F"];
                               $main_remaining_balance = $closing_balance - $amount_tobe_paid;
                               $closing_balance = $closing_balance - $amount_tobe_paid; 
                             }  
                            

                             if($main_remaining_balance <=0 )
                              {
                                break;
                              } 

                         }
                         
                     }

                     //=======================================================================================

                     $counter = 1;

                     $pending_bill_no = array();
                     $new_pending_bill_arr = array();

                    // print_r($closing_balance);

                    // print_r($bill_arr); 
                    // echo count($bill_arr);
                    // exit;

                    

                            //echo '$closing_balance'.$closing_balance;echo '<br>'; echo '<br>'; echo '<br>';
                            //Assign amounts to be paid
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

                                      $new_pending_bill_arr[$key]['bill_no'] = $key;
                                      $new_pending_bill_arr[$key]['amount']  = round($value , 2);
                                      $new_pending_bill_arr[$key]['limit_date'] = $date_arr[$key];
                                      $new_pending_bill_arr[$key]['voucher_no'] = $voucher_no_arr[$key];

                                    }
                                  else
                                    {

                                      $remaining_balance = 0;
                                      $final_amount_tobe_paid = $value -  $current_balance;
                                      array_push($pending_bill_no , $key);
                                      $sale_amt_arr[$key] =  round($final_amount_tobe_paid , 2);

                                      $new_pending_bill_arr[$key]['bill_no'] = $key;
                                      $new_pending_bill_arr[$key]['amount']  = round($final_amount_tobe_paid , 2);
                                      $new_pending_bill_arr[$key]['limit_date'] = $date_arr[$key];
                                      $new_pending_bill_arr[$key]['voucher_no'] = $voucher_no_arr[$key];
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

                                          $new_pending_bill_arr[$key]['bill_no'] = $key;
                                          $new_pending_bill_arr[$key]['amount']  = round($value , 2);
                                          $new_pending_bill_arr[$key]['limit_date'] = $date_arr[$key];
                                          $new_pending_bill_arr[$key]['voucher_no'] = $voucher_no_arr[$key];

                                        }
                                      else
                                        {
                                          $remaining_balance = 0;
                                          $final_amount_tobe_paid = $value -  $current_balance;
                                          array_push($pending_bill_no , $key);
                                          $sale_amt_arr[$key] = round($final_amount_tobe_paid , 2);

                                          $new_pending_bill_arr[$key]['bill_no'] = $key;
                                          $new_pending_bill_arr[$key]['amount']  = round($final_amount_tobe_paid , 2);
                                          $new_pending_bill_arr[$key]['limit_date'] = $date_arr[$key];
                                          $new_pending_bill_arr[$key]['voucher_no'] = $voucher_no_arr[$key];

                                          break;
                                        }
                                    }

                              }

                              $counter++;
                            }


                      //
                      sort($pending_bill_no);

                      //echo 'hi';
                     // print_r($pending_bill_no);  echo '<br>' ; //exit;

                     // echo count($pending_bill_no);
                    // exit;

                    if(count($pending_bill_no) <= 0)
                    {
                      echo '<script>alert("No Overdue bills found for selected party");window.close();</script>';
                    }
                    else
                    {
                      //print_r($new_pending_bill_arr);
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

                      $payment_ovrdw.= "
                      <table width='100%' style='font-size:10px;; solid black;border-collapse:collapse;' align='center' >
                        <tr>
                          <td  style='text-align:center;font-size:15px'>Super Metal Industries</td>
                        </tr>
                        <tr>
                          <td style='text-align:center'>B114/115, AKSHAR INDUSTRIAL PARK </td>
                        </tr>
                        <tr>
                          <td style='text-align:center'>SARKHEJ BAVLA ROAD </td>
                        </tr>
                        <tr>
                          <td style='text-align:center'>AVASNA CHARCHARWADI</td>
                        </tr>
                        <tr>
                        <td style='text-align:center'><u>Contact : 9727593917</u>
                        </td>
                      </tr>
                      </table><br>";

                      $payment_ovrdw.="<table width='100%' style='font-size:10px; solid black;border-collapse:collapse;' align='center' >
                        <tr>
                          <td  style='text-align:center;font-size:14px'>".$party_data[0]->party_name."</td>
                        </tr>
                        <tr>
                        <td  style='text-align:center'>Ledger Account</td>
                      </tr>
                        <tr>
                          <td style='text-align:center;'>".$party_data[0]->Address."</td>
                        </tr>
                        <tr>
                        <td style='text-align:center;'>".$party_data[0]->city."</td>
                      </tr>

                      </table>";

                      $payment_ovrdw.="<p align='center' style='font-size:10px'>".$span_text."</p>"; 

                        // exit;
                    if($flag > 0)
                    {

                      $payment_ovrdw.="<table class='table' cellspacing='0' align='center' style='font-size:10px;' border='1'>
                      <thead>
                          <tr>
                              <th style='text-align:center'>Date</th>
                              <th colspan='2' style='text-align:center'>Particulars</th>
                              <th style='text-align:center'>Vch Type</th>

                              <th style='text-align:center'>Vch No</th>
                              <th style='text-align:right'>Debit</th>
                              <th style='text-align:right'>Credit</th>
                              <th style='text-align:right'>Balance</th>
                              <th style='text-align:center'>Payment Overdue By</th>


                          </tr>
                      </thead>
                      <tbody>";

                      $total_amount_tobe_paid = 0;

                      for($i = $data_row ; $i<= $arrayCount-3 ; $i++)
                          {

                            $stringDate            =  \PHPExcel_Style_NumberFormat::toFormattedString($allDataInSheet[$i]["A"], 'YYYY-MM-DD');

                            $voucher_type = $allDataInSheet[$i]["D"];

                            $formatted_date = date('d-M-Y' , strtotime($stringDate));


                            //////
                            $color = "background:white;padding-left:5px;";

                            if($voucher_type == 'Sale - GST')
                            {
                                  $voucher_arr           =  explode("/", $allDataInSheet[$i]["E"]);
                                  $modified_voucher_no   =  $voucher_arr[1];
                                  foreach($new_pending_bill_arr as $key=> $value)
                                  {
                                    if((int)$modified_voucher_no == (int)$key)
                                      {
                                        $date1   = date_create($new_pending_bill_arr[$key]['limit_date']);
                                        $date2   = date_create(date('Y-m-d'));
                                        $diff    = date_diff($date1,$date2);
                                        $delay   = $diff->format("%R%a days");
                                        $span    = $diff->format("%R%a");
                                        $intspan = (int)$span;

                                        if($intspan <= 5)
                                                    {
                                                      $color = 'background:yellow;padding-left:5px';
                                                    }
                                        else if($intspan >= 6 && $intspan < 10)
                                                    {
                                                      $color = 'background:orange;padding-left:5px';
                                                    }
                                        else if($intspan >= 10)
                                                    {
                                                      $color = 'background:red;padding-left:5px';
                                                    }
                                        else
                                            {
                                              $color = 'background:green;padding-left:5px';
                                            }


                                      }
                                  }
                            }
                            else
                            {
                              $modified_voucher_no = 0;
                            }
                     //////

                          $payment_ovrdw.="<tr>";
                          $payment_ovrdw.="<td style='".$color."'>".$formatted_date."</td>";
                          $payment_ovrdw.="<td style='".$color."'>".$allDataInSheet[$i]["B"]."</td>";
                          $payment_ovrdw.="<td style='".$color."'>".$allDataInSheet[$i]["C"]."</td>";
                          $payment_ovrdw.="<td style='".$color."'>".$allDataInSheet[$i]["D"]."</td>";
                          $payment_ovrdw.="<td style='".$color."'>".$allDataInSheet[$i]["E"]."</td>";
                          $payment_ovrdw.="<td style='".$color.";text-align:right'>".$allDataInSheet[$i]["F"]."</td>";
                          if($voucher_type == 'Sale - GST')
                          {

                            $payment_ovrdw.="<td style='".$color.";text-align:right'>".$allDataInSheet[$i]["G"]."</td>";
                          }
                          else
                          {
                            $payment_ovrdw.="<td style='".$color.";text-align:right'>".$allDataInSheet[$i]["G"]."</td>";
                          }


                          $payment_ovrdw.="<td style='".$color.";text-align:right'>".$allDataInSheet[$i]["H"]."</td>";


                          if($voucher_type == 'Sale - GST')
                          {
                                $voucher_arr           =  explode("/", $allDataInSheet[$i]["E"]);
                                $modified_voucher_no   =  $voucher_arr[1];

                           $payment_ovrdw.="<td style='font-weight:bold;padding-left:5px'>";
                              foreach($new_pending_bill_arr as $key=> $value)
                              {
                                if((int)$modified_voucher_no == (int)$key)
                                  {
                                    $date1   = date_create($new_pending_bill_arr[$key]['limit_date']);
                                    $date2   = date_create(date('Y-m-d'));
                                    $diff    = date_diff($date1,$date2);
                                    $delay   = $diff->format("%R%a days");
                                    $span    = $diff->format("%R%a");
                                    $intspan = (int)$span;

                                    $payment_ovrdw.= date('d-m-Y' , strtotime($new_pending_bill_arr[$key]['limit_date']))."   ( ".abs($delay)." days)" ;
                                  }

                                }
                                $payment_ovrdw.="</td>";

                          }
                          else
                          {
                                $payment_ovrdw.="<td style='".$color."'></td>";
                          }


                          $payment_ovrdw.="</tr>";
                        }

                         $subtotalrow = $arrayCount-2;


                          //================================================== appending last three rows ====================================================

                        for($i = $subtotalrow ; $i<= $arrayCount ; $i++)
                          {
                            $payment_ovrdw.="<tr>";
                            if($i == $subtotalrow)
                            {
                                  if($i == $arrayCount)
                                  {
                                    $fontwt = 'font-weight:bold;';
                                  }
                                  else
                                  {
                                    $fontwt ='font-weight:200';
                                  }

                                  $payment_ovrdw.="<td colspan='6' style='text-align:right;".$fontwt.";padding-left:5px'>".$allDataInSheet[$i]["A"]."</td>";
                                  $payment_ovrdw.="<td style='".$fontwt.";padding-left:5px;text-align:right'>".$allDataInSheet[$i]["G"]."</td>";
                                  $payment_ovrdw.="<td style='padding-left:5px;text-align:right'>".$allDataInSheet[$i]["H"]."</td><td></td>";

                            }
                            else if($i == $arrayCount)
                            {
                                  if($i == $arrayCount)
                                  {
                                    $fontwt = 'font-weight:bold;';
                                  }
                                  else
                                  {
                                    $fontwt ='font-weight:200';
                                  }

                                  $payment_ovrdw.="<td colspan='5'>";
                                  $payment_ovrdw.="<td  style='text-align:right;".$fontwt.";padding-left:5px;'>".$allDataInSheet[$i]["A"]."</td>";
                                  $payment_ovrdw.="<td style='".$fontwt.";padding-left:5px;text-align:right'>".$allDataInSheet[$i]["G"]."</td>";
                                  $payment_ovrdw.="<td style='padding-left:5px;'>".$allDataInSheet[$i]["H"]."</td><td></td>";

                            }
                            else //if($i == $subtotalrow + 1)
                            {
                                  $payment_ovrdw.="<td style='padding-left:5px'>".$allDataInSheet[$i]["A"]."</td>";
                                  $payment_ovrdw.="<td style='padding-left:5px'>".$allDataInSheet[$i]["B"]."</td>";
                                  $payment_ovrdw.="<td style='font-weight:bold'>".$allDataInSheet[$i]["C"]."</td>";
                                  $payment_ovrdw.="<td style='padding-left:5px'>".$allDataInSheet[$i]["D"]."</td>";
                                  $payment_ovrdw.="<td style='padding-left:5px'>".$allDataInSheet[$i]["E"]."</td>";
                                  $payment_ovrdw.="<td style='padding-left:5px;text-align:right'>".$allDataInSheet[$i]["F"]."</td>";
                                  $payment_ovrdw.="<td style='padding-left:5px;text-align:right'>".$allDataInSheet[$i]["G"]."</td>";
                                  $payment_ovrdw.="<td style='padding-left:5px;text-align:right'>".$allDataInSheet[$i]["H"]."</td><td></td>";
                            }


                            $payment_ovrdw.="</tr>";
                           }
                          //================================================== appending last three rows====================================================

                        $payment_ovrdw.="</tbody></table><br><br>";
                      }

                      $payment_ovrdw.="<p style='font-size:10px;'>* Please refer color codes of cells for span.</p>";
                      $payment_ovrdw.="<table border='1' cellspacing='0' cellpadding='3' style='font-size:10px;margin-left:30%' ><tr><th>Color</th><th>Overdue by(days)</th></tr";
                      $payment_ovrdw.="<tr><td style='background:yellow'></td><td>1-5</td></tr>";
                      $payment_ovrdw.="<tr><td style='background:orange'></td><td>6-9</td></tr>";
                      $payment_ovrdw.="<tr><td style='background:red'></td><td>10 & Above</td></tr>";
                      $payment_ovrdw.="</table>";

                      DB::table('pending_bills_temp')->where('party_id', '=', $posted_party_id)->delete();

                      //echo '<br>' ;print_r($new_pending_bill_arr); exit;

                      foreach ($new_pending_bill_arr as $key=>$value)
                      {                   
                    
                          $bill_no = $new_pending_bill_arr[$key]['voucher_no'];
                          $amount  = $new_pending_bill_arr[$key]['amount'];                 
                          
                          DB::insert('insert into pending_bills_temp (party_id,bill_no,amount)
                                      values(?,?,?)',[$posted_party_id , $bill_no , $amount ]);
                      }

                      // echo $payment_ovrdw; exit;

                 
                  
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

                      $temp_party_name = trim($party_data[0]->party_name);

                      $print_date = date('yyyy_mm_dd'); 

                      $filepath    = $public_path.'\Upload\pay_xls\PO_'.$YrRef.'_'.$temp_party_name.'_'.$print_date.'.pdf';

                      //Update latest file path in database
                 
                      DB::table('sundry_debtors') 
                      ->where('id',$posted_party_id)
                      ->update([
                                'PO_filepath'=>$filepath
                      ]);

                      
                      file_put_contents($filepath, $m->merge());   
                      $content = file_get_contents($filepath);  
                      //open pdf
                      return Response::make($content, 200, array('content-type'=>'application/pdf')); 
                    }
              }          

            // view pending bills code ends here
            }

            else if($main == 'View Last Uploaded Pending Bills')
            {              
                  $posted_party_id  = $request->partycmb;
                  $party_data = DB::table('sundry_debtors')
                                ->where('id', $posted_party_id)
                                ->get();

                  $temp_party_name = trim($party_data[0]->party_name);

                  $filepath    = $party_data[0]->PO_filepath;    
                  
                  
                  if($filepath !='')
                    {
                      $content = file_get_contents($filepath);                       
                      //open pdf
                      return Response::make($content, 200, array('content-type'=>'application/pdf'));
                    }
                  else
                    {
                       echo '<script>alert("No other bills were uploaded previously! ");window.close();</script>';
                      //return redirect()->back()->with('success','No file was uploaded for this party previously.');
                                  
                        $posted_party_id = '';
                        $pending_bill_no = '-1';
                        $sale_amt_arr    = '';
                        $flag = 0;
                        $date_arr = '';
                        $pname = '';
                        return view('payment.payment_trs', compact('pname','sundry_data', 'posted_party_id', 'pending_bill_no' , 'sale_amt_arr' , 'flag' , 'date_arr'));
                    }  
                  
            }

      }
  }


//================================================================================================================
  public function fun_formaterror()
  {
    return redirect()->back()->with('success','Invalid Excel Format');
  }
//================================================================================================================
public function fun_formaterror2()
{
  return redirect()->back()->with('success','Selected party name and excel file party name are not matching');
}

}
