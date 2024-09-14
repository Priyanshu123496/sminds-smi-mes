@include ('shopfloor.Shopfloorhome')
<style>
.footer {
   position: fixed;
   left: 0;
   bottom: 0;

   width: 100%;

   text-align: center;
}

</style>
<form method="post" action="{{action('DrawController@planning')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container" >
<div class="float-left" align='center' >
    <font size='5px'><b>Draw Data</b></font>
      </div>
        <hr/>
      </div>


</div>
    <center>


    <div  align='center'  style='float:right;margin-bottom:10px'>
    <a onclick="printDiv();"
       class="btn btn-primary" style='font-size:16px' >Print</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </div>

    <div  align='center'  style='float:right;margin-bottom:10px'>
    <a onclick="printDiv2();"
       class="btn btn-primary" style='font-size:16px' >Employeewise Print</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </div>


      <?php // echo $NotDispatchedWorkOrdersarray ;?>

  		<div  class='table-responsive' style='width:98%;margin:1%;overflow-x:auto;overflow-y:auto;border:1px solid #ddd;max-height:35em;padding:0px'>
        <table class='table-bordered table-condensed' style='width:100%;border:1px solid #ddd;line-height:12px' cellpadding='0' cellspacing='0' style='text-align:right;overflow:auto;padding:0px;margin:0px'>
          <thead>
  			<tr>
          <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(मशीन न.)<br>Machine No</th>
  				<th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(वर्क आर्डर न.)<br>Wo No</th>
          <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(कम्पोझीशन) <br>Composition</th>
          <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(फाइनल साइज.)<br>Final size</th>
  				<th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(स्टार्ट साइज)<br>Inlet wire Size</th>
  				<th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(डाई साइज)<br>Die Size</th>
  				<th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(वजन)<br>WT</th>
  				<th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(शुरू)<br>Start Time</th>
  				<th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(ख़तम)<br>End Time</th>
          <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(ख़तम)<br>Status</th>
          <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>(कर्मचारी का नाम)<br>Employee Name</th>
  			  <th></th>
        </tr>
</thead>
<tbody>
  		
  				<?php
          if($flag==1)
              {
                $index = 1;
                foreach($draw_data AS $key => $value)
                {
                    echo "<tr>";
                    echo "<td>".$draw_data[$key]->Machine_no."</td>";
                     $round_wo1 = (int)$draw_data[$key]->wo_no % 1000;
                     $temp_drawid =  $draw_data[$key]->draw_id ;
                      $draw_id = $temp_drawid ;
                   
                    echo "<td>"; 
                    echo "<label id='editWO_label".$index."'>".$round_wo1."</label>";
                    echo "<select style='width:70px;display:none' class='editWO form-control input-sm' name='editWO[".$draw_id."]' id='editWO".$index."' onchange='edit_showcompo(this, ".$index.");edit_showsize(this, ".$index.");'>";
                    echo "<option value='0' ".($round_wo1 == 0 ? 'selected' : '').">0</option>";

                    echo "<option value='0'>0</option>";
                    
                    foreach ($NotDispatchedWorkOrdersarray as $wo) {
                      $temp_round_wo = $wo->id % 1000;
                      $selected = ($temp_round_wo == $round_wo1) ? 'selected' : '';
                      echo "<option value='{$wo->id}' $selected>{$wo->id}</option>";
                    }
                                        
                    echo "</select>";             
                    echo "</td>";
                   
                    //=======================================================================================================================================================================================================

                    echo "<td>";                   
                    echo "<select style='width:70px;display:none' class='editCompocmb form-control input-sm' name='editCompocmb[".$draw_id."]' id='editCompocmb".$index."' >";
                    echo "<option value=''>Select </option>";

                    foreach ($Allcompositions as $compo) {
                      $selected = ($draw_data[$key]->Melting_Batch_No == $compo->compo_name) ? 'selected' : '';
                      echo "<option value='".$compo->compo_name."' $selected>".$compo->compo_name."</option>";
                    }
                    
                    echo "<input type='text' value='".$draw_data[$key]->Melting_Batch_No."'  readOnly style='background:#969A9D;width:100%;font-weight:normal; border-top-style: hidden;border-right-style: hidden;border-left-style: hidden;border-bottom-style:hidden;background-color: #fff;outline: none;border-radius:0px' class='edit_compositionlabel form-control input-sm' id='edit_composition".$index."' name='edit_composition[".$draw_id."]' />";
                    echo "</td>";

                    //=======================================================================================================================================================================================================
                

                    echo "<td><input type='text' readOnly value='".$draw_data[$key]->wo_final_size."'  style='background-color:#969A9D;display:inline;width:70px;font-weight:normal;' class='edit_sizelabel form-control input-sm' id='edit_size{$index}' name='edit_size[{$draw_id}]' onkeypress='return isNumber(this , event);' /></td>";


                    //=======================================================================================================================================================================================================
                
                    echo "<td>";
                    echo "<label id='edit_inletwiresize_label".$index."'>".$draw_data[$key]->Inlet_wire_size."</label>";
                    echo "<input type='number' style='width:70px;display:none' step='any' value='".$draw_data[$key]->Inlet_wire_size."' class='edit_inletwiresize form-control input-sm' name='edit_inletwiresize[".$draw_id."]' id='edit_inletwiresize".$index."' />";
                    echo "</td>";

                    
                    //=======================================================================================================================================================================================================
                

                  
                    echo "<td>";
                    echo "<label id='edit_diesize_label".$index."'>".$draw_data[$key]->Die_size."</label>";
                    echo "&nbsp;&nbsp;<input type='number' value='".$draw_data[$key]->Die_size."' style='width:70px;display:none;' step='any' class='edit_diesize form-control input-sm' name='edit_diesize[".$draw_id."]' id='edit_diesize".$index."' onchange='compare_wofinalsize(this, ".$index.");'/>";
                    echo "</td>";  

                    
                    //=======================================================================================================================================================================================================
                

                    echo "<td>";
                    echo "<label id='edit_WT_label".$index."'>".$draw_data[$key]->WT."</label>";
                    echo "<input type='number' style='width:70px;display:none' step='any' class='edit_WT form-control input-sm' value='".$draw_data[$key]->WT."' name='edit_WT[".$draw_id."]' id='edit_WT".$index."' />";
                    echo "</td>";
                    
                    //=======================================================================================================================================================================================================
                

                    echo "<td><center>".$draw_data[$key]->Start_Time."</center></td>";

                    echo "<td><center>".$draw_data[$key]->End_Time."</center></td>";

                    echo "<td>".$draw_data[$key]->planning_status."</td>";
                    


                   
                    echo "<td>";
                    echo "<label id='edit_emp_name_label".$index."'>".$draw_data[$key]->emp_name."</label>";
                    echo "<select style='width:70px;display:none;' value='".$draw_data[$key]->emp_name."'  class='edit_emp_name form-control input-sm' name='edit_emp_name[".$draw_id."]' id='edit_emp_name".$index."'  >";
                    echo "<option value=''>Select</option>";

                                   

                    foreach ($employees_search_data as $employee) {
                      $selected = ($draw_data[$key]->emp_name == $employee->emp_name) ? 'selected' : '';
                      echo "<option value='".$employee->emp_name."' $selected>".$employee->emp_name."</option>";
                    }
                    

                    echo "</select>";
                    echo "</td>";
                  
                    echo "<td>";
                    if($draw_data[$key]->planning_status == 'Planned' || $draw_data[$key]->planning_status == 'planned')
                    {
                      echo "<button type='submit' name='delete[".$draw_data[$key]->draw_id."]' value='".$draw_data[$key]->draw_id."' class='deleterecord btn btn-danger' id='{{$q}}' style='font-size:14px;' onclick='return confirmdel(".$draw_data[$key]->draw_id." , $q );'>
                            <i class='fa fa-trash-o'></i></button> ";
                      echo "<button type='button' name='edit[".$draw_data[$key]->draw_id."]' id='edit".$index."' value='".$draw_data[$key]->draw_id."' class='editrecord btn btn-success' style='font-size:14px;' onclick='edit_row(this , $index);'>
                            <i class='fa fa-pencil'></i></button> ";   
                      echo "<button type='submit' name='update[".$draw_data[$key]->draw_id."]' id='update".$index."' value='".$draw_data[$key]->draw_id."' class='btn btn-success'  style='font-size:14px;display:none'  onclick='return validate_row($index);' >
                            Update</button> ";  
                            
                            
                          
                    }
                    echo "</td>";
                    echo "</tr>";

                    $index++;
                }
              }
  				?>
  		
      </tbody>
    </table>
    <br><br> <a href="/Draw/planning" id ='editCancel' class="btn btn-primary" style='display:none' >Cancel</a>
</div>
<br>
<?php // echo $WOsForMachine1 ; ?>
        <div style="color:#0000FF">

        		<table style="width:150px;font-size:40;">
        			<tr>
        				<td>
                <?php  if(count($DistinctMachineNo) == '7')
                        {
                              ?>
                              <select name="draw" id='draw'  onchange="showUser(this);"  class='form-control' style='width:120px'>
                              <option value=''>Select Draw</option>
                                        @foreach($DistinctMachineNo as $key => $value)
                                        <option value="{{ $DistinctMachineNo[$key]->Machine_no }}">{{ $DistinctMachineNo[$key]->Machine_no }}</option>
                                        @endforeach
                              </select>
                              <?php
                        }
                            else
                          {
                        ?>
                          <select name="draw" id='draw' onchange="showUser(this);"   class='form-control' style='width:120px'>
                            <option value="no">Select Draw</option>
                            <option value="1">Draw 1</option>
                            <option value="2">Draw 2</option>
                            <option value="3">Draw 3</option>
                            <option value="4">Draw 4</option>
                            <option value="5">Draw 5</option>
                            <option value="6">Draw 6</option>
                            <option value="7">Draw 7</option>
                          </select>
                         <?php } ?>
        				</td>

        			</tr>
        		</table>

        	</div>
        	<br><br>



          <input type="hidden" class='post_row_count' id='post_row_count' name='post_row_count' >

        	<div id="txtHint" style="clear:both"></div>


          </form>

</div>

<?php
//print_r($AllMachines);
 $i=1;
?>


<div id="DivIdToPrint2" style='display:none'>
        <div style='width:100%;text-align:center;font-size:14px'>Draw Planning</div>
        <div style='width:100%;text-align:right;font-size:14px'> Date: <?php echo date('d-m-Y');?> </div>
        <br>

        <?php

          foreach($AllEmployees AS $akey => $avalue)
          {
          ?>



               <center><?php echo $AllEmployees[$akey]->emp_name ; ?></center>
               <table border='1' cellpadding='5' cellspacing='0' style='line-height:15px;text-align:right;vertical-align:top'>
                       <thead>
                         <tr>
                         <th style='text-align:left;vertical-align:top'>(वर्क आर्डर न.)<br>wo No</th>
                         <th style='text-align:left;vertical-align:top'>(कम्पोझीशन) <br>composition</th>
                         <th style='vertical-align:top'>(स्टार्ट साइज)<br>Inlet Wire Size</th>
                         <th style='vertical-align:top'>(डाई साइज)<br>Die Size</th>
                         <th style='vertical-align:top'>(वजन)<br>Quantity</th>
                         <th style='vertical-align:top'>(मशीन न.)<br>Machine No</th>
                        
                          </tr>
                       </thead>
                       <tbody>
                         <?php //'AllEmployees' , 'EmployeewiseMachines'
                          foreach($EmployeewiseMachines as $wkey=>$wvalue) {
                            if($AllEmployees[$akey]->emp_name == $EmployeewiseMachines[$wkey]->emp_name)
                            {
                            $round_wo = $EmployeewiseMachines[$wkey]->wo_no % 1000;

                            echo '<tr>';
                            echo "<td style='text-align:left;vertical-align:top'>".$round_wo."</td>";
                            echo "<td style='text-align:left;vertical-align:top'>".$EmployeewiseMachines[$wkey]->Composition."</td>";

                            echo '<td>'.$EmployeewiseMachines[$wkey]->Inlet_wire_size.'</td>';
                            echo '<td>'.$EmployeewiseMachines[$wkey]->Die_size.'</td>';
                            echo '<td>'.$EmployeewiseMachines[$wkey]->WT.'</td>';
                            echo '<td>'.$EmployeewiseMachines[$wkey]->Machine_no.'</td>';
                            echo '</tr>';
                            }
                          }
                          ?>
                       </tbody>
              </table>


        
          <?php
     
        }

        ?>

</div>

<div id="DivIdToPrint" class="details" style='display:none' >
        <div style='width:100%;text-align:center;font-size:14px'>Draw Planning</div>
        <div style='width:100%;text-align:right;font-size:14px'> Date: <?php echo date('d-m-Y');?> </div>
        <br>

        <?php

          foreach($AllMachines AS $akey => $avalue)
          {
          ?>


          <?php
          if(fmod($i, 2) == 0)
          {
            ?>
            <div style='width:45%;float:right;vertical-align:top'>
            <?php
          }
          else
          {
            ?>
             <div style='width:100%;clear:both;'>
             <div style='width:45%;float:left;vertical-align:top'>
            <?php
          }
          ?>


               <center><?php echo $AllMachines[$akey]->Machine_no ; ?></center>
               <table border='1' cellpadding='3' cellspacing='0' style='line-height:15px;text-align:right;vertical-align:top'>
                       <thead>
                         <tr>
                         <th style='text-align:left;vertical-align:top'>(वर्क आर्डर न.)<br>wo No</th>
                         <th style='text-align:left;vertical-align:top'>(कम्पोझीशन) <br>composition</th>
                         <th style='vertical-align:top'>(स्टार्ट साइज)<br>Inlet Wire Size</th>
                         <th style='vertical-align:top'>(डाई साइज)<br>Die Size</th>
                         <th style='vertical-align:top'>(वजन)<br>Quantity</th>
                        
                          </tr>
                       </thead>
                       <tbody>
                         <?php
                          foreach($WOsForAllMachines as $wkey=>$wvalue) {
                            if($AllMachines[$akey]->Machine_no == $WOsForAllMachines[$wkey]->Machine_no)
                            {
                            $round_wo = $WOsForAllMachines[$wkey]->wo_no % 1000;

                            echo '<tr>';
                            echo "<td style='text-align:left;vertical-align:top'>".$round_wo."</td>";
                            echo "<td style='text-align:left;vertical-align:top'>".$WOsForAllMachines[$wkey]->Composition."</td>";

                            echo '<td>'.$WOsForAllMachines[$wkey]->Inlet_wire_size.'</td>';
                            echo '<td>'.$WOsForAllMachines[$wkey]->Die_size.'</td>';
                            echo '<td>'.$WOsForAllMachines[$wkey]->Machine_no.'</td>';
                            echo '</tr>';
                            }
                          }
                          ?>
                       </tbody>
              </table>


          </div>
          <?php
          if($i % 2 == 0)
          {
             ?>
              </div>
             <?php
          }
            $i++;


       }

        ?>

</div>

<!------------------------------------------------------------------------------------------------------------------------------------->




<!------------------------------------------------------------------------------------------------------------------------------------->



<script>
//===================================================================================

function deleteRow(x)
{
        var originalrows = parseInt(document.getElementById('originalrows').value) ;
        var originalrows = originalrows + 1 ;

        var index = document.getElementById("wotable").rows.length;
        var current_row_no = x.parentNode.parentNode.rowIndex;
        var row = $(x).closest('tr');

        for(var i = current_row_no; i < index; i++)
        {
          //alert(i);
          var j=i+1;
          var row_no = document.getElementById("wotable").rows[i].cells;
          var current_tr = $(row_no).closest('tr');
          if(j < index)
          {
              //transfering the next row data into current row compositionlabel sizelabel


              var nxt_row_no = document.getElementById("wotable").rows[j].cells;
              var nxt_tr = $(nxt_row_no).closest('tr');
              current_tr.find('.compositionlabel').val(nxt_tr.find('.compositionlabel').val());
              current_tr.find('.sizelabel').val(nxt_tr.find('.sizelabel').val());
              current_tr.find('.newWO').val(nxt_tr.find('.newWO').val());
              current_tr.find('.inletwiresize').val(nxt_tr.find('.inletwiresize').val());
              current_tr.find('.diesize').val(nxt_tr.find('.diesize').val());
              current_tr.find('.WT').val(nxt_tr.find('.WT').val());
              current_tr.find('.compositionlabel').val(nxt_tr.find('.compositionlabel').val());
              current_tr.find('.sizelabel').val(nxt_tr.find('.sizelabel').val());
            }
        }
        //deleting last row
        var last_row_no = document.getElementById("wotable").rows[index - 1].cells;
        var last_tr = $(last_row_no).closest('tr');

        last_tr.remove();
        var table = document.getElementById('wotable');
        var rowCount = table.rows.length;
        $(".post_row_count").val(rowCount-1);
        var row = table.rows[rowCount-1];
        var cell = row.cells[0].childNodes[0];

       // fun_qty(cell);
}


//===========================================================================================================
function confirmdel(id , drawid)
{
  //alert(drawid);
  if (confirm("Are you sure!"))
  {
    return true;
   
  }
  else
  {
    return false;
  }
}

//============================================================================================================================

function consolidate(){
       //alert('in');
       var originalrows = parseInt(document.getElementById('originalrows').value) ;
       var originalrows = originalrows + 1 ;
       var index = document.getElementById("wotable").rows.length; // find number of rows in table

       var invalidata = 0;

         if(index > originalrows)
          {
             // alert('in condition index > originalrows');
            for(var i= originalrows ; i< index ; i++)
            {//for loop
              var x = document.getElementById("wotable").rows[i].cells  ;
              var row = $(x).closest('tr');

              if(row.find('.newWO').val() == '' || row.find('.newWO').val() < 0)
                  {
                    //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                    var newLine = "\r\n";
                    var message = "Please select work order";
                    message += newLine;
                    message += "कृपया वर्क आर्डर सिलेक्ट करे";
                      alert(message);

                        row.find('.newWO').focus();
                        row.find('.newWO').val('');
                        invalidata++;
                        return false;

                  }
                  else if( (row.find('.newWO').val() == 0) &&  (row.find('.newCompocmb').val() == '') ) //newCompocmb
                  {
                        //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                      var newLine = "\r\n";
                      var message = "Please select composition ";
                      message += newLine;
                      message += " कृपया कम्पोझीशन सिलेक्ट करे";

                      alert(message);
                      row.find('.newCompocmb').focus();
                      row.find('.newCompocmb').val('');
                      invalidata = 1;
                      return false;
                  }
                  else if(((row.find('.newWO').val() > 0)) && (row.find('.sizelabel').val() == '' || row.find('.sizelabel').val() <=0))
                  {
                        //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                        var newLine = "\r\n";
                                    var message = "Please enter WO size ";
                                    message += newLine;
                                    message += " कृपया वर्क आर्डर साइज सिलेक्ट करे";

                                    alert(message);

                                      row.find('.sizelabel').focus();
                                      row.find('.sizelabel').val('');
                                      invalidata = 1;
                                      return false;

                  }




              else if(row.find('.inletwiresize').val() == '' || row.find('.inletwiresize').val() <=0)
                        {
                            //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                          var newLine = "\r\n";
                          var message = "Please enter inlet wire size ";
                          message += newLine;
                          message += " कृपया स्टार्ट साइज एंटर करे";
                          alert(message);

                          row.find('.inletwiresize').focus();
                          row.find('.inletwiresize').val('');
                          invalidata++;
                          return false;
                        }

              else if(row.find('.diesizetype').val() == '' || row.find('.diesizetype').val() <=0)
                             {
                               var newLine = "\r\n";
                               var message = "Please enter die size type";
                               message += newLine;
                               message += " कृपया  डाई साइज  टाइप एंटर करे";
                               alert(message);

                               row.find('.diesizetype').focus();
                               row.find('.diesizetype').val('');
                               invalidata++;
                               return false;
                             }

              else if(row.find('.diesize').val() == 0 || row.find('.diesize').val() == 0.00 || row.find('.diesize').val() == '')
                              {
                                  //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                                var newLine = "\r\n";
                                var message = "Please enter die size ";
                                message += newLine;
                                message += " कृपया डाई साइज एंटर करे";
                                alert(message);

                                  row.find('.diesize').focus();
                                  row.find('.diesize').val('');
                                  invalidata++;
                                  return false;

                              }
              else if(row.find('.WT').val() == 0 || row.find('.WT').val() == 0.00 || row.find('.WT').val() == '')
                                    {
                                      //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                                      var newLine = "\r\n";
                                       var message = "Please enter quantity ";
                                       message += newLine;
                                       message += " कृपया वजन एंटर  करे.";
                                       alert(message);

                                                 row.find('.WT').focus();
                                                 row.find('.WT').val('');
                                                 invalidata++;
                                                 return false;

                                    }
              else if(row.find('.emp_name').val() == '')
                  {
                    //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                    var newLine = "\r\n";
                    var message = "Please select employee name";
                    message += newLine;
                    message += "कृपया कर्मचारी का नाम सिलेक्ट करे";
                    alert(message);
                                    //alert("Please select work order");
                                    row.find('.emp_name').focus();
                                    row.find('.emp_name').val('');
                                    invalidata = 1;

                  }


             } //for loop ends here

             //alert(invaliddata);

             if(invaliddata == 0)
              {
                alert('invaliddata == 0');
                var xhttp = new XMLHttpRequest();
                                      var url = '/Draw/planning';
                                      xhttp.open('POST', url);
                                      xhttp.setRequestHeader('X-CSRF-TOKEN',   $('meta[name="csrf-token"]').attr('content'));
                                      xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                                      xhttp.onreadystatechange = function() {//Call a function when the state changes.
                                      if(xhttp.readyState == 4 && xhttp.status == 200)
                                      {
                                        alert(xhttp.responseText);
                                      }
                                      }
                                      xhttp.send();
              }

          }// main if ends here


}
 //===================================================================================
	function showUser(str) {
  //  alert(typeof(str));
  if(typeof(str) != 'number')
  {
  if (str.value=="" && str.value=="no") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }

  if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
  } else { // code for IE6, IE5
    xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
      //alert(this.responseText);
    }
  }
  xmlhttp.open("GET","Pdata?q="+str.value,true);
  xmlhttp.send();
  }
  else
  {
    if (str=="" && str=="no") {
            document.getElementById("txtHint").innerHTML="";
            return;
          }

          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp=new XMLHttpRequest();
          } else { // code for IE6, IE5
            xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
          }
          xmlhttp.onreadystatechange=function() {
            if (this.readyState==4 && this.status==200) {
              document.getElementById("txtHint").innerHTML=this.responseText;
              //alert(this.responseText);
            }
          }
          xmlhttp.open("GET","Pdata?q="+str,true);
          xmlhttp.send();
  }
}

//======================================================================================
function validate_row(index)
{
  const newWOValue = parseInt(document.getElementById("editWO" + index).value);
  const compositionValue = document.getElementById("edit_composition" + index).value.trim();
  const inletwiresizeValue = document.getElementById("edit_inletwiresize" + index).value.trim();
  const diesizeValue = document.getElementById("edit_diesize" + index).value.trim();
  const WTValue = document.getElementById("edit_WT" + index).value.trim();
  const emp_nameValue = document.getElementById("edit_emp_name" + index).value.trim();

  let isValid = true;

  if (newWOValue <= 0)
  {
    const compocmbValue = document.getElementById("editCompocmb" + index).value.trim();
     if (compocmbValue === "" || compocmbValue === "Select")
      {
        alert("Please select Composition");
        isValid = false;
      }
  } 
  else
  {
        if (compositionValue === "") 
        {
          alert("Please enter Composition");
          isValid = false;
        }
  }

  if (inletwiresizeValue === "")
  {
    alert("Please enter Inlet Wire Size");
    isValid = false;
  }

  if (diesizeValue === "")
  {
    alert("Please enter Die Size");
    isValid = false;
  }

  if (WTValue === "")
  {
    alert("Please enter WT");
    isValid = false;
  }

  if (emp_nameValue === "" || emp_nameValue === "Select") 
  {
    alert("Please select Employee Name");
    isValid = false;
  }

  return isValid;

}
//======================================================================================
function edit_row(tempobj , index)
{
  
  document.getElementById('editCancel').style.display = 'inline-block';

  var buttons = document.getElementsByClassName('editrecord');
  for (var i = 0; i < buttons.length; i++) {
  buttons[i].style.display = 'none';
}

var buttons = document.getElementsByClassName('deleterecord');
  for (var i = 0; i < buttons.length; i++) {
  buttons[i].style.display = 'none';
}


 document.getElementById('draw').style.display = 'none'; 

  var vwo_label = "editWO_label" + index;
  //alert(vwo_label);
 
  var vinletwiresize_label = "edit_inletwiresize_label" + index;
  var vdiesize_label = "edit_diesize_label" + index;
  var vWT_label = "edit_WT_label" + index;
  var vemp_name_label = "edit_emp_name_label" + index;


  document.getElementById(vwo_label).style.display = 'none';

  document.getElementById(vinletwiresize_label).style.display = 'none';
  document.getElementById(vdiesize_label).style.display = 'none';
  document.getElementById(vWT_label).style.display = 'none';
  document.getElementById(vemp_name_label).style.display = 'none'; 

  document.getElementById("edit" + index).style.display = 'none'; 
  document.getElementById("update" + index).style.display = 'inline';

  document.getElementById("editWO" + index).style.display = 'inline';
 
  document.getElementById("edit_inletwiresize" + index).style.display = 'inline';
  document.getElementById("edit_diesize" + index).style.display = 'inline';
  document.getElementById("edit_WT" + index).style.display = 'inline';
  document.getElementById("edit_emp_name" + index).style.display = 'inline'

  var wo_tempid = "editWO" + index;
  var wo_val = document.getElementById(wo_tempid).value;
  
  //alert('wo ' + wo_val);
  if(parseInt(wo_val) <= 0)
    {
      document.getElementById("editCompocmb" + index).style.display = 'inline' ;
      document.getElementById("edit_composition" + index).style.display = 'none' ;
    }

   
}

//======================================================================================
function showcompo(wonum, index)
{
  var compocmbid =  "Compocmb" + index;
  var compoid    =  "composition" + index;
  var sizeid     = "size" + index ;

  //alert(wonum.value);

  if(parseInt(wonum.value) <= 0)
  {
      //show combo here
      //alert('in1');

      document.getElementById(compocmbid).style.display ='block';
      document.getElementById(compoid).value = "";
      document.getElementById(compoid).style.display = "none";
      document.getElementById(sizeid).readOnly = true;
      document.getElementById(sizeid).style.backgroundColor = '#969A9D';
      document.getElementById(sizeid).value = "";
      document.getElementById(sizeid).style.borderTopStyle = "solid";
      document.getElementById(sizeid).style.borderLeftStyle = "solid";
      document.getElementById(sizeid).style.borderRightStyle = "solid";
      document.getElementById(sizeid).style.borderBottomStyle = "solid";

  }
  else
  {
      //alert('in2');

      document.getElementById(compocmbid).style.display ='none';
      document.getElementById(sizeid).style.borderTopStyle = "hidden";
      document.getElementById(sizeid).style.borderLeftStyle = "hidden";
      document.getElementById(sizeid).style.borderRightStyle = "hidden";
      document.getElementById(sizeid).style.borderBottomStyle = "hidden";

      document.getElementById(compocmbid).value = "";
      document.getElementById(compoid).style.display = "block";
      document.getElementById(sizeid).readOnly = false;
      document.getElementById(sizeid).style.background = '#969A9D';



      if (wonum.value=="" && wonum.value=="no") {
        document.getElementById(compoid).value ="";
        return;
      }

      if (window.XMLHttpRequest) {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp=new XMLHttpRequest();
      } else { // code for IE6, IE5
        xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
      }
      xmlhttp.onreadystatechange=function() {
        if (this.readyState==4 && this.status==200) {
          document.getElementById(compoid).value=this.responseText;
          //alert(this.responseText);
        }
      }
      xmlhttp.open("GET","Getcomposition?q="+wonum.value,true);
      xmlhttp.send();
  }
}

//===================================================================================================
function edit_showcompo(wonum, index)
{
  var compocmbid =  "editCompocmb" + index;
  var compoid    =  "edit_composition" + index;
  var sizeid     = "edit_size" + index ;

  //alert(wonum.value);

  if(parseInt(wonum.value) <= 0)
  {
      //show combo here
      //alert('in1');

      document.getElementById(compocmbid).style.display ='block';
      document.getElementById(compoid).value = "";
      document.getElementById(compoid).style.display = "none";
      document.getElementById(sizeid).readOnly = true;
      document.getElementById(sizeid).style.backgroundColor = '#969A9D';
      document.getElementById(sizeid).value = "";
      document.getElementById(sizeid).style.borderTopStyle = "solid";
      document.getElementById(sizeid).style.borderLeftStyle = "solid";
      document.getElementById(sizeid).style.borderRightStyle = "solid";
      document.getElementById(sizeid).style.borderBottomStyle = "solid";

  }
  else
  {
      //alert('in2');

      document.getElementById(compocmbid).style.display ='none';
      document.getElementById(sizeid).style.borderTopStyle = "hidden";
      document.getElementById(sizeid).style.borderLeftStyle = "hidden";
      document.getElementById(sizeid).style.borderRightStyle = "hidden";
      document.getElementById(sizeid).style.borderBottomStyle = "hidden";

      document.getElementById(compocmbid).value = "";
      document.getElementById(compoid).style.display = "block";
      document.getElementById(sizeid).readOnly = false;
      document.getElementById(sizeid).style.background = '#969A9D';



      if (wonum.value=="" && wonum.value=="no") {
        document.getElementById(compoid).value ="";
        return;
      }

      if (window.XMLHttpRequest) {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp=new XMLHttpRequest();
      } else { // code for IE6, IE5
        xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
      }
      xmlhttp.onreadystatechange=function() {
        if (this.readyState==4 && this.status==200) {
          document.getElementById(compoid).value=this.responseText;
          //alert(this.responseText);
        }
      }
      xmlhttp.open("GET","Getcomposition?q="+wonum.value,true);
      xmlhttp.send();
  }
}
//====================================================================================================


function edit_showsize(wonum, index)
{
      var sizeid = 'edit_size'+ index;

      if ((wonum.value=="" && wonum.value=="no") || (wonum.value==0)) {
        document.getElementById(sizeid).value ="";
        return;
      }

      if (window.XMLHttpRequest) {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp=new XMLHttpRequest();
      } else { // code for IE6, IE5
        xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
      }
      xmlhttp.onreadystatechange=function() {
        if (this.readyState == 4 && this.status == 200) {
         
          document.getElementById(sizeid).value = this.responseText;

        }
      }
      xmlhttp.open("GET","Getsize?q="+wonum.value,true);
      xmlhttp.send();
}

//====================================================================================================

function showsize(wonum, index)
{
      var sizeid = 'size'+ index;

      if ((wonum.value=="" && wonum.value=="no") || (wonum.value==0)) {
        document.getElementById(sizeid).value ="";
        return;
      }

      if (window.XMLHttpRequest) {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp=new XMLHttpRequest();
      } else { // code for IE6, IE5
        xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
      }
      xmlhttp.onreadystatechange=function() {
        if (this.readyState == 4 && this.status == 200) {
          //alert(this.responseText);
        // var temp       = this.responseText;
        // var tempobject = JSON.parse(temp);
          document.getElementById(sizeid).value = this.responseText;

        }
      }
      xmlhttp.open("GET","Getsize?q="+wonum.value,true);
      xmlhttp.send();
}
//==================================================================================


//=================================================================================== //
  function insertRow()
    {
       var originalrows = parseInt(document.getElementById('originalrows').value) ;
       var originalrows = originalrows + 1 ;
       var index = document.getElementById("wotable").rows.length; // find number of rows in table

      // alert('originalrows' + originalrows);

      // alert('index' + index);

       var invalidata = 0;

         if(index > originalrows)
          {

            for(var i= originalrows ; i< index ; i++)
            {
              var x = document.getElementById("wotable").rows[i].cells  ;
              var row = $(x).closest('tr');

              if(row.find('.newWO').val() == '' || row.find('.newWO').val() < 0)
                  {
                    //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                    var newLine = "\r\n";
                    var message = "Please select work order";
                    message += newLine;
                    message += "कृपया वर्क आर्डर सिलेक्ट करे";
                    alert(message);
                                    //alert("Please select work order");
                                    row.find('.newWO').focus();
                                    row.find('.newWO').val('');
                                    invalidata = 1;

                  }
              else if( (row.find('.newWO').val() == 0) &&  (row.find('.newCompocmb').val() == '') ) //newCompocmb
                  {
                       //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                      var newLine = "\r\n";
                      var message = "Please select composition ";
                      message += newLine;
                      message += " कृपया कम्पोझीशन सिलेक्ट करे";

                      alert(message);
                      row.find('.newCompocmb').focus();
                      row.find('.newCompocmb').val('');
                      invalidata = 1;
                  }
                  else if(((row.find('.newWO').val() > 0)) && (row.find('.sizelabel').val() == '' || row.find('.sizelabel').val() <=0))
                 {
                    //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                   var newLine = "\r\n";
                   var message = "Please enter WO size ";
                   message += newLine;
                   message += " कृपया वर्क आर्डर साइज सिलेक्ट करे";

                   alert(message);

                  // alert("Please enter WO size");
                   row.find('.sizelabel').focus();
                   row.find('.sizelabel').val('');
                   invalidata = 1;

                 }

            else if(row.find('.newWOSizetype').val() == '' || row.find('.newWOSizetype').val() <=0)
                      {
                        var newLine = "\r\n";
                        var message = "Please enter work order size type";
                        message += newLine;
                        message += " कृपया वर्क आर्डर साइज टाइप एंटर करे";
                        alert(message);

                        row.find('.newWOSizetype').focus();
                        row.find('.newWOSizetype').val('');
                        invalidata++;
                        return false;
                      }

             else if (row.find('.inletwiresize').val() == '' || row.find('.inletwiresize').val() <=0)
                        {
                          //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                           var newLine = "\r\n";
                           var message = "Please enter inlet wire size ";
                           message += newLine;
                           message += " कृपया स्टार्ट साइज एंटर करे";
                           alert(message);


                                    // alert("Please enter inlet wire size");
                                 row.find('.inletwiresize').focus();
                                 row.find('.inletwiresize').val('');
                                 invalidata = 1;
                        }

            else if(row.find('.diesizetype').val() == '' || row.find('.diesizetype').val() <=0)
                            {
                                         var newLine = "\r\n";
                                         var message = "Please enter die size type";
                                         message += newLine;
                                         message += " कृपया  डाई साइज  टाइप एंटर करे";
                                         alert(message);

                                         row.find('.diesizetype').focus();
                                         row.find('.diesizetype').val('');
                                         invalidata++;
                                         return false;
                              }


             else if(row.find('.diesize').val() == 0 || row.find('.diesize').val() == 0.00 || row.find('.diesize').val() == '')
                              {
                                  //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                                   var newLine = "\r\n";
                                   var message = "Please enter die size ";
                                   message += newLine;
                                   message += " कृपया डाई साइज एंटर करे";
                                   alert(message);

                                    //   alert("Please enter die size");
                                     row.find('.diesize').focus();
                                     row.find('.diesize').val('');
                                     invalidata = 1;


                              }
             else if(row.find('.WT').val() == 0 || row.find('.WT').val() == 0.00 || row.find('.WT').val() == '')
                                    {
                                      //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                                       var newLine = "\r\n";
                                       var message = "Please enter quantity ";
                                       message += newLine;
                                       message += " कृपया वजन एंटर  करे.";
                                       alert(message);

                                       //  alert("Please enter quantity");
                                                 row.find('.WT').focus();
                                                 row.find('.WT').val('');
                                                 invalidata = 1;

                                    }//
            else if(row.find('.emp_name').val() == '')
                  {
                    //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
                    var newLine = "\r\n";
                    var message = "Please select employee name";
                    message += newLine;
                    message += "कृपया वर्क आर्डर सिलेक्ट करे";
                    alert(message);
                                    //alert("Please select work order");
                                    row.find('.emp_name').focus();
                                    row.find('.emp_name').val('');
                                    invalidata = 1;

                  }

              else
                {
                  invalidata = 0;
                }

             }

          }



       if(invalidata == 0)
       {
                var WOarray    = <?php echo json_encode($NotDispatchedWorkOrdersarray);?>;  //compositionlabel sizelabel inletwiresize
                var vemployees = <?php echo json_encode($employees_search_data) ; ?>;

                var compoarray = <?php echo $Allcompositions ;?>;
                $(".post_row_count").val(index);

                var markup = "<tr class='success'>";

                        markup += "<td style='width:70px'>";
                        markup += "<select style='width:70px' class='newWO form-control input-sm' name='newWO["+index+"]' id='newWO"+index+"' onchange='showcompo(this, "+index+");showsize(this, "+index+");' >";
                        markup += "<option value=''>Select</option>";
                        markup += "<option value='0'>0</option>";
                        for(i = 0; i < WOarray.length; i++)
                                  {
                                      var $round_wo = WOarray[i].id % 1000;
                                      markup += "<option value='"+ WOarray[i].id+"'>"+ $round_wo +"</option>";
                                  }

                        markup += "</select><input type='hidden' name='WO_diesize["+index+"]' id='WO_diesize"+index+"'/>";

                        markup += "</td>";

                        markup += "<td style='width:70px'>";

                        markup += "<select style='width:70px;display:none' class='newCompocmb form-control input-sm' name='Compocmb["+index+"]' id='Compocmb"+index+"' >";
                        markup += "<option value=''>Select </option>";

                        for(i = 0; i < compoarray.length; i++)
                                  {

                                      markup += "<option value='"+ compoarray[i].compo_name+"'>"+ compoarray[i].compo_name +"</option>";
                                  }

                        markup += "</select>";

                        markup += "<input type='text' readOnly style='width:100%;font-weight:normal; border-top-style: hidden;border-right-style: hidden;border-left-style: hidden;border-bottom-style:hidden;background-color: #fff;outline: none;border-radius:0px' class='compositionlabel form-control input-sm'  id='composition"+index+"' name='composition["+index+"]' />";
                        markup += "</td>";

                        markup += "<td style='width:70px;'><input type='text' readOnly style='display:inline;width:70px;font-weight:normal; border-top-style: hidden;border-right-style: hidden;border-left-style: hidden;border-bottom-style:hidden;background-color: #fff;outline: none;border-radius:0px'   class='sizelabel form-control input-sm' id='size"+index+"' name='size["+index+"]' onkeypress='return isNumber(this , event);'  />";

                       

                        markup +="</td>";



                        markup += "<td style='width:70px'><input type='number' style='width:70px;' step='any' class='inletwiresize form-control input-sm '   name='inletwiresize["+index+"]' id='inletwiresize"+index+"'   /></td>";

                        markup += "<td style='width:70px'>";

                      


                        markup +="&nbsp;&nbsp;<input type='number' style='width:70px;display:inline;' step='any' class='diesize form-control input-sm '  name='diesize["+index+"]'  id='diesize"+index+"' onchange='compare_wofinalsize(this, "+index+");'/></td>";

                        markup += "<td style='width:70px'><input type='number' style='width:70px;' step='any' class='WT form-control input-sm '  name='WT["+index+"]' id='WT["+index+"]'  /></td>";

                        markup += "<td style='width:50px'></td>";

                      
                        markup += "<td style='width:70px'>";

                        markup += "<select style='width:70px;display:inline;' class='emp_name form-control input-sm' name='emp_name["+index+"]' id='emp_name"+index+"'   >";
                        markup += "<option value=''>Select</option>";
                      
                        for(i = 0; i < vemployees.length; i++)
                                  {
                                     
                                      markup += "<option value='"+ vemployees[i].emp_name+"'>"+ vemployees[i].emp_name +"</option>";
                                  }
                      
                        markup += "</select>";
                        markup +="</td>";

                        markup += "<td style='width:50px'><button type='button' class='btn btn-info' id='btndel' title='Delete' onClick='deleteRow(this)' style='padding-left:5px;padding-right:5px;font-size:14px;' > x </button> </td>";


                      markup +="</tr>";
                      $("#wotable tbody").append(markup);

            }

     }

 //===================================================================================//

function compare_wofinalsize(diesize , indexval) //this, "+index+"
{
  var diesizeval          = diesize.value;




  if(diesizeval == '')
  {
    diesizeval = 0;
  }

  var sizetxtval    = "size" + indexval;

  var finalsizeval = document.getElementById(sizetxtval).value;

  if(finalsizeval =='')
  {
    finalsizeval = 0;
  }

  diesizeTxt = "diesize" + indexval;

  //alert(diesizeval);
  var diesizetypectrlid   = "diesizetype" + indexval;
  var wosizetypectrlid    = "newWOSizetype" + indexval ;

  var diesizetype = document.getElementById(diesizetypectrlid).value;
  var wosizetype  = document.getElementById(wosizetypectrlid).value;

  if(wosizetype == 'MM')
  {
    var vSIZEMM =  finalsizeval;
    var vSIZETH =  vSIZEMM * 39.3700787402;
    vSIZETH  =  Math.round(vSIZETH , 2);
  }
  else
  {
    vSIZETH  =  finalsizeval;
  }
  if(diesizetype == 'MM')
  {
    var dSIZEMM =  diesizeval;
    var dSIZETH =  dSIZEMM * 39.3700787402;
    dSIZETH  =  Math.round(dSIZETH , 2);
  }
  else
  {
    dSIZETH =  diesizeval;
  }


  if((parseFloat(dSIZETH) >= 0 &&  parseFloat(vSIZETH) > 0) && ((parseFloat(dSIZETH) < parseFloat(vSIZETH))))
  //if((parseFloat(diesizeval) >= 0 &&  parseFloat(finalsizeval) > 0) && ((parseFloat(diesizeval) < parseFloat(finalsizeval))))
  {
    //alert('in');
    alert('Die Size value must be equal to or larger than work order final size (' + finalsizeval + ') value');
    document.getElementById(diesizeTxt).value = '';
    document.getElementById(diesizeTxt).focus();
    return false;
  }


//passcode PW9D0U
}

//======================================================================================
function printDiv()
{

var divToPrint=document.getElementById('DivIdToPrint');

var newWin=window.open('','Print-Window');

newWin.document.open();

newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

newWin.document.close();

setTimeout(function(){newWin.close();},10);

}


//======================================================================================
function printDiv2()
{

var divToPrint=document.getElementById('DivIdToPrint2');

var newWin=window.open('','Print-Window');

newWin.document.open();

newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

newWin.document.close();

setTimeout(function(){newWin.close();},10);

}



//======================================================================================

function isNumber(el , evt) {
    evt = (evt) ? evt : window.event;
    var number = el.value.split('.');
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if(number.length > 1 && charCode == 46){
         return false;
    }
    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}

</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>

<!-- Code addded by Anjali Omkar:22/12/2021 :Draw Planning task:jira task:SMI ERP SMI-36 : starts here -->
