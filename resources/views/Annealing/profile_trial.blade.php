@guest

@else
@extends('layouts.header')
@section('css')
  <!-- For Annealing Profile index -->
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
        .centerText{
   text-align: center;

}
    </style>
@endsection
@section('content')
<form method="post" action="{{action('AnnealingController@profile_trial')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container">
<div class="float-left">
    <font size='5px'><b>Annealing Profiles for Trial</b></font>
        </div>
  <hr/>
    <center>
  	<br>
      <table style="font-size:20; widht:50%;">
				<tr>
					<td>
						<select name="s_profile" onchange="showUser(this);" style="font-size:20px;height:7%; background-color: #EEEEEE;">
							<option value="16">Select profile</option>
							<option value="0">cuzn40</option>
							<option value="1">raw</option>
							<option value="2">cuzn37</option>
							<option value="3">cuzn37 thin</option>
							<option value="4">pb5</option>
							<option value="5">cuzn30</option>

						</select>
					</td>
				</table>
				<div id="txtHint" style="color:#0000FF float:right;">
				</div>
      </center>
      </div>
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
  xmlhttp.open("GET","/Annealing/profile_data?q="+str.value,true);
  xmlhttp.send();
}
</script>
