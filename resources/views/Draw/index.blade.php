@guest

@else
@extends('layouts.header')
@section('css')
  <!-- For Draw Entry -->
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
@section('content')
<form method="post" action="{{action('DrawController@index')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container">
<div class="float-left" align='center'>
    <font size='5px'><b>Draw Data</b></font>
        </div>
  <hr/>

    </div>
    <center>
  		<br><br>


  			<table border='1' height='20%' width='70%'>
          <thead>
  			<tr>
          <th>(मशीन न.)<br>Machine No</th>
  				<th>(गलाइ न.)<br>Melting No<br>Compo</th>
  				<th>(वर्क आर्डर न.)<br>Wo No</th>
  				<th>(स्टार्ट साइज)<br>Inlet wire Size</th>
  				<th>(डाई साइज)<br>Die Size</th>
  				<th>(वजन)<br>WT</th>
  				<th>(शुरू)<br>Start Time</th>
  				<th>(ख़तम)<br>End Time</th>
  			</tr>
</thead>
<tbody>
  			<tr>
  				<?php
          if($flag==1)
 {
   foreach($draw_data AS $key => $value)
   {
       echo "<tr>";
       echo "<td><center>".$draw_data[$key]->Machine_no."</center></td>";
       $round_wo1 = (int)$draw_data[$key]->wo_no % 1000;
       echo "<td><center>".$draw_data[$key]->Melting_Batch_No."</center></td>";
       echo "<td><center>".$round_wo1."</center></td>";
       echo "<td><center>".$draw_data[$key]->Inlet_wire_size."</center></td>";
       echo "<td><center>".$draw_data[$key]->Die_size."</center></td>";
       echo "<td><center>".$draw_data[$key]->WT."</center></td>";
       echo "<td><center>".$draw_data[$key]->Start_Time."</center></td>";
       echo "<td><center>".$draw_data[$key]->End_Time."</center></td>";
     echo "</tr>";
   }
 }
  				?>
  			</tr>
      </tbody>
    </table>
        <div style="color:#0000FF">

        		<table style="width:10%;font-size:40;">
        			<tr>
        				<td>
        					<select name="draw" style="width:250px; font-size:40;" onchange="showUser(this);" required >
        						<option value="no">Select Draw</option>
        						<option value="1">Draw 1</option>
        						<option value="2">Draw 2</option>
        						<option value="3">Draw 3</option>
        						<option value="4">Draw 4</option>
        						<option value="5">Draw 5</option>
                    <option value="6">Draw 6</option>
        						<option value="7">Draw 7</option>
        					</select>
        				</td>

        			</tr>
        		</table>

        	</div>
        	<br><br>
        	<div id="txtHint" style="color:#0000FF"></div>
  		  	</form>
@endguest
</div>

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
  xmlhttp.open("GET","Draw/data?q="+str.value,true);
  xmlhttp.send();
}
</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
