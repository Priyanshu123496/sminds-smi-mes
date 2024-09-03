@extends('layouts.dashboard')
@section('section')
<form method='Post' class="form" name="form" enctype="multipart/form-data">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container">
<center>
    <font size='5px'><b>Wo - गलाय</b></font>
</center>
<div class="row table-responsive" style='width:100%;'>
  <table class="table table-bordered" style='width:100%;border:1px solid #ddd' id="myTable" name='myTable'>
  <thead>
    <tr>
							<th style='width:20%'>WO</th>
							<th style='width:20%'>Composition</th>							
							<th style='width:20%'>Melting Batch No</th>
							<th style='width:5%'>
    </tr>
  </thead>
  <tbody>
  <tbody>
					<?php 
					//Anjali Omkar : 15-05-2023 : SMI-183 : On wo vs galai page display all work orders to be connected to casting number
					$index = 1; 
					
					 foreach($work_orders as $key => $value)
					 	  {
							?>	
							<tr>
							<td>								
							<input value="{{$key }}" type='number' name='w_id<?php echo $index;?>' id='work_id<?php echo $index;?>' class='w_id form-control input-sm' oninput="validwo(this)" style="width:100%;" required readOnly>
							</td>

							<td>
							<input value="{{ $value}}" type='text' name="compo<?php echo $index;?>" id="composition<?php echo $index;?>" class="compo form-control input-sm"  style="width:100%;" required readOnly >
							</td>

							<td>
								
							<input list="sample_no<?php echo $index;?>" name="sample_no<?php echo $index;?>" id="sample<?php echo $index;?>" class='batchno form-control input-sm' style="width:100%;" onfocus="getautobatch(this)" onfocusout='validbatch(this)'  autocomplete="off" required >
								<datalist id="sample_no<?php echo $index;?>" name="sample_no<?php echo $index;?>">

								</datalist>
							</td>		
							
						     </tr>
					<?php 
				$index++;
				} ?>
				<input type="hidden" class='post_row_count' id='post_row_count' name='post_row_count' >
			 </tbody>

  </tbody>      
  </table>    
  
  <div class="form-group">
  <br></br>
  <center>
  <button type="submit" class="btn btn-primary" name="submit" value="view" onclick='return validatewo_galai();'>submit</button>
  </center>			 
  </div>

</form>
@stop
<script>
//====================================================================================================================================	
var validation_batch_array = [];
// function getautobatch(compoobject)
// {
// 	//alert(validation_batch_array.length);
//  	var current_row_no = compoobject.parentNode.parentNode.rowIndex;
//     //alert(current_row_no);
// 	var composition_name = document.getElementById("composition"+current_row_no+"").value;
// 		//alert(composition_name);
// 	if(validation_batch_array.length > 0)
// 	{
// 		validation_batch_array = [];
// 	}

//   var row = $(compoobject).closest('tr');
// 	var lastbatcharray = <?php echo $batch_array;?>;
// 	var findbatch = 0;
// 	var duplibatch = 0;//flag for duplicate batch number not allow
// 	var markup = '';
// 	document.getElementById("sample_no"+current_row_no+"").innerHTML = '';
//    // alert(lastbatcharray.length);
// 	for(var i = 0; i < lastbatcharray.length; i++)
// 	{
// 			//batchlength is a total number of value in batch datalist
// 			var batchlength = document.getElementById("sample_no"+current_row_no+"").options.length;
// 			//if(composition_name == lastbatcharray[i].compo)//matching current composition to all melting record's composition
//         if(composition_name == lastbatcharray[i].Grade)
// 				{
// 				//for loop for not allow duplicate batch number in option value
// 				for(var dupli = 0; dupli < batchlength; dupli++)
// 				{
// 					if(document.getElementById("sample_no"+current_row_no+"").options[dupli].value == lastbatcharray[i].Batch_no)
// 					{
// 						duplibatch = 1;//flag became 1 if batch number already present in previously
// 						break;
// 					}
// 					else
// 					{
// 						duplibatch = 0;//otherwise flag is 0
// 					}
// 				}
// 				if(duplibatch == 0)
// 				{
// 					if(batchlength < 10)//condition for only last 10 record allow in datalist
// 					{
//             //alert(lastbatcharray[i].Batch_No);
//             //alert(lastbatcharray[i].Grade);
// 						validation_batch_array.push(lastbatcharray[i].Batch_no); // change batch no to casting id.
// 						markup +=  '<option value="'+lastbatcharray[i].Batch_no+'" />'; //combined option values
// 						var my_list=document.getElementById("sample_no"+current_row_no+"");//finding id of batch
// 						 my_list.innerHTML = markup;//APPENDING DATA INTO DATALIST OGF BATCH
// 					}

// 				}

// 				findbatch = 1;

// 				//break;
// 			}
// 			else
// 			{
// 				findbatch = 0;
// 			}

// 	}
// 	if(document.getElementById("sample_no"+current_row_no+"").innerHTML == '')
// 	{
// 		alert('No any one batch is present for this composition either choose other composition or add spectro report for this composition');
// 		row.find('.batchno').val('');
// 		row.find('.compo').focus();
// 	}

// }

//============================================================================================================================
function getautobatch(compoobject)
{
  
        //alert(validation_batch_array.length);
        var current_row_no = compoobject.parentNode.parentNode.rowIndex;
    //alert(current_row_no);
        var composition_name = document.getElementById("composition"+current_row_no+"").value;
                //alert(composition_name);
        if(validation_batch_array.length > 0)
        {
                validation_batch_array = [];
        }

  var row = $(compoobject).closest('tr');
        var lastbatcharray = <?php echo json_encode($batch_array);?>;
         console.log(lastbatcharray)
        var findbatch = 0;
        var duplibatch = 0;//flag for duplicate batch number not allow
        var markup = '';
        document.getElementById("sample_no"+current_row_no+"").innerHTML = '';
   // alert(lastbatcharray.length);
        for(var i = 0; i < lastbatcharray.length; i++)
        {
                        //batchlength is a total number of value in batch datalist
                        var batchlength = document.getElementById("sample_no"+current_row_no+"").options.length;
                        //if(composition_name == lastbatcharray[i].compo)//matching current composition to all melting record's composition
        if(composition_name == lastbatcharray[i].Grade)
                                {
                                //for loop for not allow duplicate batch number in option value
                                for(var dupli = 0; dupli < batchlength; dupli++)
                                {
                                        if(document.getElementById("sample_no"+current_row_no+"").options[dupli].value == lastbatcharray[i].Batch_o)
                                        {
                                                duplibatch = 1;//flag became 1 if batch number already present in previously
                                                break;
                                        }
                                        else
                                        {
                                                duplibatch = 0;//otherwise flag is 0
                                        }
                                }
                                if(duplibatch == 0)
                                {
                                        if(batchlength < 21)//condition for only last 10 record allow in datalist
                                        {
            //alert(lastbatcharray[i].Batch_No);
            //alert(lastbatcharray[i].Grade);
                                                validation_batch_array.push(lastbatcharray[i].Batch_No); // change batch no to casting id.
                                                markup +=  '<option value="'+lastbatcharray[i].Batch_No+'" />'; //combined option values
                                                var my_list=document.getElementById("sample_no"+current_row_no+"");//finding id of batch
                                                 my_list.innerHTML = markup;//APPENDING DATA INTO DATALIST OGF BATCH
                                        }

                                }

                                findbatch = 1;

                                //break;
                        }
                        else
                        {
                                findbatch = 0;
                        }

        }
        if(document.getElementById("sample_no"+current_row_no+"").innerHTML == '')
        {
                alert('No any one batch is present for this composition either choose other composition or add spectro report for this composition');
                row.find('.batchno').val('');
                row.find('.compo').focus();
        }

}
//==============================================================================================================================================================
function validbatch(batchobject)
{
	var batchval = batchobject.value;
	var batchid = batchobject.id;
	var batchflag = 0;
	var current_row_no = batchobject.parentNode.parentNode.rowIndex;
    var row = $(batchobject).closest('tr');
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
		$('#'+batchid).val('');
		$('#'+batchid).focus();

	}
}
//================================================================================================================================
function get_melting_batchno(casting_id , index)
{
   var ctrl_id = 'MELTINGBATCH_NO'+ index;

		if(ctrl_id=="" && ctrl_id=="no") 
		{
			document.getElementById(ctrl_id).value = 0;
			return;
		}


		if (window.XMLHttpRequest) {
			// code for IE7+, Firefox, Chrome, Opera, Safari
			xmlhttp=new XMLHttpRequest();
		} else 
		{ // code for IE6, IE5
			xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
		}

		xmlhttp.onreadystatechange=function() {
			if (this.readyState==4 && this.status==200) {
			document.getElementById(ctrl_id).value=this.responseText;
			}
		}
		xmlhttp.open("GET", "/wo_galai/get_melting_batchno?q=" + casting_id ,true);
		xmlhttp.send();
}	
//==============================================================================================================
function validatewo_galai()
	{
	  var index = document.getElementById("myTable").rows.length;

	  var temp =  $(".post_row_count").val(index);

	  var count = 0;
		var nooftextboxes = document.querySelectorAll(".batchno");
		for(var i = 0; i < nooftextboxes.length; i++) {
				if(nooftextboxes[i].value > 0  && nooftextboxes[i].value !='')
					{
					count++;
					}
				}
		//alert(count);   
		if(nooftextboxes.length > 0)  
		{
			if(count < nooftextboxes)
			{
				alert('Please enter a non zero value at least in one textbox.');
				return false;
			}      
		}
		
	}
//================================================================================================================	
</script>