@include('shopfloor.Shopfloorhome')

<style>
body{
	background-color: BC8F8F;
}
</style>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<body>
	<div style="width:100%;color:navy;">
	<center>
	<h1>
	Bhatthi WT
</h1>
</center>
</div>


<div class="table responsive">
<div style="float:left;width:200px; height:100%;backgrund:pink;border:0">
	<form method="post" action="{{action('uts_testController@casted_create')}}" name="myForm" id="myForm" >
	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

	<table style="width:90%; height:80%; font-size:80%;border:0">

	<tr>
	<td><p style="width:200px; font-size:30;">Casting No धलाई </p></td>
	<td><select name="melting_id" id="melting_id" style="width:150px; font-size:24; height:100px;" onclick="showUser(this);" onchange="showUser(this);getcoilnumber(this.value);" required >
    <?php
	       foreach($melting_batch_last as $key => $value) /* Added by Anjali Omkar : 5/5/2022 :SMI-134 : display records using loop */
		         {  ?>
		   				<option value="<?php echo $melting_batch_last[$key]->batch_no; ?>"   ><?php echo $melting_batch_last[$key]->batch_no ?></option>
           <?php } ?>



    </select><br><br></td>
	</tr>

	<tr>
	<td><p style="width:200px; font-size:30;">Coiler No. <br>कॉयलर नं.</p></td>
	
	<td><select name="coiler_no" id="coiler_no" style="width:150px; font-size:24; height:100px;" required>
  <option value="">Select Coiler No.</option>
	<option value="1">1</option>
	<option value="2">2</option>
	<option value="3">3</option>
	<option value="4">4</option>
	<option value="5">5</option>
	<option value="6">6</option>
	<option value="7">7</option>
	<option value="8">8</option>
	</select></td>
	</tr>

	<tr>
	<td><p style="width:200px; font-size:30;">Coil No <br> कॉइल नं.</p></td>
	<td><input type="number" step="1" name="coil_id"  id="coil_id"  min='1' style="width:150px; height:100px; font-size:24;" autocomplete="off"  ></td>

	</tr>


	<tr> <!-- //05/04/2022 Anjali Omkar: SMI-134 : added combo for device id -->
	<td><p style="width:200px; font-size:30;">Weighing Scale No <br>वजन  काटा  नं.</p></td>
	<td>
	<select style="width:150px; font-size:24; height:100px;" required  name='deviceid' id='deviceid'>
                            <option value=''>Select</option>
                            <option value='2'>2</option>
                            <option value='4'>4</option>
                            <option value='5'>5</option>
    </select>
	</td>
	</tr>


	<tr>
	<td rowspan="2"><p style="width:200px; font-size:30;">WT <br> वजन </p></td>

	</tr>
	<tr>
	<td>
    <input type='hidden' name='sensor_wt' id='sensor_wt' >		
	<input type="number" step="any" name="wt" id="wt" style="width:150px; height:100px; font-size:24;" autocomplete="off" required onclick="weight(this,document.getElementById('deviceid').value);">
	</td>

	</tr>
	<tr>
	<td colspan="2"><center><br><input type="submit" name="submit" value="submit" style="font-size:24; height:50px;" onclick="return confirm('Are you sure?')"></center></td><!-- onclick= "alert_fun()" -->
	</tr>

	</table>
	</form>
</div>


<div id="txtHint" style="height:300px;float:left; width:250px; margin-left:170px;border:none"></div>

</div>
</body>

@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
<script>

//Anjali Omkar : 5/5/2022 :SMI-134 - display coil number of selected casting number

/* $(document).ready(function(){
alert('in');
showUser(document.getElementById('melting_id'));
getcoilnumber(document.getElementById('melting_id').value);
}); */

//Anjali Omkar : 13/09/2022 :SMI-134 - display coil number of selected casting number
//jquery code not working changed to js code

window.addEventListener('load', (event) => {
	showUser(document.getElementById('melting_id'));
	getcoilnumber(document.getElementById('melting_id').value);
});

</script>
<script>

//Anjali Omkar : 5/5/2022 :SMI-134 - display coil number of selected casting number and set max value of coil number by Ajax call
function getcoilnumber(CastingNo)
{
	//alert(CastingNo);
    if (CastingNo =="" && CastingNo == "no")
	{
    document.getElementById("coil_id").value="";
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
			//alert(this.responseText);
		document.getElementById("coil_id").value = this.responseText;
		document.getElementById("coil_id").max = this.responseText;
		}
	}
	xmlhttp.open("GET", "casted_weight/getcoilnumber?q=" + CastingNo ,true);
	xmlhttp.send();
}

//==============================================================================================

	function showUser(str) {
  if (str.value=="" && str.value=="no") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }

	$('#myForm').submit(function() {
	   // var c = alert("Click OK to continue?");
	   // return c; //you can just return c because it will be true or false
	});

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
  xmlhttp.open("GET", "casted_weight/net_wht?q=" + str.value,true);
  xmlhttp.send();
}
</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
<script type="text/javascript">
function weight(x , deviceid)
{
	//05/04/2022 Anjali Omkar: SMI-134 : commented old weight feyching code

						/* $.get('casted_weight/pytn_wht', function(data)
							{

												 if(data>1500 && data<1550)
															 {
															 alert('Overloaded WT');
															 }
															 else if(data == 60000)
															 {
															 alert('Weighing machine is Off');
															 }
															 <!--  // zero value -->
															 else if(data > 65553)
															 {
																	x.value = 0;
															 }
															 else
															 {

																	x.value = data ;

															 }

}); */

//05/04/2022 Anjali Omkar: SMI-134 : added  device code for weight fetching from python code as per deviceid
if(deviceid == 2) //uts_testController - pytnweight_2 function
     {
        $.get('net_weight/pytn_wht', function(data)
				{
                    data = parseFloat(data);
                    if(data>200 && data<250)
                        {
                            alert('Overloaded WT');
                            return false;
                        }
                    else if(data == 600)
                        {
							alert('Weighing machine is Off');
							return false;
                        }
					else if(data > 655)
						{
							x.value = 0; //
							document.getElementById("sensor_wt").value = 0;
					    }
					else
						{
							x.value = data ;
							document.getElementById("sensor_wt").value = data;
						}
                });


     }
  if(deviceid == 4) //uts_testController - casted_pytnweight_4 function
     {
        $.get('casted_weight/pytn_wht', function(data)
							{
								data = parseFloat(data);
												 if(data>1500 && data<1550)
															 {
															 alert('Overloaded WT');
                               return false;
															 }
															 else if(data == 60000)
															 {
															 alert('Weighing machine is Off');
                               return false;
															 }
															 <!--  // zero value -->
															 else if(data > 65553)
															 {
																	x.value = 0;
																	document.getElementById("sensor_wt").value = 0;
															 }
															 else
															 {

																	x.value = data ;
																	document.getElementById("sensor_wt").value = data;

															 }

                          });
     }
  if(deviceid == 5) //uts_testController - pytnweight function
     {
        $.get('melting/m_index/pytn_wht', function(data)
							{
								data = parseFloat(data);
                                 if(data > 200 && data < 250)
                                 {
							        alert('Overloaded WT'); return false;
								 }
								else if(data == 600)
								 {
								    alert('Weighing machine is Off'); return false;
								 }
                                else if(data > 655)
								{
								   x.value = 0;
								   document.getElementById("sensor_wt").value = 0;
								}
								else
								{
								  x.value = data ;
								  document.getElementById("sensor_wt").value = data;
								}
                          });
     }
}
</script>
