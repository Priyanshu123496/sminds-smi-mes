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
	.col-form-label{
			font-size:14px;
			text-align:left;
		}
	#inwardcontainer{
		width:45%;	
	}	
	.form-group{
		margin-top:1%;
	}
	@media (max-width: 500px) {
		
		#inwardcontainer{
			width:100%
		}	
}
</style>

<?php //echo $invoicedata;?>

<!-- page for inward party entry -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<div id=”container”><br>
<center><h2>Inward Party Entry</h2></center><br>
<center>	  
<div id='inwardcontainer' class='container-fluid' >
	<form method="post" action="{{action('InwardController@partycreate')}}" class="form" >

	<input type="hidden"  name="_token" value="{{ csrf_token() }}">
    
	
 

  <div class="form-group row">
    <label for="InvNo" class="col-sm-3 col-form-label">Inv No</label>
    <div class="col-sm-9">
	<input type='list'  list="inv_no" class='form-control' name="inv_no"  id='inv_no1'  oninput='getinvoicedetails(this);'>
    <datalist id="inv_no" name="inv_no">
				<?php
				foreach ($invoicedata as $key => $value)
				{
					echo "<option value='".$invoicedata[$key]->inv_no."' >".$invoicedata[$key]->inv_no."</option>";
				}
				?>
			</datalist>
    </div>
  </div>

  <div class="form-group row">
    <label for="staticEmail" class="col-sm-3 col-form-label" >Party Name</label>
    <div class="col-sm-9"  >
	<input list="p_name" name="p_name" id='p_name1' class='form-control' value="{{ $pname }}">
		<datalist id="p_name" name="p_name">
				<?php
				foreach ($sundry_data as $key => $value)
				{
					echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
				}
				?>
			</datalist>
    </div>
  </div>

  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Date</label>
    <div class="col-sm-9">
	<input type="date" class='form-control' name="Date"   id="Date" autocomplete="off">
    </div>
  </div>

  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Item</label>
    <div class="col-sm-9">
	<select name="item"  id="item" class='form-control' >
	        <option value="">Select</option>	
			<option value="Copper">Copper</option>
			<option value="Zinc">Zinc</option>
			<option value="Brass">Brass</option>
			<option value="Brass wire">Brass wire</option>
			<option value="Tin">Tin</option>
	</select>
    </div>
  </div>

  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Item Type</label>
    <div class="col-sm-9">
	<select name="itemt" id="itemt"  class='form-control'>
	         <option value="">Select</option>	
			<option value="Bora">Bora</option>
			<option value="Peti">Peti</option>
			<option value="Loose">Loose</option>


			</select>
    </div>
  </div>

  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">weight Type</label>
    <div class="col-sm-9">
			<select name="wtt" id="wtt" class='form-control' >
		    <option value="">Select</option>		
			<option value="Net">Net</option>
			<option value="Gross">Gross</option>
			</select>
    </div>
  </div>

  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Party Net Weight</label>
    <div class="col-sm-9">
	<input type="number" step='0.001'  name="pnt"  id="pnt" class='form-control'  autocomplete="off">
    </div>
  </div>

  <div class="form-group row">
   
    <div class="col-sm-12" stye='display:inline'>
	<input type="submit" id="submit" name="submit" class="btn btn-primary" value="Save" onclick="return validateinward();">
	&nbsp;&nbsp;
	<!-- <input type="submit" id="submit" name="submit" class="btn btn-primary"  value="Update"  onclick="return validateinward();"> -->
    </div>
  </div>

	</form>

</div>
</center>

</div>
@endsection
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>

<script>
//Code(function) added by Anjali Omkar: 29/01/2022 :jira task:SMI - 72
function getinvoicedetails(str) {
        //	alert(str.value);
        document.getElementById('Date').value      = '';
		document.getElementById('item').value      = '';
		document.getElementById('itemt').value     = '';
        document.getElementById('wtt').value       = '';
		document.getElementById('pnt').value       = ''; 
		document.getElementById('p_name1').value   = '';

	if (str.value=="" && str.value=="no") {
		document.getElementById('Date').value      = '';
		document.getElementById('item').value      = '';
		document.getElementById('itemt').value     = '';
        document.getElementById('wtt').value       = '';
		document.getElementById('pnt').value       = ''; 
		document.getElementById('p_name1').value   = '';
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
		
		var data = $.parseJSON(this.responseText);
        //alert(data[0].item);
		document.getElementById('Date').value      = data[0].date;
		document.getElementById('item').value      = data[0].item;
		document.getElementById('itemt').value     = data[0].item_type;
        document.getElementById('wtt').value       = data[0].wt_type;
		document.getElementById('pnt').value       = data[0].party_wt; 
		document.getElementById('p_name1').value   = data[0].party_name;

      //document.getElementById("txtHint").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","/Inward/invoicedata?q=" + str.value,true);
  xmlhttp.send();
}	
//===============================================================================//

//Code(function) added by Anjali Omkar:29/01/2022 :jira task:SMI - 72
function validateinward()
{
//alert('hi');

var p_name1 = document.getElementById('p_name1').value;
var inv_no  = document.getElementById('inv_no1').value;
var Date    = document.getElementById('Date').value;
var item    = document.getElementById('item').value;
var itemt   = document.getElementById('itemt').value;
var wtt     = document.getElementById('wtt').value;
var pnt     = document.getElementById('pnt').value;


if(inv_no =='')
 {
   alert('Please enter inoice number');
   document.getElementById('inv_no1').focus();
   return false;
 }
 else if(p_name1 == '')
 {
   alert('Please enter Party name');
   document.getElementById('p_name1').focus();
   return false;
 }
 else if(Date =='')
 {
   alert('Please enter date');
   document.getElementById('Date').focus();
   return false;
 }
 else if(item == '')
 {
  alert('Please enter item');
  document.getElementById('item').focus();
   return false;
 }
 else if(itemt == '')
 {
   alert('Please enter item type');
   document.getElementById('itemt').focus();
   return false; 
 }
 else if(wtt == '')
 {
   alert('Please enter weight type');
   document.getElementById('wtt').focus();
   return false; 
 }
 else if(pnt == '' ||  pnt <= 0)
 {
   alert('Please enter party net weight');
   document.getElementById('pnt').focus();
   return false; 
 }
 else
 {
	 return true;
 }

}
//==========================================================================
</script>