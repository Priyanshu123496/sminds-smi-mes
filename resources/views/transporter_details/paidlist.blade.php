@extends ('layouts.dashboard')
@section('section')


@section('section')
<form method="post" action="{{action('TransportController@transportpaid_list')}}" class="form-inline">
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size: 2.5rem">Transpoter Paid List</h1></center><br>

<div class='userflex-container'>

<div>
<a onclick="printDiv();"  class="btn btn-primary" >Print</a>
</div>



<div>
<a href="{{url('transporter')}}"  class="btn btn-primary">Clear Selection</a>
</div>

<div>
         <label for="searchstatus">From Date:&nbsp;</label>
         <input  id="searchdate" placeholder="From Date" name="fromdate"
         type="date" id="fromdate"    value='<?php  echo $fromdate;?>'   class="form-control input-sm " />
</div>

<div>
         <label for="searchstatus">To Date:&nbsp;</label>
         <input  id="todate" placeholder="To Date" name="todate"
         type="date"   value='<?php  echo $todate;?>'   class="form-control input-sm " />
</div>

<div>
        <input list='trans' name="trans" id='transport' class="form-control input-sm" value='<?php echo $transport;?>'>
        <datalist name="trans" id="trans"  required>
    	@foreach($transporter_details as $tname)
        <option value="{{ $tname->name }}">{{$tname->name}}</option>
        @endforeach
    	</datalist>
</div>




<div>
<input type="submit" id="submit" name='submit' class="btn btn-primary display"  value='Display'>
</div>

</div>

<hr/>

<?php //print_r($transport_ledger_data);  ?>

<div class="tableFixHead" style='overflow-x:scroll;margin:0.5%;padding:0px;'>
    <table  class='table table-bordered table-condensed' style='padding:0px;margin-left:0px;word-wrap:break-word;border:1px solid #ccc;vertical-align:top;' id='potable'>
       <thead>
      <tr>
           
            <th style='vertical-align:top;width:45px;' >
                <div style='text-align:left;vertical-align:top'>Date</div>
            </th>
            <th style='vertical-align:top;width:105px;'>
                 <div style='text-align:left;vertical-align:top'>Transporter Name</div>
            </th>
            <th style='vertical-align:top;width:45px;'>
                <div>Paid Freight Amount</div>
            </th>
            <th style='vertical-align:top;width:45px;'>
                <div>Sales Invoice Number</div>
            </th>
      </tr>     
</thead>
<tbody>
        <?php 
        
         if($transport_ledger_data)
         {
            $total_paid = 0;
         foreach($transport_ledger_data as $data)
            {
              
              ?>
        <tr>
            <td><?php echo date('d-m-Y', strtotime($data->time_c));?></td>
            <td><?php echo $data->transporter_name;?></td>
            <td style='text-align:right'><?php echo $data->paid_amount;?></td>
            <td><?php echo $data->sales_invoice_number;?></td>
        </tr>
       
        
        <?php
               $total_paid  =  (float)$total_paid + (float)$data->paid_amount;
           } ?>
         <tr>
            <td colspan='2'>Total</td>
            <td style='text-align:right'><?php echo number_format((float)$total_paid,2);  ?></td>
            <td></td>
         </tr>
        <?php
        }?>
</tbody>
</table>


@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>

@endsection
