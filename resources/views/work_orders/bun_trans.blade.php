@guest

@else


@extends('layouts.header')
@section('css')
<!-- for bundle transferring -->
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
        body
        {
          	background-color: BC8F8F;
        }
    </style>
@endsection
@section('content')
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
<form method="post" action="{{action('work_orderController@bun_trans')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="main">
<div class="container">


<div class="float-right">
    <button type="submit" id="login-button" class="btn btn-primary" style="color: white">Submit</button>

</div>

  <center><h2>Bundle Transfer</h2></center>

    </div>
    <div class="table-responsive">
  <table align='center'>

      <tbody>
        <tr>
          <td>
    <h4><center>From WO_ID :
								<select name="from" style="width:70%" onchange="showfrom(this);">
								<option value="no" selected>Select WO</option>
								<?php
								foreach ($wo_array as $key => $value)
								{
									if($wo_array[$key]->net_weight == "yes")
									{
										$round_wo = $wo_array[$key]->id % 1000;
										echo "<option value='".$wo_array[$key]->id."' >".$round_wo."</option>";
									}
								}
								?>
								</select>
              </center>
              </h4>

              </td>
              <td>
              	<center><h4>To WO_ID :
								<select name="to" style="width:70%" onchange="showto(this);">
								<option value="no">Select WO</option>
								<?php
								foreach ($wo_array as $key => $value)
								{
									$round_wo = $wo_array[$key]->id % 1000;
									echo "<option value='".$wo_array[$key]->id."' >".$round_wo."</option>";
								}
								?>
								</select>
								</h4>
              </center>
              </td>
            </tr>
            <tr>
              <td>
                     <div id="txtHint"></div>
              </td>
              <td>
								     <center><div id="txtHintto"></div></center>
              </td>
            </tr>
            </table>

                </center>

</div>
</form>
@endguest
  <script>
function showfrom(str) {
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
  xmlhttp.open("GET","from_trans?q="+str.value,true);
  xmlhttp.send();
}
</script>

<!-- this script called the file having functionality of transferring the data-->
<script>
function showto(str) {
if (str.value=="" && str.value=="no") {
   document.getElementById("txtHintto").innerHTML="";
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
      document.getElementById("txtHintto").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","to_trans?q="+str.value,true);
  xmlhttp.send();
}
</script>
