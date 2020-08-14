@guest

@else
@extends ('layouts.dashboard')
@section('section')
@extends('layouts.header')
@section('content')
<div class="modal fade" id="modalForm" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content" id="modal_content"></div>
    </div>
</div>
@endsection
<form method="post" action="{{action('SalesController@dielist')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<div class="float-left">
    <a onclick="printDiv();"
       class="btn btn-primary" style="color: white">Print</a>

<?php
if(!empty($die_list_print[0]))
{
  ?>
  <a href="{{url('sales_order')}}"
     class="btn btn-primary">Back</a>

    &nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <font size='5%'><b>Missing Die list of S.O.</b></font>
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <font size='3%'><b>Mobile No:</b></font>
    <input type="number" id="mobile" width='150px' name='mobile' placeholder='ex:xxxxx xxxxx' required>
    <button type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white">Send SMS</button>
    <?php
}
 ?>
</div>
  <div class="table-responsive">
    <table class="table table-bordered"  id="myTable">
      <thead>

      <tr>

<?php
error_reporting(0);


      echo "<th >सेल्स आर्डर न.</th>";
      echo "<th >पार्टी नाम</th>";
      echo "<th >फाइनल साइज(MM/Th)</th>";
      echo "<th >सेमि फाइनल साइज(MM/Th)</th>";
      echo "<th>साइज चुनो</th>";
      echo "</tr>";
      echo "</thead>";

    if(empty($die_list_print[0]))
    {
      ?>
      <tr>
        <td style="vertical-align: middle" align="center" colspan="16"><font color='RED'><h2><b>No Data Found</b></h2></font></td>
        <tr>
    <?php

        }

        foreach($die_list_print AS $dkey => $dvalue)
        {
          if($die_list_print[$dkey]['final_size'] == 0 && $die_list_print[$dkey]['semifinal_size'] == 0)
          {
          }
          else {
          echo "<tr class='normalRow'>";
      ?>
      <td style="vertical-align: middle" align="center">
      <a class="btn btn-primary btn-sm"
       href="{{url('sales_order/update/'.$die_list_print[$dkey]['id'])}}">
      {{ $die_list_print[$dkey]['id']   }} </a>
      </td>
      <?php

                        echo "<td><font color='RED'><b>".$die_list_print[$dkey]['party_name']."</b></font></td>";
                        echo "<td><font color='RED'><b>".$die_list_print[$dkey]['final_size']."</b>/<b>".round($die_list_print[$dkey]['final_size']*39.37,0)."</b></font></td>";
                        echo "<td><font color='RED'><b>".$die_list_print[$dkey]['semifinal_size']."</b>/<b>".round($die_list_print[$dkey]['semifinal_size']*39.37,0)."</b></font></td>";
                        $size_value = $die_list_print[$dkey]['final_size']."|".$die_list_print[$dkey]['semifinal_size'];
      ?>
                                <td style="vertical-align: middle" align="center">
                                    <input type='checkbox' name='chklistdel[]' id='chklistdel[]'  value= "{{
                                      $size_value }} " style='width:50%; height:20px;'>
                                </td>
  <?php
    echo"</tr>";
  }
}
    echo "</table>";
 ?>
 </div>
 <div id='DivIdToPrint' style="display:none">
 <?php
   echo "  <table border='1' style='width:100%'>

         <thead class='bg-dark'>";

       $htmml1 = "";
       echo "<th >सेल्स आर्डर न.</th>";
       echo "<th >पार्टी नाम</th>";
       echo "<th >फाइनल साइज</th>";
       echo "<th >सेमि फाइनल साइज</th>";
       echo "</tr>";
       echo "</thead>";

       if(empty($die_list_print[0]))
       {
       ?>
       <tr>
         <td style="vertical-align: middle" align="center" colspan="16"><font color='RED'><h2><b>No Data Found</b></h2></font></td>
         <tr>
       <?php

         }

         foreach($die_list_print AS $dkey => $dvalue)
         {
           echo "<tr class='normalRow'>";
           echo "<td><font color='RED'><b>".$die_list_print[$dkey]['id'] ."</b></font></td>";
           echo "<td><font color='RED'><b>".$die_list_print[$dkey]['party_name'] ."</b></font></td>";
           echo "<td><font color='RED'><b>".$die_list_print[$dkey]['final_size'] ."</b></font></td>";
           echo "<td><font color='RED'><b>".$die_list_print[$dkey]['semifinal_size']."</b></font></td>";
           echo"</tr>";
         }
         echo "</table>";
       ?>
 </div>
@endguest
@stop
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
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
