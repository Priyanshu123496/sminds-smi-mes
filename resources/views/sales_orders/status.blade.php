@guest
@else
@extends('layouts.dashboard')
@section('css')
<!--This page for Client order history(sales_order status) -->
    <style>
        a, a:hover {
            color: white;
        }
        .form-group.required label:after {
            content: " *";
            color: red;
            font-weight: bold;
        }
    </style>
@endsection
@section('section')

<style>
  /******************** flex csss **************************** */


label {
    font-weight: normal;
    font-size: 13px;

}




</style>
<form method="post" action="{{action('SalesController@status')}}" class="form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5px'><b>Client Order History</b></font><br><br>

<div class="userflex-container">



	<div>
    <label for="from">From Date :&nbsp; </label><input type="date" class="form-control input-sm" name="from" id="from" value='<?php echo $from;?>'>
  </div>

	<div>
    <label for="from">To Date :&nbsp;</label><input type="date" class="form-control input-sm"   value='<?php echo $to;?>' name="to" value='<?php echo $to;?>' >
  </div>

  <div>
      <label for="CrucibleNo">Party Name <font style='color:red'>*</font> : </label>&nbsp;
      <input list="party_name" name="party_name"  id="party_name1" value='<?php echo $pname?>' onfocus='this.select()' class="form-control input-sm" required onchange="companyvalidation();">
      <datalist id="party_name" name="party_name">
                  <?php
                  foreach ($sundry as $key => $value)
                  {
                    echo "<option value='".$sundry[$key]->party_name."' >".$sundry[$key]->party_name."</option>";
                  }
                  ?>
      </datalist>
  </div>

  <div>
  <label for="CrucibleNo">Status : </label>&nbsp;
              <select name="status" id="status" class="form-control input-sm" style='line-height:17px'>
              <option value="All"><?php echo "All"?></option>
              <option value="pending"><?php echo "pending"?></option>
              <option value="dispatch"><?php echo "Dispatch"?></option>
              </select>
            </h5>

  </div>

  <div>
  <button type="submit" id="login-button" class="btn btn-primary" style='margin-top:0px' >Submit</button>
  </div>

  <div>
      <a href="{{url('/sales_order/status')}}"><input type="button" style='margin-top:0px'  name="submit" value="Clear Selection" id="login-button" class="btn btn-primary" ></a>
  </div>



</div>

<br><br>
<div class="container-fluid table-responsive" style="padding: 0;border:0px;clear:both;width:100%" align="center" >
      <table class="table table-bordered table-responsive " style='border: 1px solid #ddd;word-wrap: break-word;' id='sotable' >

<!-- <div class="tableFixHead" style='overflow-x:scroll;width:99%;margin:0.5%;padding:0px;min-height:60em'>
    <table  class='table table-bordered' style='padding:0px;margin-left:0px;word-wrap:break-word' id='sotable'> -->
    <thead>
    <tr>

        <th style='vertical-align:top'>SO No.</th>
        <th style='vertical-align:top'>Date</th>
        <th style='vertical-align:top'>Booking</th>
        <th style='vertical-align:top'>Composition</th>
        <th style='vertical-align:top'>Rate</th>
        <th style='vertical-align:top'>Final Size</th>
        <th style='vertical-align:top'>Semi FInal Size</th>
        <th style='vertical-align:top'>Total order(In Kgs.)</th>
        <th style='vertical-align:top'>Total Dispatch</th>
        <th style='vertical-align:top'>Pending Order</th>
        <th style='vertical-align:top'>Work Order Quantity</th>
        <th style='vertical-align:top'>So Status</th>
        <th style='vertical-align:top'>Work Order remain</th>

    </tr>
    </thead>


    <tbody>
<?php
$a=0;
$so_total_order=0;
$so_total_dispatch=0;
$so_total_pending=0;
$so_total_wo_qty=0;
$so_total_wo_remain=0;
$i=0;

//echo $so_data; exit;
if(($so_data == ''))
{
  ?>
  <tr>
  <td style="vertical-align: middle;" align="center" colspan='13'><font color='RED'><h2><b>No Data Found</b></h2></font></font></td>
</tr>
<?php
}
else
{
 ?>
  <?php

   ?>
@foreach($so_data as $final_data)
      <tr>

      <td style="vertical-align: middle" align="center">{{$final_data->id}}</td>
      <td style="vertical-align: middle" align="center">{{date('d-m-Y',strtotime($final_data->so_date))}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->booking}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->composition}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->rate}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->size}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->hardness}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->quantity}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->Total_dispatched}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->Pending_order}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->work_order_qauntity}}</td>
      @if($final_data->quantity == $final_data->work_order_pending_to_dispatch)
        <td style="vertical-align: middle" align="center"><b>Work order is not Generated</b></td>
      @else
      <td style="vertical-align: middle" align="center">{{$final_data->SO_status}}</td>
      @endif
      <td style="vertical-align: middle" align="center">{{$final_data->work_order_pending_to_dispatch}}</td>
@php
      $a=$a+1;
			$so_total_order = $so_total_order + $final_data->quantity;
			$so_total_dispatch = $so_total_dispatch + $final_data->Total_dispatched;
			$so_total_pending = $so_total_pending + $final_data->Pending_order;
			$so_total_wo_qty = $so_total_wo_qty + $final_data->work_order_qauntity;
			$so_total_wo_remain = $so_total_wo_remain + $final_data->work_order_pending_to_dispatch;
@endphp
    </tr>
    <?php if($wo_data !='') {?>
    @if($final_data->quantity != $final_data->work_order_pending_to_dispatch)
    <tr>
											<th></th>
											<th></th>
                      <th><font color='RED'>Wo_No</font></th><!-- WO No. -->
											<th><font color='RED'>Wo_Date</font></th>
											<th><font color='RED'>WO_QTY</font></th>
											<th><font color='RED'>Actual_QTY</font></th>
											<th><font color='RED'>WO_Status</font></th>
											<th><font color='RED'>Inv_no</font></th>
											<th><font color='RED'>Inv_Date</font></th>
                      <th></th>
											<th></th>
                      <th></th>
											<th></th>
    </tr>
    @endif
    @php
    $total=0;
    @endphp

    @foreach($wo_data as $final_wo_data)
    @if($final_wo_data->so_id == $final_data->id)
    <tr>
    <td style="vertical-align: middle" align="center"><?php //echo $final_wo_data->so_id ; echo '<br>'; echo $final_data->id; ?></td>
    <td style="vertical-align: middle" align="center"></td>
    <td style="vertical-align: middle" align="center">{{$final_wo_data->id}}</td>
    <td style="vertical-align: middle" align="center">{{date('d-m-Y',strtotime($final_wo_data->created_at))}}</td>
    <td style="vertical-align: middle" align="center">{{$final_wo_data->Quantity}}</td>
    @if($final_wo_data->WT != 0 && $final_wo_data->wo_no != '' && $final_wo_data->wo_no > 0 && $final_wo_data->Size == $final_wo_data->Die_size && $final_wo_data->inv_no =='0')
    <td style="vertical-align: middle" align="center"><font color='Green'><b>{{$final_wo_data->WT.'(kgs.)  Ready to Dispatch'}}</b></font></td>
    @elseif($final_wo_data->WT != 0 && $final_wo_data->wo_no != '' && $final_wo_data->wo_no > 0 && $final_wo_data->Size != $final_wo_data->Die_size && $final_wo_data->inv_no =='0')
      <td style="vertical-align: middle" align="center"><font color='BLUE'><b>{{$final_wo_data->WT}}(Kgs.) In Under Process</b></font></td>
    @elseif($final_wo_data->WT != 0 && $final_wo_data->wo_no != '' && $final_wo_data->wo_no > 0 && $final_wo_data->Size != $final_wo_data->Die_size && $final_wo_data->inv_no !='0')
      <td style="vertical-align: middle" align="center"><font color='BLUE'><b>{{$final_wo_data->final_qty.'(kgs.)  Dispatched'}}</b></font></td>
    @elseif($final_wo_data->WT == 0 && $final_wo_data->wo_no != '' && $final_wo_data->wo_no > 0 )
      <td style="vertical-align: middle" align="center"><font color='purple'><b>{{'It is Running in Draw Machine No.'.$final_wo_data->Machine_no}}</b></font></td>
    @else
    <td style="vertical-align: middle" align="center"><font color='RED'><b>{{'Not In Process'}}</b></font></td>
    @endif
    @if($final_wo_data->WO_status == 'pending')
    <td style="vertical-align: middle" align="center"><font color='BLUE'><b>{{$final_wo_data->WO_status}}</b></font></td>
    @else
    <td style="vertical-align: middle" align="center"><font color='Green'><b>{{$final_wo_data->WO_status}}</b></font></td>
    @endif
    @if($final_wo_data->inv_no != 0)
    <td style="vertical-align: middle" align="center"><font color='GREEN'><b>{{$final_wo_data->inv_no}}</b></td>
    @else
    <td style="vertical-align: middle" align="center" colspan="2"><font color='RED'><b>Invoice is Not Generated</b></font></td>
    @endif
    @if($final_wo_data->date != '')
    <td style="vertical-align: middle" align="center"><font color='GREEN'><b>{{date("d-m-Y", strtotime($final_wo_data->date))}}</b></font></td>

    @endif
    <td style="vertical-align: middle" align="center"></td>
    <td style="vertical-align: middle" align="center"></td>
    <td style="vertical-align: middle" align="center"></td>
    <td style="vertical-align: middle" align="center"></td>
  </tr>
  @php
  $total=$total + $final_wo_data->Quantity;
  @endphp
    @endif

    @endforeach

    @if($final_data->quantity != $final_data->work_order_pending_to_dispatch)
    <tr>
      <td style="vertical-align: middle" align="center"><b>WO<br>TOTAL<b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b>{{$total}}<b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>

      <tr>
@endif
     <?php } ?>

@endforeach
<?php
}
if(!empty($so_data[0]))
{
   ?>
<tr>
  <td style="vertical-align: middle" align="center"><font color='RED'><b>SO<br>TOTAL</b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b></b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b></b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b></b></font></td>
<td style="vertical-align: middle" align="center"><b><font color='RED'></b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b></b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b></b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b>{{$so_total_order}}</b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b>{{$so_total_dispatch}}</b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b>{{$so_total_pending}}</b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b>{{$so_total_wo_qty}}</b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b></b></font></td>
  <td style="vertical-align: middle" align="center"><font color='RED'><b>{{$so_total_wo_remain}}</b></font></td>

</tr>
<?php
}
 ?>
    </tbody>

 </table>
 </div>
</form>
@endguest
@stop
  <!-- validate partyname -->
<script type='text/javascript'>
function companyvalidation()
{
  var company = document.getElementById('party_name1').value;
  //alert(company);
  var companyarray = <?php echo$sundry;?>;
  var company_flag = 0;
  for(var i=0; i < companyarray.length; i++)
  {
    if(companyarray[i].party_name == company)
    {
      company_flag = 1;
      break;
    }
    else
    {
      company_flag = 0;
    }

  }
  if(company_flag == 0 && company != '')
  {
    alert('Please Select Valid Party Name');
    $('#party_name1').val('');
    $('#party_name1').focus();
  }
}
</script>
