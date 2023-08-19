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
use PDF;
use Dompdf\Dompdf;
use Response;


class stockController extends Controller
{

    //entry of stock record
public function stock(Request $request)
    {
     if($request->isMethod('get'))
     {
        $compositions = DB::table('compositions')
                        ->get(); 
                        
        return view('stock.stock', compact('compositions'));
     }
     else
     {
       // dd($request);
        $posted_composition = $request->searchcompo;
        $posted_size        = $request->size;
        $posted_hardness    = $request->hardness;
        $posted_wt          = $request->wt;

        if($posted_size == '')
        {
          $posted_size = 0;
        }
        if($posted_hardness == '')
        {
          $posted_hardness = 0;
        }

        DB::insert('insert into stocks(compositions,size,hardness,weight)
        values(?,?,?,?)',[$posted_composition , $posted_size , $posted_hardness , $posted_wt]);

        echo '<script>alert("Stock inserted successfully!");</script>';

        $compositions = DB::table('compositions')
        ->get(); 
        
        return view('stock.stock', compact('compositions'));

     }   

    }    
//=====================================================================================================================
public function updatestock(Request $request , $id)
{
    //dd($request);

   
    $compositions = DB::table('compositions')
    ->get(); 

    if($request->isMethod('get'))
        {
            $stock_data = DB::table('stocks')
                          ->where('id', $id)
                          ->get();
                                     
            return view('stock.updatestock', compact('compositions' , 'stock_data' , 'id') );               
        }    
    else
        {
           // dd($request);
            $posted_composition = $request->searchcompo;
            $posted_size        = $request->size;
            $posted_hardness    = $request->hardness;
            $posted_wt          = $request->wt;

            if($posted_size == '')
            {
            $posted_size = 0;
            }
            if($posted_hardness == '')
            {
            $posted_hardness = 0;
            }

            DB::table('stocks')
            ->where('id', $id)
            ->update([
                    'compositions' => $posted_composition,
                    'size' =>  $posted_size,
                    'hardness' =>  $posted_hardness,
                    'weight' => $posted_wt                    
                    ]);
            
            echo '<script>alert("Record updated successfully!");</script>';        

            $compo = '';   $fromdate = $todate = '';  $stock_data = '';
                    return view('stock.index', compact('compositions', 'compo' , 'stock_data' , 'fromdate' , 'todate'));        
    
        }    

}

//=====================================================================================================================
public function index(Request $request)
    {
        $compositions = DB::table('compositions')
        ->get(); 
        

       

        if($request->isMethod('get'))
        {
            $compo = '';   $fromdate = $todate = '';  $stock_data = '';
            return view('stock.index', compact('compositions', 'compo' , 'stock_data' , 'fromdate' , 'todate'));
        }
        else
        {
            //dd($request);
            $compo    = $request->compo;
            $fromdate = $request->fromdate;
            $todate   = $request->todate;

            $stock_data = DB::table('stocks')
            ->where('id', '!=' , '-1');

            if($compo != '')
                {
                  $stock_data->where('compositions', 'like' , '%' . $compo . '%' );
                }
            if($fromdate != '' &&  $todate=='')
                {
                  $stock_data->whereBetween('time_e',array($fromdate.' 00:00:00',$fromdate.' 23:59:59'));
                }    
            else if($fromdate =='' && $todate !='')
                {
                    $stock_data->whereBetween('time_e',array($todate.' 00:00:00',$todate.' 23:59:59'));
                }  
            else if($fromdate !='' && $todate !='')
                {
                    $stock_data->whereBetween('time_e',array($fromdate.' 00:00:00',$todate.' 23:59:59'));
                }     

                $stock_data = $stock_data
                             ->orderBy('time_e', 'asc')  
                             ->orderBy('compositions','asc')                             
                             ->get();


                
                $distinct_compositions_qry_txt = "SELECT distinct compositions from  stocks where 1 ";  
                
                if($compo != '')
                {
                    $distinct_compositions_qry_txt.= " AND compositions like  '%".$compo."%'";
                }
                if($fromdate != '' &&  $todate=='')
                {
                    $distinct_compositions_qry_txt.=" AND date(time_e) = '".$fromdate."'";
                }
                if($fromdate == '' &&  $todate !='')
                {
                    $distinct_compositions_qry_txt.=" AND date(time_e) = '".$todate."'";
                }
                if($fromdate != '' &&  $todate !='')
                {                  
                    $distinct_compositions_qry_txt.=" AND date(time_e)  between '".$fromdate."' AND '".$todate."'";
                }

                $distinct_compositions_qry_txt.=" order by date(time_e) asc , compositions asc ";

                //echo $distinct_compositions_qry_txt;exit;

                $distinct_compositions =  DB::select(DB::raw($distinct_compositions_qry_txt));
               



            return view('stock.index', compact('compositions', 'compo' , 'stock_data' , 'fromdate' , 'todate' , 'distinct_compositions'));      
        }    
    }
//==========================================================    






}   



?>