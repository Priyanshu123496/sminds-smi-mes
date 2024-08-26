@extends ('layouts.dashboard')
@section('section')

<form method="post" action="{{action('RateCalculationController@master_index')}}"  class="form" enctype='multipart/form-data'> 
 
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

  
  <center><h1 style="font-size: 2.5rem">Rate Master</h1></center><br>
  
  <div class="userflex-container">
      <div>
      <a href="#modalForm" data-toggle="modal" data-href="{{url('rate_calculation/rate_master')}}"
             class="btn btn-primary">Create New Rate</a>
      </div>
  
    
      <div>
      <input type='submit' name='submit' id='submit' class="btn btn-success" value='Display'>
      </div>
  
  
      <div>
      <a href="{{url('/rate_calculation/master_index')}}" class="btn btn-primary">Clear Selection</a>
      </div>
  </div> 

  <br><br>
 

  <table  id='sales' class="cell-border display compact wrap order-column"  style="width:100%;">
    
    <thead>
      <tr>
       
        <th >Compo.</th>
        <th >Product Form</th>
        <th >Min Size</th>
        <th >Max Size</th>
        <th >Min Qty.</th>
        <th >Max Qty</th>
        <th >Hardness</th>

        <th>Melting Casting Fabr.Rate</th>
        <th>Melting Casting Fabr.Wtge.</th>
        <th>Melting Casting Fabr.Amt</th>

        <th>Annealing Fabr. Rate</th>
        <th>Annealing Fabr. Wtge.</th>
        <th>Annealing Fabr. Amt</th>

        <th>Draw Fabr. Rate</th>
        <th>Draw Fabr. Wtge.</th>
        <th>Draw Fabr. Amt</th>

        <th>Rolling Fabr. Rate</th>
        <th>Rolling Fabr. Wtge.</th>
        <th>Rolling Fabr. Amt</th> 
        
     
        <th >Total Fabrication</th>
        <th >Melting Loss %</th>      
        <th >Indirect Expenses</th>    
        
        <th>Special Alloy</th>
        <th>Quantity Based</th>
        <th>Size Based</th>
        <th>Hardness Based</th>
        
        <!-- Final Columns with Rowspan -->
        <th >MICS</th>
       
        <th></th>     
      </tr>
    </thead>

    <tbody>
      <?php foreach ($rate_master_data as $key => $value): ?>
        <tr>
          <td><?php echo $value->compo; ?></td>
          <td><?php echo $value->product_form; ?></td>
          <td><?php echo $value->min_size; ?></td>
          <td><?php echo $value->max_size; ?></td>
          <td><?php echo $value->min_qty; ?></td>
          <td><?php echo $value->max_qty; ?></td>
          <td><?php echo $value->hardness; ?></td>
        
          <td><?php echo $value->melting_casting_fabrication; ?></td>
          <td><?php echo $value->melting_casting_fabrication_weightage; ?></td>
          <td><?php echo $value->melting_casting_fabrication_amt; ?></td>

          <td><?php echo $value->annealing_fabrication; ?></td>
          <td><?php echo $value->annealing_weightage; ?></td>
          <td><?php echo $value->annealing_fabrication_amt; ?></td>
          <td><?php echo $value->draw_fabrication; ?></td>
          <td><?php echo $value->draw_weightage; ?></td>
          <td><?php echo $value->draw_fabrication_amt; ?></td>
          <td><?php echo $value->rolling_fabrication; ?></td>
          <td><?php echo $value->rolling_weightage; ?></td>
          <td><?php echo $value->rolling_fabrication_amt; ?></td>

          <td><?php echo $value->total_fabrication_amt; ?></td>
        
          <td><?php echo $value->melting_loss_per; ?></td>
      
          <td><?php echo $value->indirect_expenses; ?></td>
        
          <td><?php echo $value->special_alloy_premium; ?></td>
          <td><?php echo $value->quantity_based_premium; ?></td>
          <td><?php echo $value->size_premium; ?></td>
          <td><?php echo $value->hardness_based_premium; ?></td>
          <td><?php echo $value->mics; ?></td>
        
          <td style='width:75px'>
          <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('/rate_calculation/rate_master_update/'.$rate_master_data[$key]->id)}}">
                       <i class="fa fa-pencil"></i>
                      </a>
                    @if( Auth::user()->type != 'user' )
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$rate_master_data[$key]->id}}"
                       data-token="{{csrf_token()}}">
                       <i class="fa fa-trash-o"></i>
                    </a>
                    @endif
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>


        
  </form> 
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
       
    //     "select":true,


    //     buttons: [
    //   {
    //     extend: 'print',
    //     text: 'Print All',
    //     title:'Rate Master List',
    //     exportOptions: {
    //       columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20 , 21, 22 ,23,24 ,25,26,27]
    //     }
    //   },
    //   {
    //     extend: 'print',
    //     text: 'Print Selected',
    //     title:'Rate Master List',
    //     exportOptions: {
    //       columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20 , 21, 22 ,23,24 ,25,26,27],
    //       modifier: {
    //                   selected: true
    //                 }
    //     }
    //   },
    //   {
    //     extend: 'excel',
    //     exportOptions: {
    //       columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20 , 21, 22 ,23,24 ,25,26,27]
    //     }
    //   },
    //   {
    //     extend: 'csv',
    //     exportOptions: {
    //       columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20 , 21, 22 ,23,24 ,25,26,27]
    //     }
    //   },
    //   {
    //     extend: 'copy',
    //     exportOptions: {
    //       columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20 , 21, 22 ,23,24 ,25,26,27]
    //     }
    //   }
    // ],
   
      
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
        }

      
        //   footerCallback: function (row, data, start, end, display) {
        // let api = this.api();
 
        // // Remove the formatting to get integer data for summation
        // let intVal = function (i) {
        //     return typeof i === 'string'
        //         ? i.replace(/[\$,]/g, '') * 1
        //         : typeof i === 'number'
        //         ? i
        //         : 0;
        // };

        // const formatNumber = num => num.toFixed(2);
 
        // // Total over all pages
        // total = api
        //     .column(8)
        //     .data()
        //     .reduce((a, b) => intVal(a) + intVal(b), 0);
 
        // // Total over this page
        // pageTotal = api
        //     .column(8, { page: 'current' })
        //     .data()
        //     .reduce((a, b) => intVal(a) + intVal(b), 0);
 
        // // Update footer
        // api.column(8).footer().innerHTML = formatNumber(pageTotal) ;
        // let footer8 = api.column(8).footer();
        // footer8.style.fontWeight = 'bold';
        // footer8.style.verticalAlign = 'top';
        // footer8.style.textAlign = 'right'; 


       
           
       
        //   }

    });

    //1
        

    //1

    
});

//=====================================================================================================================

function handleInputChange2(e) {
   
   var columnIndex = Array.from(this.parentElement.parentElement.children).indexOf(this.parentElement);

 // Use the DataTable API to search and redraw the table
 table2.column(columnIndex + ':visible').search(this.value).draw();

 // Remove and restore focus
 this.blur();
 this.focus();

    
}





   </script>
   
     @stop
     @section('js')
         <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
         <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

          
<script src='https://code.jquery.com/jquery-3.7.1.js'></script>
<script src='https://cdn.datatables.net/2.1.3/js/dataTables.js'></script>
<!-- <script src='https://cdn.datatables.net/buttons/3.1.1/js/dataTables.buttons.js'></script>
<script src='https://cdn.datatables.net/buttons/3.1.1/js/buttons.dataTables.js'></script>
<script src='https://cdn.datatables.net/buttons/3.1.1/js/buttons.print.min.js'></script>
<script src='https://cdn.datatables.net/select/2.0.4/js/dataTables.select.js'></script>
<script src='https://cdn.datatables.net/select/2.0.4/js/select.dataTables.js'></script> -->

     @endsection
