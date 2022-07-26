@extends('layouts.dashboard')
@section('section')
<style>
    label , .col-form-label {
         font-size:14px;
         text-align:left;
    }

</style>    

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<div id=”container”><br>
<center><h2>Purchase Invoice Entry</h2></center><br>
<center>	  
<div id='inwardcontainer' class='container-fluid'  style='width:500px'>
	<form method="post" action="{{action('InwardController@partycreate')}}" class="form" >

	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

  <div class="form-group row">
    <label for="staticEmail" class="col-sm-3 col-form-label" >Party Name</label>
    <div class="col-sm-9"  >
	  <input list="p_name" name="p_name" id='p_name1' class='form-control' value="{{ $pname }}" onchange="fetch_POnumber(this);" required  autocomplete='off'>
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
    <label for="InvNo" class="col-sm-3 col-form-label">Inv No</label>
    <div class="col-sm-9">
	  <input type='text'  class='form-control' name="inv_no"  id='inv_no1' required autocomplete='off'  > 
    
    </div>
  </div>

  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Purchase Order(s)</label>
    <div class="col-sm-9">
	  <select name="POcmb"  id="POcmb" class='form-control' required  >
	    <option value="">Select</option>	
			
	</select>
    </div>
  </div>

  

  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Date</label>
    <div class="col-sm-9">
	<input type="date" class='form-control' name="Date"   id="Date" autocomplete="off" required >
    </div>
  </div> 

  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Pcs</label>
    <div class="col-sm-9">
	  <input type="number" class='form-control' name="party_no_pcs"   id="party_no_pcs" autocomplete="off" required >
    </div>
  </div>


  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Net Weight</label>
    <div class="col-sm-9">
	   <input type="number" step='any' class='form-control' name="netwt"   id="netwt" autocomplete="off" required min="1" >
    </div>
  </div> 


  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Gross Weight</label>
    <div class="col-sm-9">
	   <input type="number" step='any' class='form-control' name="grosswt"   id="grosswt" autocomplete="off" required  min="1">
    </div>
  </div> 

  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Item description</label>
    <div class="col-sm-9">
	   <textarea rows='2' class='form-control' name="itemdescription"   id="itemdescription" autocomplete="off"></textarea>
    </div>
  </div>


  <div class="form-group row">
   
    <div class="col-sm-12" stye='display:inline'>
	<input type="submit" id="submit" name="submit" class="btn btn-primary" value="Save" onclick="return validateinward();">
	&nbsp;&nbsp;
	<!-- <input type="submit" id="submit" name="submit" class="btn btn-primary"  value="Update"  onclick="return validateinward();"> -->
    </div>
  </div>

  <input name="post_party_id" id="post_party_id" type='hidden'>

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

function convertDate(inputFormat) {
  function pad(s) { return (s < 10) ? '0' + s : s; }
  var d = new Date(inputFormat)
  return [pad(d.getDate()), pad(d.getMonth()+1), d.getFullYear()].join('/')
}


function fetch_POnumber(x)
{
  var sundry_data_array = <?php echo $sundry_data ;?>;
  console.log(sundry_data_array);
  var counter = 0;
  for(var j=0; j < sundry_data_array.length; j++)
  {

      if(sundry_data_array[j].party_name == x.value.trim())
      {
        $('#post_party_id').val(sundry_data_array[j].id);
        counter++;
      }  
  }

  if(counter == 0)
   {
     alert('Please select valid Party name.');     
     document.getElementById('post_party_id').value = '';
     document.getElementById('p_name1').value = '';    
     return false;
   }
  else
   {
     var xparty_id =  document.getElementById('post_party_id').value ;

    if (window.XMLHttpRequest) {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp=new XMLHttpRequest();
        } else { // code for IE6, IE5
        xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange=function() {
        if (this.readyState==4 && this.status==200) {
         // console.log(this.responseText);
          
         if(this.responseText != '0')
              {
                  var temp = this.responseText;
                  var tempobject = JSON.parse(temp);
                // console.log(tempobject);

                  var tempcounter = 0;

                  $('#POcmb option').remove();

                  var select = document.getElementById("POcmb");

                  var tempoption       = document.createElement('option');
                  tempoption.innerHTML = 'Select';
                  tempoption.value     = '';

                  select.appendChild(tempoption);

                  for(var i = 0 ; i < tempobject.length ; i++)
                    {
                        //console.log(tempobject[i].id); POcmb
                            var vdate  = convertDate(tempobject[i].date);
                            var option = document.createElement('option');
                            option.innerHTML = tempobject[i].id + ' - ' + vdate + ' - ' +  tempobject[i].item + ' - ' +  tempobject[i].item_qty + ' - ' + tempobject[i].item_rate;
                            option.value = tempobject[i].id;                  
                            select.appendChild(option);
                    }
              }
        else {
                alert('No purchase orders records found for this party !');
             }          
          
        }
        }
        xmlhttp.open("GET","Inward/GetPartyPurchaseOrders?q="+xparty_id,true);
        xmlhttp.send();
   }


}

//==================================================================================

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

var p_name1         = document.getElementById('p_name1').value;
var POcmb           = document.getElementById('POcmb').value;
var inv_no          = document.getElementById('inv_no1').value;
var Date            = document.getElementById('Date').value;
var party_no_pcs    = document.getElementById('party_no_pcs').value;
var netwt           = document.getElementById('netwt').value;
var grosswt         = document.getElementById('grosswt').value;
var itemdescription = document.getElementById('itemdescription').value;



 if(p_name1 == '')
 {
   alert('Please enter Party name');
   document.getElementById('p_name1').focus();
   return false;
 }
 else if(POcmb == '')
 {
  alert('Please enter purchase order');
  document.getElementById('POcmb').focus();
  return false;
 }
 else if(inv_no =='')
 {
   alert('Please enter inoice number');
   document.getElementById('inv_no1').focus();
   return false;
 }
 else if(Date =='')
 {
   alert('Please enter date');
   document.getElementById('Date').focus();
   return false;
 }
 else if(party_no_pcs == '')
 {
  alert('Please enter no of pcs');
  document.getElementById('party_no_pcs').focus();
   return false;
 }
 else if(netwt == '')
 {
   alert('Please enter net weight');
   document.getElementById('netwt').focus();
   return false; 
 }
 else if(grosswt == '')
 {
   alert('Please enter gross weight ');
   document.getElementById('grosswt').focus();
   return false; 
 }
 else
 {
	 return flase;
 }

}
//==========================================================================
</script>