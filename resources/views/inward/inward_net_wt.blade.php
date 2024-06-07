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
<center><h2>Purchase - Net Weight</h2></center>
<div id=”container” class="flex-container container-fluid">

<?php 


if (count($wo_data) > 0) { ?>

<div class="flex-item-left"> <!--  style="float:left;width:100px; height:80%; margin-top: 25px; margin-left: 150px;"  -->
	<form method="post" action="{{action('InwardController@inward_net_wt')}}" class="form-inline">

	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

	<table style="width:80%; height:70%; font-size:16;" cellpadding='0'>
	

    <tr>
		<td style='vertical-align:top'><p style="width:100px font-size:16px;">Invoice</p></td>
		<td>
		<select name="pname" id="pname" style="width:160px;font-size:14px; " class="form-control" onchange="get_inv_porders(this); "  >
        <option value=''>Select</option>
		<?php
		foreach ($wo_data as $key => $value)
		{
			$inw_id=$wo_data[$key]->id;

			echo "<option value=".$wo_data[$key]->id." >".$wo_data[$key]->inv_no."-".$wo_data[$key]->party_name."</option>";
		}

	echo "<input type='hidden' name='hide[]' id='hide[]' value=".$inw_id.">";
		?>


		</select><br><br></td>
	</tr>

	<tr>
		<td style='vertical-align:top'><p style="width:100px font-size:16;">Purchase Order</p></td>
		<td>
		<select name="pocmb" id="pocmb" style="width:160px;font-size:14px; " class="form-control" onchange="get_ActualGrossWt(this);showUser();get_inpacklistdata(this);changeStopbtnStatus(this);"  ><!-- showUser(this); -->


		</select><br><br></td>
	</tr>

	<tr>
		<td>
		
	    <input type="submit" id="netwtdone" name="submit" disabled class="btn btn-primary" Value="Net Wt = Gross Wt" onclick="return validate_Netwtdone();"/><br> <font>(Loose Weight)</font>	
	    </td>
	    <td>
		<input type="submit" id="stopsubmit" name="submit" disabled class="btn btn-primary"  value="Stop" onclick="return check_inw();"><br><br>
	    
	    </td>
	</tr>

	<tr>
		<td style='vertical-align:top'><p style="width:100px font-size:16;">Type</p></td>
		    <td>
		    <select name="entrytype" id="entrytype" style="width:160px;font-size:14px; " class="form-control"  onchange="get_InwardNetwtSerialNo();" >
        	<option value='0'>Select</option>
			<option value='1'>Return</option>
			<option value='2'>Tare</option>
		</select><br><br></td>
	</tr>

	

	<tr>
	<td style='vertical-align:top'><p style="width:100px font-size:16;">Sr_No</p></td>
	<td><input type="number" step="1" name="sr_no" id="sr_no"  class="form-control" style="width:160px; height:50px; font-size:16;"  autocomplete="off"  oninput="get_InwardSerialNoWt(this);" ><br><br></td>
	</tr>
	<tr>
	<td style='vertical-align:top'><p style="width:100px font-size:16;">Pcs</p></td>
	<td><input type="number" step="1" name="pcs"  id="pcs" class="form-control" style="width:160px; height:50px; font-size:16;" autocomplete="off" value="0"  ><br><br></td>
	</tr>

	<tr>
	<td style='vertical-align:top'><p style="width:100px font-size:16;">Weighing Scale No</p></td>
	<td>
	<select style="width:160px;font-size:14px; " class="form-control"  name='deviceid' id='deviceid'>
                            <option value='2'>2</option>
                            <option value='4'>4</option>
                            <option value='5'>5</option>
    </select><br><br>
	</td>
	</tr>

	<tr>
	<td rowspan="2" style='vertical-align:top'><p style="width:100px font-size:16;"> Weight</p></td>
	</tr>

	<tr>
	<td><input type="number" step="any" name="tarerejection" id="tarerejection"  class="form-control"  style="width:160px; height:50px; font-size:16;" autocomplete="off" value='0' min="0" oninput="calculate_net_wt(this.value);" ><br><br>

	    <input type="hidden"  id="tarerejectionhidden" name="tarerejectionhidden" value='0'  />
    </td>
	</tr>

	<tr>
	<td rowspan="2" style='vertical-align:top'><p style="width:100px font-size:16;">Gross WT</p></td>

	</tr>

	<tr>
	<td><input type="number"  name="gross_wt" id="gross_wt" readonly='true' class="form-control"  style="width:160px; height:50px; font-size:16;" autocomplete="off" onclick="weight(this,document.getElementById('deviceid').value);" ><br><br></td>
	</tr>

	<tr>
	<td rowspan="2" style='vertical-align:top'><p style="width:100px font-size:16;">Previous Net Wt</p></td>
	</tr>

	<tr>
	<td><input type="number" step="any" name="actual_net_wt" id="actual_net_wt"  class="form-control"  style="width:160px; height:50px; font-size:16;" autocomplete="off" readonly ><br><br></td>
	</tr>

    


    <tr>
	<td rowspan="2" style='vertical-align:top'><p style="width:100px font-size:16;">Current Net Wt</p></td>
	</tr>

	<tr>
	<td><input type="number" step="any" name="net_wt" id="net_wt"  class="form-control"  style="width:160px; height:50px; font-size:16;" autocomplete="off" readonly ><br><br></td>
	</tr>

	<tr>

		<td colspan='2' >
		<center>
		<input type="submit" id="submit" name="submit" class="btn btn-primary" value="submit" onclick="return validate_inward_net_wt_form();" >

	    </center>
	    </td>
	</tr>

	</table>
	</form>

</div>
<br>
<br>
<div id="txtHint"  class="flex-item-right" ></div><!-- style="float:right; width:200px; height:auto;margin-right: 100px;" -->

<?php }
else {
?>
<font>No Records found  !</font>
<?php
}
?>
</div>
@endsection
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
<script>
function weight(x , deviceid)
{
	if(deviceid == 2) //uts_testController - pytnweight_2 function
     {
        $.get('net_weight/pytn_wht', function(data)
				{
					data = parseFloat(data);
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
						x.value =parseFloat(data) ;

						}
                });


     }
  if(deviceid == 4) //uts_testController - casted_pytnweight_4 function
     {
        $.get('casted_weight/pytn_wht', function(data)
							{

												data = parseFloat(data);
												 if(parseFloat(data) > 1500 && parseFloat(data) < 1550)
															 {
															 alert('Overloaded WT');
                                                              return false;
															 }
															 else if(parseFloat(data)== 60000)
															 {
															 alert('Weighing machine is Off');
                                                                return false;
															 }
															 <!--  // zero value -->
															 else if(parseFloat(data)> 65553)
															 {
																	x.value = 0;
															 }
															 else
															 {

																	x.value = parseFloat(data);

															 }

                          });
     }
  if(deviceid == 5) //uts_testController - pytnweight function
     {
        $.get('melting/m_index/pytn_wht', function(data)
							{
								data = parseFloat(data);
                                 if(parseFloat(data)> 200 && parseFloat(data)< 250)
                                 {
							        alert('Overloaded WT'); return false;
								 }
								else if(parseFloat(data)== 600)
								 {
								    alert('Weighing machine is Off'); return false;
								 }
                                else if(parseFloat(data)> 655)
								{
								   x.value = 0;
								}
								else
								{
								  x.value = parseFloat(data);
								}
                          });
     }
}

function validate_Netwtdone()
{
	var vpname         = document.getElementById("pname").value;
	var poid           = document.getElementById("pocmb").value;
	if(vpname == '')
	{
        alert('Please select Party name (invoice)');
		document.getElementById("pname").focus();
        return false;
	}
	else if(poid == '')
	{
		alert('Please select purchase order');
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

///==============================================================================================================
function check_inw()
{
	var vpname         = document.getElementById("pname").value;
	var vpoid          = document.getElementById("pocmb").value;
	
	if(vpname == '')
	{
        alert('Please select Party name (invoice)');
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
//=====================================================================================
function validate_inward_net_wt_form()
{
	var vpname         = document.getElementById("pname").value;
	var poid           = document.getElementById("pocmb").value;
	 var ventrytype     = document.getElementById("entrytype").value;
	var vsr_no         = document.getElementById("sr_no").value;
	var vpcs           = document.getElementById("pcs").value;
	var vtarerejection = document.getElementById("tarerejection").value;

	var tempsrmax = document.getElementById("sr_no").max;

	if(vpname == '')
	{
        alert('Please select Party name (invoice)');
		document.getElementById("pname").focus();
        return false;
	}
	else if(poid == '')
	{
		alert('Please select purchase order');
		document.getElementById("pocmb").focus();
        return false;
	}
	else if(ventrytype == '' ||  ventrytype <=0)
	{
        alert('Please select entry type');
		document.getElementById("entrytype").focus();
        return false;
	}
	else if(vsr_no == '' || vsr_no <=0)
	{
		alert('Please enter serial number');
		document.getElementById("sr_no").focus();
        return false;
	}
	//else if(parseInt(document.getElementById("sr_no").value) > parseInt(document.getElementById("sr_no").max))
	else if(vsr_no > tempsrmax)
	{
        alert('Please enter valid serial number for this entry type (max value is)' + (tempsrmax));
		document.getElementById("sr_no").focus();
        return false;
	}
	 else if(vpcs == '')
	{
		alert('Please enter no of pieces');
		document.getElementById("pcs").focus();
        return false;
	}
	else if(vtarerejection == '')
	{
		alert("Please enter weight");
		document.getElementById("tarerejection").focus();
        return false;
		

	}
	else
	{
		return true;
	}

}

//===========================================================================================
function calculate_net_wt(tarerejection)
{

		var vgross_wt      =  parseFloat(document.getElementById("gross_wt").value);
		var current_net_wt =  parseFloat(document.getElementById("actual_net_wt").value) ;
		var tempchwtval    = document.getElementById("tarerejectionhidden").value;

		if(tempchwtval != '')
		{
				var childweight    =  parseFloat(document.getElementById("tarerejectionhidden").value);
		}

		if(current_net_wt <= 0)
		{
				document.getElementById("net_wt").value = vgross_wt - tarerejection;
		}
		else
		{
				if(tempchwtval != '')
				{
					document.getElementById("net_wt").value = current_net_wt + childweight - tarerejection;
				}
				else
				{
					document.getElementById("net_wt").value = current_net_wt  - tarerejection;
				}

		}

}
//====================================================================================
function changeStopbtnStatus(poid)
{
	//alert('in  changeStopbtnStatus');
	var inwid = document.getElementById("pname");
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
				var temp       = this.responseText;
                var tempobject = JSON.parse(temp);
 
				const actual_net_wt_array = tempobject[0].actual_net_wt.split("|");
				const purchase_order_id_array = tempobject[0].purchase_order_id.split("|");
				
				var temp_nonzero_counter = 0 ; 

				for(var iterator = 0 ; iterator < purchase_order_id_array.length ; iterator++)
				   {
                         
					      if(parseInt(purchase_order_id_array[iterator]) == parseInt(poid.value))
						   {
							
                                   if(parseFloat(actual_net_wt_array[iterator]) > parseFloat(0))
								     {
										document.getElementById("stopsubmit").disabled = false;
									 }
								  else
								     {
										document.getElementById("stopsubmit").disabled = true;
									 }	  
						   }
				   }

			}
		}
		xmlhttp.open("GET","/Inward/get_inv_porders/?q=" + inwid.value,true);
		xmlhttp.send();

}
//=====================================================================================
function get_inpacklistdata(poid)
{
	document.getElementById("netwtdone").disabled = true;

	var vinw_id = document.getElementById("pname").value;


    console.log(vinw_id);
	console.log(poid.value);

	if (vinw_id=="")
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
				var res = this.responseText;
               //alert(this.responseText);

			  // alert(parseFloat(res) < parseFloat(0));
				
				  if(parseFloat(res) <= parseFloat(0))
				  {
					//alert('in1');
					document.getElementById("netwtdone").disabled = false;
				  }
				else
				  {
					//alert('in2');
					document.getElementById("netwtdone").disabled = true;
				  }    
				  
			}
		}
		xmlhttp.open("GET","/Inward/get_inpacklistdata/?q=" + poid.value + "&inw_id=" +vinw_id ,true);
		xmlhttp.send();
}

//=====================================================================================
function get_ActualGrossWt(str)
{
	//alert(str.value);
	var inw_id = document.getElementById("pname").value ;
	var poid   = document.getElementById("pocmb").value
	if (str.value == '')
	 {
	  document.getElementById("gross_wt").value= '';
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
			//document.getElementById("gross_wt").value=this.responseText;
			//calculate_net_wt(document.getElementById('tarerejection').value);
			//alert(this.responseText);
			var temp       = this.responseText;
            var tempobject = JSON.parse(temp);


			const poArray              = tempobject[0].purchase_order_id.split("|");
			const actual_grosswt_Array = tempobject[0].actual_gross_wt.split("|");
			const actual_netwt_Array   = tempobject[0].actual_net_wt.split("|");

			//alert(tempobject[0].purchase_order_id);
			//alert(tempobject[0].actual_gross_wt);
			//alert(tempobject[0].actual_net_wt);

			for(var tempcounter = 0; tempcounter < poArray.length ; tempcounter++)
			{
                  if(poArray[tempcounter] == poid)
				     {
						document.getElementById("gross_wt").value = parseFloat(actual_grosswt_Array[tempcounter]);
						document.getElementById("net_wt").value   = parseFloat(actual_netwt_Array[tempcounter]);
						document.getElementById("actual_net_wt").value = parseFloat(actual_netwt_Array[tempcounter]);
						break;
					 }
			}

			/* document.getElementById("gross_wt").value  = tempobject[0].actual_gross_wt;
            document.getElementById("net_wt").value    = tempobject[0].actual_net_wt;
			document.getElementById("actual_net_wt").value    = tempobject[0].actual_net_wt; */


			}
		}
		xmlhttp.open("GET","/Inward/getctualGrossWt?q=" + inw_id  ,true);
		xmlhttp.send();
}
//======================================================================================
function get_InwardNetwtSerialNo()
{
	document.getElementById("sr_no").value = '';
	document.getElementById("sr_no").max = '';

  var vpname     = document.getElementById('pname').value;
  var ventrytype = document.getElementById('entrytype').value;
  var poid       = document.getElementById('pocmb').value


	if (vpname =="" || ventrytype ==0)
	 {
	  document.getElementById("sr_no").value= '';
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
			document.getElementById("sr_no").value = this.responseText;
			document.getElementById("sr_no").max = this.responseText;
			//(this.responseText);
			}
		}
		xmlhttp.open("GET","/Inward/getInwardNetWtSerialNo?q=" + vpname + "&etype=" + ventrytype + "&poid=" + poid,true);
		xmlhttp.send();
	}
//=====================================================================================================

function convertDate(inputFormat) {
  function pad(s) { return (s < 10) ? '0' + s : s; }
  var d = new Date(inputFormat)
  return [pad(d.getDate()), pad(d.getMonth()+1), d.getFullYear()].join('/')
}
//==========================================================================================================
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

                console.log(poid_array);

				var tempoption       = document.createElement('option');
                tempoption.innerHTML = 'Select';
                tempoption.value     = '';
                x.appendChild(tempoption);

			   counter = 0 ;


				 	for(var ancounter = 0 ; ancounter < po_data.length ; ancounter++)
					  {
			 		     if(parseFloat(poid_array[counter]) == parseFloat(po_data[ancounter].id) )
						    {
								if(status_array[counter] == 'grosswtdone')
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





			//document.getElementById("sr_no").value=this.responseText;
			}
		}
		xmlhttp.open("GET","/Inward/get_inv_porders/?q=" + str.value,true);
		xmlhttp.send();
	}
//==========================================================================================================
function get_InwardSerialNoWt(str)
{
	var vpname     = document.getElementById('pname').value;
    var ventrytype = document.getElementById('entrytype').value;

	document.getElementById("tarerejection").value = '0';
	document.getElementById("tarerejectionhidden").value = '0';

	if (str.value =="" || str.value <=0 || vpname == '' || ventrytype == '')
	 {
	  alert('Please enter valid serial no');
      return;
     }
	 if(window.XMLHttpRequest)
        {
                // code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp=new XMLHttpRequest();
            } else { // code for IE6, IE5
                xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
            }
            xmlhttp.onreadystatechange=function() {
                if (this.readyState==4 && this.status==200) {
			    if(this.responseText !='')
				{
				document.getElementById("tarerejection").value = this.responseText;
				document.getElementById("tarerejectionhidden").value = this.responseText;
				}
				else
				{
				document.getElementById("tarerejection").value = '0';
				document.getElementById("tarerejectionhidden").value = '0';
				}

                }
        }
		xmlhttp.open("GET","/Inward/get_InwardSerialNoWt?q=" + str.value + "&id=" + vpname + "&etype=" + ventrytype , true);
        xmlhttp.send();
}
//============================================================================================================
function get_InwardNetWeight(str)
{
    if(str.value=="")
         {
             return;
         }
    if (window.XMLHttpRequest)
        {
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
            xmlhttp.open("GET","/Inward/GetInwardNetweight?q=" + str.value,true);
            xmlhttp.send();

}

//===========================================================================================================

function showUser() {
//
  var vpname     = document.getElementById('pname').value;
  var poid       = document.getElementById('pocmb').value

  if (vpname =="" || poid == '')
	 {
		document.getElementById("txtHint").innerHTML="";
		return;
     }
  if (window.XMLHttpRequest) {  // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest(); // code for IE6, IE5
  } else {
    xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","/Inward/NetWtdata?q=" + vpname + "&poid=" + poid,true);
  xmlhttp.send();
}
//===========================================================================================================
</script>
