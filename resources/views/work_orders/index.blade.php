@extends ('layouts.dashboard')
@section('css')
<style>
.dt-button, .buttons-excel, .buttons-print, .buttons-copy, .buttons-csv, .buttons-pdf {
    background-color: #0d6efd !important;
    color: white !important;
    border: none !important;
    border-radius: 2.5px !important;
    padding: 4px 7px !important;
    cursor: pointer !important;
    font-size: 16px !important;
    margin: 0 !important;
    display: inline !important;
}
</style>
@endsection
@section('section')


<!-- 
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.3/css/dataTables.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.1.1/css/buttons.dataTables.css"> -->




<!-- list of pending work order -->
<form method="post" action="{{action('work_orderController@index')}}" class="form" enctype='multipart/form-data'>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5%'><b>Work Order &nbsp;&nbsp;</b></font></center>

<div class="userflex-container">

 <?php
 if(!empty($work_orders[0]))
  {
  ?>
<div class="userflex-item-right" >
<input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Back'>&nbsp;
 <a href="{{url('work_order')}}" class="btn btn-primary">Clear Selection</a>
<button type="button" id='showTextboxesBtn'class="btn btn-primary" onclick="displaytextboxes();">Edit Priority & Note</button>
<input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Combined List'></button>&nbsp;
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='submit'>
     
</div>
 <?php
  }
 ?>

</div>


<br><br>

<table  id='sales' class="cell-border display compact wrap order-column"  style="width:100%;">

      <thead>
          <tr>
       
          <th>सेल्स आर्डर न.</th>
        
          <th>वर्क आर्डर न.</th>

          <th>पार्टी नाम</th>

          <th>बुकिंग</th>

          <th> रेश्यो</th>
            
          <th> रेट</th>
             
          <th>फाइनल साइज(mm)</th>

          <th>फाइनल साइज(th)</th>
          
          <th>सेमि फाइनल साइज(mm)</th>

          <th>सेमि फाइनल साइज(th)</th>
           
          <th>क्वांटिटी(Kg)</th>

          <th>Priority</th>
          
          <th>Note</th>
            
          <th> डिस्पैच(Kgs)</th>

          <th> डिस्पैच</th>                          
          
          <th>डिलीट</th>

          <th>सेमि फाइनल रेडी </th>

          <th>फाइनल रेडी </th>
       
      </tr>
      </thead>
       
      <tbody>

        @php
            $i=0;
            $quantity=0;
          

        @endphp

      @foreach($work_orders as $work_order)
        <?php
             $final_size_th =  round(((float)$work_order->Size * 39.37) , 2);

             $semi_final_size_th  = round(((float)$work_order->semi_final * 39.37) , 2);
        ?>
      <tr>
                                <td style="vertical-align: middle" align="center">{!! Form::label("so_id", $work_order->so_id, ['id' => 'focus', 'readonly']) !!}</td>
                                <td style="vertical-align: middle" align="center">{!! Form::label("id", ($work_order->id) % 1000, ['id' => 'focus', 'readonly']) !!}</td>
                                <td>{!! Form::label("party_name", $work_order->party_name, ['id' => 'focus', 'readonly']) !!}</td>
                                <td>{!! Form::label("booking", $work_order->booking, ['id' => 'focus', 'readonly']) !!}</td>
                                <td class='<?php echo $work_order->Composition; ?>'>{!! Form::label("Composition", $work_order->Composition, ['id' => 'focus', 'readonly']) !!}</td>
                                <td class='numericvalcol' style='font-weight:bold'><?php echo $work_order->rate;?></td>
                                <td class='<?php echo $work_order->Size; ?>'>{!! Form::label("Size", $work_order->Size, ['id' => 'focus', 'readonly']) !!}</td>
                                <td class='<?php echo $final_size_th; ?>' style='font-weight:bold'><?php echo $final_size_th ;?></td>
                                
                                <td class='<?php echo $work_order->semi_final; ?>'>{!! Form::label("semi_final", $work_order->semi_final, ['id' => 'focus', 'readonly']) !!}</td>
                               
                                <td class='<?php echo $semi_final_size_th; ?>' style='font-weight:bold'><?php echo $semi_final_size_th ;?></td>

                                <td class='numericvalcol quantity'><?php echo $work_order->Quantity ;?></td>
                              
                                <td>
                                  <input type='number' step='1' class='form-control input-sm priority'  style='width:70px;display:none' id='priority<?php echo $work_order->id ;?>' name='priority[<?php echo $work_order->id ;?>]' value='<?php echo $work_order->priority ;?>'/><?php echo $work_order->priority ;?></td>
                                <td style='width:150px;'>
                                  <input type="text" class='form-control input-sm wo_note' style='display:none' id='wo_note<?php echo $work_order->id ;?>' name='wo_note[<?php echo $work_order->id ;?>]' value='<?php echo $work_order->note ;?>'/><?php echo $work_order->note ;?></td>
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
                                <input type='checkbox' name='chklistdel[]' id='chklistdel<?php echo $work_order->id;?>' onclick="change_inputstatus2(<?php echo $work_order->id;?>);"  value="{{$work_order->id }} " >
                                </td>

                                <td>
                                <input type='checkbox' name='semi_final_ready[<?php echo $work_order->id;?>]' id='semi_final_ready<?php echo $work_order->id;?>' <?php if($work_order->semi_final_ready == 1) { ?> checked<?php } ?>  value="{{$work_order->semi_final_ready }} " >
                                </td>

                                <td>
                                <input type='checkbox' name='final_ready[<?php echo $work_order->id;?>]' id='final_ready<?php echo $work_order->id;?>' <?php if($work_order->final_ready == 1) { ?> checked<?php } ?> value="{{$work_order->final_ready }} " >
                                </td>


                               
                               
                              </tr>
    @php
    $i=$i+1;
   @endphp
        @endforeach      
        
        </tbody>
        <tfoot>
        <tr>
          <td style='border-left:1px solid #00000026;border-right:1px solid #00000026;border-bottom:1px solid #00000026' ><b>Total</b></td>
          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>
          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>
          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>

          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>
          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>
          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>
          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>

          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>
          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>
          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>
          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>

          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>
          <td style='border-right:1px solid #00000026;border-bottom:1px solid #00000026'></td>
         
        
        </tr>
        </tfoot>

    </table>   
  </form>


</div>
<script>



let table2;   // Define the table variable in a higher scope

document.addEventListener("DOMContentLoaded", function () {
    // Setup - add a text input to each footer cell
    

   

    const tableHeadRow = document.querySelector('#sales thead tr');
    const filtersRow = tableHeadRow.cloneNode(true);
    filtersRow.classList.add('filters');
    document.querySelector('#sales thead').appendChild(filtersRow);

    table2 = new DataTable('#sales', {
     
      fixedColumns: {
        start: 1      
      },

      columnDefs: [
        {
            targets: 8,
            className: 'dt-body-right'
        }],

      "orderCellsTop": true, 
      fixedHeader: true,
                                                    "dom":"lBfrtip",
                                                    "bFilter": true,
                                                    "fixedHeader": true,
                                                    "paging": false,
                                                    "responsive": false, 
                                                    scrollY: 300,
                                                    scrollX: true,
                                                    scroller: true , 
        ordering: true,

        "aaSorting": [[1,'DESC']],  //initially sort by datetime desc   
        "scrollX": true,
       
        "select":true,


        buttons: [
      {
        extend: 'print',
        text: 'Print All',
        title:'Work Orders',
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10,11,12]
        }
      },
      {
        extend: 'print',
        text: 'Print Selected',
        title:'Work Orders',
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10,11,12],
          modifier: {
                      selected: true
                    }
        }
      },

      {
        extend: 'excel',
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10,11,12]
        }
      },
      {
        extend: 'csv',
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10,11,12]
        }
      },
      {
        extend: 'copy',
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10,11,12]
        }
      }
    ],
   
        // "pageLength": 5, // Set the number of rows per page
        // "lengthMenu": [5, 10, 25, 50], // Optionally allow users to choose from these options
        // Add more DataTables options as needed
       
        initComplete: function () {
            var api = this.api();

            // For each column
            api.columns().eq(0).each(function (colIdx) {

              var cell = filtersRow.querySelector('th:nth-child(' + ($(api.column(colIdx).header()).index() + 1) + ')');
                var title = cell.textContent;

                if ((colIdx < api.columns().eq(0).length -5)) {

                // Set the header cell to contain the input element
               
                cell.innerHTML = '<input style="width:100%"  class="form-control input-sm" type="text"  />';

                // On every keypress in this input
                var input = cell.querySelector('input');

                input.removeEventListener('change', handleInputChange2);
                input.removeEventListener('keyup', handleInputChange2);                                                       
                                                        
               
                input.addEventListener('change', handleInputChange2);
                input.addEventListener('keyup', handleInputChange2);
              }
              else
              {
                cell.innerHTML = '';
               // cell.style.border    = '1px solid #666';
              }

            });
        },

      
          footerCallback: function (row, data, start, end, display) {
        let api = this.api();
 
        // Remove the formatting to get integer data for summation
        let intVal = function (i) {
            return typeof i === 'string'
                ? i.replace(/[\$,]/g, '') * 1
                : typeof i === 'number'
                ? i
                : 0;
        };

        const formatNumber = num => num.toFixed(2);
 
        // Total over all pages
        total = api
            .column(10)
            .data()
            .reduce((a, b) => intVal(a) + intVal(b), 0);
 
        // Total over this page
        pageTotal = api
            .column(10, { page: 'current' })
            .data()
            .reduce((a, b) => intVal(a) + intVal(b), 0);
 
        // Update footer
        api.column(10).footer().innerHTML = formatNumber(pageTotal) ;
        let footer8 = api.column(8).footer();
        footer8.style.fontWeight = 'bold';
        footer8.style.verticalAlign = 'top';
        footer8.style.textAlign = 'right'; 


       
           
       
          }

    });

    //1
        

    //1

    
});
//================================================================================================
function displaytextboxes()
{
 
  let priorityTextboxes = document.querySelectorAll('input.priority');
            let woNoteTextboxes = document.querySelectorAll('input.wo_note');

            priorityTextboxes.forEach(function(textbox) {
                textbox.style.display = 'inline';
            });

            woNoteTextboxes.forEach(function(textbox) {
                textbox.style.display = 'inline';
            });

            document.getElementById("showTextboxesBtn").disabled = true;    
        
}

//===============================================================================================================================

function handleInputChange2(e) {
   
    var columnIndex = Array.from(this.parentElement.parentElement.children).indexOf(this.parentElement);

  // Use the DataTable API to search and redraw the table
  table2.column(columnIndex + ':visible').search(this.value).draw();

  // Remove and restore focus
  this.blur();
  this.focus();

     
}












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
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    
<script src='https://code.jquery.com/jquery-3.7.1.js'></script>
<script src='https://cdn.datatables.net/2.1.3/js/dataTables.js'></script>
<script src='https://cdn.datatables.net/buttons/3.1.1/js/dataTables.buttons.js'></script>
<script src='https://cdn.datatables.net/buttons/3.1.1/js/buttons.dataTables.js'></script>
<script src='https://cdn.datatables.net/buttons/3.1.1/js/buttons.print.min.js'></script>
<script src='https://cdn.datatables.net/select/2.0.4/js/dataTables.select.js'></script>
<script src='https://cdn.datatables.net/select/2.0.4/js/select.dataTables.js'></script>

@endsection