@extends ('layouts.dashboard')
@section('section')
<style>
  .final-total-row {
    position: sticky;
    bottom: 0;
    background: #f4f4f4;
    font-weight: bold;
    z-index: 4000;
}
</style>
<!-- list of pending work order -->
<form method="post"  class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5%'><b>Work Order &nbsp;&nbsp;</b></font></center>

<div class="userflex-container">
<div class="userflex-item-left" >

  <!-- <a onclick="printDivqc();" class="btn btn-danger" >QC</a>&nbsp; -->

  <?php
  //print_r($work_orders);
  if(!empty($work_orders[0]))
      {
  ?>
  <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Back'>&nbsp;
   <!-- <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Combined List'></button>&nbsp; -->
  <?php
  }
 ?>


</div>
 
 <?php
 if(!empty($work_orders[0]))
  {
  ?>
<div class="userflex-item-right" >
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value=' Submit ( OK )' onclick='return confirm("Are you sure ?");'>

      <button onclick="printSelectedRows()" type='button' class='btn btn-primary'>Print Selected Rows</button>

      <button onclick="printSelectedRows_andar_apel()" type='button' class='btn btn-primary'>प्रिंट अंदर आपेल वर्क ऑर्डर</button>
     
</div>
 <?php
  }
 ?>

</div>

</div>



<div class="tableFixHead" style='overflow-x:scroll;width:99%;margin:0%;padding:0px;min-height:500px;'>
<table  class='table table-bordered' style='padding:0px;margin-left:0px;word-wrap:break-word;margin:0%;padding:0px;vertical-align:top'>
      <thead>
      <tr style='z-index:4001;background:white;'>
       
          <th style='vertical-align:top;background:white;width:90px' >सेल्स आर्डर न.</th>
        
          <th  style='vertical-align:top;background:white;width:70px'>वर्क आर्डर न.</th>

          <th  style='vertical-align:top;background:white'>पार्टी नाम</th>

          <th  style='vertical-align:top;background:white;'>बुकिंग</th>

          <th  style='vertical-align:top;background:white;width:70px'> रेश्यो</th>


          <th  style='vertical-align:top;background:white;width:70px'>फाइनल साइज (mm)</th>

          <th  style='vertical-align:top;background:white;width:70px'>फाइनल साइज (th)</th>

          <th  style='vertical-align:top;background:white;'>Min Load</th>

          <th style='vertical-align:top;background:white;'>Max Load</th>

          <th  style='vertical-align:top;background:white;width:70px'>सेमि फाइनल साइज(mm)</th>

          <th  style='vertical-align:top;background:white;width:70px'>सेमि फाइनल साइज(th)</th>

          <th style='vertical-align:top;background:white;'>Min Load</th>

          <th style='vertical-align:top;background:white;'>Max Load</th>

            
          <th  style='vertical-align:top;background:white;width:70px'> रेट</th>           
                    
          <th  style='vertical-align:top;background:white'>क्वांटिटी(Kg)</th>

          <th  style='vertical-align:top;background:white'>Priority</th>
          
          <th  style='vertical-align:top;background:white;width:150px;'>Note</th>             
            
          <th  style='vertical-align:top;background:white;width:60px'> डिस्पैच(Kgs)</th>

          <th  style='vertical-align:top;background:white;width:60px'> डिस्पैच</th>                          
          
          <th  style='vertical-align:top;background:white;width:60px'>डिलीट</th>

          <th  style='vertical-align:top;background:white;width:60px'>प्रिंट <br><br>

          Select All <input type="checkbox" id="toggle-all-checkboxes" onclick="toggleAllCheckboxes(this)">
          </th>

       
      </tr>
      </thead>
    
      <tbody>
        <?php
        

        ?>
        @php $finalTotal = 0; @endphp
        @foreach($distinct_compo_data as $dkey => $dvalue)
            @php $compoSubtotal = 0; @endphp
            @foreach($distinct_final_size_data as $fkey => $fvalue)
                @php $finalSizeSubtotal = 0; @endphp
                @foreach($distinct_semi_final_size_data as $skey => $svalue)
                    @php $semiFinalSubtotal = 0; @endphp
                    @foreach($work_orders as $work_order)
                        @if(($work_order->Composition == $distinct_compo_data[$dkey]->Composition) &&
                            ($work_order->Size == $distinct_final_size_data[$fkey]->Size) &&
                            ($work_order->semi_final == $distinct_semi_final_size_data[$skey]->semi_final))
                            <?php 
                            $semi_final_size = $work_order->semi_final ;
                            $final_size = $work_order->Size ;
                            $temp_min_uts = $work_order->min_uts; 
                            $temp_max_uts = $work_order->max_uts; 
                                
                            $temp_semifinal_min_uts = $work_order->semifinal_min_uts; 
                            $temp_semifinal_max_uts = $work_order->semifinal_max_uts;
                            $temp_hmr_no            = $work_order->hmr_no; 
                            $th_final_size = 0;
                            $th_semifinalsize = 0;

                            if($temp_hmr_no > 0 )
                              {//1
                                    $temp_semi_final_size = 0;

                                    if((float)$semi_final_size > (float)$th_to_mm_limit)// convert from th to mm
                                    {
                                      $th_semifinalsize = $semi_final_size;
                                      $temp_semi_final_size = (float)$semi_final_size / 39.37;							 	
                                    }	
                                    else
                                    {
                                    $temp_semi_final_size = (float)$semi_final_size ;
                                    $th_semifinalsize = round(((float)$semi_final_size * 39.37),2);
                                    }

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


                                    if($temp_semifinal_max_uts  > 0 && $temp_semifinal_max_uts !='')
                                    {
                                    $max_load_semifinalsize = $temp_semifinal_max_uts * $area_semifinal_size;
                                    }
                                    else
                                    {
                                    $max_load_semifinalsize = 0;
                                    }


                                    $temp_final_size = 0;

                                    if((float)$final_size > (float)$th_to_mm_limit)// convert from th to mm
                                    {
                                      $th_final_size   = (float)$final_size;
                                      $temp_final_size =  (float)$final_size / 39.37;
                                    }
                                    else
                                    {
                                      $th_final_size   = round(((float)$final_size * 39.37),2); 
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


                              }//1
                            else
                              {
                                  $min_load_semifinalsize = 0;
                                  $max_load_semifinalsize = 0;
                                  $min_load_finalsize = 0;
                                  $max_load_finalsize = 0;
                              }  
                            
                            ?>
                            <tr>
                                <td style="vertical-align: middle" align="center">{!! Form::label("so_id", $work_order->so_id, ['id' => 'focus', 'readonly']) !!}</td>
                                <td style="vertical-align: middle" align="center">{!! Form::label("id", ($work_order->id) % 1000, ['id' => 'focus', 'readonly']) !!}</td>
                                <td>{!! Form::label("party_name", $work_order->party_name, ['id' => 'focus', 'readonly']) !!}</td>
                                <td>{!! Form::label("booking", $work_order->booking, ['id' => 'focus', 'readonly']) !!}</td>
                                <td class='<?php echo $work_order->Composition; ?>'>{!! Form::label("Composition", $work_order->Composition, ['id' => 'focus', 'readonly']) !!}</td>
                                
                                <td class='<?php echo $work_order->Size; ?>'>{!! Form::label("Size", $work_order->Size, ['id' => 'focus', 'readonly']) !!}</td>

                                <td><?php echo $th_final_size ; ?></td>
                              
                                <td><?php echo round($min_load_finalsize  , 2) ; ?></td>
                                <td><?php echo round($max_load_finalsize , 2); ?></td>

                                <td class='<?php echo $work_order->semi_final; ?>'>{!! Form::label("semi_final", $work_order->semi_final, ['id' => 'focus', 'readonly']) !!}</td>
                               
                                <td><?php echo $th_semifinalsize ; ?></td>

                                <td><?php echo round($min_load_semifinalsize , 2) ; ?></td>
                                <td><?php echo round($max_load_semifinalsize , 2) ; ?></td>
                               
                                <td class='numericvalcol' style='font-weight:bold'><?php echo $work_order->rate;?></td>
                                
                              
                                <td class='numericvalcol quantity'>{!! Form::label("Quantity", $work_order->Quantity, ['id' => 'focus', 'readonly']) !!}</td>
                              
                                <td><input type='number' step='1' class='form-control input-sm'  style='width:70px' name='priority[<?php echo $work_order->id ;?>]' value='<?php echo $work_order->priority ;?>'/></td>
                                <td  style='width:150px'><input type="text" class='form-control input-sm' value='<?php echo $work_order->note ;?>' name='wo_note[<?php echo $work_order->id ;?>]'></td>
                                <td>
                                  {!! Form::number("text_id[]",$work_order->wo_dispatched,["class"=>"form-control input-sm".($errors->has('person_name')?" is-invalid":""),'id'=>'focus','readonly','style'=>'width:70px']) !!}
                                  {!! Form::hidden("hide[]",$work_order->id,['id'=>'focus','readonly']) !!}
                                </td>
                                <td>
                                  <input type="hidden" id="flag" name="flag" style="width:60%" value='0'>
                                <input type="checkbox"  name= "chklistitem[]" id="chklistitem<?php echo $work_order->id;?>" onclick="change_inputstatus1(<?php echo $work_order->id;?>);"  value= "{{
                                  $work_order->id }} "  >
                                </td>
                                <td>
                                <input type='checkbox' name='chklistdel[]' id='chklistdel<?php echo $work_order->id;?>' onclick="change_inputstatus2(<?php echo $work_order->id;?>);" value="{{$work_order->id }} " >
                                </td>
                                <td><input type="checkbox" class="quantity-checkbox"></td>
                              </tr>
                            @php
                                $compoSubtotal += $work_order->Quantity;
                                $finalSizeSubtotal += $work_order->Quantity;
                                $semiFinalSubtotal += $work_order->Quantity;
                                $finalTotal += $work_order->Quantity;
                            @endphp
                        @endif
                    @endforeach
                    @if($semiFinalSubtotal > 0)
                        <tr>
                            <td colspan="14" align="right" style='color:blue'><strong>({{ $distinct_compo_data[$dkey]->Composition }}) - ({{ $distinct_final_size_data[$fkey]->Size }}) - ({{ $distinct_semi_final_size_data[$skey]->semi_final }}):</strong></td> <!-- Semi Final Subtotal for -->
                            <td align="right" style='font-weight:bold'>{{ $semiFinalSubtotal }}</td>
                            <td colspan='6' ></td>
                        </tr>
                    @endif
                @endforeach
                @if($finalSizeSubtotal > 0)
                    <tr>
                        <td colspan="14" align="right" style='color:blue'><strong>({{ $distinct_compo_data[$dkey]->Composition }}) - ({{ $distinct_final_size_data[$fkey]->Size }}):</strong></td> <!-- Final Size Subtotal for  -->
                        <td  align="right" style='font-weight:bold'>{{ $finalSizeSubtotal }}</td>
                        <td colspan='6' ></td>
                    </tr>
                @endif
            @endforeach
            @if($compoSubtotal > 0)
                <tr>
                    <td colspan="14" align="right" style='color:blue'><strong>( {{ $distinct_compo_data[$dkey]->Composition }}):</strong></td><!-- Composition Subtotal for -->
                    <td  align="right" style='font-weight:bold'>{{ $compoSubtotal }}</td>
                    <td colspan='6' ></td>
                </tr>
            @endif
        @endforeach
        <tr class="final-total-row" >
            <td style='background: #f4f4f4;'></td>
            <td colspan="13" align="right"><strong>Final Total Quantity:</strong></td>
            <td align="right" style='font-weight:bold' >{{ $finalTotal }}</td>
            <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                               
                               
                               
        </tr>
    </tbody>

       
       

    </table>
    </div>
  </form>

  <br>
    

    <div id="printArea" style="display:none;"></div>


    
  <script>

//===============================================================================================================================================================================================================================================================     

    function toggleAllCheckboxes(source) {
    const checkboxes = document.querySelectorAll('.quantity-checkbox');
    checkboxes.forEach((checkbox) => {
        checkbox.checked = source.checked;
    });
}

//===============================================================================================================================================================================================================================================================     

function printSelectedRows() {
    const checkboxes = document.querySelectorAll('.quantity-checkbox');
    const printArea = document.getElementById('printArea');
    let selectedData = '<table border="1" cellpadding="5" cellspacing="0"><thead><tr><th style="vertical-align:top;text-align:left">वर्क आर्डर न.</th><th style="vertical-align:top;text-align:left">पार्टी नाम</th><th style="vertical-align:top">बुकिंग</th><th style="vertical-align:top">रेश्यो</th><th style="vertical-align:top">फा. साइज(mm)</th><th style="vertical-align:top">फाइनल साइज (th)</th><th style="vertical-align:top">Min Load</th><th style="vertical-align:top">Max Load</th><th style="vertical-align:top">सेमि फा.<br>साइज(mm)</th><th style="vertical-align:top">सेमि फा.<br>साइज(th)</th><th style="vertical-align:top">Min Load</th><th style="vertical-align:top">Max Load</th><th style="vertical-align:top">रेट</th><th style="vertical-align:top">क्वांटिटी<br>(Kg)</th><th style="vertical-align:top">प्रायो<br>रिटी</th><th style="vertical-align:top">नोट</th></tr></thead><tbody>';
    let finalTotal = 0;

    let currentComposition = '';
    let currentFinalSize = '';
    let currentSemiFinal = '';

    let current_finalminload = '';
    let current_finalmaxload = '';

    let current_semifinalminload = '';
    let current_semifinalmaxload = '';

    let compoSubtotal = 0;
    let finalSizeSubtotal = 0;
    let semiFinalSubtotal = 0;

    let currentFinalSize_th = '';
    let currentSemiFinal_th = '';

    let checkedCount = 0;

      checkboxes.forEach((checkbox) => {
          if (checkbox.checked) {
              checkedCount++;
          }
      });

    if(checkedCount <= 0 )
      {
        alert('Please check at least one checkbox');
        return false;
      }
    else 
      {
        checkboxes.forEach((checkbox) => {
        if (checkbox.checked) {
            const row = checkbox.parentElement.parentElement;
            const cells = row.cells;

            // const composition = cells[4].className.trim();
            // const finalSize = cells[5].className.trim();
            // const final_min_load = cells[6].className.trim();
            // const final_max_load = cells[7].className.trim();
            // const semiFinal = cells[8].className.trim();
            // const semifinal_min_load = cells[9].className.trim();
            // const semifinal_max_load = cells[10].className.trim();
            // const quantity = parseFloat(cells[12].innerText.trim()) || 0;
            // const priority = row.querySelector('input[name^="priority"]').value.trim();
            // const note = row.querySelector('input[name^="wo_note"]').value.trim();

            const composition = cells[4].className.trim();
            const finalSize = cells[5].className.trim();
            const finalSize_th = cells[6].className.trim();
            const final_min_load = cells[7].className.trim();
            const final_max_load = cells[8].className.trim();
            const semiFinal = cells[8].className.trim();
            const semiFinal_th = cells[9].className.trim();
            const semifinal_min_load = cells[10].className.trim();
            const semifinal_max_load = cells[11].className.trim();
            const quantity = parseFloat(cells[14].innerText.trim()) || 0;
            const priority = row.querySelector('input[name^="priority"]').value.trim();
            const note = row.querySelector('input[name^="wo_note"]').value.trim();

            

           

            if (currentComposition !== composition) {
                if (currentComposition) {
                    selectedData += `<tr><td colspan="13" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}) - (${currentSemiFinal}):</strong></td><td align="right" style='font-weight:bold'>${semiFinalSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                    selectedData += `<tr><td colspan="13" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}):</strong></td><td align="right" style='font-weight:bold'>${finalSizeSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                    selectedData += `<tr><td colspan="13" align="right" style='color:blue'><strong>(${currentComposition}):</strong></td><td align="right" style='font-weight:bold'>${compoSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                }
                currentComposition = composition;
                currentFinalSize = finalSize;
                currentSemiFinal = semiFinal;
                current_finalminload = final_min_load;
                current_finalmaxload = final_max_load;

                current_semifinalminload = semifinal_min_load;
                current_semifinalmaxload = semifinal_max_load;

                currentFinalSize_th = finalSize_th;
                currentSemiFinal_th = semiFinal_th;

                compoSubtotal = finalSizeSubtotal = semiFinalSubtotal = 0;
            } else if (currentFinalSize !== finalSize) {
                if (currentFinalSize) {
                    selectedData += `<tr><td colspan="13" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}) - (${currentSemiFinal}):</strong></td><td align="right" style='font-weight:bold'>${semiFinalSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                    selectedData += `<tr><td colspan="13" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}):</strong></td><td align="right" style='font-weight:bold'>${finalSizeSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                }
                currentFinalSize = finalSize;
                currentSemiFinal = semiFinal;
                currentFinalSize_th = finalSize_th;
                currentSemiFinal_th = semiFinal_th;
                finalSizeSubtotal = semiFinalSubtotal = 0;
            } else if (currentSemiFinal !== semiFinal) {
                if (currentSemiFinal) {
                    selectedData += `<tr><td colspan="13" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}) - (${currentSemiFinal}):</strong></td><td align="right" style='font-weight:bold'>${semiFinalSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                }
                currentSemiFinal = semiFinal;
                currentFinalSize_th = finalSize_th;
                currentSemiFinal_th = semiFinal_th;
                semiFinalSubtotal = 0;
            }

        //     <th style='vertical-align:top;background:white;width:90px' >सेल्स आर्डर न.</th>
        
        // <th  style='vertical-align:top;background:white;width:70px'>वर्क आर्डर न.</th>

        // <th  style='vertical-align:top;background:white'>पार्टी नाम</th>

        // <th  style='vertical-align:top;background:white;'>बुकिंग</th>

        // <th  style='vertical-align:top;background:white;width:70px'> रेश्यो</th>


        // <th  style='vertical-align:top;background:white;width:70px'>फाइनल साइज (mm)</th>

        // <th  style='vertical-align:top;background:white;width:70px'>फाइनल साइज (th)</th>

        // <th  style='vertical-align:top;background:white;'>Min Load</th>

        // <th style='vertical-align:top;background:white;'>Max Load</th>

        // <th  style='vertical-align:top;background:white;width:70px'>सेमि फाइनल साइज(mm)</th>

        // <th  style='vertical-align:top;background:white;width:70px'>सेमि फाइनल साइज(th)</th>

        // <th style='vertical-align:top;background:white;'>Min Load</th>

        // <th style='vertical-align:top;background:white;'>Max Load</th>

          
        // <th  style='vertical-align:top;background:white;width:70px'> रेट</th>           
                  
        // <th  style='vertical-align:top;background:white'>क्वांटिटी(Kg)</th>

        // <th  style='vertical-align:top;background:white'>Priority</th>
        
        // <th  style='vertical-align:top;background:white;width:150px;'>Note</th>             
          
        // <th  style='vertical-align:top;background:white;width:60px'> डिस्पैच(Kgs)</th>

        // <th  style='vertical-align:top;background:white;width:60px'> डिस्पैच</th>                          
        
        // <th  style='vertical-align:top;background:white;width:60px'>डिलीट</th>

        // <th  style='vertical-align:top;background:white;width:60px'>प्रिंट <br><br>

        // Select All <input type="checkbox" id="toggle-all-checkboxes" onclick="toggleAllCheckboxes(this)">
        // </th>

            selectedData += `<tr>
               
                <td>${cells[1].innerText.trim()}</td>
                <td>${cells[2].innerText.trim()}</td>
                <td>${cells[3].innerText.trim()}</td>
                <td>${cells[4].innerText.trim()}</td>
                <td>${cells[5].innerText.trim()}</td>
                <td>${cells[6].innerText.trim()}</td>
                <td>${cells[7].innerText.trim()}</td>
                <td>${cells[8].innerText.trim()}</td>
                <td>${cells[9].innerText.trim()}</td>
                <td>${cells[10].innerText.trim()}</td>
                <td>${cells[11].innerText.trim()}</td>
                <td>${cells[12].innerText.trim()}</td>
                <td>${cells[13].innerText.trim()}</td>
                <td style="text-align:right">${quantity}</td>
                <td style="text-align:right">${priority}</td>
                <td style="text-align:left;width:15%">${note}</td>
            </tr>`;

            compoSubtotal += quantity;
            finalSizeSubtotal += quantity;
            semiFinalSubtotal += quantity;
            finalTotal += quantity;

           
        }
    });

    if (currentSemiFinal) {
        selectedData += `<tr><td colspan="13" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}) - (${currentSemiFinal}):</strong></td><td align="right" style='font-weight:bold'>${semiFinalSubtotal.toFixed(2)}</td><td colspan='2'></td></tr>`;
    }
    if (currentFinalSize) {
        selectedData += `<tr><td colspan="13" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}):</strong></td><td align="right" style='font-weight:bold'>${finalSizeSubtotal.toFixed(2)}</td><td colspan='2'></td></tr>`;
    }
    if (currentComposition) {
        selectedData += `<tr><td colspan="13" align="right" style='color:blue'><strong>(${currentComposition}):</strong></td><td align="right" style='font-weight:bold'>${compoSubtotal.toFixed(2)}</td><td colspan='2'></td></tr>`;
    }

    selectedData += `<tr class="final-total-row"><td colspan="13" align="right"><strong>Final Total Quantity:</strong></td><td align="right" style='font-weight:bold'>${finalTotal.toFixed(2)}</td><td colspan='2'></td></tr>`;
    selectedData += '</tbody></table>';

    printArea.innerHTML = selectedData;

    //printArea.innerHTML = selectedData;

      const newTab = window.open('', '_blank'); // Open a new tab
      newTab.document.write('<html><head><title> वर्क ऑर्डर </title>');
      newTab.document.write('</head><body >');
      newTab.document.write(printArea.innerHTML);
      newTab.document.write('</body></html>');
      newTab.document.close();
      newTab.print();
      newTab.close();
      }  

    


}//print function ends here

//=========================================================================================================================
function printSelectedRows_andar_apel()
{

  const checkboxes = document.querySelectorAll('.quantity-checkbox');
    const printArea = document.getElementById('printArea');
    let selectedData = '<table border="1" cellpadding="5" cellspacing="0"><thead><tr><th style="vertical-align:top;text-align:left">वर्क आर्डर न.</th><th style="vertical-align:top">रेश्यो</th><th style="vertical-align:top">फा. साइज(mm)</th><th style="vertical-align:top">फा. साइज(th)</th><th style="vertical-align:top">Min Load</th><th style="vertical-align:top">Max Load</th><th style="vertical-align:top">सेमि फा.<br>साइज(mm)</th><th style="vertical-align:top">सेमि फा.<br>साइज(th)</th><th style="vertical-align:top">Min Load</th><th style="vertical-align:top">Max Load</th><th style="vertical-align:top">क्वांटिटी<br>(Kg)</th><th style="vertical-align:top">प्रायो<br>रिटी</th><th style="vertical-align:top">नोट</th></tr></thead><tbody>';
    let finalTotal = 0;

    let currentComposition = '';
    let currentFinalSize = '';
    let currentSemiFinal = '';

    let currentFinalSize_th = '';
    let currentSemiFinal_th = '';

    let current_finalminload = '';
    let current_finalmaxload = '';

    let current_semifinalminload = '';
    let current_semifinalmaxload = '';

    let compoSubtotal = 0;
    let finalSizeSubtotal = 0;
    let semiFinalSubtotal = 0;

    let checkedCount = 0;

      checkboxes.forEach((checkbox) => {
          if (checkbox.checked) {
              checkedCount++;
          }
      });

    if(checkedCount <= 0 )
      {
        alert('Please check at least one checkbox');
        return false;
      }
    else 
      {
        checkboxes.forEach((checkbox) => {
        if (checkbox.checked) {
            const row = checkbox.parentElement.parentElement;
            const cells = row.cells;

            const composition = cells[4].className.trim();
            const finalSize = cells[5].className.trim();
            const finalSize_th = cells[6].className.trim();
            const final_min_load = cells[7].className.trim();
            const final_max_load = cells[8].className.trim();
            const semiFinal = cells[8].className.trim();
            const semiFinal_th = cells[9].className.trim();
            const semifinal_min_load = cells[10].className.trim();
            const semifinal_max_load = cells[11].className.trim();
            const quantity = parseFloat(cells[14].innerText.trim()) || 0;
            const priority = row.querySelector('input[name^="priority"]').value.trim();
            const note = row.querySelector('input[name^="wo_note"]').value.trim();

            if (currentComposition !== composition) {
                if (currentComposition) {
                    selectedData += `<tr><td colspan="10" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}) - (${currentSemiFinal}):</strong></td><td align="right" style='font-weight:bold'>${semiFinalSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                    selectedData += `<tr><td colspan="10" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}):</strong></td><td align="right" style='font-weight:bold'>${finalSizeSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                    selectedData += `<tr><td colspan="10" align="right" style='color:blue'><strong>(${currentComposition}):</strong></td><td align="right" style='font-weight:bold'>${compoSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                }
                currentComposition = composition;
                currentFinalSize = finalSize;
                currentSemiFinal = semiFinal;
                current_finalminload = final_min_load;
                current_finalmaxload = final_max_load;

                current_semifinalminload = semifinal_min_load;
                current_semifinalmaxload = semifinal_max_load;

                currentFinalSize_th = finalSize_th;
                currentSemiFinal_th = semiFinal_th;

                compoSubtotal = finalSizeSubtotal = semiFinalSubtotal = 0;
            } else if (currentFinalSize !== finalSize) {
                if (currentFinalSize) {
                    selectedData += `<tr><td colspan="10" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}) - (${currentSemiFinal}):</strong></td><td align="right" style='font-weight:bold'>${semiFinalSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                    selectedData += `<tr><td colspan="10" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}):</strong></td><td align="right" style='font-weight:bold'>${finalSizeSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                }
                currentFinalSize = finalSize;
                currentSemiFinal = semiFinal;
                currentFinalSize_th = finalSize_th;
                currentSemiFinal_th = semiFinal_th;
                finalSizeSubtotal = semiFinalSubtotal = 0;
            } else if (currentSemiFinal !== semiFinal) {
                if (currentSemiFinal) {
                    selectedData += `<tr><td colspan="10" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}) - (${currentSemiFinal}):</strong></td><td align="right" style='font-weight:bold'>${semiFinalSubtotal.toFixed(2)}</td><td colspan='1'></td></tr>`;
                }
                currentSemiFinal = semiFinal;
                currentFinalSize_th = finalSize_th;
                currentSemiFinal_th = semiFinal_th;
                semiFinalSubtotal = 0;
            }

           
            selectedData += `<tr>
               
                <td>${cells[1].innerText.trim()}</td>              
                <td>${cells[4].innerText.trim()}</td>
                <td>${cells[5].innerText.trim()}</td>
                <td>${cells[6].innerText.trim()}</td>
                <td>${cells[7].innerText.trim()}</td>
                 <td>${cells[8].innerText.trim()}</td>
                
                <td>${cells[9].innerText.trim()}</td>
                <td>${cells[10].innerText.trim()}</td>
                <td>${cells[11].innerText.trim()}</td>
                <td>${cells[12].innerText.trim()}</td>
                
                <td style="text-align:right">${quantity}</td>
                <td style="text-align:right">${priority}</td>
                <td style="text-align:left;width:15%">${note}</td>
            </tr>`;

              // <td>${cells[0].innerText.trim()}</td>
              // <td>${cells[2].innerText.trim()}</td>
              // <td>${cells[3].innerText.trim()}</td>
              //<td>${cells[8].innerText.trim()}</td>
              //<td>${cells[13].innerText.trim()}</td>

            compoSubtotal += quantity;
            finalSizeSubtotal += quantity;
            semiFinalSubtotal += quantity;
            finalTotal += quantity;
        }
    });

    if (currentSemiFinal) {
        selectedData += `<tr><td colspan="10" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}) - (${currentSemiFinal}):</strong></td><td align="right" style='font-weight:bold'>${semiFinalSubtotal.toFixed(2)}</td><td colspan='2'></td></tr>`;
    }
    if (currentFinalSize) {
        selectedData += `<tr><td colspan="10" align="right" style='color:blue'><strong>(${currentComposition}) - (${currentFinalSize}):</strong></td><td align="right" style='font-weight:bold'>${finalSizeSubtotal.toFixed(2)}</td><td colspan='2'></td></tr>`;
    }
    if (currentComposition) {
        selectedData += `<tr><td colspan="10" align="right" style='color:blue'><strong>(${currentComposition}):</strong></td><td align="right" style='font-weight:bold'>${compoSubtotal.toFixed(2)}</td><td colspan='2'></td></tr>`;
    }

    selectedData += `<tr class="final-total-row"><td colspan="10" align="right"><strong>Final Total Quantity:</strong></td><td align="right" style='font-weight:bold'>${finalTotal.toFixed(2)}</td><td colspan='2'></td></tr>`;
    selectedData += '</tbody></table>';

    printArea.innerHTML = selectedData;

    //printArea.innerHTML = selectedData;

      const newTab = window.open('', '_blank'); // Open a new tab
      newTab.document.write('<html><head><title>अंदर आपेल वर्क ऑर्डर</title>');
      newTab.document.write('</head><body >');
      newTab.document.write(printArea.innerHTML);
      newTab.document.write('</body></html>');
      newTab.document.close();
      newTab.print();
      newTab.close();
      }  

    



}




//==========================================================================================================================


     </script>

  


@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection

<script>
  // Anjali Omkar :09-05-2022 : SMI-135 : disable relevant   delete checkbox  if dispatch checkbox is clicked in a row
function change_inputstatus1(woid)
{
  var vchklistitem = 'chklistitem' + woid ; 
  var vchklistdel  =  'chklistdel' + woid ;

  if(document.getElementById( vchklistitem).checked == true)
  {
    document.getElementById(vchklistdel).disabled = true;
   
  }
  else
  {
    document.getElementById(vchklistdel).disabled = false;
   
  }
}

// Anjali Omkar :09-05-2022 : SMI-135 : disable relevant  dispatch checkbox if delete checkbox is clicked in a row
function change_inputstatus2(woid)
{
  var vchklistitem = 'chklistitem' + woid ; 
  var vchklistdel  =  'chklistdel' + woid ;

  if(document.getElementById(vchklistdel).checked == true)
  {
    document.getElementById(vchklistitem).disabled = true;
   
  }
  else
  {
    document.getElementById(vchklistitem).disabled = false;
   
  }
}

</script>
@stop