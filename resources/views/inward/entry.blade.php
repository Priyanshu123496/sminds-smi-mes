@extends('layouts.header')
@section('content')

<link rel="stylesheet" href="/css/styles.css" />
<link href="/css/bootstrap.min.css" rel="stylesheet">
<script src="/js/bootstrap.bundle.min.js"></script>
<style>
.btn {
   border: none;
   outline: none;
   padding: 5px 8px;
   margin-top:0;
   cursor: pointer;
   font-size: 14px;
}

* {
  box-sizing: border-box;
}

.flex-container {
  display: flex;
  flex-wrap: wrap;
  font-size: 30px;
  text-align: center;
}

.flex-item-left {
  padding: 10px;
  flex: 48%;
}

.flex-item-right {
  padding: 10px;
  flex: 48%;
}

/* Responsive layout - makes a one column-layout instead of a two-column layout */
@media (max-width: 800px) {
  .flex-item-right, .flex-item-left {
    flex: 100%;
  }
}
</style>

<!-- material entry page -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<center><h2>Inward</h2></center>
<div id=”container” class="flex-container container-fluid">
	 
<div class="flex-item-left"> <!--  style="float:left;width:100px; height:80%; margin-top: 25px; margin-left: 150px;"  -->
	<form method="post" action="{{action('InwardController@inwardEntry')}}" class="form-inline">

	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

	<table style="width:80%; height:70%; font-size:16;">
    <tr>
		<td style='vertical-align:top'><p style="width:100px; font-size:16;">Party Name</p></td>
		<td>
		<select name="pname" id="pname" style="width:160px;font-size:14px; " class="form-control" onclick="showUser(this);" required >
        <option value=''>Select</option>
		<?php
		foreach ($wo_data as $key => $value)
		{
			$inw_id=$wo_data[$key]->id;

			echo "<option value=".$wo_data[$key]->id." >".$wo_data[$key]->party_name."</option>";
		}

	echo "<input type='hidden' name='hide[]' id='hide[]' value=".$inw_id.">";
		?>


		</select><br><br></td>
	</tr>
	<tr>
	<td style='vertical-align:top'><p style="width:100px; font-size:16;">Sr_No</p></td>
	<td><input type="number" step="1" name="sr_no"  class="form-control" style="width:160px; height:50px; font-size:16;" value="{{ $latest_sr_no + 1}}" autocomplete="off"><br><br></td>
	</tr>
	<tr>
	<td style='vertical-align:top'><p style="width:100px; font-size:16;">Pcs</p></td>
	<td><input type="number" step="1" name="pcs"   class="form-control" style="width:160px; height:50px; font-size:16;" autocomplete="off" value=0  ><br><br></td>
	</tr>

	<tr>
	<td rowspan="2" style='vertical-align:top'><p style="width:100px; font-size:16;">WT</p></td>

	</tr>
	<tr>

	<td><input type="number" step="0.001" name="wt" id="wt"  class="form-control"  style="width:160px; height:50px; font-size:16;" autocomplete="off"  onfocus="weight(this);"><br><br></td>

	</tr>
	<tr>

		<td colspan='2' >
		<center>
		<input type="submit" id="submit" name="submit" class="btn btn-primary" value="submit" >
        &nbsp;
		<input type="submit" id="submit" name="submit" class="btn btn-primary"  value="Exit">
	    </center>
	    </td>
	</tr>

	</table>
	</form>

</div>
<br>
<br>
<div id="txtHint"  class="flex-item-right" ></div><!-- style="float:right; width:200px; height:auto;margin-right: 100px;" -->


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

												 if(data>1500 && data<1550)
															 {
															 alert('Overloaded WT');
															 }
															 else if(data == 60000)
															 {
															 	alert('Weighing machine is Off');
															 }
															 else if(data == 65535)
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
