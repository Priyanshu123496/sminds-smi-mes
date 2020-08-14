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

<form method="post" action="{{url('/Mail/PreList')}}"  class="form" name="form">

  <input type="hidden"  name="_token" value="{{ csrf_token() }}">
  <!--<div class="container">
    <div class="float-right">
      &nbsp;&nbsp;&nbsp;
    --><a onclick="printDiv();"
                     class="btn btn-primary" style="color: white">Print</a>
        <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Display">
        <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Clear Selection">
      <!--  </div>
  <div class="float-left">
  -->&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

      <font size='5px'><b>List Of Pre Dispatched Mail</b></font>
    <!--      </div>

          <div class="float-right">
  &nbsp;&nbsp;&nbsp;
-->
  <!--        </div>

    <div class="float-right">
-->

  <?php
  error_reporting(0);
 $year=date('Y');
  ?>
    </div>
    <br>

  <center>
    <h5>      From : <input type="date" name="from" style="font-size:20px;height:5%;"  value='<?php echo $from;?>'>
      				To : <input type="date" name="to" style="font-size:20px;height:5%;" value='<?php echo $to;?>'>&nbsp;
              Party Name :  <input list="p_name" name="p_name" value="{{ $pname }}"style="width:300px;height:5%;">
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
  </div>


<div class="table-responsive">
<table class="table table-bordered" id='demo'>

    <thead class="bg-dark">

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Wo Id
            </th>

        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Party Name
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
if(empty($pre_data[0]))
{

  echo "<tr><td colspan='7'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
}
 ?>
  @foreach($pre_data as $final_data)
  <?php
      $email="crmteam.smi@gmail.com";
      $phn="9727515795";
  ?>
  @foreach($sunry_data as $p_name)
  @if($final_data->party_name == $p_name->party_name)
      $email=$p_name->email_id;
      $phn=$p_name->Mobile;
  @endif
  @endforeach
    <tr>

        <td style="vertical-align: middle" align="center">{{ $final_data->id % 1000 }}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->party_name}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->Composition}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->Size}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->Quantity}}</td>
        <td style="vertical-align: middle" align="center">{{$email}}</td>
        <td style="vertical-align: middle" align="center">{{$phn}}</td>
        <?php
        $Quantity = $final_data->Quantity;
			  $q=$q+$final_data->Quantity;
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
                <th tyle='vertical-align: middle' align='center'><font color='RED'><center><b>".$q."</b></center></font></th>
                <th></th>
                <th></th>
          </tr>";

    echo "</tfoot>";
    ?>

  </tbody>

  </table>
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
