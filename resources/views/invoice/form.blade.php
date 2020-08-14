@guest
@else
@extends('layouts.dashboard')
@section('css')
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
<?php
//echo $invno;
echo "<form method='post' class='form' name='form'>";
?>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container">
  <div class="float-left">

      <input type="submit" name="submit" value="Back" id="login-button" class="btn btn-primary" style="color: white">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <font size='5px'><b>List Of Invoices</b></font>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;
    <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Update">

</div>
  </div>
  <br>
<table class="table table-bordered" id='demo'>

    <thead class="bg-dark" style="color: Black">

													<tr>
														<th>Invoice No</th>
														<th>Eway Bill No</th>
														<th>Party_name</th>
														<th>Booking</th>
														<th>Invoice Date</th>
														<th>Size</th>
														<th>Composition</th>
														<th>Quantity</th>
                            <th>Paid</th>
														<th>Rate</th>
                            <th>Tempo No</th>
														<th>Lr</th>
                          </tr>

													<?php
													echo "</tr>";
												echo "</thead>";
												echo "<tbody>";

												foreach($data AS $key => $value)
												{
													  echo "<tr>";
													  echo "<td><font color='RED'><b>".$data[$key]->inv_no.  "</b></font></td>";
														echo "<td><font color='RED'><b><input type='text' name='ebn' style='width:120px' id='ebn' value=".$data[$key]->ebn.">(for cancel ewaybill write 0(Zero) in textbox )</b></font></td>";
														echo "<td><font color='RED'><b>".$data[$key]->party_name."</b></font></td>";
														echo "<td><font color='RED'><b><input type='text' name='booking' id='booking' style='width:70px' value=".$data[$key]->booking."></b></font></td>";
														echo "<td><font color='RED'><b>".$data[$key]->date."</b></font></td>";
														echo "<td><font color='RED'><b>".$data[$key]->size."</b></font></td>";
														echo "<td><font color='RED'><b>".$data[$key]->compo."</b></font></td>";
														echo "<td><font color='RED'><b>".$data[$key]->quantity."</b></font></td>";
                            echo "<td><font color='RED'><b><input type='text' name='paid' id='paid' style='width:70px' value=".$data[$key]->Frieght_paid."></b></font></td>";
														echo "<td><font color='RED'><b>".$data[$key]->rate."</b></font></td>";
                            echo "<td><font color='RED'><b><input type='text' name='tempo' id='tempo' style='width:100px' value=".$data[$key]->auto_no."></b></font></td>";
														echo "<td><font color='RED'><b><input type='text' name='lr' id='lr' style='width:70px' value=".$data[$key]->lr."></b></font></td>";
                            echo "</tr>";

        ?>
                            <thead class="bg-dark" style="color: Black">
                             <tr>
                              <th colspan="4">Transport</th>
                              <th>Bdl</th>
                            </tr>
                          </thead>


          <?php
                            $transport_val = $data[$key]->transport;
                            echo "<tr>";
                            echo " <td colspan='4'><font size=1>
                            <input list='transname' name='transname' id='trans' style='width:100%' onchange='validatetransport(this)' value='{$transport_val}'>
														    <datalist name='transname' id='transname' style='width:100%'>";

?>
                          @foreach($transport as $tname)

                          <option value="{{ $tname->name }}">{{$tname->name}}</option>
                          @endforeach
                              <?php
												}
												foreach($data AS $key => $value)
												{
															echo   "</datalist></font></td>";

													    echo "<td><font color='RED'><b>".$data[$key]->total_bundle."</b></font></td>";
														 $wo = $data[$key]->wo_id;
	                            echo "</tr>";
												}
												echo "</tbody>";
											echo "</table>";
											echo "<h2 style='text-align:center;'>UTS TEST RESULT
											<input type='submit' name='submit' class='btn btn-primary' style='color: white;float:right;' value='Update MR'>

											</h2>";
	                     $wo1 = explode(" & ",$wo);

											echo "<table class='table table-bordered' id='demo'>
                          <thead class='bg-dark' style='color: Black'>
													<tr>
														<th>Sr No</th>
														<th>So_id</th>
														<th>Wo_id</th>
														<th>Composition</th>
														<th>Size</th>
														<th>Bundle No</th>
														<th>Net Wt</th>
														<th>Gross WT</th>
														<th>Elogation</th>
														<th>UTS</th>
														<th>Rejection Reason</th>
														<th>Selection</th>";
													echo "</tr>";
												echo "</thead>";
												echo "<tbody>";

												$i=1;
												$final =0;
												foreach($wo1 AS $wkey => $wvalue)
												{

													$sub_total = 0;
													foreach($utsarray AS $ukey => $uvalule)
													{

														if($wvalue == $utsarray[$ukey]->wo_id)
														{

																echo "<tr class='normalRow'>";
																echo "<td><font color='RED'><b>".$i."</b></font></td>";
																foreach($wo_array AS $wokey => $wovalue)
																{

																	if($wvalue == $wo_array[$wokey]->id)
																	{
																		echo "<td><font color='RED'><b>".$wo_array[$wokey]->so_id."</b></font></td>";
																		$round_wo = $wvalue % 1000;
																		echo "<td><font color='RED'><b>".$round_wo."</b></font></td>";
																		echo "<td><font color='RED'><b>".$wo_array[$wokey]->Composition."</b></font></td>";
																	}

																}

																echo "<td><font color='RED'><b>".$utsarray[$ukey]->f_size."</b></font></td>";
																echo "<td><font color='RED'><b>".$utsarray[$ukey]->bundle_no."</b></font></td>";
																echo "<td><font color='RED'><b>".$utsarray[$ukey]->net_wt."</b></font></td>";
																echo "<td><font color='RED'><b>".$utsarray[$ukey]->gross_weight."</b></font></td>";
																echo "<td><font color='RED'><b>".$utsarray[$ukey]->max_elog."</b></font></td>";
																echo "<td><font color='RED'><b>".$utsarray[$ukey]->uts."</b></font></td>";
																echo "<td><input type='text' name='textid[]' autocomplete='off'></td>";
																echo "<input type='hidden' name='hide[]' id='hide[]' value=".$utsarray[$ukey]->bundle_no."&".$utsarray[$ukey]->wo_id.">";
																echo "<td><input type='checkbox' name='chklistdel[]' id='chklistdel[]'  value=".$utsarray[$ukey]->bundle_no."&".$utsarray[$ukey]->wo_id." style='width:50%; height:20px;'></td>";
																echo "</tr>";
																$i++;
																$sub_total = $sub_total + $utsarray[$ukey]->net_wt;


														}
													}

													echo "<tr>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td><b>Sub Total</b></td>";
													echo "<td><font color='RED'><b>".$sub_total."</b></font></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "</tr>";

													$final = $final + $sub_total;
												}

													echo "<tr>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td><b>Final Total</b></td>";
													echo "<td><font color='RED'><b>".$final."</b></font></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "<td></td>";
													echo "</tr>";
													echo "</tbody>";
											    echo "</table>";
?>
@endguest
@stop
</div>
<script>
function validatetransport(transobject)
{
  var transarray = <?php echo$transport;?>;
  var validation_flag = 0;
  for(var i = 0;i < transarray.length; i++)
  {
    if(transobject.value == transarray[i].name)
    {
      validation_flag = 1;
      break;
    }
    else
    {
      validation_flag = 0;
    }
  }
  if(validation_flag == 0 && transobject.value != '')
  {
    alert('Please select valid transport name');
    $('#trans').val('');
    $('#trans').focus();
  }
}
</script>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
@endsection
</div>
