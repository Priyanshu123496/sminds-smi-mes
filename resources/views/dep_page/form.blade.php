@extends('layouts.header')
@section('content')

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
<div id="container">
	 <center><h2><b><font color='gray'>Assigning Pages</font></b></h2></center>

		<div style="float:left;width:500px; height:10%; margin-left: 200px;">
			<form method="post" action="{{action('deppageController@index')}}" class="form">
			<input type="hidden"  name="_token" value="{{ csrf_token() }}">
			<table style="width:100%; height:70%; font-size:20;">

			<td><p style="float:right;margin-left:350px;margin-top:20px;margin-down:20px;width:110px; font-size:20;">User Type ::</p></td>
			<td><select name="w_id" style="width:250px; font-size:20; height:30px;"  required>
			<option value="no">Select User Type</option>
			<option value="admin">Admin</option>
			<option value="dispatch">Dispatch</option>
			<option value="shopfloor">shopfloor</option>
			<option value="Testing">Testing</option>
			</select></td>
</tr>
			</table>
			</form>
		</div>
		<br>
		<br>
		<br>
<div id="txtHint" class='form-control' style="float:left; width:700px;margin-left: 400px;">
<table>
<?php
$count=count($access_pages);
$int=round($count/3);

for($i=0;$i<=$int;$i++)
{

	echo"<tr>";

		// code...
		echo "<td>";
		echo "<input type='checkbox' name=pagec1[] id=pagec1[]>&nbsp;&nbsp;".$access_pages[$i]->page_name.'&nbsp;&nbsp;<br>';
		echo "</td>";
		if($access_pages[$i+1+$int]->page_name != '')
		{
			echo "<td>";
			echo "<input type='checkbox' name=pagec2[] id=pagec2[]>&nbsp;&nbsp;".$access_pages[$i+1+$int]->page_name.'&nbsp;&nbsp;<br>';
			echo "</td>";
		}
			if($access_pages[$i+2+($int)*2]->page_name != '')
			{
				echo "<td>";
				echo "<input type='checkbox' name=pagec3[] id=pagec3[]>&nbsp;&nbsp;".$access_pages[$i+2+($int)*2]->page_name.'&nbsp;&nbsp;<br>';
				echo "</td>";
		  }
	echo"</tr>";
}

?>

</table>
<br>
<center>
<input type='submit' class="btn btn-primary" value='Update' name='update' id='update'>
<input type='submit' class="btn btn-primary" value='Ok' name='Ok' id='Ok'>
</center>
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
  xmlhttp.open("GET","gross_weight/gross_wht?q=" + str.value,true);
  xmlhttp.send();
}
</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
