@extends('layouts.dashboard')
@section('css')
<!-- final display data for generating invoice -->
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

<?php $view_freight_type = $_SESSION['fr_type_cmb'];?>


<form method="post" action="{{url('/invoice/final_generate_inv')}}" class="form" onsubmit="return validateForm();" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container">
    <font size='5px'><b>Confirm following Invoice details</b></font>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <a id="login-button" class="btn btn-success" style="color: white" value="back" href="{{url('/invoice')}}">BACK</a>
    <button type="submit" id="login-button" class="btn btn-primary" style="color: white">OK</button>

</div>
    </div>
<br>
    <table  width='99%' style='font-size: 12pt; border:1px solid black;border-collapse:collapse;'>
    	<tr>
    	<td valign='top' style='border:1px solid black;'><b>Party_Name&nbsp;:&nbsp;{{$pname}}</b></td>
      <td valign='top' style='border:1px solid black;'><b>Inv No&nbsp;:&nbsp;SMI/{{$inv}}/{{$year}}</b></td>
      <td valign='top' style='border:1px solid black;'><b>Date&nbsp;:&nbsp;{{date('d-m-Y', strtotime($date))}}</b></td>
      </tr>
      <tr>
      <td valign='top' style='border:1px solid black;'><b>Transport Name&nbsp;:&nbsp;{{$transport}}</b></td>
      <?php 
      //Anjali Omkar : 13-05-2022 : SMI-138 : Wrong Variable name used for frieght paid or not comparison
      // @if($f_paid == 0) ?>

      @if($paid == 0)
      <td valign='top' style='border:1px solid black;'><b>Freight Paid&nbsp;:&nbsp;NO</b></td>
      @else
      <td valign='top' style='border:1px solid black;'><b>Freight Paid&nbsp;:&nbsp;{{$paid}} <?php echo '('.$view_freight_type.')';?></b></td>
      @endif
      <td valign='top' style='border:1px solid black;'><b>Auto/Tempo No&nbsp;:&nbsp;{{$veh_no}}</b></td>
      </tr>
      <tr>
      <td valign='top' style='border:1px solid black;'><b>Booking&nbsp;:&nbsp;{{$booking}}</b></td>
@if($podate == '0000-00-00 00:00:00' || $podate == '' || $podate == '01-01-1970')
  <td valign='top' style='border:1px solid black;'><b>Po Date&nbsp;:&nbsp;--------</b></td>
@else
      <td valign='top' style='border:1px solid black;'><b>Po Date&nbsp;:&nbsp;{{date('d-m-Y', strtotime($podate))}}</b></td>
@endif
@if($ponum != 0)

      <td valign='top' style='border:1px solid black;'><b>Po No&nbsp;:&nbsp;{{$ponum}}</b></td>
@else
      <td valign='top' style='border:1px solid black;'><b>Po No&nbsp;:&nbsp;</b></td>
@endif
      </tr>

    </table>
    <br>
    <table  width='99%' style='font-size: 12pt; border:1px solid black;border-collapse:collapse;'>
      <tr>
    	<td  style='border:1px solid black; width:5%'><center><b>No</b></center></td>
    	<td  style='border:1px solid black;width:5%'><center><b>bunds</b></center></td>

    	<td  style='border:1px solid black;width:30%'><center><b>Description of Good</b></center></td>

      <td  style='border:1px solid black;width:10%'><center><b>Quantity</b></center></td>
  <td  style='border:1px solid black;width:10%'><center><b>Rate</center></td>
      <td valign='top' style='border:1px solid black;width:10%'><center><b>Amount</b></center></td>
    	</tr>
   </table>


    <?php
    echo $test_inv;
     ?>

<br>
  </form>
@stop
</div>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
</div>
