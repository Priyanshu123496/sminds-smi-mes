@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- all old pre dispatch mail list -->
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

<form method="post" action="{{url('/Mail/PreList')}}"  class="form-inline" name="form">

  <input type="hidden"  name="_token" value="{{ csrf_token() }}">

  <center>
  <font size='5px'><b>List Of Pre Dispatched Mail</b></font><br><br>
  </center>

  <div class='userflex-container' >
        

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
                            <datalist id="p_name" name="p_name" >
                                  <?php
                                    foreach ($sundry_data as $key => $value)
                                    {
                                      echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
                                    }
                                    ?>
                            </datalist>  

        </div>

        <div>
        <a onclick="printDiv();" class="btn btn-primary" style="margin-top:0px">Print</a>
        </div>

        <div>
        <input type="submit" id="submit" name="submit" class="btn btn-primary" style="margin-top:0px" value="Display">
        </div>

        <div>
        <input type="submit" id="submit" name="submit" class="btn btn-primary" style="margin-top:0px" value="Clear Selection">  
        </div>
  
  
  </div>


  
  <br>
      <br><br>

<div class="tableFixHead" style='padding:0px' >
  <table class='table table-bordered' style='border:1px solid #ddd'>
  <thead>

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th >
             <div style="width:50px">  Wo Id</div>
            </th>

        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th>
              <div style="width:100px">Party Name</div>
              </th>
      <th>
             <div style="width:100px">Composition</div>
                    </th>
      <th style="text-align:right">
      <div style="width:100px">Final Size</div>
                          </th>

      <th>
      <div style="width:120px">Quantity (In Kg.)</div>
                        </th>

      <th>
      <div style="width:100px">Email On</div>
      </th>
        <th>
        <div style="width:60px">Msg On</div>
        </th>
                  </tr>
    </thead>
      </nav>
    <tbody>
<?php
if(empty($pre_data[0]))
{

  echo "<tr><td colspan='7'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
}
 ?>
  @foreach($pre_data as $final_data)
  <?php
      $email= "info@supermetalind.com";//"crmteam.smi@gmail.com";
      $phn="9727515795";
  ?>
  @foreach($sunry_data as $p_name)
  @if($final_data->party_name == $p_name->party_name)
      $email=$p_name->email_id;
      $phn=$p_name->Mobile;
  @endif
  @endforeach
    <tr>

        <td style="vertical-align: middle;text-align:left;" >{{ $final_data->id % 1000 }}</td>
        <td style="vertical-align: middle;text-align:left;" >{{$final_data->party_name}}</td>
        <td style="vertical-align: middle;text-align:left;" >{{$final_data->Composition}}</td>
        <td style="vertical-align: middle;text-align:right;" >{{$final_data->Size}}</td>
        <td style="vertical-align: middle;text-align:right;" >{{$final_data->Quantity}}</td>
        <td style="vertical-align: middle;text-align:left;" >{{$email}}</td>
        <td style="vertical-align: middle;text-align:left;" >{{$phn}}</td>
        <?php
        $Quantity = $final_data->Quantity;
			  $q=$q+$final_data->Quantity;
        ?>
      </tr>

    @endforeach
    <?php
   // echo "<tfoot>";
    echo "<tr>
                <th><font color='RED'><b>Total</b></font></th>
                <th></th>
                <th></th>
                <th></th>
                <th tyle='vertical-align: middle' align='center'><font color='RED'><center><b>".$q."</b></center></font></th>
                <th></th>
                <th></th>
          </tr>";

   // echo "</tfoot>";
    ?>

  </tbody>

  </table>
</div>

<div id='DivIdToPrint' style="display:none">
  <?php
    $q=0;
          $htmml = "<table border='1' id='test' style='width:100%'>
                    <tr>
                    <th>wo_id</th>
                    <th>पार्टी नाम</th>
                    <th>रेश्यो</th>
                    <th>फाइनल साइज</th>
                    <th>क्वांटिटी(Kg)</th>
                    </tr>";
                  foreach ($pre_data as $key => $value)
                  {
                    $wo = $pre_data[$key]->id;
                    $party_name = $pre_data[$key]->party_name;
                    $Composition = $pre_data[$key]->Composition;
                    $Size = $pre_data[$key]->Size;
                    $Quantity = $pre_data[$key]->Quantity;


                      $q=$q+$pre_data[$key]->Quantity;

                    $round_wo = $pre_data[$key]->id % 1000;
                    $htmml.= "<tr><td>".$round_wo."</td><td>".$party_name."</td><td>".$Composition."</td><td>".$Size."</td><td><center>".$Quantity."</center></td></tr>";

                  }
                    $htmml.= "<tr>
                                  <th></th>
                                  <th></th>
                                  <th></th>
                                  <th></th>
                                  <th><center><b>".$q."</b></center></th>
                            </tr>";
                    $htmml.= "</table>";
              echo $htmml;
              ?>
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
