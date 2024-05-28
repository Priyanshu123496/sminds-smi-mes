@include ('shopfloor.Shopfloorhome')


<style>


.col-sm-6  , .col-md-3 , label
{
    margin-top:3%
}



@media (min-width: 768px)
 {
  form {
         text-align:left;
         margin: 0 auto; 
         width:400px;
         min-height:2000px;
        

         }
         #mytable {
         width:300px;
         }



}
</style>


<form method="post"  name="myform" class="form-inline" autocomplete='off'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<div class="container-fluid">
<center>
<font size='5px'><b>Weight Calibration</b></font>
</center>
<div class='container-fluid' >
     <div class='row' >
            <div class='col-sm-6 col-md-3' ><label>Weighing Scale No.<font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-9'>
                  <select class='form-control input-sm' style='width:100%' name='deviceid' id='deviceid'>
                            <option value=''>Select</option>
                           <!--  <option value='1'>1</option> -->
                            <option value='2'>2</option>
                          <!--   <option value='3'>3</option> -->
                            <option value='4'>4</option>
                            <option value='5'>5</option>
                  </select>    
            </div>
     </div>

     <div class='row' >
            <div class='col-sm-6 col-md-3' ><label>Weight On Weighing Scale <font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-9'>
                  <select class='form-control input-sm' style='width:100%' name='weight_on_weighingscale' id='weight_on_weighingscale'>
                            <option value=''>Select</option>
                            <?php
                              foreach($weight_OnWeighingScaleArr as $value)
                                {                                   
                                    ?>
                                    <option value='<?php echo $value;?>'><?php echo $value; ?></option>
                                    <?php
                                }
                            ?>
                  </select>    
            </div>
     </div>


     <div class='row' >
            <div class='col-sm-6 col-md-3' ><label>Weight Before Calibration <font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-9'>
                  <input type='text' class='form-control input-sm' value ='2'  name='weight_beforecalibration' id='weight_beforecalibration' required  style='width:100%' onclick="weight(this , document.getElementById('deviceid').value);"/> 
		   <input type='hidden' value='-1'  name='weight_beforecalibration_senser' id='weight_beforecalibration_senser' />
            </div>
     </div>

     <div class='row' >
            <div class='col-sm-6 col-md-3' ><label>Tare <font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-9'>
                  <input type='text' class='form-control input-sm' value ='3'   name='tare' id='tare' readonly  style='width:100%' /> 
            </div>
     </div>

     <div class='row' >
            <div class='col-sm-6 col-md-3' ><label>Weight After Calibration <font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-9'>
                  <input type='text' class='form-control input-sm' value ='4'  name='weight_aftercalibration' id='weight_aftercalibration' required  style='width:100%'  onclick="weight(this , document.getElementById('deviceid').value);"/> 
                  <input type='hidden' value='-1'  name='weight_aftercalibration_senser' id='weight_aftercalibration_senser' />           
 </div>
     </div>

     <div class='row' >
            <div class='col-sm-6 col-md-3' ></div>
            <div class='col-sm-6 col-md-9'>
            <input type='submit' name='submit1' id='submit1' value='Save' class='btn btn-primary' onclick='return validate_wtcalibration();' />
            </div>
     </div>


</div>

</div>
</form>

<script>

function weight(x , deviceid) // function call for fetching values from relevant python function 
{

  var wt_txtctrl_id = x.id;
   
  if(deviceid == 2) //uts_testController - pytnweight_2 function
     {
        $.get('net_weight/pytn_wht', function(data)
				{
           data = parseFloat(data);
          // alert(data);
                    if(data>250 && data<300)
                        {
                            alert('Overloaded WT');
                            return false;
                        }
                    else if(data == 600)
                        {
                        alert('Weighing machine is Off');
                        return false;
                        }
					else if(data > 655)
						{
						x.value = 0;
					    }
					else
						{
						x.value = data ;
 if(x.id == 'weight_aftercalibration')
{
 document.getElementById("weight_aftercalibration_senser").value = data;
}
else
{
document.getElementById("weight_beforecalibration_senser").value = data;
}
						}
                });                                 


     }
  if(deviceid == 4) //uts_testController - casted_pytnweight_4 function
     {
        $.get('casted_weight/pytn_wht', function(data)
							{
                data = parseFloat(data);
												 if(data>1500 && data<1550)
															 {
															 alert('Overloaded WT');
                               return false;
															 }
															 else if(data == 60000)
															 {
															 alert('Weighing machine is Off');
                               return false;
															 }
															 <!--  // zero value -->
															 else if(data > 65553)
															 {
																	x.value = 0;
															 }
															 else
															 {

																	x.value = data ;
								

															 }

                          });
     }   
  if(deviceid == 5) //uts_testController - pytnweight function
     {
        $.get('melting/m_index/pytn_wht', function(data)
							{
                data = parseFloat(data);
                if(data > 200 && data < 250)
                 {
							        alert('Overloaded WT'); return false;
								 }
								else if(data == 600)
								 {
								    alert('Weighing machine is Off'); return false;
								 }
                                else if(data > 655)
								{
								   x.value = 0;
								}
								else
								{
								  x.value = data ;
								}
                          });
     }   
}

//==================================================================================================

function validate_wtcalibration()
{
 //alert('in');
 var vdeviceid                 = document.getElementById('deviceid').value;
 var vweight_on_weighingscale  = document.getElementById('weight_on_weighingscale').value;
 var vweight_beforecalibration = document.getElementById('weight_beforecalibration').value;
 var vtare                     = document.getElementById('tare').value;
 var vweight_aftercalibration  = document.getElementById('weight_aftercalibration').value;
  if(vdeviceid == '')
    {
        alert('Please select device id.');
        document.getElementById('deviceid').focus();
        return false;
    }
  else if(vweight_on_weighingscale == '')
    {
        alert('Please select weight on weighing scale.');
        document.getElementById('weight_on_weighingscale').focus();
        return false;
    } 
  else if(vweight_beforecalibration == '')  
    {
        alert('Please select weight before calibration.');
        document.getElementById('weight_beforecalibration').focus();
        return false;
    }   
  else if(vtare == '')
    {
        alert('Please enter tare .');
        document.getElementById('tare').focus();
        return false;
    }  
  else if(vweight_aftercalibration == '')  
    {
        alert('Please select weight after calibration.');
        document.getElementById('weight_aftercalibration').focus();
        return false;
    }
  else
    {
        return true;
    }  

}

</script>






























