@extends ('layouts.dashboard')
@section('section')
<style>
    table td {
        padding:6px
    }
</style>
<form method="post" action="{{action('weight_dataController@list')}}" class="form-inline" autocomplete='off'>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
error_reporting(0);
?>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<div class='userflex-container'>




<div>
<label for="d_id">Weighing Scale No:&nbsp;</label>
<select name="d_id" id='d_id'  class='form-control input-sm'>
<option value="">Select</option>
<option value="2" <?php if($weighing_scale_no == 2) { ?>selected<?php } ?>>2</option>
<option value="4" <?php if($weighing_scale_no == 4) { ?>selected<?php } ?>>4</option>
<option value="5" <?php if($weighing_scale_no == 5) { ?>selected<?php } ?>>5</option>

</select>
</div>

<div>
         <label for="searchdate">From Date:&nbsp;</label>
         <input  id="searchdate" placeholder="From Date" name="fromdate"
         type="date" id="fromdate"    value='<?php  echo $fromdate;?>'   class="form-control input-sm " />
</div>

<div>
         <label for="todate">To Date:&nbsp;</label>
         <input  id="todate" placeholder="To Date" name="todate"
         type="date"   value='<?php  echo $todate;?>'   class="form-control input-sm " />
</div>


<div>
<input type="submit" id="submit" name='submit' class="btn btn-primary display"  value='Display'>
</div>


<div>
<a href="{{url('/weight_entry/list')}}"  class="btn btn-primary">Clear Selection</a>
</div>

</div>

<hr/>
<center><h1 style="font-size: 2.5rem">Weight Entry List</h1></center><br>


<table id='myTable' class="cell-border display compact wrap order-column"  style="width:100%; margin-bottom:2%">
  <thead>
  <tr>
    <th>Created At</th>
    <th>Weighing Scale No</th>
    <th>Parameter 1</th>
    <th>Parameter 2</th>
    <th>Parameter 3</th>
    <th>Sensor Weight</th>
    <th>Manual Weight</th>
   
  </tr>
  </thead>  
  <tbody>
  <?php
  // Display data rows

  //print_r($weight_entry_data);exit;

foreach ($weight_entry_data as $key=>$value) { ?>
  <tr>
    <td><?php echo $weight_entry_data[$key]->created_at;?></td>
    <td><?php echo $weight_entry_data[$key]->weighing_scale_no; ?></td>
    <td><?php echo $weight_entry_data[$key]->parameter1; ?></td>
    <td><?php echo $weight_entry_data[$key]->parameter2; ?></td>
    <td><?php echo $weight_entry_data[$key]->parameter3; ?></td>
    <td><?php echo $weight_entry_data[$key]->sensor_weight; ?></td>
    <td><?php echo $weight_entry_data[$key]->manual_weight; ?></td>
   
  </tr>
<?php }
?>
</tbody>
</table>

</form>
<script>
 let table;   // Define the table variable in a higher scope

document.addEventListener("DOMContentLoaded", function () {
    // Setup - add a text input to each footer cell
    const tableHeadRow = document.querySelector('#myTable thead tr');
    const filtersRow = tableHeadRow.cloneNode(true);
    filtersRow.classList.add('filters');
    document.querySelector('#myTable thead').appendChild(filtersRow);

    table = new DataTable('#myTable', {
        "orderCellsTop": true,
        //fixedHeader: true,
        "responsive": true,
       //"stateSave": true,
        "dom":"lBfrtip",
        "ordering": true,
        
        buttons: [
            {
                extend: 'print',
                exportOptions: {
                    columns: [ 1,2,3,4,5,6,7]
                }
            },
            {
                extend: 'excel',
                exportOptions: {
                    columns: [ 1,2,3,4,5,6,7]
                }
            },
            {
                extend: 'csv',
                exportOptions: {
                    columns: [ 1,2,3,4,5,6,7]
                }
            },
            {
                extend: 'copy',
                exportOptions: {
                    columns: [ 1,2,3,4,5,6,7]
                }
            },
        ],
        "pageLength": 5, // Set the number of rows per page
        "lengthMenu": [5, 10, 25, 50], // Optionally allow users to choose from these options
       
        initComplete: function () {
            var api = this.api();

            // For each column
            api.columns().eq(0).each(function (colIdx) {

                var cell = filtersRow.querySelector('th:nth-child(' + ($(api.column(colIdx).header()).index() + 1) + ')');
                if (colIdx < api.columns().eq(0).length) {
                    // Set the header cell to contain the input element
                    var title = cell.textContent;
                    cell.innerHTML = '<input style="width:80%" class="form-control input-sm" type="text" />';

                    // On every keypress in this input
                    var input = cell.querySelector('input');
                    input.addEventListener('change', handleInputChange);
                    input.addEventListener('keyup', handleInputChange);
                } else {
                    cell.innerHTML = '';
                }

            });
        },
    });
});
//========================================================================================================================




//========================================================================================================================

// Define handleInputChange function
function handleInputChange() {
    var columnIndex = Array.from(this.parentElement.parentElement.children).indexOf(this.parentElement);
    table.column(columnIndex + ':visible').search(this.value).draw();
    this.blur();
    this.focus();
}   
</script>

@stop