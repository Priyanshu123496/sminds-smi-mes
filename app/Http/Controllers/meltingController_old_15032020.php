<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Notifications\CustomEmail;
use MAIL;
use Auth;
/*
        This controller is created for generating melting_weight,melting,and melting analysis pages
        the functionality of this page are:

        - entry record of melting data
        - getting proper weight of material for melting
        -datewise showing melting record

      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries

*/
class meltingController extends Controller
{
    //function for melting material weight
    public function meltingwt (request $request)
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
          if ($request->isMethod('get'))
          {

              return view('melting.weight',compact('access_pages','sub_type'));
          }

          //on submit code start
          else
          {
                      //fetching data
                     $crucible_no = $request->txtcruce;
                     $batch = $request->txtbatch;
                     $compo = $request->compo;
                     $c1 = $request->txtc1;
                     $c2 = $request->txtc2;
                     $c3 = $request->txtc3;
                     $c4 = $request->txtc4;
                     $c5 = $request->txtc5;
                     $c6 = $request->txtc6;
                     $z1 = $request->txtz1;
                     $z2 = $request->txtz2;
                     $z3 = $request->txtz3;
                     $z4 = $request->txtz4;
                     $p1 = $request->txtp1;
                     $p2 = $request->txtp2;
                     $totalc = $request->txttotal;
                     $totalz = $request->txtztotal;
                     $totalp = $request->txtptotal;
                     $accepz = $request->txtez;
                     $accepc = $request->txtec;
                     $accepp = $request->txtep;
                     $copcr = $request->txtcr;
                     $zinr = $request->txtzr;
                     $pbr = $request->txtpbr;
                     $scrap = $request->scrap;
                     $rmela = $request->rmela;

                     if($zinr > 0.200)
                			{
                        echo"<script>
                				alert('तांबा के मुताबिक जस्ता ' + $zinr + ' किलोग्राम  कम है' );
                			</script>";
                			}
                			if($copcr > 0.200)
                			{
                        echo"<script>
                				alert(' जस्ता के  मुताबिक तांबा  ' + $copcr + ' किलोग्राम  कम है' );
                			</script>";
                			}
                			if($pbr > 0.200)
                			{
                        echo"<script>
                				alert(' पी तांबा  ' + $pbr + ' किलोग्राम  कम है' );
                			</script>";
                			}

                			if($compo == 'CuSn2' || $compo == 'CuSn5')
                				{
                						$totalmela = $totalc + $totalz + $totalp + $scrap + $rmela;
                				}
                				else
                				{
                						$totalmela = $totalc + $totalz + $scrap + $rmela;
                				}
                			if($crucible_no == 0)
                			{
                				$crucible_no = 0;
                				echo " <script> alert('...क्रूसिबल नंबर दर्ज करें...');
                        </script>";
                				return \App::make('redirect')->back();
                			}
                			if($batch == 0)
                			{
                				$batch = 0;
                				echo " <script> alert(''...बैच संख्या दर्ज करें...');
                        </script>";
                			     return \App::make('redirect')->back();
                			}
                			if($compo == "null")
                			{
                				$compo =null;
                				echo  "<script> alert('...Composition दर्ज करें ...');
                        </script>";
                			return \App::make('redirect')->back();
                			}

                			if($c1 == 0)
                			{
                				$c1 = 0;
                			}
                			if($c2 == 0)
                			{
                				$c2 = 0;
                			}
                			if($c3 == 0)
                			{
                				$c3 = 0;
                			}
                			if($c4 == 0)
                			{
                				$c4 = 0;
                			}
                			if($c5 == 0)
                			{
                				$c5 = 0;
                			}
                			if($c6 == 0)
                			{
                				$c6 = 0;
                			}
                			if($z1 == 0)
                			{
                				$z1 = 0;
                			}
                			if($z2 == 0)
                			{
                				$z2 = 0;
                			}
                			if($z3 == 0)
                			{
                				$z3 = 0;
                			}
                			if($z4 == 0)
                			{
                				$z4 = 0;
                			}
                			if($p1 == 0)
                			{
                				$p1 = 0;
                			}
                			if($p2 == 0)
                			{
                				$p2 = 0;
                			}
                      $melting_batch = DB::table('melting_batch_wt')
                                      ->orderBy('melting_ba_wid','desc')
                                      ->first();
                      // Nagashree-Priyanshu : 10-03-2020 added following code to control batch no.
                      if(count($melting_batch) == 0)
                      {
                        $batch = 1;
                      }
                      else {
                        $batch = $melting_batch->batch_no + 1;
                        $row_id = $melting_batch->melting_ba_wid;
                      }
                      // Nagashree-Priyanshu : 10-03-2020 added following to fix furnace no as crucible Number
                      $crucible_no = 1;

                      // Nagashree-Priyanshu : 10-03-2020 updating previous batch total kgs Total_Kg_Melted
                      if($rmela != 0 && $batch != 1)
                      {
                        $prev_kg_melted = $melting_batch->total_kg - $rmela;
                        DB::table('melting_batch_wt')
                          ->where('melting_ba_wid',$row_id)
                          ->update([
                                'total_kg' => $prev_kg_melted
                                ]);
                      }
                      //insert record into melting_batch_wt table
                      DB::insert('insert into melting_batch_wt (crucible_no, batch_no,
                                                                compo, total_kg, Cu_we1,
                                                                Cu_we2, Cu_we3, Cu_we4,
                                                                Cu_we5, Cu_we6, Zn_we1,
                                                               Zn_we2, Zn_we3, Zn_we4,
                                                                pb_we1, pb_we2)
                                                            values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                            [$crucible_no,$batch,$compo,$totalmela,
                                                            $c1,$c2,$c3,$c4,$c5,
                                                            $c6,$z1,$z2,$z3,$z4,$p1,
                                                            $p2]);
                     return \App::make('redirect')->back();
          }  //end else of melting weight function
    }//melting weight function end

    //13-03-2020 Nagashree: new sub- melting function start
    public function m_index (request $request)
    {
      $melting = DB::table('melting_batch_wt')
                ->orderBy('melting_ba_wid','desc')
                ->first();
        $flag=0;
                error_reporting(0);
                //fetching data
                $Crucible_No = "1";
                $Batch_No = $melting->batch_no;
                $Grade = $melting->compo;
                $Total_Kg_Melted = $melting->total_kg;
                //print_r($melting);
        if ($request->isMethod('get'))
        {
             return view('melting.m_index',compact('Crucible_No','Batch_No','Grade','Total_Kg_Melted'));
        }
        else {
    //      dd($request);
          // 13-03-2020 Nagashree Priyanshu : Time stamp
          //$time_m = date("d:M:Y h:i:s");
          // 13-03-2020 Nagashree Priyanshu : Furnace No.
          $crucible_no = $request->crucible_no;
          // 13-03-2020 Nagashree Priyanshu : Melting Batch No.
          $melting_batch_no =$request->galai_no;
          // 13-03-2020 Nagashree Priyanshu : Compostion of current Melting
          $composition =$request->compo;
          // 13-03-2020 Nagashree Priyanshu : Total quantity of current melting batch
          $prev_qty =$request->total_qty;
          // 13-03-2020 Nagashree Priyanshu : Brass scrap qty
          $brass_qty=$request->txtb1;
          // 13-03-2020 Nagashree Priyanshu : Brass scrap composition
          $added_composition =$request->txtcomp2;
          // 13-03-2020 Nagashree Priyanshu : Zinc for brass
          $zinc_for_brass =$request->txtz1;
          // 13-03-2020 Nagashree Priyanshu : copper for brass
          $copper_for_brass =$request->txtc1;
          // 13-03-2020 Nagashree Priyanshu :zinc according to copper
          $zinc_ind_wt =$request->txtz2;
          // 13-03-2020 Nagashree Priyanshu : copper according to zinc
          $copper_ind_wt=$request->txtc2;

          if ($brass_qty != 0)
          {// 13-03-2020 Nagashree Priyanshu: Brass scrap is taken
            $zinc_wt = $zinc_for_brass;
            $copper_wt = $copper_for_brass;
          }
          else {
            // 13-03-2020 Nagashree Priyanshu : Copper & zinc Taken
            $brass_qty = 0;
            $added_composition = 0;
            $zinc_wt = $zinc_ind_wt;
            $copper_wt = $copper_ind_wt;
          }
          // 13-03-2020 Nagashree Priyanshu : Final Total in kgs
          $total_wt_final = $prev_qty + $brass_qty + $zinc_wt + $copper_wt ;
        }
        // 13-03-2020 Nagashree Priyanshu : Inserting to DB
        DB::insert('insert into melting_wt_data (crucible_no,melting_batch_no,
                                                  melting_compo,brass_wt,brass_compo,
                                                  zinc_wt,copper_wt)
                                                  values(?,?,?,?,?,?,?)',
                                              [$crucible_no,$melting_batch_no,$composition,
                                              $brass_qty,$added_composition,$zinc_wt,$copper_wt ]);

        DB::table('melting_batch_wt')
          ->where('crucible_no',$crucible_no)
          ->where('batch_no',$melting_batch_no)
          ->update([
                  'total_kg' => $total_wt_final,
                  ]);
                  return \App::make('redirect')->back();
    }

    //melting function start
    public function index (request $request)
    {
      /*$user_party = DB::table('users')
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
      }*/
        $melting = DB::table('melting')
                  ->orderBy('id','desc')
                  ->first();
          $flag=0;
                  error_reporting(0);
                  //fetching data
                  if($melting->M_C_Stop_time == "00:00:00" || $melting->Gas_Reading_On_M_C_Start_time == "0" || $melting->Gas_Reading_On_M_C_STOP_time=="0")
              		{

              			$flag=1;
              			$Crucible_No = $melting->Crucible_No;
              			$Batch_No = $melting->Batch_No;
              			$Melting_Start_time = $melting->Melting_Start_time;
              			$Gas_reading_Melting_Start_time = $melting->Gas_reading_Melting_Start_time;
              			$Grade = $melting->Grade;
                    if($melting->M_C_Start_time == "")
                    {
                      $M_C_Start_time=time();
                    }
                    else
                    {
                      // code...
                      $M_C_Start_time = $melting->M_C_Start_time;
                    }
                    if($melting->Gas_Reading_On_M_C_Start_time == '')
                    {
                      $Gas_Reading_On_M_C_Start_time = '0';
                    }
                    else
                    {
                      // code...
                    $Gas_Reading_On_M_C_Start_time = $melting->Gas_Reading_On_M_C_Start_time;
                    }

                    if($melting->M_C_Stop_time == "")
                    {
                      $M_C_Stop_time=time();
                    }
                    else
                    {
                      // code...
                      $M_C_Stop_time = $melting->M_C_Stop_time;
                    }
              			$Gas_Reading_On_M_C_STOP_time = $melting->Gas_Reading_On_M_C_STOP_time;
              			$Total_Kg_Melted = $melting->Total_Kg_Melted;
              			$D_C_die_Size_1 = $melting->die_Size_1;
              			$D_C_die_Size_2 = $melting->die_Size_2;
              			$D_C_die_Size_3 = $melting->die_Size_3;
              			$D_C_die_Size_4 = $melting->die_Size_4;
              			$D_C_die_Size_5 = $melting->die_Size_5;
              			$D_C_die_Size_6 = $melting->die_Size_6;
              			$D_C_die_Size_7 = $melting->die_Size_7;
              			$D_C_die_Size_8 = $melting->die_Size_8;
              			$D_C_No_1 = $melting->D_C_No_1;
              			$D_C_No_2 = $melting->D_C_No_2;
              			$D_C_No_3 = $melting->D_C_No_3;
              			$D_C_No_4 = $melting->D_C_No_4;
              			$D_C_No_5 = $melting->D_C_No_5;
              			$D_C_No_6 = $melting->D_C_No_6;
              			$D_C_No_7 = $melting->D_C_No_7;
              			$D_C_No_8 = $melting->D_C_No_8;
              			$New_Die_added_1 = $melting->New_Die_added_1;
              			$New_Die_added_2 = $melting->New_Die_added_2;
              			$New_Die_added_3 = $melting->New_Die_added_3;
              			$New_Die_added_4 = $melting->New_Die_added_4;
              			$New_Die_added_5 = $melting->New_Die_added_5;
              			$New_Die_added_6 = $melting->New_Die_added_6;
              			$New_Die_added_7 = $melting->New_Die_added_7;
              			$New_Die_added_8 = $melting->New_Die_added_8;

              		}//end if

              		else
              		{
              			$Crucible_No = $melting->Crucible_No;
              			$Batch_No = $melting->Batch_No+1;
              			$Grade = "Grade";
                    $M_C_Start_time = '00:00';
                    $Gas_Reading_On_M_C_Start_time = '0';
                    $M_C_Stop_time = '00:00';
                    $Gas_Reading_On_M_C_STOP_time = 0;
                    $Total_Kg_Melted = $melting->Total_Kg_Melted;
              			$D_C_die_Size_1 = $melting->die_Size_1;
              			$D_C_die_Size_2 = $melting->die_Size_2;
              			$D_C_die_Size_3 = $melting->die_Size_3;
              			$D_C_die_Size_4 = $melting->die_Size_4;
              			$D_C_die_Size_5 = $melting->die_Size_5;
              			$D_C_die_Size_6 = $melting->die_Size_6;
              			$D_C_die_Size_7 = $melting->die_Size_7;
              			$D_C_die_Size_8 = $melting->die_Size_8;
              			$D_C_No_1 = $melting->D_C_No_1;
              			$D_C_No_2 = $melting->D_C_No_2;
              			$D_C_No_3 = $melting->D_C_No_3;
              			$D_C_No_4 = $melting->D_C_No_4;
              			$D_C_No_5 = $melting->D_C_No_5;
              			$D_C_No_6 = $melting->D_C_No_6;
              			$D_C_No_7 = $melting->D_C_No_7;
              			$D_C_No_8 = $melting->D_C_No_8;
                    $New_Die_added_1 = 0;
              			$New_Die_added_2 = 0;
              			$New_Die_added_3 = 0;
              			$New_Die_added_4 = 0;
              			$New_Die_added_5 = 0;
              			$New_Die_added_6 = 0;
              			$New_Die_added_7 = 0;
              			$New_Die_added_8 = 0;

              		}//end else

        $melting_wt = DB::table('melting_batch_wt')
                    ->where('crucible_no',$Crucible_No)
                    ->where('batch_no',$Batch_No)
                    ->get();
        $total_mela=$melting_wt[0]->total_kg;
			  $compo=$melting_wt[0]->compo;
        //echo $Grade;
                  //print_r($melting_wt);
          if ($request->isMethod('get'))
            {
               return view('melting.index',compact('Crucible_No','Batch_No','Melting_Start_time','Gas_reading_Melting_Start_time','Grade','M_C_Start_time','Gas_Reading_On_M_C_Start_time','M_C_Stop_time','Gas_Reading_On_M_C_STOP_time','Total_Kg_Melted','total_mela',
                'D_C_die_Size_1','D_C_die_Size_2','D_C_die_Size_3','D_C_die_Size_4','D_C_No_1','D_C_No_2','D_C_No_3','D_C_No_4',
                'New_Die_added_1','New_Die_added_2','New_Die_added_3','New_Die_added_4','D_C_die_Size_5','D_C_die_Size_6','D_C_die_Size_7',
                'D_C_die_Size_8','D_C_No_5','D_C_No_6','D_C_No_7','D_C_No_8','New_Die_added_5','New_Die_added_6','New_Die_added_7','New_Die_added_8','total_mela','compo','access_pages','sub_type'));
          }
          //on submit code
          else
          {
          //  echo "hello";
          //flag=0 when first tme load the page with  new crucible and new batch_no
            if($flag==0)
              {
                /*print_r($machine_gas_start);*/
                $crucible_no = $galai_no = $gas_read_start = $machine_gas_start=0;
                $compo = $machine_start = $start_time = $machine_stop ="00:00:00";
                $machine_gas_stop = $total_qty = $rod1 = $rod2 =$rod3 = $rod4 = 0;
                $rod5 = $rod6 =$rod7 =$rod8 =$dia1 = $dia2 =$dia3 =$dia4 =$dia5 =0;
                $dia6 =$dia7 =$dia8 =$new1 =$new2 =$new3 =$new5 =$new4 =  $new6 =$new7 =$new8 = 0;
                  $crucible_no = $request->crucible_no;
                  $galai_no = $request->galai_no;
                  $start_time = $request->start_time;
                  $gas_read_start = $request->gas_read_start;
                  $compo = $request->compo;
                  $machine_start = $request->machine_start;
                  $machine_gas_start = $request->machine_gas_start;
                  $machine_stop = $request->machine_stop;
                  $machine_gas_stop = $request->machine_gas_stop;
                  $total_qty = $request->total_qty;
                  $rod1 = $request->rod1;
                  $rod2 = $request->rod2;
                  $rod3 = $request->rod3;
                  $rod4 = $request->rod4;
                  $rod5 = $request->rod5;
                  $rod6 = $request->rod6;
                  $rod7 = $request->rod7;
                  $rod8 = $request->rod8;
                  $dia1 = $request->dia1;
                  $dia2 = $request->dia2;
                  $dia3 = $request->dia3;
                  $dia4 = $request->dia4;
                  $dia5 = $request->dia5;
                  $dia6 = $request->dia6;
                  $dia7 = $request->dia7;
                  $dia8 = $request->dia8;
                  $new1 = $request->new1;
                  $new2 = $request->new2;
                  $new3 = $request->new3;
                  $new4 = $request->new4;
                  $new5 = $request->new5;
                  $new6 = $request->new6;
                  $new7 = $request->new7;
                  $new8 = $request->new8;
                  if($crucible_no != "")
                  {

                    if($compo == "CuZn40")
                    {
                      $density = "8.40";
                    }
                    if($compo == "CuZn37")
                    {
                      $density = "8.45";
                    }
                    if($compo == "CuZn35")
                    {
                      $density = "8.45";
                    }
                    if($compo == "CuZn30")
                    {
                      $density = "8.55";
                    }
                    if($compo == "CuZn20")
                    {
                      $density = "8.67";
                    }
                    if($compo == "CuZn15")
                    {
                      $density = "8.65";
                    }
                    if($compo == "CuSn2")
                    {
                      $density = "8.9";
                    }
                    if($compo == "CuSn5")
                    {
                      $density = "8.85";
                    }
                    if($compo == "Cu")
                    {
                      $density = "8.96";
                    }
                    if($compo == "CuSi1")
                    {
                      $density = "8.75";
                    }
                    $pulley="127";
                    //insert record into melting table
                    DB::insert('insert into melting (Crucible_No,Batch_No,
                                                              Melting_Start_time,Gas_reading_Melting_Start_time,
                                                              Grade,M_C_Start_time,Gas_Reading_On_M_C_Start_time,
                                                              M_C_Stop_time,Gas_Reading_On_M_C_STOP_time,Total_Kg_Melted,
                                                              die_Size_1,D_C_No_1,New_Die_added_1,die_Size_2,D_C_No_2,
                                                              New_Die_added_2,die_Size_3,D_C_No_3,New_Die_added_3,die_Size_4,
                                                              D_C_No_4,New_Die_added_4,die_Size_5,D_C_No_5,New_Die_added_5,
                                                               die_Size_6,D_C_No_6,New_Die_added_6,die_Size_7,D_C_No_7,New_Die_added_7,
                                                                die_Size_8,D_C_No_8,New_Die_added_8,Pulley_dia,Density)
                                values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                          [$crucible_no,$galai_no,$start_time,$gas_read_start,
                                                          $compo,$machine_start,$machine_gas_start,$machine_stop,
                                                          $machine_gas_stop,$total_qty,$rod1,$dia1,$new1,
                                                          $rod2,$dia2,$new2,$rod3,$dia3,$new3,
                                                          $rod4,$dia4,$new4,$rod5,$dia5,$new5,
                                                          $rod6,$dia6,$new6,$rod7,$dia7,$new7,
                                                          $rod8,$dia8,$new8,$pulley,$density ]);

                                                        ///return \App::make('redirect')->back();
         } //end if
      } //end if

      else
      {
        // code...
        /*$test = "i am here".$machine_gas_start;
        print_r($test);*/
        //fetching record for aleready exist batch no in the melting table
        $crucible_no = $request->crucible_no;
        $galai_no = $request->galai_no;
        $start_time = $request->start_time;
        $gas_read_start = $request->gas_read_start;
        $compo = $request->compo;
        $machine_start = $request->machine_start;
        $machine_gas_start = $request->machine_gas_start;
        $machine_stop = $request->machine_stop;
        $machine_gas_stop = $request->machine_gas_stop;
        $total_qty = $request->total_qty;
        $rod1 = $request->rod1;
        $rod2 = $request->rod2;
        $rod3 = $request->rod3;
        $rod4 = $request->rod4;
        $rod5 = $request->rod5;
        $rod6 = $request->rod6;
        $rod7 = $request->rod7;
        $rod8 = $request->rod8;
        $dia1 = $request->dia1;
        $dia2 = $request->dia2;
        $dia3 = $request->dia3;
        $dia4 = $request->dia4;
        $dia5 = $request->dia5;
        $dia6 = $request->dia6;
        $dia7 = $request->dia7;
        $dia8 = $request->dia8;
        $new1 = $request->new1;
        $new2 = $request->new2;
        $new3 = $request->new3;
        $new4 = $request->new4;
        $new5 = $request->new5;
        $new6 = $request->new6;
        $new7 = $request->new7;
        $new8 = $request->new8;
        if($compo == "CuZn40")
        {
          $density = "8.40";
        }
        if($compo == "CuZn37")
        {
          $density = "8.45";
        }
        if($compo == "CuZn35")
        {
          $density = "8.45";
        }
        if($compo == "CuZn30")
        {
          $density = "8.55";
        }
        if($compo == "CuZn20")
        {
          $density = "8.67";
        }
        if($compo == "CuZn15")
        {
          $density = "8.65";
        }
        if($compo == "CuSn2")
        {
          $density = "8.9";
        }
        if($compo == "CuSn5")
        {
          $density = "8.85";
        }
        if($compo == "Cu")
        {
          $density = "8.96";
        }
        if($compo == "CuSi1")
        {
          $density = "8.75";
        }
        /*if($machine_start != "" && $machine_stop == "")
        {
          $sql1 = "SELECT * FROM `melting_casting_config` WHERE state = 2";
          $result1 = $conn->query($sql1);
          if ($result1->num_rows > 0)
          {
            while($row = $result1->fetch_assoc())
            {
              $sec = $row['value;
              $state = $row['state;
            }
          }
          $result = exec("C:\python34\python C:\Users\admin\PycharmProjects\alert_mail\melting_alert.py ". $sec ." ". $state);
          //echo "timer of 4 hours";
        }

*/
        //alert mail for casting-melting and consumption if above then required


        $f_mail = "Batch No = ".$galai_no;
        $t_alert = "";
        if($gas_read_start != "0" && $machine_gas_start != "0")
        {
          $result2 = DB::table('melting_casting_config')
                    ->where('state','Melting_gas_reading')
                    ->get();
          $value_con1 = $result2[0]->s_value;
          $a1 = $machine_gas_start-$gas_read_start;
          if($a1 > $value_con1)
          {
            $f_mail.= "Melting Start Gas Reading =".$gas_read_start."
            Machine Start Gas Reading = ".$machine_gas_start;
            //echo "mail: Melting Gas Reading is more then desired";
            $t_alert.= "";
            $t_alert.="Melting Gas Reading is (".$a1.") more then desired(".$value_con1.")";
          }
        }
        if($machine_gas_stop != "0" && $machine_gas_start != "0")
        {
                $result2 = DB::table('melting_casting_config')
                    ->where('state','Casting_gas_reading')
                    ->get();
                  $value_con2 = $result2[0]->s_value;
          $b1= $machine_gas_stop-$machine_gas_start;
          if($b1 > $value_con2)
          {
            $f_mail.= "Gas Reading On M/C Start time = ".$machine_gas_stop."Gas Reading On M/C STOP time = ".$machine_gas_start;
            //echo "mail: Casting Gas Reading is more then desired";
            $t_alert.= "";
            $t_alert.="Casting Gas Reading is (".$b1.") which is more then desired(".$value_con2.")";
          }
        }
        $final_mail = "";
        $final_mail.=$t_alert;
        if($machine_gas_stop != "0")
        {
          if($t_alert != "")
          {
            $result2 = DB::table('melting_casting_config')
                ->where('state','Total_consumption')
                ->get();
              $value_con3 = $result2[0]->s_value;
            if(($a1+$b1) > $value_con3)
            {
              $sum =$a1+$b1;
              $f_mail.= "Total Consumption = ".$sum;
              //echo "mail: Casting Gas Reading is more then desired";
              $final_mail.="Total Consumption is (".$sum.") more then desired(".$value_con3.")";
            }
          }
        }
        if($final_mail != "")
        {
          //echo "mail : $final_mail";
          $f_mail.= "".$final_mail;
          $admin_email = "sfapps.smi@gmail.com";
          $subject = "Melting reading alerts";
          $headers = "From: crmteam.smi@gmail.com" . "\r\n";
          //echo $f_mail;
          mail($admin_email, $subject, $f_mail, $headers);//mail function
          ///return back();
        }
        //end
          //client side alert
        if($machine_start != "00:00:00" && $machine_stop != "00:00:00")
        {
          //echo "timer of 15 min";
        /*  $test = "i am there".$machine_gas_start;
          print_r($test);*/
              $flag=0;
              $comment="";

              if($machine_start > $machine_stop)
              {
                $comment.= "मशीन ख़तम टाइम, मशीन शुरू टाइम से ज्यादा होना चाहिए";
                $flag=1;
              }
              if($start_time >= $machine_start)
              {
                $comment.= "मशीन शुरू टाइम, गलाइ शुरू टाइम से ज्यादा होना चाहिए";
                $flag=1;
              }
              //update record in melting table
              DB::table('melting')
                ->where('Crucible_No',$crucible_no)
                ->where('Batch_No',$galai_no)
                ->update([
                        'Crucible_No' => $crucible_no,
                        'Batch_No'=>$galai_no,'Melting_Start_time'=>$start_time,
                        'Gas_reading_Melting_Start_time'=>$gas_read_start,'Grade'=>$compo,
                        'M_C_Start_time'=>$machine_start,
                        'Gas_Reading_On_M_C_Start_time'=>$machine_gas_start,
                        'M_C_Stop_time'=>$machine_stop,'Gas_Reading_On_M_C_STOP_time'=>$machine_gas_stop,
                        'Total_Kg_Melted'=>$total_qty,'die_Size_1'=>$rod1,
                        'D_C_No_1'=>$dia1,'New_Die_added_1'=>$new1,'die_Size_2'=>$rod2,
                        'D_C_No_2'=>$dia2,'New_Die_added_2'=>$new2,'die_Size_3'=>$rod3,
                        'D_C_No_3'=>$dia3,'New_Die_added_3'=>$new3,'die_Size_4'=>$rod4,
                        'D_C_No_4'=>$dia4,'New_Die_added_4'=>$new4,'die_Size_5'=>$rod5,
                        'D_C_No_5'=>$dia5,'New_Die_added_5'=>$new5,'die_Size_6'=>$rod6,
                      'D_C_No_6'=>$dia6,'New_Die_added_6'=>$new6,'die_Size_7'=>$rod7,
                        'D_C_No_7'=>$dia7,'New_Die_added_7'=>$new7,'die_Size_8'=>$rod8,
                        'D_C_No_8'=>$dia8,'New_Die_added_8'=>$new8,'Density'=>$density
                        ]);
                        /*$test = "i am everyhere".$machine_gas_start;
                        print_r($test);*/
              $n = 0;
              if($flag == 1)
              {
                  echo ("<SCRIPT LANGUAGE='JavaScript'>
                  window.alert('".$comment."')
                  window.location.href='/melting';
                  </SCRIPT>");
                $n = 1;
              }
              if($n == 0)
              {
                return \App::make('redirect')->back();
              }
        }
        else
        {
            //update record in melting table
            /*$test = "i am somewhere".$machine_gas_start;
            print_r($test);*/
             DB::table('melting')
               ->where('Crucible_No',$crucible_no)
               ->where('Batch_No',$galai_no)
               ->update([
                       'Crucible_No' => $crucible_no,
                       'Batch_No'=>$galai_no,'Melting_Start_time'=>$start_time,
                       'Gas_reading_Melting_Start_time'=>$gas_read_start,'Grade'=>$compo,
                       'M_C_Start_time'=>$machine_start,
                       'Gas_Reading_On_M_C_Start_time'=>$machine_gas_start,
                       'M_C_Stop_time'=>$machine_stop,'Gas_Reading_On_M_C_STOP_time'=>$machine_gas_stop,
                       'Total_Kg_Melted'=>$total_qty,'die_Size_1'=>$rod1,
                       'D_C_No_1'=>$dia1,'New_Die_added_1'=>$new1,'die_Size_2'=>$rod2,
                       'D_C_No_2'=>$dia2,'New_Die_added_2'=>$new2,'die_Size_3'=>$rod3,
                       'D_C_No_3'=>$dia3,'New_Die_added_3'=>$new3,'die_Size_4'=>$rod4,
                       'D_C_No_4'=>$dia4,'New_Die_added_4'=>$new4,'die_Size_5'=>$rod5,
                       'D_C_No_5'=>$dia5,'New_Die_added_5'=>$new5,'die_Size_6'=>$rod6,
                     'D_C_No_6'=>$dia6,'New_Die_added_6'=>$new6,'die_Size_7'=>$rod7,
                       'D_C_No_7'=>$dia7,'New_Die_added_7'=>$new7,'die_Size_8'=>$rod8,
                       'D_C_No_8'=>$dia8,'New_Die_added_8'=>$new8,'Density'=>$density
                       ]);
              return \App::make('redirect')->back();
          //header("Location:melting.php");
        }
      }  //end else
    } //end else
  } //ending melting function
//date wise or batch wise display melting  gas record
public function gasrecord(request $request)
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
    $melting=DB::table('melting')
            ->get();
    foreach($melting AS $key => $value)
  	{
  		$crucible[] = $melting[$key]->Crucible_No;
  	}

    $crucible_uni = array_unique($crucible);
    if($request->isMethod('get'))
    {
      return view('melting.gasrecord',compact('sub_type','crucible_uni','access_pages'));
    }
    else
    {
        //on submit
                  $flag=0;
                  $n=1;
                  $cruci =$request->crucible;
                  $batch =$request->batch;
                  if ($request->from != null ||$request->to  != null && $cruci == "no" && $batch == "")
                  {
                          if($request->from == "")
                          {
                            $record=DB::table('melting')
                                    ->where('TIME_M','like',$request->to.'%')
                                    ->get();
                              $n=0;
                                    //print_r($record);
                          }
                          elseif($_POST['to'] == "")
                          {
                            $record=DB::table('melting')
                                    ->where('TIME_M','like',$request->from.'%')
                                    ->get();
                              $n=0;
                          }
                          elseif($request->from != "" && $request->to != "")
                          {
                              if($request->from < $request->to)
                              {
                                $record=DB::table('melting')
                                         ->whereBetween('TIME_M', array("$request->from 00:00:00","$request->to 23:59:59"))
                                        ->get();
                                  $n=0;
                              }
                              else
                              {
                                echo "<script>alert('To Date થી From Date ઓછી હોવી જોઈએ');
                                      window.location.replace('/melting/gasrecord');
                                </script>";
                              }
                          }//endelseif

                  }//end if
                  else
                  {
                    $f_flag = 0;
                    if($cruci != "no" && $batch != "")
                    {

                      $record=DB::table('melting')
                              ->where('Crucible_No',$cruci)
                              ->where('Batch_No',$batch)
                              ->get();
                        $n=0;
                    }
                    elseif($cruci != "no" && $batch == "")
                    {
                      $record=DB::table('melting')
                              ->where('Crucible_No',$cruci)
                              ->get();
                        $n=0;
                    }
                    elseif($cruci == "no" && $batch != "")
                    {
                      $record[]=DB::table('melting')
                              ->where('Batch_No',$batch)
                              ->orderBy('Batch_No','desc')
                              ->first();

                              $n=0;
                    }
                    else
                    {
                      $flag=1;
                    }
                  }
                  $from = $request->from;
                  $to = $request->to;
                  $cruci=$request->$cruci;
                  $batch_no=$request->$batch;
                 return view('melting.gasrecord',compact('sub_type','record','crucible_uni','flag','n','from','to','cruci','batch','access_pages'));
    }
}//end gas reading function

//melting record function
public function record(request $request)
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
    $melting=DB::table('melting')
            ->get();
    foreach($melting AS $key => $value)
  	{
  		$crucible[] = $melting[$key]->Crucible_No;
  	}

    $crucible_uni = array_unique($crucible);
    if($request->isMethod('get'))
    {
      return view('melting.record',compact('sub_type','crucible_uni','access_pages'));
    }
    else
    {
        //on submit
        if($request->submit == 'Clear Selection')
        {
          echo "<script>window.location.replace('/melting/record')</script>";
        }
                  $flag=0;
                  $n=1;
                  $cruci =$request->crucible;
                  $batch =$request->batch;
                  if ($request->from != null ||$request->to  != null && $cruci == "no" && $batch == "")
                  {
                          if($request->from == "")
                          {

                            $record=DB::table('melting')
                                    ->where('TIME_M','like',$request->to.'%')
                                    ->get();
                              $n=0;
                                    //print_r($record);
                          }
                          elseif($_POST['to'] == "")
                          {

                            $record=DB::table('melting')
                                    ->where('TIME_M','like',$request->from.'%')
                                    ->get();
                              $n=0;

                          }
                          elseif($request->from != "" && $request->to != "")
                          {
                              if($request->from < $request->to)
                              {

                                $record=DB::table('melting')
                                         ->whereBetween('TIME_M', array("$request->from 00:00:00","$request->to 23:59:59"))
                                        ->get();
                                  $n=0;
                              }
                              else
                              {
                                echo "<script>alert('To Date થી From Date ઓછી હોવી જોઈએ');
                                      window.location.replace('/melting/record');
                                </script>";
                              }
                          }//endelseif

                  } //end if
                  else
                  {
                    $f_flag = 0;
                    if($cruci != "no" && $batch != "")
                    {

                      $record=DB::table('melting')
                              ->where('Crucible_No',$cruci)
                              ->where('Batch_No',$batch)
                              ->get();
                        $n=0;
                    }
                    elseif($cruci != "no" && $batch == "")
                    {
                      $record=DB::table('melting')
                              ->where('Crucible_No',$cruci)
                              ->get();
                        $n=0;
                    }
                    elseif($cruci == "no" && $batch != "")
                    {
                      $record[]=DB::table('melting')
                              ->where('Batch_No',$batch)
                              ->orderBy('Batch_No','desc')
                              ->first();
                              $n=0;
                    }
                    else
                    {
                      $flag=1;
                    }
                  }
                  $from = $request->from;
                  $to = $request->to;
                  $cruci=$request->crucible;
                  $batch_no=$request->batch;
                 return view('melting.record',compact('sub_type','record','crucible_uni','flag','n','from','to','cruci','batch','access_pages'));
    }
}//ending record function
}//end controller
