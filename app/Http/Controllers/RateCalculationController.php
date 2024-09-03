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

class RateCalculationController extends Controller
{
    
  //====================================================================================================================
    public function master_index(request $request)
    {
       
        if($request->isMethod('get'))
        {
            $rate_master_data = DB::table('rate_master')
                                  ->orderby('id','DESC')
                                  ->get();
             
          
            return view('RateCalculation.ajax', compact('rate_master_data'));
        }
        else
        {

        }
        
    }    


  //===================================================================================================================
  public function rate_diff_master(request $request)
  {
    if($request->isMethod('get'))
    {
        $rate_diff_data = DB::table('raw_material_rate_difference')
                              ->orderby('id','DESC')
                              ->take(1)
                              ->get();
         
      
        return view('RateCalculation.rate_diff_master', compact('rate_diff_data'));

    }
    else
        {
           
            //dd($request);
            DB::insert('INSERT INTO raw_material_rate_difference (
                cu_rate_diff, zn_rate_diff, sn_rate_diff, pb_rate_diff, ni_rate_diff, fe_rate_diff, 
                p_rate_diff, al_rate_diff, mn_rate_diff, bi_rate_diff, si_rate_diff, Ars_rate_diff, s_rate_diff
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $request->input('cu_rate_diff'),
                $request->input('zn_rate_diff'),
                $request->input('sn_rate_diff'),
                $request->input('pb_rate_diff'),
                $request->input('ni_rate_diff'),
                $request->input('fe_rate_diff'),
                $request->input('p_rate_diff'),
                $request->input('al_rate_diff'),
                $request->input('mn_rate_diff'),
                $request->input('bi_rate_diff'),
                $request->input('si_rate_diff'),
                $request->input('Ars_rate_diff'),
                $request->input('s_rate_diff')
            ]);

            return \App::make('redirect')->back();
            
        }
  }

  //====================================================================================================================

  public function index(request $request)
    {
       
        if($request->isMethod('get'))
        {
            $ratecalculation_data = DB::table('raw_material_rate')
                                  ->orderby('id','DESC')
                                  ->take(1)
                                  ->get();
             
          
            return view('RateCalculation.index', compact('ratecalculation_data'));

        }
        else
        {
           

            DB::insert('INSERT INTO raw_material_rate (
                cu_rate, zn_rate, sn_rate, pb_rate, ni_rate, fe_rate, 
                p_rate, al_rate, mn_rate, bi_rate, si_rate, Ars_rate, s_rate
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $request->input('cu_rate'),
                $request->input('zn_rate'),
                $request->input('sn_rate'),
                $request->input('pb_rate'),
                $request->input('ni_rate'),
                $request->input('fe_rate'),
                $request->input('p_rate'),
                $request->input('al_rate'),
                $request->input('mn_rate'),
                $request->input('bi_rate'),
                $request->input('si_rate'),
                $request->input('Ars_rate'),
                $request->input('s_rate')
            ]);

            return \App::make('redirect')->back();
            
        }
          
       
    }

    //====================================================================================================
    public function compo_rate_calculation(request $request)
    {
        

        if($request->isMethod('get'))
        {
           
            $ratecalculation_data = '';

            $compositions = DB::table('compositions')
                            ->get();  

            $size_list =  DB::table('size_lists')
                        ->get();           
            $sundry_debtors = DB::table('sundry_debtors')                            
                            ->get();                    

            $party_name = $compo = $size =  $quantity = $hardness =  $product_form = $compo_rate_data = $compo_master_data = $compo_rate_diff_data = $rate_consideration = '';
          
            return view('RateCalculation.compo_rate_calculation', compact( 'size_list' , 'party_name' , 'compo' , 'size' , 'hardness' , 'quantity', 'ratecalculation_data' , 'sundry_debtors' , 'compo_rate_diff_data' , 'compo_rate_data' , 'compo_master_data' ,  'product_form' , 'ratecalculation_data','compositions'));

        }    
        else
        {
            //dd($request); 
            

            $compo = $request->compo_cmb;           
            $size  = $request->size;
            $quantity  = $request->quantity;
            $hardness  = $request->hardness;
            $product_form = $request->product_form;
            $party_name =  $request->party_name;//

            $th_to_mm_limit_data = DB::table('company_conf')
                                        ->get();

            $mm_limit = $th_to_mm_limit_data[0]->th_to_mm_limit;

            

            if($request->submit == 'Display')
                {
                    $compositions = DB::table('compositions')
                    ->get(); 

                    $sundry_debtors = DB::table('sundry_debtors')                            
                                    ->get();                    
        
                    
                    $rate_consideration = DB::table('sundry_debtors')
                                    ->where('party_name' , $party_name)
                                    ->get();   

                                   
                                    
                    
                    $compo_rate_data = DB::table('raw_material_rate')
                                    ->orderby('id','desc')
                                    ->take(1)
                                    ->get();   
                                   
                   
                    $compo_rate_diff_data = DB::table('raw_material_rate_difference')
                                            ->orderby('id','desc')
                                            ->take(1)
                                            ->get();   
                                            
                                           
                    
                    $amount_arr = array();

                    $rate_master_id_arr = array();     
                    $raw_material_rate_id_arr = array();
                    $diff_rate_id_arr = array();    
                      
                    foreach($compo as $ckey => $cvalue)
                        {  
                            //main foreach starts here

                            $temp_compo        = $compo[$ckey]; //echo '<br>';
                            $temp_product_form = $product_form[$ckey];  //echo '<br>';
                            $temp_size         = $size[$ckey]; //echo '<br>';
                            $temp_quantity     = $quantity[$ckey]; //echo '<br>';
                            $temp_hardness     = $hardness[$ckey]; // echo '<br>';

                            if((int)$temp_size > (int)$mm_limit)
                            {
                                $temp_size =  $temp_size / 39.37;
                            }


                            $compo_master_data = DB::table('compositions')
                                            ->where('compo_name', $temp_compo)
                                            ->get();

                                         
                            $ratecalculation_data = DB::table('rate_master')
                                            ->where('compo', $temp_compo)
                                            ->where('product_form', $temp_product_form)
                                            ->where(function ($query) use ($temp_size) {
                                                $query->where('min_size', '<=', $temp_size)
                                                    ->where('max_size', '>=', $temp_size);
                                            })
                                            ->where(function ($query) use ($temp_quantity) {
                                                $query->where('min_qty', '<=', $temp_quantity)
                                                    ->where('max_qty', '>=', $temp_quantity);
                                            })
                                            ->where('hardness', $temp_hardness)
                                            ->get();

                                            //print_r(count($ratecalculation_data)); exit;
                                            //error_reporting(0);

                                  

                                if(count($ratecalculation_data) > 0)
                                    {
                                             //echo 'in1'; exit;
                                           
                                            array_push($rate_master_id_arr , $ratecalculation_data[0]->id ); 
                                            array_push($raw_material_rate_id_arr , $compo_rate_data[0]->id ); 
                                            array_push($diff_rate_id_arr , $compo_rate_diff_data[0]->id ); 

                                            $cu_per      = $compo_master_data[0]->cu;
                                            $cu_required = $compo_master_data[0]->cu_required;
                                            $zn_per      = $compo_master_data[0]->zn_per;
                                            $zn_required = $compo_master_data[0]->zn_required;
                                            $sn_per      = $compo_master_data[0]->sn_per;
                                            $sn_required = $compo_master_data[0]->sn_required;
                                            $pb_per      = $compo_master_data[0]->pb_per;
                                            $pb_required = $compo_master_data[0]->pb_required;
                                            $ni_per      = $compo_master_data[0]->ni_per;
                                            $ni_required = $compo_master_data[0]->ni_required;
                                            $fe_per      = $compo_master_data[0]->fe_per;
                                            $fe_required = $compo_master_data[0]->fe_required;
                                            $p_per       = $compo_master_data[0]->p_per;
                                            $p_required  = $compo_master_data[0]->p_required;
                                            $al_per      = $compo_master_data[0]->al_per;
                                            $al_required = $compo_master_data[0]->al_required;
                                            $mn_per      = $compo_master_data[0]->mn_per;
                                            $mn_required = $compo_master_data[0]->mn_required;
                                            $bi_per      = $compo_master_data[0]->bi_per;
                                            $bi_required = $compo_master_data[0]->bi_required;
                                            $si_per      = $compo_master_data[0]->si_per;
                                            $si_required = $compo_master_data[0]->si_required;
                                            $Ars_per     = $compo_master_data[0]->Ars_per;
                                            $Ars_required = $compo_master_data[0]->Ars_required;
                                            $s_per       = $compo_master_data[0]->s_per;
                                            $s_required  = $compo_master_data[0]->s_required;
                                
                                            
                                
                                            $cu_rate = $compo_rate_data[0]->cu_rate ?? 0;
                                            $cu_diff = $compo_rate_diff_data[0]->cu_rate_diff ?? 0;
                                            
                                            $zn_rate = $compo_rate_data[0]->zn_rate ?? 0;
                                            $zn_diff = $compo_rate_diff_data[0]->zn_rate_diff ?? 0;
                                            
                                            $sn_rate = $compo_rate_data[0]->sn_rate ?? 0;
                                            $sn_diff = $compo_rate_diff_data[0]->sn_rate_diff ?? 0;
                                            
                                            $pb_rate = $compo_rate_data[0]->pb_rate ?? 0;
                                            $pb_diff = $compo_rate_diff_data[0]->pb_rate_diff ?? 0;
                                            
                                            $ni_rate = $compo_rate_data[0]->ni_rate ?? 0;
                                            $ni_diff = $compo_rate_diff_data[0]->ni_rate_diff ?? 0;
                                            
                                            $fe_rate = $compo_rate_data[0]->fe_rate ?? 0;
                                            $fe_diff = $compo_rate_diff_data[0]->fe_rate_diff ?? 0;
                                            
                                            $p_rate = $compo_rate_data[0]->p_rate ?? 0;
                                            $p_diff = $compo_rate_diff_data[0]->p_rate_diff ?? 0;
                                            
                                            $al_rate = $compo_rate_data[0]->al_rate ?? 0;
                                            $al_diff = $compo_rate_diff_data[0]->al_rate_diff ?? 0;
                                            
                                            $mn_rate = $compo_rate_data[0]->mn_rate ?? 0;
                                            $mn_diff = $compo_rate_diff_data[0]->mn_rate_diff ?? 0;
                                            
                                            $bi_rate = $compo_rate_data[0]->bi_rate ?? 0;
                                            $bi_diff = $compo_rate_diff_data[0]->bi_rate_diff ?? 0;
                                            
                                            $si_rate = $compo_rate_data[0]->si_rate ?? 0;
                                            $si_diff = $compo_rate_diff_data[0]->si_rate_diff ?? 0;
                                            
                                            $Ars_rate = $compo_rate_data[0]->Ars_rate ?? 0;
                                            $Ars_diff = $compo_rate_diff_data[0]->Ars_rate_diff ?? 0;
                                            
                                            $s_rate = $compo_rate_data[0]->s_rate ?? 0;
                                            $s_diff = $compo_rate_diff_data[0]->s_rate_diff ?? 0;
                                            
                                            $elements = [
                                                'Copper' => ['per' => $cu_per, 'required' => $cu_required, 'rate' => $cu_rate , 'diff' => $cu_diff],
                                                'Zinc' => ['per' => $zn_per, 'required' => $zn_required, 'rate' => $zn_rate , 'diff' => $zn_diff],
                                                'Tin' => ['per' => $sn_per, 'required' => $sn_required, 'rate' => $sn_rate , 'diff' => $sn_diff],
                                                'Lead' => ['per' => $pb_per, 'required' => $pb_required, 'rate' => $pb_rate , 'diff' => $pb_diff],
                                                'Nickel' => ['per' => $ni_per, 'required' => $ni_required, 'rate' => $ni_rate , 'diff' => $ni_diff],
                                                'Iron' => ['per' => $fe_per, 'required' => $fe_required, 'rate' => $fe_rate , 'diff' => $fe_diff],
                                                'Phosphorus' => ['per' => $p_per, 'required' => $p_required, 'rate' => $p_rate , 'diff' => $p_diff],
                                                'Aluminum' => ['per' => $al_per, 'required' => $al_required, 'rate' => $al_rate , 'diff' => $al_diff],
                                                'Manganese' => ['per' => $mn_per, 'required' => $mn_required, 'rate' => $mn_rate , 'diff' => $mn_diff],
                                                'Bismuth' => ['per' => $bi_per, 'required' => $bi_required, 'rate' => $bi_rate , 'diff' => $bi_diff],
                                                'Silicon' => ['per' => $si_per, 'required' => $si_required, 'rate' => $si_rate , 'diff' => $si_diff],
                                                'Arsenic' => ['per' => $Ars_per, 'required' => $Ars_required, 'rate' => $Ars_rate , 'diff' => $Ars_diff],
                                                'Sulfur' => ['per' => $s_per, 'required' => $s_required, 'rate' => $s_rate , 'diff' => $s_diff],
                                            ];

                                            $BASIC_AMOUNT = 0;

                                            $counter = 0;
                                            foreach ($elements as $element => $data) {
                                                if ($data['required'] > 0)
                                                {
                                                    $counter++;
                                                }
                                            }
                                            if($counter > 0)
                                                {
                                                    foreach ($elements as $element => $data) {
                                                        if ($data['required'] > 0) {
                                                        
                                                        //  echo $data['rate'] ; echo '<br>'; echo $data['diff'];echo '<br>';
                                                            $total_rate = (float)$data['rate'] +  (float)$data['diff'];
                                                            $calculation = ((float)$data['per'] / 100) * (float)$total_rate  ; 
                                                        
                                                            $BASIC_AMOUNT += $calculation;
                                                        
                                                        }
                                                    }
                                                    
                                                }
                                            else{
                                                    $BASIC_AMOUNT = 0;
                                                }  

                                               // echo  'BASIC_AMOUNT_'.$BASIC_AMOUNT;  echo '<br>';
                                            if(count($ratecalculation_data) > 0)
                                                {//1
                                                         //echo 'in';exit;
                                                         $melting_loss_per = $ratecalculation_data[0]->melting_loss_per;

                                                        if($melting_loss_per > 0)
                                                        {
                                                            $melting_loss_amt = round((($melting_loss_per/100) * $BASIC_AMOUNT) , 2 );
                                                        }
                                                        else
                                                        {
                                                            $melting_loss_amt = 0;
                                                        }

                                                        //echo $melting_loss_amt;

                                                        $vtotal_fabrication_amt = $ratecalculation_data[0]->total_fabrication_amt;
                                                        $vindirect_expenses     = $ratecalculation_data[0]->indirect_expenses;
                                
                                                         $subtotal = $BASIC_AMOUNT + $vtotal_fabrication_amt + $melting_loss_amt + $vindirect_expenses;
                                                       
                                
                                                        $vspecial_alloy_premium  =  $ratecalculation_data[0]->special_alloy_premium;
                                                        $vquantity_based_premium =  $ratecalculation_data[0]->quantity_based_premium;
                                                        $vsize_premium           =  $ratecalculation_data[0]->special_alloy_premium;
                                                        $vhardness_based_premium =  $ratecalculation_data[0]->hardness_based_premium;
                                                        $vmics                   =  $ratecalculation_data[0]->mics;
                                
                                                        $rate_consideration_amt  = $rate_consideration[0]->rate_consideration;
   
                                                        //$subtotal + $vspecial_alloy_premium + $vquantity_based_premium + $vsize_premium + $vhardness_based_premium + $vmics;
                                                        //echo '<br>';

                                                        $finalTotal = $subtotal + $vspecial_alloy_premium + $vquantity_based_premium + $vsize_premium + $vhardness_based_premium + $vmics + $rate_consideration_amt;
                                
                                                        //$finalTotal = round($finalTotal ,2);

                                                            if($finalTotal - floor($finalTotal) >= 0.5)
                                                            {
                                                                $finalTotal = ceil($finalTotal);
                                                            } 
                                                            else 
                                                            {
                                                                $finalTotal = floor($finalTotal);
                                                            }

                                                        array_push($amount_arr , $finalTotal);
                                                    
                                                }//1
                                           else{
                                                        $finalTotal = 0 ;

                                                        array_push($amount_arr , $finalTotal);
                                               }
                                        }    
                                    else{

                                           //echo 'in2'; exit;
                                            $finalTotal = 0 ;

                                            array_push($amount_arr , $finalTotal);
                                            array_push($rate_master_id_arr , '-1' );
                                           
                                            array_push($raw_material_rate_id_arr , '-1'); 
                                            array_push($diff_rate_id_arr , '-1' ); 

                                        }        

                                                             

                        }  //main foreach ends here                      
                    
                                        
                       //print_r($amount_arr);exit;
                   

                    return view('RateCalculation.compo_rate_calculation', compact('rate_master_id_arr' , 'raw_material_rate_id_arr' , 'diff_rate_id_arr' , 'amount_arr' , 'party_name' , 'compo' , 'size' , 'hardness' , 'quantity', 'product_form' ,'ratecalculation_data' , 'sundry_debtors' , 'rate_consideration' , 'compo_rate_diff_data' , 'compo_rate_data' , 'compo_master_data' , 'ratecalculation_data','compositions'));

                }
            //==========================================================================================================================================================================================================================================================================================    
            if($request->submit == 'Save')
                { 
                    
                    //dd($request);
                    
                    
                    $rate_master_id_data = $diff_master_id_data = $raw_material_rate_id_data = '';

                    $melting_casting_fabrication_data  = $melting_casting_fabrication_weightage_data = ''; 
                    $annealing_fabrication_data = $annealing_weightage_data = '';
                    $draw_fabrication_data = $draw_weightage_data = '';
                    $rolling_fabrication_data = $rolling_weightage_data = '';

                    $melting_loss_per_data = $indirect_expenses_data = '';
                    $special_alloy_premium_data = $quantity_based_premium_data ='';
                    $size_premium_data = $hardness_based_premium_data = $mics_data ='';
                    
                    $compo_data = $size_data = $quantity_data = $product_form_data = $rate_data = $hardness_data = $amount_data = '';

                    for($i = 1; $i<= count($request->compo_cmb) ; $i++)
                    {
                        $compo_data.=  $request->compo_cmb[$i].'|';
                        $size_data.=   $request->size[$i].'|';
                        $quantity_data.=  $request->quantity[$i].'|';
                        $product_form_data.=  $request->product_form[$i].'|';
                        $rate_data.=  $request->amount_arr[$i].'|';
                        $hardness_data.=  $request->hardness[$i].'|';
                        $diff_master_id_data.=  $request->diff_rate_id[$i].'|';
                        $raw_material_rate_id_data.=  $request->raw_material_rate_id[$i].'|';
                     
                        $rate_master_id_data.= $request->rate_master_id[$i].'|';     
                        
                        if((int)$request->rate_master_id[$i] > 0)
                        {
                           
                            $current_rate_master_data = DB::table('rate_master')
                                                    ->where('id' , $request->rate_master_id)
                                                    ->get();

                            $melting_casting_fabrication_data.= $current_rate_master_data[0]->melting_casting_fabrication.'|'; 
                            $melting_casting_fabrication_weightage_data.= $current_rate_master_data[0]->melting_casting_fabrication.'|'; 
                            $annealing_fabrication_data.= $current_rate_master_data[0]->annealing_fabrication.'|'; 
                            $annealing_weightage_data.= $current_rate_master_data[0]->annealing_weightage.'|'; 
                            $draw_fabrication_data.= $current_rate_master_data[0]->draw_fabrication.'|'; 
                            $draw_weightage_data.= $current_rate_master_data[0]->draw_weightage.'|';   
                            $rolling_fabrication_data.= $current_rate_master_data[0]->rolling_fabrication.'|'; 
                            $rolling_weightage_data.= $current_rate_master_data[0]->rolling_weightage.'|'; 

                            $melting_loss_per_data.= $current_rate_master_data[0]->rolling_weightage.'|'; 
                            $indirect_expenses_data.= $current_rate_master_data[0]->indirect_expenses.'|'; 
                            $special_alloy_premium_data.= $current_rate_master_data[0]->special_alloy_premium.'|'; 
                            $quantity_based_premium_data.=$current_rate_master_data[0]->quantity_based_premium.'|'; 
                            $size_premium_data.= $current_rate_master_data[0]->size_premium.'|'; 
                            $hardness_based_premium_data.= $current_rate_master_data[0]->hardness_based_premium.'|'; 
                            $mics_data.=$current_rate_master_data[0]->mics.'|';            
                        }
                        else
                        {
                            $melting_casting_fabrication_data.= '0'.'|';
                            $melting_casting_fabrication_weightage_data.= '0'.'|';

                            $annealing_fabrication_data.= '0'.'|';
                            $annealing_weightage_data.= '0'.'|';

                            $draw_fabrication_data.= '0'.'|';
                            $draw_weightage_data.= '0'.'|';  

                            $rolling_fabrication_data.= '0'.'|';
                            $rolling_weightage_data.= '0'.'|';


                            $melting_loss_per_data.= '0'.'|';
                            $indirect_expenses_data.= '0'.'|';

                            $special_alloy_premium_data.= '0'.'|';
                            $quantity_based_premium_data.='0'.'|';

                            $size_premium_data.= '0'.'|';
                            $hardness_based_premium_data.= '0'.'|';

                            $mics_data.= '0'.'|';
                        }                              
                                                    

                    }

                    // Remove trailing | from each string
                    $compo_data = rtrim($compo_data, '|');
                    $size_data = rtrim($size_data, '|');
                    $quantity_data = rtrim($quantity_data, '|');
                    $product_form_data = rtrim($product_form_data, '|');
                    $rate_data = rtrim($rate_data, '|');
                    $hardness_data = rtrim($hardness_data, '|');
                    $diff_master_id_data = rtrim($diff_master_id_data, '|');
                    $raw_material_rate_id_data = rtrim($raw_material_rate_id_data, '|');
                    $rate_master_id_data = rtrim($rate_master_id_data, '|');

                    $melting_casting_fabrication_data = rtrim($melting_casting_fabrication_data, '|');
                    $melting_casting_fabrication_weightage_data = rtrim($melting_casting_fabrication_weightage_data, '|');

                    $annealing_fabrication_data = rtrim($annealing_fabrication_data, '|');
                    $annealing_weightage_data = rtrim($annealing_weightage_data, '|');

                    $draw_fabrication_data =  rtrim($draw_fabrication_data, '|');
                    $draw_weightage_data =  rtrim($draw_weightage_data, '|');

                    $rolling_fabrication_data = rtrim($rolling_fabrication_data, '|');
                    $rolling_weightage_data = rtrim($rolling_weightage_data, '|');

                    $melting_loss_per_data  = rtrim($melting_loss_per_data, '|');
                    $indirect_expenses_data = rtrim($indirect_expenses_data, '|');

                    $special_alloy_premium_data = rtrim($special_alloy_premium_data, '|');
                    $quantity_based_premium_data = rtrim($quantity_based_premium_data, '|');

                    $size_premium_data = rtrim($size_premium_data, '|');
                    $hardness_based_premium_data = rtrim($hardness_based_premium_data, '|');
                    $mics_data = rtrim($mics_data, '|');
            
                                            
                    $data = [
                                'name' => 'priyanshu',
                                'partyname' => $request->input('party_name'),
                                'compo' =>  $compo_data,
                                'size' => $size_data,
                                'quantity' =>  $quantity_data,
                                'product_form' =>  $product_form_data ,

                                'rate' => $rate_data,
                                'hardness' =>  $hardness_data,
                               
                                'diff_master_id' => $diff_master_id_data,
                                'rate_master_id' => $rate_master_id_data,
                                'raw_material_rate_id' => $raw_material_rate_id_data,

                                'freight' => $request->input('freight'),
                                'payment_days' => $request->input('payment_days'),
                                'note' => $request->input('note'),

                                'melting_casting_fabrication' => $melting_casting_fabrication_data,
                                'melting_casting_fabrication_weightage' => $melting_casting_fabrication_weightage_data,

                                'draw_fabrication_data' => $draw_fabrication_data,
                                'draw_weightage_data' => $draw_weightage_data,
                                 
                                'annealing_fabrication' => $annealing_fabrication_data,
                                'annealing_weightage' => $annealing_weightage_data,

                                'rolling_fabrication' => $rolling_fabrication_data,
                                'rolling_weightage' => $rolling_weightage_data ,

                                'special_alloy_premium' => $special_alloy_premium_data ,
                                'quantity_based_premium' => $quantity_based_premium_data ,

                                'size_premium' => $size_premium_data ,
                                'hardness_based_premium' => $hardness_based_premium_data ,

                                'mics' => $mics_data 

                            ];
                    
                                    // Initialize cURL
                                    $ch = curl_init();

                                    // Set cURL options
                                    curl_setopt($ch, CURLOPT_URL, url('/smi_inquiry/smi_app_new_sales_inquiry.php'));
                                    curl_setopt($ch, CURLOPT_POST, 1);
                                    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                                    // Execute cURL request and get the response
                                    $response = curl_exec($ch);

                                    // Check for cURL errors
                                    if (curl_errno($ch)) {
                                        echo 'cURL error: ' . curl_error($ch);
                                    } else {
                                        // Print the response body for debugging
                                        print_r($response);
                                    }

                                    // Close cURL session
                                    curl_close($ch);

                                    //exit;
                                    return \App::make('redirect')->back();

                }    
            
        }
    }

    //=======================================================================================================

    public function get_compo_data_old(request $request)
        {
           
            $compo_name = $request->q;

            $compo_rate_data = DB::table('raw_material_rate')
                                 ->orderby('id','desc')
                                 ->take(1)
                                 ->get();   

            $compo_master_data = DB::table('compositions')
                                 ->where('compo_name', $compo_name)
                                 ->get();

            
            $cu_per      = $compo_master_data[0]->cu;
            $cu_required = $compo_master_data[0]->cu_required;
            $zn_per      = $compo_master_data[0]->zn_per;
            $zn_required = $compo_master_data[0]->zn_required;
            $sn_per      = $compo_master_data[0]->sn_per;
            $sn_required = $compo_master_data[0]->sn_required;
            $pb_per      = $compo_master_data[0]->pb_per;
            $pb_required = $compo_master_data[0]->pb_required;
            $ni_per      = $compo_master_data[0]->ni_per;
            $ni_required = $compo_master_data[0]->ni_required;
            $fe_per      = $compo_master_data[0]->fe_per;
            $fe_required = $compo_master_data[0]->fe_required;
            $p_per       = $compo_master_data[0]->p_per;
            $p_required  = $compo_master_data[0]->p_required;
            $al_per      = $compo_master_data[0]->al_per;
            $al_required = $compo_master_data[0]->al_required;
            $mn_per      = $compo_master_data[0]->mn_per;
            $mn_required = $compo_master_data[0]->mn_required;
            $bi_per      = $compo_master_data[0]->bi_per;
            $bi_required = $compo_master_data[0]->bi_required;
            $si_per      = $compo_master_data[0]->si_per;
            $si_required = $compo_master_data[0]->si_required;
            $Ars_per     = $compo_master_data[0]->Ars_per;
            $Ars_required = $compo_master_data[0]->Ars_required;
            $s_per       = $compo_master_data[0]->s_per;
            $s_required  = $compo_master_data[0]->s_required;

echo "<table class='table-bordered table-condensed' style='border:1px solid #ddd;'  cellpadding='3' cellspacing='0'><tr>";
echo '<tr>';
echo '<th>Element</th><th>Percentage</th><th>Rate/kg</th><th>Calculation as per %</th>';
echo '</tr>';

$elements = [
    'Copper' => ['per' => $cu_per, 'required' => $cu_required, 'rate' => $compo_rate_data[0]->cu_rate],
    'Zinc' => ['per' => $zn_per, 'required' => $zn_required, 'rate' => $compo_rate_data[0]->zn_rate],
    'Tin' => ['per' => $sn_per, 'required' => $sn_required, 'rate' => $compo_rate_data[0]->sn_rate],
    'Lead' => ['per' => $pb_per, 'required' => $pb_required, 'rate' => $compo_rate_data[0]->pb_rate],
    'Nickel' => ['per' => $ni_per, 'required' => $ni_required, 'rate' => $compo_rate_data[0]->ni_rate],
    'Iron' => ['per' => $fe_per, 'required' => $fe_required, 'rate' => $compo_rate_data[0]->fe_rate],
    'Phosphorus' => ['per' => $p_per, 'required' => $p_required, 'rate' => $compo_rate_data[0]->p_rate],
    'Aluminum' => ['per' => $al_per, 'required' => $al_required, 'rate' => $compo_rate_data[0]->al_rate],
    'Manganese' => ['per' => $mn_per, 'required' => $mn_required, 'rate' => $compo_rate_data[0]->mn_rate],
    'Bismuth' => ['per' => $bi_per, 'required' => $bi_required, 'rate' => $compo_rate_data[0]->bi_rate],
    'Silicon' => ['per' => $si_per, 'required' => $si_required, 'rate' => $compo_rate_data[0]->si_rate],
    'Arsenic' => ['per' => $Ars_per, 'required' => $Ars_required, 'rate' => $compo_rate_data[0]->Ars_rate],
    'Sulfur' => ['per' => $s_per, 'required' => $s_required, 'rate' => $compo_rate_data[0]->s_rate],
];
$total_calculation = 0;
$counter = 0;
foreach ($elements as $element => $data) {
    if ($data['required'] > 0)
     {
        $counter++;
     }
}
if($counter > 0)
{
    foreach ($elements as $element => $data) {
        if ($data['required'] > 0) {
            echo '<tr>';
            echo '<td>' . $element . '</td>';
            echo '<td>' . $data['per'] . '</td>';
            echo '<td>' . $data['rate'] . '</td>';
            $calculation = ((float)$data['per'] / 100) * (float)$data['rate']  ;
            echo '<td>'.$calculation.'</td>';
            echo '</tr>';
            $total_calculation += $calculation;
           
        }
    }
    echo '<tr><td colspan="3" style="text-align:right;font-weight:bold">Total</td><td style="text-align:left;font-weight:bold">'.$total_calculation.'</td></tr>';
}
else
{
    echo '<tr><td colspan="4" style="color:red;text-align:center">No required elements set for this composition in  master!<td></tr>';
}


echo '</table>';

             
                                 
                            

        }

    //======================================================================================================================
    public function rate_master_delete(Request $request,$id)
        {
            DB::table('rate_master')->where('id','=',$id)->delete();

        }
    //======================================================================================================================

    public function rate_master_update(Request $request,$id)
    {

            //dd($request);

            $compositions = DB::table('compositions')
            ->get();  
    
            $fabrication_data = DB::table('company_conf')
                                ->get();

            $rate_master_data = DB::table('rate_master')
                                ->where('id', $id)
                                ->get();  
            $th_to_mm_limit_data = DB::table('company_conf')
                                ->get();

            $mm_limit = $th_to_mm_limit_data[0]->th_to_mm_limit;                                      
    
            if($request->isMethod('get'))
            {
                return view('RateCalculation.update', compact('compositions','fabrication_data' , 'id' , 'rate_master_data', 'mm_limit'));
            }
            else
            {
                
                DB::table('rate_master')
                    ->where('id', $id)
                    ->update([
                        'compo' => $request->input('compo', ''),                       
                        'min_size' => $request->input('min_size', 0),
                        'max_size' => $request->input('max_size', 0),
                        'min_qty' => $request->input('min_qty', 0),
                        'max_qty' => $request->input('max_qty', 0),
                        'hardness' => $request->input('hardness', ''),
                        'product_form' => $request->input('product_form', ''),
                        'melting_casting_fabrication' => $request->input('melting_casting_fabrication', 0),
                        'melting_casting_fabrication_weightage' => $request->input('melting_casting_fabrication_weightage', 0),
                        'melting_casting_fabrication_amt' => $request->input('melting_casting_fabrication_amt', 0),
                        'annealing_fabrication' => $request->input('annealing_fabrication', 0),
                        'annealing_weightage' => $request->input('annealing_weightage', 0),
                        'annealing_fabrication_amt' => $request->input('annealing_fabrication_amt', 0),
                        'draw_fabrication' => $request->input('draw_fabrication', 0),
                        'draw_weightage' => $request->input('draw_weightage', 0),
                        'draw_fabrication_amt' => $request->input('draw_fabrication_amt', 0),
                        'rolling_fabrication' => $request->input('rolling_fabrication', 0),
                        'rolling_weightage' => $request->input('rolling_weightage', 0),
                        'rolling_fabrication_amt' => $request->input('rolling_fabrication_amt', 0),
                        'total_fabrication_amt' => $request->input('total_fabrication_amt', 0),
                        'melting_loss_per' => $request->input('melting_loss_per', 0),                       
                        'indirect_expenses' => $request->input('indirect_expenses', 0),                       
                        'special_alloy_premium' => $request->input('special_alloy_premium', 0),
                        'quantity_based_premium' => $request->input('quantity_based_premium', 0),
                        'size_premium' => $request->input('size_premium', 0),
                        'hardness_based_premium' => $request->input('hardness_based_premium', 0),
                        'mics' => $request->input('mics', 0)
                    ]);
                //end
                return \App::make('redirect')->back();
            }

    }
    //=======================================================================================================================
    public function rate_master(request $request)
    {
        $compositions = DB::table('compositions')
        ->get();  

        $fabrication_data = DB::table('company_conf')
                            ->get();

        $th_to_mm_limit_data = DB::table('company_conf')
                            ->get();

        $mm_limit = $th_to_mm_limit_data[0]->th_to_mm_limit;               

        if($request->isMethod('get'))
        {
            return view('RateCalculation.form', compact('compositions','fabrication_data' , 'mm_limit'));
        }
        else
        {
            //dd($request);
            DB::insert('INSERT INTO rate_master (
                compo,  min_size, max_size, min_qty , max_qty , hardness , product_form, 
                melting_casting_fabrication, melting_casting_fabrication_weightage, 
                melting_casting_fabrication_amt, annealing_fabrication, annealing_weightage, 
                annealing_fabrication_amt, draw_fabrication, draw_weightage, draw_fabrication_amt, 
                rolling_fabrication, rolling_weightage, rolling_fabrication_amt, total_fabrication_amt, 
                melting_loss_per, indirect_expenses,  
                special_alloy_premium, quantity_based_premium, size_premium, hardness_based_premium, mics                
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? , ? ,?,?)', [
               $request->input('compo', ''),
             
               $request->input('min_size', 0), // Numeric field
               $request->input('max_size', 0), // Numeric field
               $request->input('min_qty', 0), // Numeric field
               $request->input('max_qty', 0), // Numeric field
               $request->input('product_form', ''), // Text field
               $request->input('hardness', ''), // Text field
               $request->input('melting_casting_fabrication', 0), // Numeric field
               $request->input('melting_casting_fabrication_weightage', 0), // Numeric field
               $request->input('melting_casting_fabrication_amt', 0), // Numeric field
               $request->input('annealing_fabrication', 0), // Numeric field
               $request->input('annealing_weightage', 0), // Numeric field
               $request->input('annealing_fabrication_amt', 0), // Numeric field
               $request->input('draw_fabrication', 0), // Numeric field
               $request->input('draw_weightage', 0), // Numeric field
               $request->input('draw_fabrication_amt', 0), // Numeric field
               $request->input('rolling_fabrication', 0), // Numeric field
               $request->input('rolling_weightage', 0), // Numeric field
               $request->input('rolling_fabrication_amt', 0), // Numeric field
               $request->input('total_fabrication_amt', 0), // Numeric field
               $request->input('melting_loss_per', 0), // Numeric field
          
               $request->input('indirect_expenses', 0), // Numeric field
              
               $request->input('special_alloy_premium', 0), // Numeric field
               $request->input('quantity_based_premium', 0), // Numeric field
               $request->input('size_premium', 0), // Numeric field
               $request->input('hardness_based_premium', 0), // Numeric field
               $request->input('mics', 0)// Numeric field
              
            ]);

            return \App::make('redirect')->back();
        }   
    }

    //====================================================================================================
    public function get_baic_rate(request $request)
    {
        $compo_name = $request->q;

            $compo_rate_data = DB::table('raw_material_rate')
                                ->orderby('id','desc')
                                ->take(1)
                                 ->get();   

            $compo_master_data = DB::table('compositions')
                                 ->where('compo_name', $compo_name)
                                 ->get();

            
            $cu_per      = $compo_master_data[0]->cu;
            $cu_required = $compo_master_data[0]->cu_required;
            $zn_per      = $compo_master_data[0]->zn_per;
            $zn_required = $compo_master_data[0]->zn_required;
            $sn_per      = $compo_master_data[0]->sn_per;
            $sn_required = $compo_master_data[0]->sn_required;
            $pb_per      = $compo_master_data[0]->pb_per;
            $pb_required = $compo_master_data[0]->pb_required;
            $ni_per      = $compo_master_data[0]->ni_per;
            $ni_required = $compo_master_data[0]->ni_required;
            $fe_per      = $compo_master_data[0]->fe_per;
            $fe_required = $compo_master_data[0]->fe_required;
            $p_per       = $compo_master_data[0]->p_per;
            $p_required  = $compo_master_data[0]->p_required;
            $al_per      = $compo_master_data[0]->al_per;
            $al_required = $compo_master_data[0]->al_required;
            $mn_per      = $compo_master_data[0]->mn_per;
            $mn_required = $compo_master_data[0]->mn_required;
            $bi_per      = $compo_master_data[0]->bi_per;
            $bi_required = $compo_master_data[0]->bi_required;
            $si_per      = $compo_master_data[0]->si_per;
            $si_required = $compo_master_data[0]->si_required;
            $Ars_per     = $compo_master_data[0]->Ars_per;
            $Ars_required = $compo_master_data[0]->Ars_required;
            $s_per       = $compo_master_data[0]->s_per;
            $s_required  = $compo_master_data[0]->s_required;

            $elements = [
                'Copper' => ['per' => $cu_per, 'required' => $cu_required, 'rate' => $compo_rate_data[0]->cu_rate],
                'Zinc' => ['per' => $zn_per, 'required' => $zn_required, 'rate' => $compo_rate_data[0]->zn_rate],
                'Tin' => ['per' => $sn_per, 'required' => $sn_required, 'rate' => $compo_rate_data[0]->sn_rate],
                'Lead' => ['per' => $pb_per, 'required' => $pb_required, 'rate' => $compo_rate_data[0]->pb_rate],
                'Nickel' => ['per' => $ni_per, 'required' => $ni_required, 'rate' => $compo_rate_data[0]->ni_rate],
                'Iron' => ['per' => $fe_per, 'required' => $fe_required, 'rate' => $compo_rate_data[0]->fe_rate],
                'Phosphorus' => ['per' => $p_per, 'required' => $p_required, 'rate' => $compo_rate_data[0]->p_rate],
                'Aluminum' => ['per' => $al_per, 'required' => $al_required, 'rate' => $compo_rate_data[0]->al_rate],
                'Manganese' => ['per' => $mn_per, 'required' => $mn_required, 'rate' => $compo_rate_data[0]->mn_rate],
                'Bismuth' => ['per' => $bi_per, 'required' => $bi_required, 'rate' => $compo_rate_data[0]->bi_rate],
                'Silicon' => ['per' => $si_per, 'required' => $si_required, 'rate' => $compo_rate_data[0]->si_rate],
                'Arsenic' => ['per' => $Ars_per, 'required' => $Ars_required, 'rate' => $compo_rate_data[0]->Ars_rate],
                'Sulfur' => ['per' => $s_per, 'required' => $s_required, 'rate' => $compo_rate_data[0]->s_rate],
            ];

            $total_calculation = 0;
            $counter = 0;
            foreach ($elements as $element => $data) {
                if ($data['required'] > 0)
                {
                    $counter++;
                }
            }
            //==============================================================
            $total_calculation = 0;
            if($counter > 0)
                {                    
                    foreach ($elements as $element => $data) 
                        {
                            if($data['required'] > 0)
                                {
                                    $calculation = ((float)$data['per'] / 100) * (float)$data['rate']  ;
                                    $total_calculation += $calculation;
                                }
                                
                        }
                   echo $total_calculation;     
                } 
            else{
                  echo $total_calculation;
                }                  



            //===========================================================================================

    }
    


    //====================================================================================================

}




?>



























































