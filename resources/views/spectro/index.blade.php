@extends('shopfloor.Shopfloorhome')
@section('section')



<?php

?>

<!-- spectro data entry -->
<form method="post" action="{{url('/Spectro')}}"   class="form-horizontal" enctype="multipart/form-data" name="form">
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container-fluid">
<center><h1 style="font-size:2.5rem;margin:0px;padding:0px">Spectro Entry </h1></center>
<hr>


<!--------------------------------------------------------------------------------------------------------------------------------------->
<?php if($posted_data <=0) 
                        {
                        
                        ?>
                        <div class='form-group' >
                                <label class="control-label col-sm-5">Batch Type <font color='red'>*</font></label>
                                
                                <div class="col-sm-3" style='text-align:left'>
                                        <select name='batch_type' id='batch_type' class='form-control' required onchange='display_div(this.value);'>
                                                        <option value="current_batch">Add to current batch</option>
                                                        <option value="new_batch">Add to New batch</option>
                                        </select>  
                                </div>
                        </div>

<!--------------------------------------------------------------------------------------------------------------------------------------->

                        <div class='form-group' id = 'batch_no_div'>
                                <label class="control-label col-sm-5">Batch No <font color='red'>*</font></label>
                                
                                <div class="col-sm-3" style='text-align:left'>
                                                <input type='hidden' name='post_status' id='post_status' value='-1' >

                                                <select name='batch_no' id='batch_no1' class='form-control'  onchange='get_composition();'>
                                                <option value="">Select</option>
                                                <?php foreach($batch_nos_data as $key=>$value) { ?>
                                                        <option value="<?php echo $batch_nos_data[$key]->batch_no ;?>"><?php  echo $batch_nos_data[$key]->batch_no ;?></option>
                                                <?php 
                                                } 
                                                ?>
                                                </select>  
                                </div>
                        </div>

                        <div class='form-group' id = 'po_div' >
                                <label class="control-label col-sm-5">P.O. No <font color='red'>*</font></label>                                
                                <div class="col-sm-3" style='text-align:left'>
                                <input type='text'  name="po_no" id="po_no"  class ="form-control input-sm" style='width:100px'>
                                </div>
                        </div>

                        <div class='form-group' id = 'compo_div'>
                                <label class="control-label col-sm-5">Composition <font color='red'>*</font></label>                                
                                <div class="col-sm-3" style='text-align:left'>
                                <input  list="compo" class="composition form-control input-sm" name="compo" id="compo1" style="width:100%"  onchange='validcompo(this)' >
                                        <datalist id="compo" name="compo">

                                        <?php
                                        for($m=0; $m<count($composition); $m++)
                                        {
                                                echo "<option value='".$composition[$m]->compo_name."'>".$composition[$m]->compo_name."</option>";
                                        }

                                        ?>
                                        </datalist>
                                </div>
                        </div>


<!--------------------------------------------------------------------------------------------------------------------------------------->

                        <div class='form-group' >
                                <label class="control-label col-sm-5">Entry Type <font color='red'>*</font></label>
                                
                                <div class="col-sm-3" style='text-align:left'>
                                        <select name='entry_type' id='entry_type' class='form-control' required onchange='display_hide_exceldiv();'>
                                                        <option value="excel">Excel-Unitech</option>
                                                        <option value="excel_smi">Excel-SMI</option>
                                                        <option value="manual">Manual</option>
                                        </select>  
                                </div>
                        </div>
<!--------------------------------------------------------------------------------------------------------------------------------------->


                        <div  class="form-group" id ='excel_div'> 
                        <label class="control-label col-sm-5"> Excel file <font color='red'></font></label>    
                                <div  class="col-sm-3" style='text-align:left'>
                                <input type='file' name='file' id='file1' onchange="validateFile(this);"  />    <!-- accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" -->
                                </div>            
                        </div>

<!--------------------------------------------------------------------------------------------------------------------------------------->

                        <div class='form-group' id='Upload_div'>
                                <label class="control-label col-sm-5"></label>   
                                <div  class="col-sm-3" style='text-align:left'>
                                <input type='submit' id='submit' name='submit' class='btn btn-primary'  value='Upload' onclick='return validateUpload();' >&nbsp;
                                <input type='button' id='Cancelbutton' name='Cancelbutton' class='btn btn-danger'  value='Cancel' value='Cancel' onclick='window.location.href="/Spectro"'>
                                </div>
                        </div>

<!--------------------------------------------------------------------------------------------------------------------------------------->
<?php    } 
        else
         {
                 
                                if($batch_type == 'current_batch')
                                {
                                        $text = "Add to current batch";
                                }
                                else
                                {
                                        $text = "Add to New batch";
                                }   

                                if($entry_type == 'excel_smi')
                                {
                                        $entry_type_text = "Excel-SMI";
                                }
                                else if($entry_type == 'excel')
                                {
                                        $entry_type_text = "Excel-Unitech";
                                }   
                                else
                                {
                                        $entry_type_text = "Manual";   
                                }
                        
                        ?>

                        <div  class="form-group" >
                        <label for="" class='col-form-label col-sm-6' style='text-align:right'>Batch Type <font style='color:red'>*</font></label>    
                                <div class="col-sm-3" style='text-align:left'>
                        <input type='hidden' name="batch_type" id="batch_type" value='{{ $batch_type }}' />       
                        <input type='text' readOnly name="batch_type_text" id="batch_type_text" value='{{ $text }}' class ="form-control input-sm" style='width:150px'>
                        </div></div>

                        <div  class="form-group" >
                        <label for="" class='col-form-label col-sm-6' style='text-align:right'>Batch No <font style='color:red'>*</font></label>    
                                <div class="col-sm-3" style='text-align:left'>
                                <input type='hidden' name='post_status' id='post_status' value='1' > 
                        <input type='text' readOnly name="batch_no" id="batch_no1" value='{{ $batch_no }}' class ="form-control input-sm" style='width:100px'>
                        </div></div>

                        <div  class="form-group" >
                        <label for="" class='col-form-label col-sm-6' style='text-align:right'>Entry Type <font style='color:red'>*</font></label>    
                                <div class="col-sm-3" style='text-align:left'>
                                <input type='hidden' name="entry_type" id="entry_type" value='{{ $entry_type }}' />    
                        <input type='text' readOnly name="entry_type_text" id="entry_type_text" value='{{ $entry_type_text }}' class ="form-control input-sm" style='width:100px'>
                        </div></div>
        


<?php } ?>
</div>



<!--------------------------------------------------------------------------------------------------------------------------------------->


<div id='data' class='container-fluid'>

</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->


<div id='manual_data_div' style='display:none'>
<?php        
        $table_elements_array = array("Sn" , "Pb" , "Zn" , "Ni" , "Fe" , "P" , "Al" , "Mn" , "Bi" , "Si" , "As" , "S" , "Cu" );
        $total_elements       = count($table_elements_array);
        echo '<table class="table table-bordered table-condensed" cellpadding="7" cellspacing="0">';
        echo '<thead><tr>';  
        echo '<th>Sample No manual</th>';
                foreach($table_elements_array as $x) 
                {
                
                        echo '<th>';
                        echo  $x ;
                        echo "</th>";
                

                }    

        echo '</tr></thead>';
      
        

        echo '<tbody><tr>';

        echo '<td>';
        ?>
        <select name="manual_entry_sampleno" id="manual_entry_sampleno" class='form-control input-sm'>

        </select>
        <?php
        echo '</td>';

        for($i = 0 ; $i < $total_elements ; $i++)
                {
                        echo '<td>'; ?>
                        <input type='number'  name='elements[<?php echo $table_elements_array[$i];?>]' step='any' oninput="return validateFloatInput_xls(this);" class ="form-control input-sm elements" style='padding-left:0px;'/>       
                        <?php
                        echo '</td>';
                        
                }

        echo '</tr></tbody>';
        echo '</table>';
?>
<input type='submit' name='submit' id='submit' value='Save Manual Entry' class='btn btn-primary' />
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->


<!--start  -->

<div id='demo'>
<?php

if($posted_data > 0)
{
    
        $table_elements_array = array("SN" , "PB" , "ZN" , "NI" , "FE" , "P" , "AL" , "MN" , "BI" , "SI" , "AS" , "S" , "CU" );


        if($data_found==1)
        {
            echo '<table class="table table-bordered table-condensed" cellpadding="7" cellspacing="0">';
            echo '<thead><tr>';  
            echo '<th>Sample No</th>';
                    foreach($final_array  as $x => $x_value) 
                    {
                        if(in_array(strtoupper($x), $table_elements_array))    
                           {
                                echo '<th>';
                                echo  $x ;
                                echo "</th>";
                           } 
           
                    }    

            echo '</tr></thead>';

            echo '<tbody><tr>';
            echo '<td>'
                ?>
            <select style='width:95%' name="new_sample_no" id="new_sample_no"  class ="form-control input-sm" >
               
                  <option value="<?php echo $next_sample;?>"><?php echo $next_sample;?></option>
                       
                  <?php
                      if(count($spectro_testing_data) > 0)
                      {
                      
                          $batch_spectro_testing_entry_data = DB::table('spectro_report')
                                                  ->where('batch_no', $batch_no) 
                                                  ->orderby('Spectro_id', 'desc')
                                                  ->get(); 
                         
                          foreach($batch_spectro_testing_entry_data as $ckey => $cvalue)
                              {
                              ?>
                              <option value="<?php echo $batch_spectro_testing_entry_data[$ckey]->sample_no;?>"><?php  echo $batch_spectro_testing_entry_data[$ckey]->sample_no;?></option>                                           
                              <?php
                              }
                      }           
            
                ?>
            </select>
            <?php
                    echo '</td>';
                    foreach($final_array  as $x => $x_value) 
                    {
                        if(in_array(strtoupper($x), $table_elements_array)) 
                        {
                            echo '<td>';
                                        $position = strpos($x_value,"<");
                                        if($position == '0')
                                        {
                                                $final_x_value = str_replace("<","-",$x_value);
                                        }
                                        else
                                        {
                                                $final_x_value = $x_value;
                                        }
                                        ?>
                                        <input type='number'  name='elements[<?php echo $x;?>]' step='any' value='<?php echo $final_x_value ; ?>' oninput="return validateFloatInput_xls(this);" class ="form-control input-sm elements" style='padding-left:0px;'/>     
                                        
                            <?php
                            echo "</td>";
                                        }
                                        // else
                                        // {
                                        //     if($position == '0')
                                        //     {
                                        //         $final_x_value = str_replace("<","-",$x_value);
                                        //     }
                                        //     else
                                        //     {
                                        //         $final_x_value = $x_value;
                                        //     }
                                        //     ?>
                                        <!-- <input type='number' name='elements[<?php //echo $x;?>]' step='any' value='<?php //echo $final_x_value ; ?>' style='visibility:hidden'/> -->
                                        <?php     
                                        // }
                    }   
       
  

        echo '</tr></tbody>';
        echo '</table><br>';
        ?>

        <div class='form-group py-2' style='justify-content:flex-start;'>
    
        <input type='submit' id='submit' name='submit' class='btn btn-primary'  value='Save' >&nbsp;
        <input type='button' id='Cancelbutton' name='Cancelbutton' class='btn btn-danger'  value='Cancel' onclick='window.location.href="/Spectro"'>
        </div>

        <?php
        }
        else
        {
            ?>
            <p style='text-align:center'>No data found</p>
            <div class='form-group py-2' style='text-align:center'>     
                <input type='button' id='Cancelbutton' name='Cancelbutton' class='btn btn-danger'  value='Cancel' onclick='window.location.href="/Spectro"'>
            </div>
            <?php
        }
}

?>
</div>


<!--end  -->




<script>
//==================================================================================================================
document.addEventListener("DOMContentLoaded", function() {
    var batch_type = document.getElementById('batch_type').value;
    display_div(batch_type);

    
          get_composition();
        
   
});

//===================================================================================================================
function display_hide_exceldiv()
{

        var entry_type = document.getElementById('entry_type').value;
        var batch_type   = document.getElementById('batch_type').value;


        if(entry_type == 'manual')
        {
                document.getElementById('excel_div').style.display = 'none';
                document.getElementById('Upload_div').style.display    = 'none'; 
                document.getElementById('manual_data_div').style.display    = 'block'; 
                //========================================================================================================
                if(batch_type == 'current_batch')
                {
                        var batch_no   = document.getElementById('batch_no1').value;

                        if (window.XMLHttpRequest) {
                        // code for IE7+, Firefox, Chrome, Opera, Safari
                        xmlhttp=new XMLHttpRequest();
                        } else { // code for IE6, IE5
                        xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
                        }
                        xmlhttp.onreadystatechange=function() {
                        if (this.readyState==4 && this.status==200) {
                                //alert(this.responseText);
                                //=========================================================================================

                                var responseArray = JSON.parse(this.responseText);
                                var selectTag = document.getElementById('manual_entry_sampleno');
                                
                                // Clear existing options
                                selectTag.innerHTML = '';

                                // Append new options
                                responseArray.forEach(function(sampleNo) {
                                        var option = document.createElement('option');
                                        option.value = sampleNo;
                                        option.text = sampleNo;
                                        selectTag.appendChild(option);
                                });

                                // Select the last option
                                if (selectTag.options.length > 0) {
                                        selectTag.options[selectTag.options.length - 1].selected = true;
                                }

                                //==========================================================================================
                        }
                        }
                        xmlhttp.open("GET", "Spectro/get_sample_no?q=" + batch_no ,true);
                        xmlhttp.send();

                }
                else
                {
                       
                        var selectTag = document.getElementById('manual_entry_sampleno');
                                
                                // Clear existing options
                                selectTag.innerHTML = '';

                                // Append new options
                               
                                        var option = document.createElement('option');
                                        option.value = 'A';
                                        option.text = 'A';
                                        selectTag.appendChild(option);
                                 
                }
        


        //=========================================================================================================
        }
        else
        {
        document.getElementById('excel_div').style.display = 'block';
        document.getElementById('Upload_div').style.display    = 'block';
        document.getElementById('manual_data_div').style.display    = 'none';
        }

}

//===================================================================================================================  

function display_div(batch_type)
{
        
        var post_status = document.getElementById('post_status').value ;

        if(post_status <= 0)
        {
                document.getElementById('data').innerHTML = '';
                if(batch_type == 'current_batch')
                {
                        document.getElementById('po_div').style.display = 'none';
                        document.getElementById('compo_div').style.display = 'none';     
                        document.getElementById('batch_no_div').style.display = 'block';
                }
                else
                {
                        document.getElementById('po_div').style.display = 'block';
                        document.getElementById('compo_div').style.display = 'block';     
                        document.getElementById('batch_no_div').style.display = 'none'; 
                }  
        }
        

}

//=======================================================================================================================

function get_composition()
{
        var batch_type = document.getElementById('batch_type').value;
        var batch_no = document.getElementById('batch_no1').value ;      //batchnoobj.value;
        var post_status = document.getElementById('post_status').value ; // ' id='post_status' value='1' > link_to_tc
        var entry_type = document.getElementById('entry_type').value;
        
        

        //alert(batch_type + " " +  batch_no + " " + post_status);


                if(batch_no == '' )
                {
                return;
                }
                else
                {
                        if (window.XMLHttpRequest)
                        {
                        // code for IE7+, Firefox, Chrome, Opera, Safari
                        xmlhttp=new XMLHttpRequest();
                        } else 
                        { // code for IE6, IE5
                                xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
                        }
                        xmlhttp.onreadystatechange=function() {
                                if (this.readyState==4 && this.status==200) {	
                                        //alert(this.responseText);	
                                        document.getElementById('data').innerHTML = this.responseText;	
                                        if(entry_type == 'manual')
                                        {
                                                display_hide_exceldiv();
                                        }
                                        if(post_status > 0)
                                        {
                                                document.getElementById('link_to_tc').style.display = 'none';
                                        }	
                                }
                        }
                        xmlhttp.open("GET", "Spectro/get_composition?q=" + batch_no ,true);
                        xmlhttp.send();
                }
        
	


}        
//================================================================================================================
function validateFile(input) {
    const allowedExtensions = /(\.xls|\.xlsx)$/i;

    if (!allowedExtensions.exec(input.value)) {
        alert('Please upload file having extensions .xls or .xlsx only.');
        input.value = '';
        return false;
    }
}

//====================================================================================
function validateUpload()
{
    var fileinput    = document.getElementById('file1').value;
   
    var batch_type   = document.getElementById('batch_type').value; 

    var entry_type   = document.getElementById('entry_type').value;

    if(batch_type == 'current_batch')
    {
       
        var batch_no     = document.getElementById('batch_no1').value;
        if(batch_no == '')
        {
                alert("Please select batch no.");
                return false;
        }
        else if(fileinput == '' && entry_type !='manual' )
        {
                alert("Please upload excel file.");
                return false;
        }
        else
        {
                return true;
        }  
    }
    else
    {
        var vpo_no =  document.getElementById('po_no').value; 
        var vcompo = document.getElementById('compo1').value; 

        if(vpo_no.trim() == '')
                {
                  alert('Please enter po number');
                  return false;
                }
        else if(vcompo.trim() == '')        
                {
                  alert('Please enter composition');
                  return false;
                }
        else if(fileinput == '' && entry_type !='manual')
        {
                alert("Please upload excel file.");
                return false;
        }
        else
        {
                return true;
        }  


    }
   
 }    

//====================================================================================
//Anjali Omkar : 23-05-2023 :Script to add A-Z alphabets in sample number dropdown

window.onload = function(){    
        
const selectHtmlElement = document.querySelector("#sample_no");

const alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";

for(let letter of alphabet ){
  let optionHtmlElement = document.createElement("option");
  optionHtmlElement.value = letter;
  optionHtmlElement.textContent = letter;
  selectHtmlElement.appendChild(optionHtmlElement);
}

}  

//====================================================================================

var validation_batch_array = [];
function selectbatch(x)
{
  var Crucible_id = x.value;
  var meltingarray = <?php echo $Crucible_id?>;
  var markup ='';

  if(validation_batch_array.length > 0)
	{
		validation_batch_array = [];
	}
  document.getElementById("sample_no").innerHTML = '';
  $('#sample').val('');
  for (var i=0; i<meltingarray.length; i++)
  {
    if(meltingarray[i].Crucible_No == Crucible_id)
    {
      // 28-05-2019 Priyanshsu : only one batch is added in the the list. All the batches with spectro status no must be added
    //  alert (meltingarray[i].Batch_No);
      validation_batch_array.push(meltingarray[i].Batch_No);
      markup += '<option>'+ meltingarray[i].Batch_No +'</option>';
      var my_list=document.getElementById("sample_no");//finding id of batch
       my_list.innerHTML = markup;//APPENDING DATA INTO DATALIST OF BATCH
    }
  }
  if(document.getElementById("sample_no").innerHTML == '')
{
  alert('No batch is present for this crucible  either choose other crucible  or add melting record for this crucible');
  $('#sample').val('');
  $('#crucible').focus();
}
}
</script>
<script>

 //=============================================================================================       
function validcompo()
{
  	var compo = document.getElementById('compo1').value;
  	var compoflag = 0;
        var compoarray = <?php echo json_encode($composition);?>;
  	for(var i=0; i < compoarray.length; i++)
  	{
  		if(compo == compoarray[i].compo_name)
  		{
  			compoflag = 1;
  			break;
  		}
  		else
  		{
  				compoflag = 0;
  		}
  	}
  	if(compoflag == 0 && compo != '')
  	{
  		alert('Please select valid composition');
  		$('#composition').val('');
  		$('#composition').focus();

  	}
        else
        {//
                if (window.XMLHttpRequest) 
                {
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
                } else { // code for IE6, IE5
                        xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
                }
                xmlhttp.onreadystatechange=function() {
                        if (this.readyState==4 && this.status==200) {	
                               // alert(this.responseText);		
                                document.getElementById('data').innerHTML = this.responseText;	
                        }
                }
                xmlhttp.open("GET", "Spectro/get_composition_data?q=" + compo ,true);
                xmlhttp.send();

        }//

}

//======================================================================================================

function validbatch()
{
	var batchval = document.getElementById('sample').value;
	var batchflag = 0;
  //alert(batchval);
	for(var i=0; i < validation_batch_array.length; i++)
	{
		if(batchval == validation_batch_array[i])
		{

			batchflag = 1;
			break;
		}
		else
		{
				batchflag = 0;
		}
	}
	if(batchflag == 0 && batchval != '')
	{
		alert('Please select valid batch no');
		$('#sample').val('');
		$('#sample').focus();

	}
}

//============================================================================================
function check_onlyOne_tbchk(checkbox) {

        var ctrlname   = checkbox.name;
        var checkboxes = document.getElementsByName(ctrlname);
        checkboxes.forEach((item) => {     
            if (item !== checkbox) item.checked = false
            
        })

}
//============================================================================================
function validate_checkbox()
{
    var chkcountern1 = 0;    

    // fetch selected coil to get coil width
    var checkboxs = document.getElementsByClassName("checkrecord");  
                for(var i=0,l=checkboxs.length;i<l;i++)
                {
                   if(checkboxs[i].checked)
                     {
                        chkcountern1++;                                             
                     }                 
                }
     if(chkcountern1 <= 0)
       {
        alert("Please check at least one checkbox");
        return false;
       }           
}
//============================================================================================

</script>

@stop
@section('js')
@endsection