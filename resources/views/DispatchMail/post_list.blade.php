@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- all old post dispatch mail list -->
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
    </style>
@endsection
@section('section')
<style>

label {
   font-weight: normal;
   font-size: 13px;
  
}


</style>

<form method="post" action="{{url('/Mail/PostList')}}"  class="form-inline" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center>
<font size='5px'><b>List Of Post Dispatched Mail</b></font><br><br>
</center>

<div class="userflex-container">
  

  <div>
  <?php
        error_reporting(0);
        $year=date('Y');
  ?>
  </div>

  <div><label for="from">From Date :&nbsp; </label><input type="date" class="form-control input-sm" name="from" id="from" value='<?php echo $from;?>'></div>

  <div><label for="from">To Date :&nbsp;</label><input type="date" class="form-control input-sm" name="to" value='<?php echo $to;?>'  value='<?php echo $to;?>'></div>
  
  <div>
      <label style='font-weight: normal;font-size: 13px;'> Party Name :&nbsp;</label>
      <input list="p_name" name="p_name" value="{{ $pname }}" class="form-control input-sm"  >
      <datalist id="p_name" name="p_name">
              <?php

              foreach ($sundry_data as $key => $value)
              {
                echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
              }

              ?>
     </datalist>

  </div>

  <div>
  <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Display" style='margin-top:0px'>
  </div>

  <div>
  <a onclick="printDiv();"  class="btn btn-primary"  style='margin-top:0px' >Print</a>
  </div>

  <div>
  <input type="submit" id="submit" name="submit" class="btn btn-primary"  value="Clear Selection" style='margin-top:0px'>
  </div>




</div><br><br>

      <br><br>





<div class="tableFixHead" style='padding:0px'>
<div id='DivIdToPrint'>
<table class='table table-bordered'>
  <thead>

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th>Inv No</th>
        <th>Date</th>
       
        <th>Party Name</th>
        <th>Booking</th>
        <th>Composition</th>
        <th style="text-align:right">Final Size</th>
        <th style="text-align:right">Quantity (In Kg.)</th>
        <th > LR No.</th>
        <th > Bundle</th>
        <th > Email On</th>
        <th > Msg On</th>
        </tr>
    </thead>
      </nav>
    <tbody>
<?php
$q=0;
if(empty($post_datas[0]))
{
  
  echo "<tr><td colspan='11'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
}
 ?>
 @foreach($post_datas as $final_data)
 <?php
     $email= "info@supermetalind.com"; //"crmteam.smi@gmail.com";
     $phn="9727515795";
 ?>
 @foreach($sundry_data as $p_name)
 @if($final_data->party_name == $p_name->party_name)
<?php
     $email=$p_name->email_id;
     $phn=$p_name->Mobile;
?>
 @endif
 @endforeach
    <tr>

      <td style="vertical-align: middle">{{ $final_data->inv_no }} </td>
        <td style="vertical-align: middle" >{{ date('d-m-Y',strtotime($final_data->date)) }} </td>
        <td style="vertical-align: middle">{{$final_data->party_name}}</td>
        <td style="vertical-align: middle" >{{$final_data->booking}}</td>
        <td style="vertical-align: middle" >{{$final_data->compo}}</td>
        <td style="vertical-align: middle;text-align:right">{{$final_data->size}}</td>
        <td style="vertical-align: middle;text-align:right">{{$final_data->final_qty}}</td>
        <td style="vertical-align: middle" >{{$final_data->lr}}</td>
        <td style="vertical-align: middle">{{$final_data->total_bundle}}</td>
        <td style="vertical-align: middle" >{{$email}}</td>
        <td style="vertical-align: middle">{{$phn}}</td>
        <?php
            $qty = $final_data->final_qty;
            $q   = $q+$qty;
        ?>
        </tr>

    @endforeach
    <?php
      //echo "<tfoot>";
      echo "<tr>
            <th><font color='RED'><b>Total</b></font></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th><font color='RED'><b><center>".$q."</center></b></font></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>";
     // echo "</tfoot>";
     ?>

  </tbody>

  </table>
</div>
</form>
@endguest
@stop
</div>
<script>
function printDiv()
{

  var divToPrint=document.getElementById('DivIdToPrint');

  var newWin=window.open('','Print-Window');

  newWin.document.open();

  newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

  newWin.document.close();

  setTimeout(function(){newWin.close();},10);

}
</script>
