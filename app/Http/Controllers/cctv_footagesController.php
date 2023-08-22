<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
#use App\Post;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Notifications\CustomEmail;
use Illuminate\Support\Facades\Storage;
use DateTime;
use DateTimezone;
use Mail;
use Auth;
//use Request;

class cctv_footagesController extends Controller
{
   //=======================================================================================
   public function getInvNos(request $request)
   {
      $vfromdate =  $request->vfromdate;  
      $vtodate   =  $request->vtodate;

      $min_date_data_qry_txt = "SELECT MIN(date) as mdate FROM inw_inv";
      $min_date_data         =  DB::select(DB::raw($min_date_data_qry_txt));
      $min_date              =  $min_date_data[0]->mdate;

      $current_date = date('Y-m-d');

      $inw_data = DB::table('inw_inv');

      if($vfromdate != ''  &&  $vtodate  == '')
        {
          $inw_data->whereBetween('date',array($vfromdate , $current_date));
        }

      else if($vfromdate == ''  &&  $vtodate  != '')
        {
          $inw_data->whereBetween('date',array($min_date , $vtodate));
        }
      
      else
        {
          if($vfromdate != ''  && $vtodate  != '')
            {
              $inw_data->whereBetween('date',array($vfromdate , $vtodate));
            }
        }  

        $inw_data->orderBy('id');

        echo $inw_data_list =  $inw_data->get(); 
            
                

   }
   //======================================================================================

   public function display_footages(request $request)
   {
    $pending_mso = 0;
    error_reporting(0);
    if($request->isMethod('get'))
        {
          $from = $to =  $invoice_data = '';

          return view('cfootages.display_footages', compact('from' , 'to' ,  'pending_mso' ,'invoice_data'));
        }  
    else
        {
           // dd($request);
            $from =  $request->vfromdate; 
            $to   =  $request->vtodate;

            $invoice_number = $request->inv_cmb;
            $invoice_data   = DB::table('inw_inv')
                              ->where('id' , $invoice_number)
                              ->get();

                              
            return view('cfootages.display_footages', compact('from' , 'to' ,  'pending_mso' ,'invoice_data' ));                  

        }    
   }
   //=============================================================

   public function index(request $request)
     {
        $pending_mso = 0;
        $list_inw_data = DB::table('inw_inv')
        ->orderby('id', 'desc')
        ->take(10)
        ->get();

        if($request->isMethod('get'))
        {         
          return view('cfootages.index', compact('pending_mso' , 'list_inw_data'));
        }
        else
        {
          $list_inw_data_inv = DB::table('inw_inv')
          ->where('id', $request->invno)
          ->get();

          $fetched_inv_no = $list_inw_data_inv[0]->inv_no ;  
          $created_at     = $list_inw_data_inv[0]->created_at ;


          //Calculate financial year
          $format = 'y';
          $date   = date_create(date($created_at));

          if (date_format($date,"m") >= 4) {
              $current_fyear = (date_format($date,$format)).(date_format($date,$format)+1);
          } else {
              $current_fyear = (date_format($date,$format)-1).date_format($date,$format);
          }

         
          
          if(!file_exists('D:/cfootages/purchase/'.$current_fyear))
          {
            mkdir('D:/cfootages/purchase/'.$current_fyear, 0777, true);
          }
          else if(!file_exists('D:/cfootages/purchase/'.$current_fyear.'/'.$fetched_inv_no ))
          {
            mkdir('D:/cfootages/purchase/'.$current_fyear.'/'.$fetched_inv_no ,  0777, true);
          }
         
          $current_date = date('dmY');

         // dd($request->all());
          $files = Input::file('file');
          $path = $list_inw_data_inv[0]->footage_path;

          if($path == '')
          {
            $i = 1;
          }
          else
          {
            $temp_path_arr  =  explode("|",  $path);
            $i              =  count($temp_path_arr);            
          }
         
          foreach($request->file('file') as $file)
                     {     
                         $name = $file->getClientOriginalName();   
                         $extension = $file->getClientOriginalExtension();
                         $file->move('D:/cfootages/purchase/'.$current_fyear.'/'.$fetched_inv_no, $name);
                         rename('D:/cfootages/purchase/'.$current_fyear.'/'.$fetched_inv_no.'/'.$name , 'D:/cfootages/purchase/'.$current_fyear.'/'.$fetched_inv_no.'/'.'P_'.$current_date.'_'.$i.'.'.$extension) ;               
                                                  
                         // $path.= 'D:/cfootages/purchase/'.$current_fyear.'/'.$fetched_inv_no.'/'.'Purch_'.$current_date.'_'.$i.'.'.$extension.'|' ; 
                         $path.=  'P_'.$current_date.'_'.$i.'.'.$extension.'|' ; 
                         
                         $i++;
                     } 

          DB::table('inw_inv')
          ->where('id', $request->invno)
          ->update([
                    'footage_path' => $path
                   ]);

          /* 
          $input = $request->all();
          if($file = $request->file('file1')) 
          {
            echo $file; exit;  
            $name = $file->getClientOriginalName();            
            $file->move('D:\cfootages', $name);
            $input['path'] = $name;           
            $path = 'D:/cfootages/'.$name ;
            DB::insert('insert into cctv_footages (footage_path)
                values(?)',[$path]);

          }
          */

        echo "<script>alert('Video/Image uploaded successfully');</script>";

       // return back()->with('successful_message', 'Video uploaded successfully.');

        return view('cfootages.index', compact('pending_mso' , 'list_inw_data'));

        }

    }



}










?>
