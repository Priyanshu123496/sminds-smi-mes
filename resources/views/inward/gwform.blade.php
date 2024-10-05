<?php 
/* echo $inv_id ; echo '<br>';
echo $poid ; echo '<br>'; echo $dev_id; */

?>
{!! Form::open(['id'=>'frm']) !!}

<input type="hidden" name='inv_id' id ="inv_id" value='<?php echo $inv_id; ?>'>
<input type="hidden" name='poid' id ="poid"  value='<?php echo $poid; ?>'>
<input type="hidden" name='dev_id' id ="dev_id" value='<?php echo $dev_id; ?>'>

<?php error_reporting(0);
 //print_r($sundry_debtor_data);
 ?>

<div class="modal-header">
    <h5 class="modal-title">Add Gross Weight</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
  <font color='red'>* Mandatory Fields</font>


<div class="form-group row required">
    <label for='User Name'  class='col-form-label col-md-5' >Sr_No *</label>  
    <div class="col-md-7">
        <input type="number" step="1" name="sr_no" id="sr_no"  class="form-control input-sm"   autocomplete="off" min="1" required/>  
        <span id="error-srno" class="invalid-feedback"></span>
    </div>
</div>


<div class="form-group row required">
    <label for='User Name'  class='col-form-label col-md-5' >Pcs *</label>  
    <div class="col-md-7">
    <input type="number" step="1" name="pcs"  id='pcs' class="form-control" autocomplete="off" value="0" required  > 
        <span id="error-srno" class="invalid-feedback"></span>
    </div>
</div>


<div class="form-group row required">
    <label for='User Name'  class='col-form-label col-md-5' >Gross WT *</label>  
    <div class="col-md-7">
    <input type="number" step="any"  name="wt" id="wt"  class="form-control"   autocomplete="off"  onclick="weight(this , document.getElementById('deviceid').value);" ><!--   -->
        <span id="error-srno" class="invalid-feedback"></span>
    </div>
</div>




</div>
<div class="modal-footer">   
    <!-- {!! Form::submit("Save",["class"=>"btn btn-primary"])!!} -->
    <button type="button" class="btn btn-primary" name="submit" id="submit" onclick='submit_gwform();'>Save</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>
</form>

<script  type="text/javascript">

 $( document ).ready(function() {   
   getInwardSerialNo(document.getElementById("poid"));
   showUser(document.getElementById("poid"));
   document.getElementById("pcs").focus();
  
   
});

//===================================================================================================
function submit_gwform()
{
      var vinv_id = document.getElementById("inv_id").value;
      var vpoid   = document.getElementById("poid").value;
      var vdevid  = document.getElementById("dev_id").value;

      var vsr_no =  document.getElementById("sr_no").value;
      var vpcs    =   document.getElementById("pcs").value;
      var vwt     =  document.getElementById("wt").value;

      //alert(vinv_id , vpoid , vdevid , vsr_no );

      if (window.XMLHttpRequest) {
          // code for IE7+, Firefox, Chrome, Opera, Safari
          xmlhttp=new XMLHttpRequest();
        } else { // code for IE6, IE5
          xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange=function() {
          if (this.readyState==4 && this.status==200) {

                  $('#modalForm').modal('hide'); 
                  location.reload();
                
          }
        }
        xmlhttp.open("GET","gw_create_post?inv_id="+vinv_id +"&poid="+ vpoid +"&devid="+ vdevid + "&sr_no=" + vsr_no + "&pcs=" +  vpcs + "&wt=" + vwt , true);
        xmlhttp.send();
}
 //==================================================================================================   
function getInwardSerialNo(str)
{
   
	var inwid = document.getElementById("inv_id").value;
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

//=====================================================================================================

function showUser(str) {
	var inwid = document.getElementById("inv_id").value;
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

//===============================================================================================================
//insert_weight_entry(data , deviceid , 'Inward Gw' , vinv_id  , vpoid , 0);
function insert_weight_entry(weight , deviceid , screen_name , vinv_id ,  vpoid , vempty_param )
{
	//alert(weight);
	if (window.XMLHttpRequest)
	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	} 
	else 
	{ // code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}

	xmlhttp.onreadystatechange=function() 
	{
		if (this.readyState==4 && this.status==200)
		{
			alert(this.responseText);
			console.log('data inserted');
		}
	}
	xmlhttp.open("GET","/Inward/insert_weight_entry?weight=" + weight + "&devid=" + deviceid + "&screen=" + screen_name + "&pinv_id=" + vinv_id + "&poid=" + vpoid + "&table_name=" + 'in_pack_lst'  ,true);
	xmlhttp.send();
}  


//===================================================================================================================
function weight(x , deviceid)
{
  var vinv_id = document.getElementById("inv_id").value;
  var vpoid   = document.getElementById("poid").value;

	if(deviceid == 2) //uts_testController - pytnweight_2 function
     {
        $.get('/net_weight/pytn_wht', function(data)
				{
                    
                    //alert(vinv_id);
                    //data = 75;
                    insert_weight_entry(data , deviceid , 'Inward Gw' , vinv_id  , vpoid , 0);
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
        $.get('/casted_weight/pytn_wht', function(data)
							{

                         insert_weight_entry(data , deviceid , 'Inward Gw' , vinv_id  , vpoid , 0);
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
        $.get('/melting/m_index/pytn_wht', function(data)
							{
                insert_weight_entry(data , deviceid , 'Inward Gw' , vinv_id  , vpoid , 0);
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

//==============================================================================================================
 
</script>
@section('js')



    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
