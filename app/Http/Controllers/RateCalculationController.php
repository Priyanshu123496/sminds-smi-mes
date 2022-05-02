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
        $pending_mso = 0;
        $compoarr = array();
        

        if($request->isMethod('get'))
        {
          $ratecalculation_data = DB::table('raw_material_rate')
                                  ->orderby('id','DESC')
                                  ->take(1)
                                  ->get();
          if(count($ratecalculation_data) > 0)
          {
              $copperrate  =   $ratecalculation_data[0]->copper;
              $zincrate    =   $ratecalculation_data[0]->zinc;
              $tinrate     =   $ratecalculation_data[0]->tin;
              $pcopperate =   $ratecalculation_data[0]->pcopper;
              $sirate      =   $ratecalculation_data[0]->silicon; 
              $mnrate      =   $ratecalculation_data[0]->manganese;
              $fabrication1 =  $ratecalculation_data[0]->fabrication1;
              $fabrication2 =  $ratecalculation_data[0]->fabrication2;

              $alloytype    =  $ratecalculation_data[0]->alloytype; 

              $totalfabrication  =  round(($fabrication1 +  $fabrication2) , 1);

              if($copperrate > 0 &&  $zincrate > 0)
              {
                  

                  $CuZn40             =  round((($copperrate * (60/100)) +  ($zincrate * (40/100))) , 1)  +  $totalfabrication;
                  $CuZn40_Basic_rate  =  round((($copperrate * (60/100)) +  ($zincrate * (40/100))) , 1);                  
                  $compoarr['CuZn40'] =  $CuZn40_Basic_rate.' + '.$totalfabrication.' = '.$CuZn40;

                  $CuZn39             =  round((($copperrate * (61/100)) +  ($zincrate * (39/100))) , 1)+  $totalfabrication;
                  $CuZn39_Basic_rate  =  round((($copperrate * (61/100)) +  ($zincrate * (39/100))) , 1);                  
                  $compoarr['CuZn39'] =  $CuZn39_Basic_rate.' + '.$totalfabrication.' = '.$CuZn39 ;

                  $CuZn38             =  round((($copperrate * (62/100)) +  ($zincrate * (38/100))) , 1)+  $totalfabrication;
                  $CuZn10_Basic_rate  =  round((($copperrate * (62/100)) +  ($zincrate * (38/100))) , 1);                  
                  $compoarr['CuZn38'] =  $CuZn10_Basic_rate.' + '.$totalfabrication.' = '.$CuZn38 ;

                  $CuZn37             =  round((($copperrate * (63/100)) +  ($zincrate * (37/100))) , 1 ) +   $totalfabrication;
                  $CuZn37_Basic_rate  =  round((($copperrate * (63/100)) +  ($zincrate * (37/100))) , 1);                 
                  $compoarr['CuZn37'] = $CuZn37_Basic_rate.' + '.$totalfabrication.' = '.$CuZn37;

                  $CuZn35             =  round((($copperrate * (65/100)) +  ($zincrate * (35/100))) , 1) +  $totalfabrication;
                  $CuZn35_Basic_rate  =  round((($copperrate * (65/100)) +  ($zincrate * (35/100))), 1);                
                  $compoarr['CuZn35'] =  $CuZn35_Basic_rate.' + '.$totalfabrication.' = '.$CuZn35;

                  $CuZn33             =  round((($copperrate * (67/100)) +  ($zincrate * (33/100))) , 1) +  $totalfabrication;
                  $CuZn33_Basic_rate  =  round((($copperrate * (67/100)) +  ($zincrate * (33/100))) , 1);                //  $CuZn33_Fabrication =  round($fabrication1 +  $fabrication2);
                  $compoarr['CuZn33'] =  $CuZn33_Basic_rate.' + '.$totalfabrication.' = '.$CuZn33;

                  $CuZn30             =  round((($copperrate * (70/100)) +  ($zincrate * (30/100))) , 1)+  $totalfabrication;
                  $CuZn30_Basic_rate  =  round((($copperrate * (70/100)) +  ($zincrate * (30/100))) , 1);                  
                  $compoarr['CuZn30'] =  $CuZn30_Basic_rate.' + '.$totalfabrication.' = '.$CuZn30 ;

                  $CuZn25             =  round((($copperrate * (75/100)) +  ($zincrate * (25/100))) , 1) +  $totalfabrication;
                  $CuZn25_Basic_rate  =  round((($copperrate * (75/100)) +  ($zincrate * (25/100))) , 1);                //  $CuZn25_Fabrication =  round($fabrication1 +  $fabrication2);
                  $compoarr['CuZn25'] =  $CuZn25_Basic_rate.' + '.$totalfabrication.' = '.$CuZn25 ;

                  $CuZn15             =  round((($copperrate * (85/100)) +  ($zincrate * (15/100))) , 1) +  $totalfabrication;
                  $CuZn15_Basic_rate  =  round((($copperrate * (85/100)) +  ($zincrate * (15/100))) , 1);                //  $CuZn15_Fabrication =  round($fabrication1 +  $fabrication2);
                  $compoarr['CuZn15'] =  $CuZn15_Basic_rate.' + '.$totalfabrication.' = '.$CuZn15 ;

                  $CuZn10             =  round((($copperrate * (90/100)) +  ($zincrate * (10/100))) , 1)+  $totalfabrication;
                  $CuZn10_Basic_rate  =  round((($copperrate * (90/100)) +  ($zincrate * (10/100))) , 1);                  
                  $compoarr['CuZn10'] =  $CuZn10_Basic_rate.' + '.$totalfabrication.' = '.$CuZn10 ;



                  // cuzn38 , 39 , 30

              
                 }
           else if($copperrate > 0 &&  $tinrate > 0) 
              {                 
                 
                 
                  $tempCuSn7         =  round(((($copperrate * (93/100)) +  ($tinrate * (7/100)) + ($pcopperate * (2/100)))* 102/100) , 1)  +  $totalfabrication;
                  $CuSn7_Basic_rate  =  round(((($copperrate * (93/100)) +  ($tinrate * (7/100)) + ($pcopperate * (2/100)) ) * 102/100) , 1);
                  $compoarr['CuSn7'] =  $CuSn7_Basic_rate.' + '.$totalfabrication.' = '.$tempCuSn7 ; //round($CuSn7);
                  
                  $tempCuSn5         =  round(((($copperrate * (95/100)) +  ($tinrate * (5/100)) + ($pcopperate * (2/100))) * 102/100) , 1) +  $totalfabrication;
                  $CuSn5_Basic_rate  =  round(((($copperrate * (95/100)) +  ($tinrate * (5/100)) + ($pcopperate * (2/100)) ) * 102/100) , 1);
                  $compoarr['CuSn5'] = $CuSn5_Basic_rate.' + '.$totalfabrication.' = '.$tempCuSn5 ; //round($tempCuSn5);
                 
                  $tempCuSn2         = round(((($copperrate * (98/100)) +  ($tinrate * (2/100)) + ($pcopperate * (2/100)) ) * 102/100) , 1) +  $totalfabrication;
                  $CuSn2_Basic_rate  = round(((($copperrate * (98/100)) +  ($tinrate * (2/100)) + ($pcopperate * (2/100)) ) * 102/100) , 1);
                  $compoarr['CuSn2'] = $CuSn2_Basic_rate.' + '.$totalfabrication.' = '.$tempCuSn2 ; 
                
              
                }   
          else if($copperrate > 0 &&  $sirate > 0  &&  $mnrate > 0)   
              {
               
              
                $CuSi3Mn1                = round((($copperrate * (96/100)) +  ($sirate * (3/100)) +  ($mnrate * (1/100))) , 1) +  $totalfabrication;
                $CuSi3Mn1_Basic_rate     = round((($copperrate * (96/100)) +  ($sirate * (3/100)) +  ($mnrate * (1/100))) , 1);
                $compoarr['CuSi3Mn1']    = $CuSi3Mn1_Basic_rate.' + '.$totalfabrication.' = '.$CuSi3Mn1;

                $CuSi1Mn1                = round((($copperrate * (98/100)) +  ($sirate * (1/100)) +  ($mnrate * (1/100))) , 1)  +  $totalfabrication;
                $CuSi1Mn1_Basic_rate     = round((($copperrate * (98/100)) +  ($sirate * (1/100)) +  ($mnrate * (1/100))) , 1);
                $compoarr['CuSi1Mn1']    = $CuSi1Mn1_Basic_rate.' + '.$totalfabrication.' = '.$CuSi1Mn1;
                
              }
         else {
                 echo '<script>alert("Please enter at least one metal rate other than copper.");</script>';
                 return \App::make('redirect')->back();
              }

         

              /// calculation ends
            

          }
          else
          {
              $copperrate  = 0;
              $zincrate    = 0;
              $tinrate     = 0;
              $pcopperate  = 0;
              $sirate      = 0;
              $mnrate      = 0;
              $fabrication1 = 0;
              $fabrication2 = 0;
              $alloytype  = 0; 
             
          }
          return view('RateCalculation.index', compact('alloytype' ,'ratecalculation_data','compoarr' , 'pending_mso' , 'copperrate' , 'zincrate' , 'tinrate' , 'pcopperate' , 'sirate' , 'mnrate' , 'fabrication1' , 'fabrication2'));
        }
        else  
        {
              //dd($request);
              $copperrate   = $request->copperrate;

              $zincrate     = $request->zincrate;
              if($zincrate == '') {$zincrate = 0;}
              
              $tinrate      = $request->tinrate;
              if($tinrate == '') {$tinrate = 0;}

              $pcopperate   = $request->pcopperate;
              if($pcopperate == '') {$pcopperate = 0;}

              $sirate       = $request->sirate;
              if($sirate == '') {$sirate = 0;}

              $mnrate       = $request->mnrate;
              if($mnrate == '') {$mnrate = 0;}

              $fabrication1 = $request->fabrication1;
              if($fabrication1 == '') {$fabrication1 = 0;} 

              $fabrication2 = $request->fabrication2;
              if($fabrication2 == '') {$fabrication2 = 0;} 
              $alloytype    = $request->alloytypecmb;

              
                 //insert

                 DB::insert('insert into raw_material_rate(copper,zinc,tin,pcopper,silicon,manganese,fabrication1,fabrication2 , alloytype)
                 values(?,?,?,?,?,?,?,?,?)',
                 [$copperrate , $zincrate , $tinrate , $pcopperate , $sirate , $mnrate , $fabrication1 , $fabrication2 , $alloytype ]);
                              
                

                 return \App::make('redirect')->back();
        }  
    }

}    






























































?>