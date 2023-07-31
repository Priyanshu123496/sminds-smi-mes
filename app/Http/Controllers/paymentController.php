<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Notifications\CustomEmail;
use DateTime;
use DateTimezone;
use Mail;
use Auth;
use Excel;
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
     if($request->isMethod('get'))
     {    
      $sundry_data = DB::table('sundry_debtors')
                        ->leftjoin('invoice_det', 'sundry_debtors.party_name', '=', 'invoice_det.party_name')
                        ->where('payment_status', '!=' , 'received')
                        ->select('sundry_debtors.id' ,'sundry_debtors.party_name', 'invoice_det.party_name') 
                        ->groupby('sundry_debtors.party_name')
                        ->get();

         return view('payment.payment_trs', compact('sundry_data'));
     }
     else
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

              //  print_r($rowno_arr); echo '<br>';
            
                $MAxSalesRowNo = count($rowno_arr);   ;echo '<br>';
      
              $last_Sales_GST_row_No = $rowno_arr[$MAxSalesRowNo-1] ;echo '<br>';
             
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
                       $limit_date       = $date->format('Y-m-d'); echo '<br><br>';
                      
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
                
              // echo 'closing_balance'.$closing_balance; echo '<br>';echo '<br>';echo '<br>';
              // print_r($bill_arr); echo '<br>';
               //echo '<br>'; echo '<br>';
               //print_r($date_arr); echo '<br>'; echo '<br>'; echo '<br>';
              
                $counter = 1;

                $pending_bill_no = array();

                //echo '$closing_balance'.$closing_balance;echo '<br>'; echo '<br>'; echo '<br>';
                $remaining_balance = 0; $final_amount_tobe_paid = 0; $current_balance = 0;
              foreach($bill_arr as $key=>$value)
                {

                  if($counter == 1)  
                  {                   
                      $current_balance = $closing_balance;
                      if((float)$closing_balance > (float)$value)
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
                          if((float)$remaining_balance > (float)$value)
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
                              $sale_amt_arr[$key] = round($final_amount_tobe_paid , 2);
                              break;                       
                            }          
                        }        
                                     
                  }
                  
                  $counter++;
                }
     
              // print_r($pending_bill_no); echo '<br><br><br>';
              array_reverse($sale_amt_arr);
             // print_r($sale_amt_arr);

             $myemailid = 'officialanjaliomkar2016@gmail.com';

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

           //  echo $comment; exit;

              
             $subject = "Payment Overdue Reminder";
             //	$headers = "From: crmteam.smi@gmail.com" . "\r\n";
             //  $file = 'C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice'.$key1.'.pdf';
             $headers = "From: info@supermetalind.com" . "\r\n";
               $data=array(
                 'to_email'=>$myemailid,
                 'messages'=>$comment,
                 'subject'=>$subject/*,
                 'a_file'=>$file*/
               );


               try {
                Mail::send('DispatchMail.post_mail_body',$data,function($message) use ($data)
                {
                  //var_dump($message);
                  $message->to($myemailid);
                  $message->subject($data['subject']);
                 // $message->from('crmteam.smi@gmail.com'); 
                 $message->from('info@supermetalind.com');
                  //$message->attach($data['a_file']);
                });
              } catch (\Exception $e) {
                echo"<script>alert('SMTP error')</script>";
              }   
             
              echo "<script>window.location.replace('/payment')</script>";



       //exit;
    
     }
  }

  public function fun_formaterror()
  {
    return redirect()->back()->with('success','Invalid Excel Format');
  }

  
} 
