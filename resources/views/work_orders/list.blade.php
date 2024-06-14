@guest

@else
@extends ('layouts.dashboard')
@section('section')
@extends('layouts.header')
@section('css')
    <style>
        .loading {
            background: lightgrey;
            padding: 15px;
            position: fixed;
            border-radius: 4px;
            left: 50%;
            top: 50%;
            text-align: center;
            margin: -40px 0 0 -50px;
            z-index: 2000;
            display: none;
        }

        a, a:hover {
            color: white;
        }

        .form-group.required label:after {
            content: " *";
            color: red;
            font-weight: bold;
        }
        u {
    text-decoration: underline;
	text-decoration-style: double;
}

 th {
  vertical-align:top
}
    </style>
@endsection

<form method="post" action="{{action('work_orderController@index')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div  class="userflex-container">
     
    <div> <a onclick="printDivsf();" class="btn btn-primary" >Print</a></div>
   

    <?php
    if(!empty($cwo_array[0]))
    {
      ?>  
      <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Back'>
      </div>

      <div>
      <button type="submit" id="submit" name="submit" class="btn btn-primary" >Submit</button>
      </div>

        <?php
      }
      ?> 
     <div>
    <a onclick="printDiv();"  class="btn btn-success" >અંદર આપેલ વર્ક ઓર્ડર</a>
    </div>

     <div>
        <?php
          error_reporting(0);
          ?>
     </div>

    </div>
    </div>  
    <br>




<div class='tableFixHead'  style='overflow-x:auto;border-right:1px solid #ddd;width:96%;margin:2%;padding:0px'>
<table id='demo' class='table table-bordered'>

    <thead>    
    <tr>
    <th ><div style='width:60px'>SO No</div></th>
    <th ><div style='width:60px'>Wo No</div></th>
    <th><div style='width:120px'>पार्टी नाम</div></th>
    <th><div style='width:60px'>Booking</div></th>

    <th class='numericvalcol'><div style='width:60px'>Rate</div></th>
    <th class='numericvalcol'><div style='width:60px'>रेश्यो</div></th>
    <th class='numericvalcol'><div style='width:60px'>फाइनल साइज</div></th>
    <th class='numericvalcol'><div style='width:60px'>सेमि फाइनल साइज</div></th>
    <th class='numericvalcol'><div style='width:60px'>पेंडिंग आर्डर</div></th>

    <th><div style='width:60px'>डिस्पैच(Kgs)</div></th>
   
    <th align='center'><div style='width:60px'> प्रायॉरिटी </div></th>
    <th align='center' ><div style='width:60px'>Note</div></th>
    </tr>
    </thead>

    <?php
    //for printing $html1 and $html  
    $htmml1 = "";
    $htmml1 = "<table border='1' id='test' cellpadding = '5'  cellspacing='0' >";
    $htmml1.= "<thead><tr>";

    $htmml1.= "<th style='vertical-align:top' >સેલ્સ ઓર્ડર ન.</th>";
    $htmml1.= "<th style='vertical-align:top'>વર્ક ઓર્ડર ન.</th>";
    $htmml1.= "<th style='vertical-align:top'>પાર્ટી નામ</th>";
    $htmml1.= "<th style='vertical-align:top'>बुकिंग</th>";
    $htmml1.= "<th style='vertical-align:top'>Rate</th>";
    $htmml1.= "<th style='vertical-align:top'>રેશિયો</th>";
    $htmml1.= "<th style='vertical-align:top'>ફાઇનલ સાઈઝ</th>";
    $htmml1.= "<th style='vertical-align:top'>સેમી ફાઇનલ સાઈઝ</th>";
    $htmml1.= "<th style='vertical-align:top'>ટોટલ (Kg)</th>";
    $htmml1.= "<th style='vertical-align:top'>Note</th>";
   // $htmml1.= "<th style='vertical-align:top'>ડીસ્પેચડ કવોન્ટીટી</th>";
    $htmml1.= "<th style='vertical-align:top'>प्रायॉरिटी </th>";

    $htmml1.= "</tr></thead><tbody>";
    $final_t = 0;
    

    if(empty($cwo_array[0]))
    {
      ?>
      <tr>
        <td style="vertical-align: middle" align="center" colspan="11"><font color='RED'><h2><b>No Data Found</b></h2></font></td>
        <tr>
    <?php

    }


    foreach($compo1 AS $ckey => $cvalue)
    {
      $t=0;
      $s_count = 0;
      foreach($size1 AS $skey => $svalue)
      {
        $d=0;
        $count=0;
        foreach($cwo_array AS $akey => $avalue)
        {
          foreach($sarray AS $sale => $sale_v)
          {
            if($sarray[$sale]->id == $cwo_array[$akey]->so_id)
            {
              if($cwo_array[$akey]->Size == $svalue && $cwo_array[$akey]->Composition == $cvalue)
              {
                if($cwo_array[$akey]->Quantity != 0)
                {
                  ?>
                  <tr class='normalRow'>
                  <td><font color='RED'><b><?php echo $cwo_array[$akey]->so_id ; ?></b></font></td>
                        <?php $round_wo = $cwo_array[$akey]->id % 1000;?>
                  <td><font color='RED'><b><?php echo $round_wo ; ?></b></font></td>
                  <td><font color='RED'><b><?php echo $cwo_array[$akey]->party_name ; ?></b></font></td>

                  <td><font color='RED'><b><?php echo $sarray[$sale]->booking; ?></b></font></td>

                  <td class='numericvalcol'><font color='RED'><b><?php echo $sarray[$sale]->rate; ?></b></font></td>
                  <td class='numericvalcol'><font color='RED'><b><?php echo $cwo_array[$akey]->Composition; ?></b></font></td>
                  <td class='numericvalcol'><font color='RED'><b><?php echo $cwo_array[$akey]->Size; ?></b></font></td>
                  <td class='numericvalcol'><font color='RED'><b><?php echo $cwo_array[$akey]->semi_final; ?></b></font></td>
                  <td class='numericvalcol'><font color='RED'><b><?php echo $cwo_array[$akey]->Quantity; ?></b></font></td>
                  
                  <td>{!! Form::number("text_id[]",$cwo_array[$akey]->wo_dispatched,["class"=>"form-control input-sm".($errors->has('wo_dispatched')?" is-invalid":""),'id'=>'focus','readonly','style'=>'width:70px']) !!}
                    {!! Form::hidden("hide[]",$cwo_array[$akey]->id,['id'=>'focus','readonly']) !!}</td>

                  <td><input type='number'  min='1' step="1" class='form-control input-sm' id='<?php echo $cwo_array[$akey]->id ;?>' onkeypress="return event.charCode >= 48 && event.charCode <= 57" title="Numbers only" onchange='copy_priority(this);'  /></td>
                               
                  <td><font color='RED'><b><?php echo $sarray[$sale]->note; ?></b></font></td>
                  </tr>



                  <?php
                  $d = $d + $cwo_array[$akey]->Quantity;
                  $round_wo = $cwo_array[$akey]->id % 1000;
                  $htmml1.= "<tr><td>vv".$cwo_array[$akey]->so_id."</td><td>".$round_wo."</td>
                                 <td>".$cwo_array[$akey]->party_name."</td>
                                 <td>".$sarray[$sale]->booking."</td>
                                 <td>".$sarray[$sale]->rate."</td>
                                 <td>".$cwo_array[$akey]->Composition."</td>
                                 <td>".$cwo_array[$akey]->Size."</td>
                                 <td>".$cwo_array[$akey]->semi_final."</td>
                                 <td>".$cwo_array[$akey]->Quantity."</td>
                                 <td>".$sarray[$sale]->note."</td>
                                 <td id='PriorityColtabOne".$cwo_array[$akey]->id."'></td>
                                
                              </tr>";

                 
                  $count++;
                }
              }
            }
          }
        }
        if($d!=0 && $count>0)
        {?>
            <tr>
            <td align='center' colspan='8'><font color='Blue'><b>Total ( <?php echo $cvalue; ?>) (<?php echo $svalue; ?>)</b></font></td>

            <td class='numericvalcol'><font color='Blue'><u><b><?php echo $d; ?></b></u></font></td>
            <td></td>
            <td></td>
            <td></td>
            
            </tr>

        <?php
          $htmml1.= "<tr>
          <td align='center' colspan='8'><font color='Blue'><b>Total (".$cvalue." )(".$svalue.")</b></font></td>

          <td class='numericvalcol'><font color='Blue'><u><b>".$d."</b></u></font></td>
              <td></td>
              <td></td>
              </tr>";
          
        }
        $t=$t+$d;
        $s_count++;
      }
      ?>

      <tr>
      <td align='center' colspan='8'><font color='green'><b>Total (<?php echo $cvalue; ?>)</b></font></td>
      <td class='numericvalcol'><font color='green'><u><b><?php echo $t ; ?></b></u></font></td>
      <td></td>
      <td></td>
      <td></td>
      
      </tr>

      <?php
      $htmml1.= "<tr>
      <td align='center' colspan='8'><font color='green'><b>Total (".$cvalue.")</b></font></td>
      <td class='numericvalcol'><font color='green'><u><b>".$t."</b></u></font></td>
            <td></td>
            <td></td>

          </tr>";
      
      $final_t = $final_t+$t;
    }
    ?>

    <tr>
    <td align='center' colspan='8'><b>Total WO</b></td>
    <td class='numericvalcol'><font color='Red'><u><b><?php echo $final_t ; ?></b></u></font></td>
    <td colspan='3'></td>
    </tr>
    </table></div>

    <?php
    $htmml1.= "<tr>
            <td align='center' colspan='8'><b>Total WO</b></td>

            <td><font color='Red'><u><b>".$final_t."</b></u></font></td>
            <td></td>
            <td></td>

        </tr>";
        $htmml1.= "</tbody></table>";

        /*=============================================================================================================================================================================================  */
 ?>
 
 <div id='DivIdToPrint' style='display:none'>
 <?php
 $htmml = "<table border='1' style='width:100%;' cellpadding = '5'  cellspacing='0'  >";
 $htmml.="<tr>";
 $htmml.="<td>WO ID</td>";
 $htmml.="<td>Ratio</td>";
 $htmml.="<td>Final Size</td>";
 $htmml.="<td>Min Load </td>";
 $htmml.="<td>Max Load </td>";
 $htmml.="<td>Semi Final Size</td>";
$htmml.="<td>Min Load </td>";
 $htmml.="<td>Max Load </td>";
 $htmml.="<td>QTY</td>";
 $htmml.="<td>Note</td>";
 $htmml.="<td>Priority</td>";
 $htmml.="</tr>";

 		$final_t=0;
 		foreach($compo1 AS $ckey => $cvalue)
 		{
 			$t=0;
 			foreach($size1 AS $skey => $svalue)
 			{
 				$d=0;
 				$count=0;
 				foreach($cwo_array AS $akey => $avalue)
 				{
 					if($cwo_array[$akey]->Size == $svalue && $cwo_array[$akey]->Composition == $cvalue)
 					{
 						if($cwo_array[$akey]->Quantity != 0)
 						{

 							$wo = $cwo_array[$akey]->id % 1000;
 							$ratio = $cwo_array[$akey]->Composition;
 							$final_size = $cwo_array[$akey]->Size;
 							$semi_final_size = $cwo_array[$akey]->semi_final;
 							$d = $d + $cwo_array[$akey]->Quantity;
							
							$temp_min_uts = $cwo_array[$akey]->min_uts; 
							$temp_max_uts = $cwo_array[$akey]->max_uts; 
									
						        $temp_semifinal_min_uts = $cwo_array[$akey]->semifinal_min_uts; 
                                                        $temp_semifinal_max_uts = $cwo_array[$akey]->semifinal_max_uts; 
							//new code starts here
							 $temp_hmr_no  = $cwo_array[$akey]->hmr_no;

                                                        //new code starts here

                                                        if($temp_hmr_no > 0 )
							{

                                                        $temp_semi_final_size = 0;

							if((float)$semi_final_size > 20)// convert from th to mm
							{
							  $temp_semi_final_size = (float)$semi_final_size / 39.37;							 	
							}	
							else
							{
							 $temp_semi_final_size = (float)$semi_final_size ;
							}
							
					                //echo $temp_semi_final_size; 
							 $semifinal_size_radius = (float)$temp_semi_final_size / 2;

							 $area_semifinal_size = 3.14 * $semifinal_size_radius * $semifinal_size_radius ; 
        						if($temp_semifinal_min_uts > 0 && $temp_min_uts !='')
							{
							$min_load_semifinalsize = $temp_semifinal_min_uts * $area_semifinal_size;
							}                                                
							else
							{
							$min_load_semifinalsize = 0;
							}
							//echo $min_load_semifinalsize; echo '<br><br><br>';
                                                        if($temp_semifinal_max_uts  > 0 && $temp_semifinal_max_uts !='')
                                                        {
							$max_load_semifinalsize = $temp_semifinal_max_uts * $area_semifinal_size;
							}
							else
							{
							$max_load_semifinalsize = 0;
							}
							
							//====================================================

							$temp_final_size = 0;

                                                        if((float)$final_size > 20)// convert from th to mm
                                                        {
                                                          $temp_final_size =  (float)$final_size / 39.37;
                                                        }
                                                        else
                                                        {
                                                         $temp_final_size = $final_size ;
                                                        }
							$final_size_radius =  (float)$temp_final_size / 2;

							$area_final_size = 3.14 * $final_size_radius * $final_size_radius ;
						        if($temp_min_uts > 0 && $temp_min_uts !='')
							{
                                                        $min_load_finalsize = $temp_min_uts * $area_final_size;
                                                        }
							else
							{
							 $min_load_finalsize =0;
							}
							if($temp_max_uts  > 0 && $temp_max_uts !='')
							{
							$max_load_finalsize = $temp_max_uts * $area_final_size;
							}
							else
							{
							 $max_load_finalsize = 0;
							}
						
							}	
							else
							{
							$min_load_semifinalsize = 0;
							$max_load_semifinalsize = 0;
							$min_load_finalsize = 0;
							$max_load_finalsize = 0;
							}
							//new code ends here

 							$htmml.= "<tr>";
							$htmml.="<td>".$wo."</td>";
							$htmml.="<td>".$ratio."</td>";
							$htmml.="<td>".$final_size."</td>";
             						$htmml.="<td>".round($min_load_finalsize  , 2)."</td>";
							$htmml.="<td>".round($max_load_finalsize , 2)."</td>";
							$htmml.="<td>".$semi_final_size."</td>";
							$htmml.="<td>".round($min_load_semifinalsize , 2)."</td>";
							$htmml.="<td>".round($max_load_semifinalsize , 2)."</td>";
							$htmml.="<td>".$cwo_array[$akey]->Quantity."</td>";
              						$htmml.="<td></td>";
							$htmml.="<td id='PriorityColtabtwo".$cwo_array[$akey]->id."'></td>";
							$htmml.="</tr>";
 							$count++;
 						}
 					}
 				}
 				if($d!=0 && $count>1)
 				{
 					$htmml.= "<tr>
 					<td></td>
 					<td></td>
 					<td><font color='Blue'><b>".$d."</b></font></td>
 					<td colspan='5'></td>
 					<td><font color='Blue'><b>".$d."</b></font></td>
 					<td></td>
 					<td></td>
 					</tr>";
 				}
 				$t = $t + $d;
 			}

 				$htmml.= "<tr>
 				<td colspan='8' align='center'>Total($cvalue)</td>
 				<td><font color='Blue'><b>".$t."</b></font></td>
 				<td></td>
 				<td></td>

 				</tr>";
 				$final_t = $final_t+$t;
 		}
 		$htmml.= "<tr>
 				<td colspan='8' align='center'>FINAL TOTAL</td>
 				<td><font color='Red'><b>".$final_t."</b></font></td>
 				<td></td>
 				<td></td>
 		</tr>";
 		$htmml.= "</table>";
 		echo $htmml;
echo "</div>";

echo "<div id='sfDivIdToPrint' style='display:none'>";
echo $htmml1;
echo "</div>";

?>
</div>
@endguest
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
</div>
</div>

<script>
const idarr = [];
  
function copy_priority(probj)
{
 var tempid = parseInt(probj.id);
idarr.push(tempid);
} 

//============================================================================
//this function works as array_unique in php
function unique(array){
  return array.filter(function(el, index, arr) {
      return index == arr.indexOf(el);
  });
}


//============================================================================

function printDiv()
{

  //Anjali Omkar :30-06-2023 : Copy priority textbox values in print
  //Code starts here
  const uniqueArray = unique(idarr);

  for (var i = 0 ; i < uniqueArray.length ; i++)
      {
        var maintableid = uniqueArray[i];
        var table1id    = 'PriorityColtabOne' + maintableid;
        var table2id    = 'PriorityColtabtwo' + maintableid;
    
        document.getElementById(table1id).innerHTML =  document.getElementById(maintableid).value;
        document.getElementById(table2id).innerHTML =  document.getElementById(maintableid).value;

      }

  //Code ends here


  var divToPrint=document.getElementById('DivIdToPrint');

  var newWin=window.open('','Print-Window');

  newWin.document.open();

  newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

  newWin.document.close();

  setTimeout(function(){newWin.close();},10);

}
</script>
<script>
	function printDivsf()
	{
    
     //Anjali Omkar :30-06-2023 : Copy priority textbox values in print
     //Code starts here
    const uniqueArray = unique(idarr);

    for (var i = 0 ; i < uniqueArray.length ; i++)
      {
        var maintableid = uniqueArray[i];
        var table1id    = 'PriorityColtabOne' + maintableid;
        var table2id    = 'PriorityColtabtwo' + maintableid;
    
        document.getElementById(table1id).innerHTML =  document.getElementById(maintableid).value;
        document.getElementById(table2id).innerHTML =  document.getElementById(maintableid).value;

      }

    //Code ends here   

	  var divToPrint=document.getElementById('sfDivIdToPrint');

	  var newWin=window.open('','Print-Window');

	  newWin.document.open();

	  newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

	  newWin.document.close();

	  setTimeout(function(){newWin.close();},10);

	}
	</script>