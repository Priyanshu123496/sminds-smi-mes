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
  <div class="container-fluid table-responsive" style="padding:0;border:0px;clear:both;line-height:14px" align="center">

  <table class="table-condensed table-bordered table-responsive" style="border:1px solid #ddd;word-wrap:break-word;">
    
    <thead>
      <tr>
        <!-- Column Headers with Rowspan -->
        <th rowspan="2">Composition</th>
        <th rowspan="2">Product Form</th>
        <th rowspan="2">Min Rate</th>
        <th rowspan="2">Max Rate</th>
        <th rowspan="2">Basic Amt.</th>
        
        <!-- Fabrication Categories -->
        <th colspan="3">Melting Casting Fabrication</th>
        <th colspan="3">Annealing Fabrication</th>
        <th colspan="3">Draw Fabrication</th>
        <th colspan="3">Rolling Fabrication</th>
        
        <!-- Other Columns with Rowspan -->
        <th rowspan="2">Total Fabrication</th>
        <th rowspan="2">Melting Loss %</th>
        <th rowspan="2">Melting Loss Amt.</th>
        <th rowspan="2">Indirect Expenses</th>
        <th rowspan="2">SubTotal</th>
        
        <!-- Premium -->
        <th colspan="4">Premium</th>
        
        <!-- Final Columns with Rowspan -->
        <th rowspan="2">MICS</th>
        <th rowspan="2">Final Total</th>
        <th></th>
      </tr>
      <tr>
        <!-- Fabrication Sub-Headers -->
        <th>Rate</th>
        <th>Weightage</th>
        <th>Amt</th>
        <th>Rate</th>
        <th>Weightage</th>
        <th>Amt</th>
        <th>Rate</th>
        <th>Weightage</th>
        <th>Amt</th>
        <th>Rate</th>
        <th>Weightage</th>
        <th>Amt</th>
        
        <!-- Premium Sub-Headers -->
        <th>Special Alloy</th>
        <th>Quantity Based</th>
        <th>Size Based</th>
        <th>Hardness Based</th>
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
          <td><?php echo $value->basic_amount; ?></td>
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
          <td><?php echo $value->melting_loss_amt; ?></td>
          <td><?php echo $value->indirect_expenses; ?></td>
          <td><?php echo $value->subtotal; ?></td>
          <td><?php echo $value->special_alloy_premium; ?></td>
          <td><?php echo $value->quantity_based_premium; ?></td>
          <td><?php echo $value->size_premium; ?></td>
          <td><?php echo $value->hardness_based_premium; ?></td>
          <td><?php echo $value->mics; ?></td>
          <td><?php echo $value->final_total; ?></td>
          <td>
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
</div>

        
  </form> 
   
   
     @stop
     @section('js')
         <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
         <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
     @endsection
