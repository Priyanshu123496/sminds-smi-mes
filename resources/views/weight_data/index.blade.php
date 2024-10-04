@extends ('layouts.dashboard')
@section('section')
<style>
    table td {
        padding:6px
    }
</style>
<form method="post" action="{{action('weight_dataController@index')}}" class="form" autocomplete='off'>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
error_reporting(0);
?>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size: 2.5rem">Weight Entry</h1></center><br>

<table style='text-align:left;width:300px'  cellpadding='5'>

    <tr>
        <td style='width:40%'>Weighing Scale <font color='red'>*</font></td>
        <td style='width:60%'>
            <select name="d_id" id='d_id'  required class='form-control input-sm'>

            <option value="2">2</option>
            <option value="4">4</option>
            <option value="5">5</option>

            </select>
        </td>
    </tr>

    <tr>
        <td>Parameter 1 <font color='red'>*</font></td>
        <td>
           <input type='text' class='form-control input-sm' name='parameter1' id='parameter1' required />
        </td>
    </tr>

    <tr>
        <td>Parameter 2 <font color='red'></font></td>
        <td>
           <input type='text' class='form-control input-sm' name='parameter2' id='parameter2'/>
        </td>
    </tr>

    <tr>
        <td>Parameter 3 <font color='red'></font></td>
        <td>
           <input type='text' class='form-control input-sm' name='parameter3' id='parameter3'/>
        </td>
    </tr>

    <tr>
        <td>Sensor Weight <font color='red'></font></td>
        <td>
           <input type='number' class='form-control input-sm' name='sensor_weight' id='sensor_weight' step='any' readonly/>
        </td>
    </tr>

    <tr>
        <td>Weight <font color='red'>*</font></td>
        <td>
           <input type='number' class='form-control input-sm' name='manual_weight' id='manual_weight' step='any' onclick="weight(this);"/>
        </td>
    </tr>

    <tr>
        <td></td>
        <td>
            <button class='btn btn-primary'>Save</button>

            <button class='btn btn-primary'>Cancel</button>
        </td>
    </tr>

</table>

</form>

@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>

@endsection
<script>
//=====================================================================================
function change_lasttwo_decimals(data)
{

	var strdata = data.toString();
	let part = strdata.slice(4,5);

	if(part == '')
		{
			strdata = strdata + '0';
			var  strdata2 = strdata;
		}

	if(parseInt(part) == 1 || parseInt(part) == 2 )
		{

		var  strdata2 = strdata.slice(0, -1) + '0';
		}
	if(parseInt(part) >= 3 && parseInt(part) <=7 )
		{
		var  strdata2 = strdata.slice(0, -1) + '5';
		}
	if(parseInt(part) == 8 || parseInt(part) == 9)
		{
			var part2 = strdata.slice(3,5);
			if(parseInt(part) == 8)
				{
				var part2inc = parseInt(part2) + 2;
				}
			else
				{
                  var part2inc = parseInt(part2) + 1 ;
				}
			var  strdata2 = strdata.slice(0,-2) +  part2inc;
		}

	data = strdata2;
	//alert(data);
	return data;
}
//=====================================================================================
function weight(x)
{

	var deviceid = document.getElementById("d_id").value;

	        if(deviceid == 2)
						{
									$.get('net_weight/pytn_wht', function(data)
									{
										//alert(data);
									if(data)
									{
										data = parseFloat(data);				//Parse the data as it is in string form
										data2 = parseFloat(data);

										//var result = data % 100;

										var result = (data - Math.floor(data)) !== 0 // check if number is decimal
										if(result)
										{
										data = change_lasttwo_decimals(data);	//Anjali Omkar : 30-06-2023:Change last two numbers after decimal point
										}
										else
										{
										data = data2;
										}


										if(data>200 && data<250)
										{
										alert('Overloaded WT');
										}
										else if(data == 60000)
										{
										//alert('Weighing machine is Off');
										alert('Please check the wiring' + ' ( वायरिंग चेक करे।  )');
										}
										// Date:14-10-2020 Shradhanjali sahu :: changed data == 655.35  to data > 655 to solve 0 -->

										else if(data > 655)
										{
										x.value = 0;
										}
										else
										{
										document.getElementById("sensor_weight").value =  data ;
										x.value = data ;

										}

									}
									else
									{
										document.getElementById("sensor_weight").value = -1;
										alert("Didn't receive net weight from weighing scale machine!");
									}



									});
						}
						if(deviceid == 4) //uts_testController - casted_pytnweight_4 function
						{
									$.get('casted_weight/pytn_wht', function(data)
										{

											if(data)
											{
												data = parseFloat(data);				//Parse the data as it is in string form
												data2 = parseFloat(data);

												var result = (data - Math.floor(data)) !== 0 // check if number is decimal
												if(result)
												{
												data = change_lasttwo_decimals(data);	//Anjali Omkar : 30-06-2023:Change last two numbers after decimal point
												}
												else
												{
												data = data2;
												}

												if(data>1500 && data<1550)
													{
													alert('Overloaded WT');
													return false;
													}
												else if(data == 60000)
													{
												//	alert('Weighing machine is Off');

												alert('Please check the wiring' + ' ( वायरिंग चेक करे।  )');
													return false;
													}
													// zero value -->
												else if(data > 65553)
													{
													x.value = 0;
													}
												else
													{
													document.getElementById("sensor_weight").value =  data ;
                                                    document.getElementById("manual_weight").value =  data ;
													x.value = data ;
													}
											}
										 else
											{
												document.getElementById("sensor_weight").value = -1;
												alert("Didn't receive net weight from weighing scale machine!");
											}

										});
						}
						if(deviceid == 5) //uts_testController - pytnweight function
						{
								$.get('melting/m_index/pytn_wht', function(data)
													{

														if(data)
															{
																data = parseFloat(data);				//Parse the data as it is in string form
																data2 = parseFloat(data);

																var result = (data - Math.floor(data)) !== 0 // check if number is decimal
																if(result)
																{
																data = change_lasttwo_decimals(data);	//Anjali Omkar : 30-06-2023:Change last two numbers after decimal point
																}
																else
																{
																data = data2;
																}

																if(data > 200 && data < 250)
																{
																	alert('Overloaded WT'); return false;
																}
																else if(data == 60000)
																{
																	//alert('Weighing machine is Off'); return false;
																	alert('Please check the wiring' + ' ( वायरिंग चेक करे।  )');
																}
																else if(data > 655)
																{
																x.value = 0;
																}
																else
																{
																	document.getElementById("sensor_weight").value =  data ;
																x.value = data ;
																}
															}
														else
															{
																document.getElementById("sensor_weight").value = -1;
																alert("Didn't receive net weight from weighing scale machine!");
															}
												  });
						}
}
</script>    