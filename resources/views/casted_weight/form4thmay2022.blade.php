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
	<div style="width:100%;color:navy;">
	<center>
	<h1>
	Bhatthi WT
</h1>
</center>
</div>

<div class="table responsive">
<div style="float:left;width:200px; height:100%;">
	<form method="post" action="{{action('uts_testController@casted_create')}}" name="myForm" id="myForm" >
	<input type="hidden"  name="_token" value="{{ csrf_token() }}">
	<table style="width:90%; height:80%; font-size:80%;">
		<tr>
	<td><p style="width:200px; font-size:30;">Bhatti No</p></td>
	<td><select name="melting_id" style="width:150px; font-size:24; height:100px;" onclick="showUser(this);" required >
	<option value="{{$melting_batch_last[0]->batch_no}}" selected>{{ $melting_batch_last[0]->batch_no }}</option>
  </select></td>
	</tr>
		<tr>
	<td><p style="width:200px; font-size:30;">Dc No.</p></td>
	<td><select name="dc_id" style="width:150px; font-size:24; height:100px;" required >
	<option value="">Select DC</option>
  @foreach($dc_data_list as $die_cooler)
<option value="{{ $die_cooler->dc_no}}">{{ $die_cooler->dc_no }}</option>
@endforeach
	</select></td>
	</tr>
	<tr>
	<td><p style="width:200px; font-size:30;">Coil No</p></td>
	<td><input type="number" step="1" name="coil_id" style="width:150px; height:100px; font-size:24;" autocomplete="off" value= "{{ $latest_coil_no + 1}}" ></td>

	</tr>
	<tr>
	<td rowspan="2"><p style="width:200px; font-size:30;">WT</p></td>

	</tr>
	<tr>
	<td><input type="number" step="0.001" name="wt" id="wt" style="width:150px; height:100px; font-size:24;" autocomplete="off" required onclick="weight(this);"></td>

	</tr>
	<tr>
	<td colspan="2"><center><br><input type="submit" name="submit" value="submit" style="font-size:24; height:50px; onclick = "alert_fun()" "></center></td>
	</tr>

	</table>
	</form>
</div>
<div id="txtHint" style="height:300px;float:left; width:250px; margin-left:170px"></div>
</body>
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

	$('#myForm').submit(function() {
	    var c = alert("Click OK to continue?");
	    //return c; //you can just return c because it will be true or false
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
function weight(x)
{
						$.get('casted_weight/pytn_wht', function(data)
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

});
}
</script>
