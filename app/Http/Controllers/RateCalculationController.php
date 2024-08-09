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
            $ratecalculation_data = DB::table('raw_material_rate')
                                  ->orderby('id','DESC')
                                  ->take(1)
                                  ->get();

            $compositions = DB::table('compositions')
                            ->get();                      
             
          
            return view('RateCalculation.compo_rate_calculation', compact('ratecalculation_data','compositions'));

        }    
        else
        {
            dd($request);
        }
    }

    //=====================================================================================================

    public function get_compo_data(request $request)
        {
           
            $compo_name = $request->q;

            $compo_rate_data = DB::table('raw_material_rate')
                                 ->get();   

            $compo_master_data = DB::table('compositions')
                                 ->where('compo_name', $compo_name)
                                 ->get();

            // $cu_per      = $compo_master_data[0]->cu;
            // $cu_required = $compo_master_data[0]->cu_required;
            // $zn_per      = $compo_master_data[0]->zn_per;
            // $zn_required = $compo_master_data[0]->zn_required;
            // $sn_per      = $compo_master_data[0]->sn_per;
            // $sn_required = $compo_master_data[0]->sn_required;
            // $pb_required = $compo_master_data[0]->sn_required;
            // $pb_per      = $compo_master_data[0]->pb_per;
            // $ni_required = $compo_master_data[0]->ni_required;
            // $ni_per      = $compo_master_data[0]->ni_per;
            // $fe_required = $compo_master_data[0]->fe_required;
            // $fe_per      = $compo_master_data[0]->fe_per;  
            // $p_required  = $compo_master_data[0]->p_required; 
            // $p_per       = $compo_master_data[0]->p_per; 
            // $al_required  = $compo_master_data[0]->al_required; 
            // $al_per       = $compo_master_data[0]->al_per;
            // $mn_required  = $compo_master_data[0]->mn_required; 
            // $mn_per       = $compo_master_data[0]->mn_per;
            // $bi_required  = $compo_master_data[0]->bi_required; 
            // $bi_per       = $compo_master_data[0]->bi_per;
            // $si_required  = $compo_master_data[0]->si_required; 
            // $si_per       = $compo_master_data[0]->si_per;
            // $Ars_required  = $compo_master_data[0]->Ars_required; 
            // $Ars_per       = $compo_master_data[0]->Ars_per;
            // $s_required  = $compo_master_data[0]->s_required; 
            // $s_per       = $compo_master_data[0]->s_per;

            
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

    //=====================================================================================================

}




?>



























































