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
            $sundry_debtors = DB::table('sundry_debtors')                            
                            ->get();                    

            $party_name = $compo = $size =  $quantity = $hardness =  $product_form = $compo_rate_data = $compo_master_data = $compo_rate_diff_data = $rate_consideration = '';
          
            return view('RateCalculation.compo_rate_calculation', compact( 'party_name' , 'compo' , 'size' , 'hardness' , 'quantity', 'ratecalculation_data' , 'sundry_debtors' , 'compo_rate_diff_data' , 'compo_rate_data' , 'compo_master_data' ,  'product_form' , 'ratecalculation_data','compositions'));

        }    
        else
        {
           
            $compo = $request->compo;
            $size  = $request->size;
            $quantity  = $request->quantity;
            $hardness  = $request->hardness;
            $product_form = $request->product_form;
            $party_name =  $request->party_name;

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
                    
            $compo_master_data = DB::table('compositions')
                                    ->where('compo_name', $compo)
                                    ->get();

            $compo_rate_diff_data = DB::table('raw_material_rate_difference')
                                    ->orderby('id','desc')
                                    ->take(1)
                                    ->get();                                  
                                            
          
            $ratecalculation_data = DB::table('rate_master')
            ->where('compo', $compo)
            ->where('product_form', $product_form)
            ->where(function ($query) use ($size) {
                $query->where('min_size', '<=', $size)
                    ->where('max_size', '>=', $size);
            })
            ->where(function ($query) use ($quantity) {
                $query->where('min_qty', '<=', $quantity)
                    ->where('max_qty', '>=', $quantity);
            })
            ->where('hardness', $hardness)
            ->get();

            return view('RateCalculation.compo_rate_calculation', compact('party_name' , 'compo' , 'size' , 'hardness' , 'quantity', 'product_form' ,'ratecalculation_data' , 'sundry_debtors' , 'rate_consideration' , 'compo_rate_diff_data' , 'compo_rate_data' , 'compo_master_data' , 'ratecalculation_data','compositions'));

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
    
            if($request->isMethod('get'))
            {
                return view('RateCalculation.update', compact('compositions','fabrication_data' , 'id' , 'rate_master_data'));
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

        if($request->isMethod('get'))
        {
            return view('RateCalculation.form', compact('compositions','fabrication_data'));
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



























































