@extends('layouts.header')
@section('content')
<!-- material entry page -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<div id=”container”>
	  <center><h2>Inward</h2></center>
<div style="float:left;width:200px; height:80%; margin-top: 25px; margin-left: 200px;">
	<form method="post" action="{{action('InwardController@inwardEntry')}}" class="form">

	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

	<table style="width:90%; height:70%; font-size:20;">

		<td><p style="width:200px; font-size:30;">Party Name</p></td>
		<td><select name="pname" id="pname" style="width:200px; font-size:16; " class="form-control" onclick="showUser(this);" required >

		<?php
		foreach ($wo_data as $key => $value)
		{
			$inw_id=$wo_data[$key]->id;

			echo "<option value=".$wo_data[$key]->id." >".$wo_data[$key]->party_name."</option>";
		}

	echo "<input type='hidden' name='hide[]' id='hide[]' value=".$inw_id.">";
		?>


		</select></td>
	</tr>
	<tr>
	<td><p style="width:200px; font-size:30;">Sr_No</p></td>
	<td><input type="number" step="1" name="sr_no" style="width:150px; height:100px; font-size:24;" autocomplete="off"   ></td>
	</tr>
	<tr>
	<td><p style="width:200px; font-size:30;">Pcs</p></td>
	<td><input type="number" step="1" name="pcs" style="width:150px; height:100px; font-size:24;" autocomplete="off"  ></td>
	</tr>

	<tr>
	<td rowspan="2"><p style="width:200px; font-size:30;">WT</p></td>

	</tr>
	<tr>

	<td><input type="number" step="0.001" name="wt" id="wt" style="width:150px; height:100px; font-size:24;" autocomplete="off"  onfocus="weight(this);"></td>

	</tr>
	<tr>

		<td><br><center><input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="submit">
		<input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Exit"></center></td>
	</tr>

	</table>
	</form>

</div>
<br>
<br>
<div id="txtHint" style="float:right; width:250px; height:auto;  margin-right: 400px;"></div>


</div>
@endsection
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
  xmlhttp.open("GET","/Inward/data?q=" + str.value,true);
  xmlhttp.send();
}
</script>
<script type="text/javascript">
function weight(x)
{
						$.get('/net_weight/pytn_wht', function(data)
							{

												 if(data>200 && data<250)
															 {
															 alert('Overloaded WT');
															 }
															 else if(data == 600)
															 {
															 	alert('Weighing machine is Off');
															 }
															 else if(data == 655.35)
															 {
																	x.value = 0;
															 }
															 else
															 {

																	x.value = data ;

															 }

});
}
</script>
