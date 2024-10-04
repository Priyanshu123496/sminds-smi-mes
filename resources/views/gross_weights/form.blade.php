<!-- Entering gross weight-->
<li style="font-Size:20px">
		<a class="dropdown-item" href="{{ url ('/net_weight') }}">
					 <b> Net Weight </b>
			 </a>
			 &nbsp;&nbsp;
			 <a class="dropdown-item" href="{{ url ('/gross_weight') }}">
					 <b> Gross Weight </b>
			 </a>
			 &nbsp;&nbsp;
			 <a class="dropdown-item" href="{{ url ('/work_order/bun_trans') }}">
					 <b> Bundle Transfer </b>
			 </a>
			 &nbsp;&nbsp;
			 <a class="dropdown-item" href="{{ url ('/uts') }}">
					 <b> Uts Testing Entry </b>
			 </a>
			 &nbsp;&nbsp;
<a class="dropdown-item" href="{{ route('logout') }}"
						 onclick="event.preventDefault();
													 document.getElementById('logout-form').submit();">
							<b> {{ __('Logout') }} </b>
					</a>
					<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
							@csrf
					</form>
	</li>
@extends('layouts.header')
@section('content')
<style>
body{
	background-color: BC8F8F;
}
</style>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<body>
<?php
session_start();
error_reporting(0);
if($_SESSION['favcolor'] != "")
	{
		echo "<script type='text/javascript'>alert('".$_SESSION['favcolor']."');
		window.location='gross_weight';
		</script>";
	}

	unset($_SESSION['favcolor']);
?>
<div id='container'>
	 <center><h2><b><font color='SteelBlue'>Gross Weight</font></b></h2>
		<form method="post" action="{{action('uts_testController@grosscreate')}}" class="form">
			<input type="hidden"  name="_token" value="{{ csrf_token() }}">

			<?php
				if($n == 1)
				{
					echo " <center><h4><b><font color='SteelBlue'>Net Weight Not Done</font></b></h4>";
				}
				else
				{
					$cwo_array=$work_orders;

							?>
							<div style='width:350px; text-align:left;'>
									<h3><b><label>	Weighing Scale No : </label>
									<select name="d_id" id='d_id'  required style='width:90px'>
											<option value="2" >2</option>
											<option value="4">4</option>
											<option value="5">5</option>
											</select>
									</b>
									</h3>

									<h3><b><label >	WO No &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:  </label>
									<select name="w_id"  onchange="showUser(this);" required >
									<option value="no">Select WO</option>
									<?php
									foreach ($cwo_array as $key => $value)
									{
										$round_wo = $cwo_array[$key]->id % 1000;
										echo "<option value=".$cwo_array[$key]->id." >".$round_wo."</option>";
									}
									?>
									</select>
									</b>
									</h3>
						   </div>
							<?php
				}

			?>

			</form>

		</div>
		<br>

		<center><div id="txtHint" style="height:500px;"></div>
		</center>

		</div>
</body>

@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
<script>

	function showUser(str) {
  if (str.value=="" && str.value=="no") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }


  if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
  } else { // code for IE6, IE5
    xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","gross_weight/gross_wht?q=" + str.value,true);
  xmlhttp.send();
}
</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
<script type="text/javascript">
//=============================================================================================================================
//insert_weight_entry(data , deviceid , woId , bundleNo  , pid , netWt);
function insert_weight_entry(weight , deviceid , woId , bundleNo ,  pid , netWt )
{
	alert(weight);
	if (window.XMLHttpRequest)
	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	} 
	else 
	{ // code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}

	xmlhttp.onreadystatechange=function() 
	{
		if (this.readyState==4 && this.status==200)
		{
			alert(this.responseText);
			console.log('data inserted');
		}
	}
	xmlhttp.open("GET","gross_weight/insert_weight_entry?weight=" + weight + "&devid=" + deviceid + "&woid=" + woId + "&bunno=" + bundleNo + "&id=" + pid + "&netwt=" + netWt ,true);
	xmlhttp.send();
}
//=============================================================================================================================
function weight(x , id)
{
	var sensor_gross_wt_ctrlid   = "sensor_gross_wt" + id;
	var deviceid = document.getElementById("d_id").value;

	const woId = x.dataset.woId;
    const bundleNo = x.dataset.bundleNo;
    const netWt = x.dataset.netWt;
	const pid = x.dataset.pid;
	const ewt  =  x.value;

	

	//alert(woId); alert(bundleNo); alert(netWt);


	var old_sensor_gross_wt = document.getElementById(sensor_gross_wt_ctrlid).value;
	if(old_sensor_gross_wt == '' || old_sensor_gross_wt== 0)
		{
			old_sensor_gross_wt = '-1';
			document.getElementById(sensor_gross_wt_ctrlid).value = old_sensor_gross_wt;
		}


						if(deviceid == 2)
						{
								$.get('net_weight/pytn_wht', function(data)
								{
										if(data)
										{
											
											data = parseFloat(data);
											//data = 25.05;
											if(data > 0)
											{
												insert_weight_entry(data , deviceid , woId , bundleNo  , pid , netWt);
											}
											
											if(x.value <= 0.5)
											{
												if(data>200 && data<250)
													{
														alert('Overloaded WT');
													}
												else if(data >= 60000)
													{
														alert('Please check the wiring' + ' ( वायरिंग चेक करे।  )');
														x.value = 0;
														return false;
													}
												else
													{
														x.value = data ;
														document.getElementById(sensor_gross_wt_ctrlid).value = data;
													}
											}
										}
										else
										{
											document.getElementById(sensor_gross_wt_ctrlid).value = old_sensor_gross_wt;
											alert("Didn't receive gross weight from weighing scale machine!");
										}

								});
						}


						if(deviceid == 4) //uts_testController - casted_pytnweight_4 function
						{
									$.get('casted_weight/pytn_wht', function(data)
										{
										if($data)
											{
												data = parseFloat(data);
												if(data>1500 && data<1550)
													{
													alert('Overloaded WT');
													return false;
													}
												else if(data >= 60000)
														{
															alert('Please check the wiring' + ' ( वायरिंग चेक करे।  )');
															x.value = 0;
															return false;
														}
												else
													{
													x.value = data ;
													}
											}
											else
											{
												document.getElementById(sensor_gross_wt_ctrlid).value = old_sensor_gross_wt;
												alert("Didn't receive gross weight from weighing scale machine!");
											}

										});
						}
						if(deviceid == 5) //uts_testController - pytnweight function
						{
								$.get('melting/m_index/pytn_wht', function(data)
													{
														if($data)
															{
																data = parseFloat(data);
																if(data > 200 && data < 250)
																{
																	alert('Overloaded WT'); return false;
																}
																else if(data >= 60000)
																	{
																		alert('Please check the wiring' + ' ( वायरिंग चेक करे।  )');
																		x.value = 0;
																		return false;
																	}
																else
																{
																x.value = data ;
																}
															}
														else{
																document.getElementById(sensor_gross_wt_ctrlid).value = old_sensor_gross_wt;
																alert("Didn't receive gross weight from weighing scale machine!");
														    }
												  });
						}
}
//=======================================================================================================================================================



//=======================================================================================================================================================
</script>
