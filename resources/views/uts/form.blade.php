@extends('layouts.header')
@section('content')


<link rel="stylesheet" href="/css/styles.css" />
<link href="/css/bootstrap.min.css" rel="stylesheet">
<script src="/js/bootstrap.bundle.min.js"></script>
<style>
body
{
background-color: BC8F8F;

}
.userflex-container > div > a{
	font-size:20px;
}
</style>
<!-- uts Entry pagr-->

<div class="userflex-container">

<div>
<a  href="{{ url ('/net_weight') }}"><b> Net Weight </b></a>
</div>

<div>
<a  href="{{ url ('/gross_weight') }}"><b> Gross Weight </b></a>
</div>

<div>
<a  href="{{ url ('/work_order/bun_trans') }}"><b> Bundle Transfer </b></a>
</div>

<div>
<a  href="{{ url ('/uts') }}"><b> Uts Testing Entry </b></a>
</div>

<div>
     <a  href="{{ route('logout') }}"  onclick="event.preventDefault();
       document.getElementById('logout-form').submit();">
      <b> {{ __('Logout') }} </b></a>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
             @csrf
 </form>

</div>



<br>

<center><h2>UTS Testing Entry</h2></center>

<form method="post" action="{{action('uts_testController@utsentry')}}" class="form">

	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<div class="modal-body" style='width:50%;float:left'>

		<div class="form-group row ">
				<label class="col-form-label col-md-2" style='font-size:24px'>WO No.</label>
				<div class="col-md-3">
						<select name="w_id" style="width:130px; height:50px;font-size:24px" onchange="showUser(this);show_wosize(this);" required >
						<option value="no">Select WO</option>
								@foreach($work_orders as $work_order)
								<option value="{{ $work_order->id }}">{{ $work_order->id % 1000 }}</option>
								@endforeach
						</select>
				</div>


		</div>


		<div class="form-group row ">
		<label class="col-form-label col-md-2" style='font-size:24px'>Bundle No.</label>
				<div class="col-md-3">
				<input type="number" step="0.01" name="bundle_no" style="width:130px; height:50px; font-size:24;" autocomplete="off" required>
				</div>

		</div>

		<div class="form-group row ">
		<label class="col-form-label col-md-2" style='font-size:24px'>WO Size</label>
				<div class="col-md-3">
				<input type="number"  name="WO_SIZE" id="WO_SIZE" readonly class='readonly' value='0' style="width:130px; height:50px; font-size:24;" >
				</div>

		</div>


		<div class="form-group row ">
		<label class="col-form-label col-md-2" style='font-size:24px'>Wire Size</label>
				<div class="col-md-3">
				<input type="number" step="0.01" name="f_size" id='f_size' style="width:130px; height:50px; font-size:24;" autocomplete="off" required onchange='validatewiresize();'>
				</div>

		</div>

		<div class="form-group row ">
		<label class="col-form-label col-md-2" style='font-size:24px'>Get Values</label>
				<div class="col-md-3">
				<button type="button" name="read_uts" style="font-size:24; height:50px;" id="read_uts" onclick="get_uts(this.value);">START</button>
				</div>

		</div>

		<div class="form-group row ">
		<label class="col-form-label col-md-2" style='font-size:24px'>Max Load</label>
				<div class="col-md-3">
				<input type="number" step="0.01" name="m_load" style="width:130px; height:50px; font-size:24;" autocomplete="off" required>
				</div>
		</div>

		<div class="form-group row ">
		<label class="col-form-label col-md-2" style='font-size:24px'>Max Elogation</label>
				<div class="col-md-3">
				<input type="number" step="0.01" name="m_elog" style="width:130px; height:50px; font-size:24;" autocomplete="off" required>
				</div>

		</div>


		<div class="form-group row ">
		<label class="col-form-label col-md-2" style='font-size:24px'>Break Load</label>
				<div class="col-md-3">
				<input type="number" step="0.01" name="b_load" style="width:130px; height:50px; font-size:24;" autocomplete="off" required> </td>
				</div>

		</div>

		<div class="form-group row ">
		<label class="col-form-label col-md-2" style='font-size:24px'>Break Elogation</label>
				<div class="col-md-3">
				<input type="number" step="0.01" name="b_elog" style="width:130px; height:50px; font-size:24;" autocomplete="off" required></td>
				</div>
		</div>


		<div class="form-group row ">
		<div class="col-md-2">
		<input type="submit" name="submit" value="submit" style="font-size:24; height:50px;" onclick='return validatewiresize();'>
		</div>
        </div>



</div>

<div id="txtHint" style="height:300px;float:left;width:50%;"></div>
</form>
<br>
<br>





@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
<script>
function validatewiresize()
{
	var entered_wire_size =  document.getElementById("f_size").value;
	var work_order_size =  document.getElementById("WO_SIZE").value;

	var diff = parseFloat(work_order_size) - parseFloat(entered_wire_size);

	if(work_order_size > 12)
    {
		if(parseFloat(diff) > 1)
		{
			alert('Difference beween work order size and actual size is larger than 0.02mm.Please enter valid size');
			document.getElementById("f_size").value='';
			document.getElementById("f_size").focus();
			return false;
		}
    }
    /* else
    {
      //MM";
	  if(parseFloat(diff) > 0.025)
		{
			alert('Difference beween work order size and actual size is larger than 0.02mm.Please enter valid size');
			document.getElementById("f_size").value='';
			document.getElementById("f_size").focus();
			return false;
		}
    } */

	
}	
//====================================================================================
function show_wosize(str)
{
	document.getElementById("WO_SIZE").value="0";
	if (str.value=="" && str.value=="no") {
    document.getElementById("WO_SIZE").value="0";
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
      document.getElementById("WO_SIZE").value=this.responseText;
    }
  }
  xmlhttp.open("GET", "uts/wo_size?q=" + str.value,true);
  xmlhttp.send();
}

//====================================================================================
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
  xmlhttp.open("GET", "uts/uts_detail?q=" + str.value,true);
  xmlhttp.send();
}
//=======================================================================================

function get_uts()
{
		//$.get('net_weight/pytn_wht', function(data)
			//{
//$(document).ready(function(){
  //      $('#read_uts').click(function(){
				// alert('Clicked');
    $.get('uts/get_utsvalues', function(data) {

			//alert(data);

			

				if(data ==6 || data ==7)
				{
					alert('Error');
				}
				else
				{
					uts = data.split("|");
					$('[name=m_load]').val(uts[0]);
					$('[name=m_elog]').val(uts[1]);
					$('[name=b_load]').val(uts[2]);
					$('[name=b_elog]').val(uts[3]);
				}
		});
}

// function get_uts(btn)
// {
//   var btn = 1;
// 	//alert(btn);
// 	if (window.XMLHttpRequest) {
//         // code for IE7+, Firefox, Chrome, Opera, Safari
//         xmlhttp=new XMLHttpRequest();
//       }
// 	else
// 			{ // code for IE6, IE5
//         xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
//       }
// 			xmlhttp.onreadystatechange=function() {
//          if (this.readyState==4 && this.status==200) {
//            alert(this.responseText);
//
//          }
//        }
// 		       xmlhttp.open("GET", "uts/get_utsvalues" , true);
// 		       xmlhttp.send();
// }

</script>
