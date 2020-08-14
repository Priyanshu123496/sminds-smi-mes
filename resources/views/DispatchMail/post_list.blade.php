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

<form method="post" action="{{url('/Mail/PostList')}}"  class="form" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">
--><div class="float-right">
    <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Display">
    <a onclick="printDiv();"
                   class="btn btn-primary" style="color: white">Print</a>

                   <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Clear Selection">

  <!--    </div>
<div class="float-left">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
-->&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <font size='5px'><b>List Of Post Dispatched Mail</b></font>
  <!--      </div>

        <div class="float-right">
&nbsp;&nbsp;&nbsp;
-->      <!--      </div>

  <div class="float-right">
  --><?php
error_reporting(0);
 $year=date('Y');
?>
  </div>
  <br>
  <br>
<center>
  <h5>From : <input type="date" name="from" style="font-size:20px;height:5%;"  value='<?php echo $from;?>'>
    				To : <input type="date" name="to" style="font-size:20px;height:5%;" value='<?php echo $to;?>'>&nbsp;
          Party Name :   <input list="p_name" name="p_name" value="{{ $pname }}"style="width:300px;height:5%;">
            <datalist id="p_name" name="p_name">
              <?php

              foreach ($sundry_data as $key => $value)
              {
                echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
              }

              ?>
            </datalist>
          </h5>

<hr/>
</center>
<div class="table-responsive">
<div id='DivIdToPrint'>
<table  border='1' class="table table-borderd">

    <thead class="bg-dark" >

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Inv No
            </th>
            <th style="vertical-align: middle">
                  Date
                </th>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Party Name
              </th>
              <th style="vertical-align: middle">
                    Booking
                  </th>
      <th style="vertical-align: middle">
                    Composition
                    </th>
      <th style="vertical-align: middle">
                      Final Size
                          </th>

      <th style="vertical-align: middle">
            Quantity<br>(In Kg.)
                        </th>

      <th style="vertical-align: middle">
                  LR No.
      </th>
        <th style="vertical-align: middle">
                      Bundle
        </th>
        <th style="vertical-align: middle">
              Email On
        </th>
        <th style="vertical-align: middle">
                  Msg On
        </th>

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
     $email="crmteam.smi@gmail.com";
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

      <td style="vertical-align: middle" align="center">{{ $final_data->inv_no }} </td>
        <td style="vertical-align: middle" align="center">{{ date('d-m-Y',strtotime($final_data->date)) }} </td>
        <td style="vertical-align: middle" align="center">{{$final_data->party_name}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->booking}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->compo}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->size}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->final_qty}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->lr}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->total_bundle}}</td>
        <td style="vertical-align: middle" align="center">{{$email}}</td>
        <td style="vertical-align: middle" align="center">{{$phn}}</td>
        <?php
            $qty = $final_data->final_qty;
            $q   = $q+$qty;
        ?>
        </tr>

    @endforeach
    <?php
      echo "<tfoot>";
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
      echo "</tfoot>";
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
