@extends('layouts.dashboard')
@section('section')
<style>
    label , .col-form-label {
         font-size:14px;
         text-align:left;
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
<center><h2>Inward - Gross Weight</h2></center>
<div id=”container” class="flex-container container-fluid">
<?php if(count($wo_data) > 0 )  { ?>
<div class="flex-item-left"> <!--  style="float:left;width:100px; height:80%; margin-top: 25px; margin-left: 150px;"  -->
	<form method="post" action="{{action('InwardController@inwardEntry')}}" class="form-inline">

	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

	<table style="width:80%; height:70%; font-size:16;">

	<tr>
		<td colspan='4' >
		<center>
		<input type="submit" id="stopsubmit" name="submit" disabled class="btn btn-primary"  value="Stop" onclick="return check_inw();"><br><br>
	    </center>
	    </td>
	</tr>

    <tr>
		<td style='vertical-align:top'><p style="width:100px; font-size:16;">Invoice</p></td>
		<td>
		<select name="pname" id="pname" style="width:160px;font-size:14px; " class="form-control" onchange="get_inv_porders(this);changeStopbtnStatus(this);"   >
        <option value=''>Select</option>
		<?php
		foreach ($wo_data as $key => $value)
		{
			$inw_id=$wo_data[$key]->id;

			echo "<option value='".$wo_data[$key]->id."' >".$wo_data[$key]->inv_no."-".$wo_data[$key]->party_name."</option>";
		}

	        echo "<input type='hidden' name='hide[]' id='hide[]' value=".$inw_id.">";
		?>


		</select><br><br></td>
	</tr>

	<tr>
		<td style='vertical-align:top'><p style="width:100px; font-size:16;">Purchase Order</p></td>
		<td>
		<select name="pocmb" id="pocmb" style="width:160px;font-size:14px; " class="form-control" onchange="getInwardSerialNo(this);showUser(this);"   >


		</select><br><br></td>
	</tr>

	<tr>
	<td style='vertical-align:top'><p style="width:100px; font-size:16;">Weighing Scale No</p></td>
	<td>
	<select style="width:160px;font-size:14px; " class="form-control" name='deviceid' id='deviceid'>

                            <option value='2'>2</option>
                            <option value='4'>4</option>
                            <option value='5'>5</option>
    </select>
	</td>
	</tr>


	<tr>
	<td style='vertical-align:top'><p style="width:100px; font-size:16;">Sr_No</p></td>
	<td><input type="number" step="1" name="sr_no" id="sr_no"  class="form-control"  style="width:160px; height:50px; font-size:16;"  autocomplete="off" min="1"><br><br></td>
	</tr>

	<tr>
	<td style='vertical-align:top'><p style="width:100px; font-size:16;">Pcs</p></td>
	<td><input type="number" step="1" name="pcs"   class="form-control" style="width:160px; height:50px; font-size:16;" autocomplete="off" value=0  ><br><br></td>
	</tr>

	<tr>
	<td rowspan="2" style='vertical-align:top'><p style="width:100px; font-size:16;">Gross WT</p></td>

	</tr>
	<tr>

	<td><input type="number" step="any"  name="wt" id="wt"  class="form-control"  style="width:160px; height:50px; font-size:16;" autocomplete="off"  onclick="weight(this,document.getElementById('deviceid').value);"><br><br></td>

	</tr>
	<tr>

		<td colspan='2' >
		<center>
		<input type="submit" id="submit" name="submit" class="btn btn-primary" value="submit" onclick="return validate_inward_gross_wt();">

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
<?php }
else {
?>
<font>No Records found  !</font>
<?php } ?>
@endsection
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
<script>
///==============================================================================================================
function validateStop()
{
	var inw_id = document.getEle
}

function weight(x , deviceid)
{
	if(deviceid == 2) //uts_testController - pytnweight_2 function
     {
        $.get('net_weight/pytn_wht', function(data)
				{

                    if(parseFloat(data)>200 && parseFloat(data)<250)
                        {
                            alert('Overloaded WT');
                            return false;
                        }
                    else if(parseFloat(data) == 600)
                        {
                        alert('Weighing machine is Off');
                        return false;
                        }
					else if(parseFloat(data) > 655)
						{
						x.value = 0;
					    }
					else
						{
						x.value = parseFloat(data) ;

						}
                });


     }
  if(deviceid == 4) //uts_testController - casted_pytnweight_4 function
     {
        $.get('casted_weight/pytn_wht', function(data)
							{

												 if(parseFloat(data)>1500 && parseFloat(data)<1550)
															 {
															 alert('Overloaded WT');
                               return false;
															 }
															 else if(parseFloat(data) == 60000)
															 {
															 alert('Weighing machine is Off');
                               return false;
															 }
															 <!--  // zero value -->
															 else if(parseFloat(data) > 65553)
															 {
																	x.value = 0;
															 }
															 else
															 {

																	x.value = parseFloat(data) ;

															 }

                          });
     }
  if(deviceid == 5) //uts_testController - pytnweight function
     {
        $.get('melting/m_index/pytn_wht', function(data)
							{
                                 if(parseFloat(data) > 200 && parseFloat(data) < 250)
                                 {
							        alert('Overloaded WT'); return false;
								 }
								else if(parseFloat(data) == 600)
								 {
								    alert('Weighing machine is Off'); return false;
								 }
                                else if(parseFloat(data) > 655)
								{
								   x.value = 0;
								}
								else
								{
								  x.value = parseFloat(data) ;
								}
                          });
     }
}


//========================================================================================
function check_inw()
{
	var vpname         = document.getElementById("pname").value;
	var vpoid          = document.getElementById("pocmb").value; 
	if(vpname == '')
	{
        alert('Please select party name (invoice)');
		document.getElementById("pname").focus();
        return false;
	}
	else if(vpoid == '')
	{
		alert('Please select purchase order .');
		document.getElementById("pocmb").focus();
        return false;
	}
	else
	{   
		let text = "Are you sure ? ";
		if (confirm(text) == true) {                 
                return true;
              }
            else
              {
                return false;  
              }  
	}
}
//========================================================================================
function validate_inward_gross_wt()
{
var vpname = document.getElementById("pname");
var vsr_no = document.getElementById("sr_no");
var vpcs   = document.getElementById("pcs");
var vwt    = document.getElementById("wt");

if(vpname.value == '')
{
	alert('Please select Party name (invoice)');
	vpname.focus();
    return false;
}

else if(vsr_no.value == '')
{
	alert('Please enter sr no.');
	vsr_no.focus();
	return false;
}

else if(vpcs.value == '' || vpcs.value <=0)
{
	alert('Please enter pcs');
	vpcs.focus();
	return false;
}
else if(vwt.value == '' )
{
	alert("Please enter weight");
	vwt.focus();
	return false;
}
else
{
	return false;
}

}
//=================================================================================

function convertDate(inputFormat) {
  function pad(s) { return (s < 10) ? '0' + s : s; }
  var d = new Date(inputFormat)
  return [pad(d.getDate()), pad(d.getMonth()+1), d.getFullYear()].join('/')
}
//=================================================================================
function changeStopbtnStatus(inwid)
{
	document.getElementById("stopsubmit").disabled = true;
	if (inwid.value=="")
	 {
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
				console.log(this.responseText);
				var temp       = this.responseText;
                var tempobject = JSON.parse(temp);
 
				const actual_gross_wt_array = tempobject[0].actual_gross_wt.split("|");
				console.log(actual_gross_wt_array);
				console.log(actual_gross_wt_array.length);

				var temp_nonzero_counter = 0 ; 

				for(var iterator = 0 ; iterator < actual_gross_wt_array.length ; iterator++)
			       {
					 if(parseFloat(actual_gross_wt_array[iterator]) > 0)
					   {
						temp_nonzero_counter++;
					   }
				   }
				console.log(temp_nonzero_counter);   
				if(parseFloat(temp_nonzero_counter) == actual_gross_wt_array.length) 
				   {
					//alert('in');
					document.getElementById("stopsubmit").disabled = false;
				   }  
			}
		}
		xmlhttp.open("GET","/Inward/get_inv_porders/?q=" + inwid.value,true);
		xmlhttp.send();

}

//=================================================================================
function get_inv_porders(str)
{
	document.getElementById("stopsubmit").disabled = true;
	var po_data = <?php echo $po_data?>;

	console.log(po_data);

	if (str.value=="")
	 {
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
				var temp       = this.responseText;
                var tempobject = JSON.parse(temp);

				var x = document.getElementById('pocmb');

				while(x.length != 0) // remove old
                            {
                              x.remove(x.length-1);
                            }

 
				const poid_array   = tempobject[0].purchase_order_id.split("|");
				const status_array = tempobject[0].process_status.split("|");

				console.log(status_array);

				var tempoption       = document.createElement('option');
                tempoption.innerHTML = 'Select';
                tempoption.value     = '';
                x.appendChild(tempoption);

			   counter = 0 ;


				 	for(var ancounter = 0 ; ancounter < po_data.length ; ancounter++)
					  {
						//alert('in1');
			 		     if((parseFloat(poid_array[counter]) == parseFloat(po_data[ancounter].id)) )
						    { 		
														
								if(status_array[counter] == 'pending' || status_array[counter] == 'running')
								{
                                    var vdate  = convertDate(po_data[ancounter].date);
                                    var option = document.createElement('option');
                                      option.innerHTML = po_data[ancounter].id + ' - ' + vdate + ' - ' +  po_data[ancounter].item + ' - ' +  po_data[ancounter].item_qty + ' - ' + po_data[ancounter].item_rate;
                                      option.value = po_data[ancounter].id;
									  x.appendChild(option);
								}
							   counter++;
							}
							
					  }

			}
		}
		xmlhttp.open("GET","/Inward/get_inv_porders/?q=" + str.value,true);
		xmlhttp.send();
}




//=================================================================================================
function getInwardSerialNo(str)
{
	var inwid = document.getElementById("pname").value;
	if (str.value=="")
	 {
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
			document.getElementById("sr_no").value=this.responseText;
			}
		}
		xmlhttp.open("GET","/Inward/getInwardSerialNo?q=" + str.value + "&inwid=" + inwid ,true);
		xmlhttp.send();
	}

//=====================================================================================
function showUser(str) {
	var inwid = document.getElementById("pname").value;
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
  xmlhttp.open("GET","/Inward/data?q=" + str.value + "&inwid=" + inwid ,true);
  xmlhttp.send();
}
</script>
