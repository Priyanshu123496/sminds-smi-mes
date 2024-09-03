@extends('shopfloor.Shopfloorhome')
@section('section')
<!-- linking batch name with work order -->
<form method="post" action="{{url('/wo_galai')}}" class="form" name="form" enctype="multipart/form-data">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container">
<center>
    <font size='5px'><b>Wo - गलाय</b></font>
</center>

<?php
//print_r($no_batch_nos_data); echo '<br>';
 $NULL_COUNTER = 0;
?>
<br>
<fieldset>
<center>
  <?php if($NULL_COUNTER > 0) //anjali omkar:17-05-2023: If last 10 melting batch numbers are connected to specto then only wo vs galai table will be shown.
		{
  		  echo '<h3>Following batch nos are linked with spectro report !</h3><br>';
		  $counter = count($no_batch_nos_data);

		  foreach($no_batch_nos_data as $key=>$value)
		  {
			if($no_batch_nos_data[$key]->SPBATCHNO <= 0)
			  {
					echo '<font style="font-size:14px;font-weight:bold">'.$no_batch_nos_data[$key]->MeltingBatchNo.'</font>';

					if($counter > 1)
					{
						echo ' , ';
					}

			  }

			  $counter--;

		  }
		?>

  <?php }
		else
		{
  ?>

  <?php if(count($work_orders) > 0) { ?>
  <div class="row table-responsive" style='width:100%;'>
  <table class="table table-bordered" style='width:100%;border:1px solid #ddd' id="myTable" name='myTable'>
  <thead>
    <tr>
							<th style='width:20%'>WO</th>
							<th style='width:20%'>Composition</th>
							<th style='width:20%'>Melting Batch No</th>
						
							<th style='width:5%'>
							<!-- Commented by Anjali Omkar : Only work orders from query output will be displayed -->
							<!-- <input type="button" id="btnAdd" class="btn btn-success" onClick="insertRow()" value="+"></input> -->
							</th>
	 </tr>
	         </thead>

			 <tbody>
					<?php
					//Anjali Omkar : 15-05-2023 : SMI-183 : On wo vs galai page display all work orders to be connected to casting number
					$index = 1;
					 foreach($work_orders as $work_order)
					 	  {
							?>
							<tr>
							<td>
							<input value="{{ $work_order->id }}" type='number' name='w_id<?php echo $index;?>' id='work_id<?php echo $index;?>' class='w_id form-control input-sm' oninput="validwo(this)" style="width:100%;" required readOnly>
							</td>

							<td>
							<input value="{{ $work_order->Composition}}" type='text' name="compo<?php echo $index;?>" id="composition<?php echo $index;?>" class="compo form-control input-sm"  style="width:100%;" required readOnly >
							</td>

							<td>
							<input list="sample_no<?php echo $index;?>" name="sample_no<?php echo $index;?>" id="sample<?php echo $index;?>" class='batchno form-control input-sm' style="width:100%;" onfocus="getautobatch(this)" onfocusout='validbatch(this)'  autocomplete="off" >
								<datalist id="sample_no<?php echo $index;?>" name="sample_no<?php echo $index;?>">

								</datalist>
							</td>
							
						     </tr>
					<?php
				$index++;
				} ?>
			 </tbody>

			<!-- Old code commented by Anjali Omkar -->
	        <!--  <tbody>
						 @php
						 $index = 1;
						 @endphp
						 <tr>
							 <td>
								 <input list='w_id<?php //echo $index;?>' name='w_id<?php //echo $index;?>' id='work_id<?php //echo $index;?>' class='w_id form-control input-sm' onchange="validwo(this)" style="width:100%;" required>
								 <datalist name="w_id<?php //echo $index;?>"  id="w_id<?php //echo $index;?>" style="width:100%;">
						 		 @foreach($work_orders as $work_order)
								 <option value="{{ $work_order->id }}">{{ $work_order->id % 1000 }}</option>
								 @endforeach
							 </datalist>
						 </td>
							 <td>
			 					<input list="compo<?php //echo $index;?>" name="compo<?php //echo $index;?>" id="composition<?php //echo $index;?>" class="compo form-control input-sm" onchange="getautobatch(this)" style="width:100%;" required readOnly>
			 					<datalist name='compo<?php //echo $index;?>' id='compo<?php //echo$index;?>'>
			 					@foreach($work_order_composition as $work_order)
			 					<option value='{{$work_order->Composition}}'>{{$work_order->Composition}}</option>
			 					@endforeach
			 					</datalist>
								<input type='hidden' name='post_w_id<?php//echo$index;?>' id='post_w_id<?php //echo$index;?>' class='post_w_id'>
			 				</td>
							<td>
								<input list="sample_no<?php //echo$index;?>" name="sample_no<?php //echo$index;?>" id="sample<?php //echo$index;?>" class='batchno form-control input-sm' style="width:100%;" onfocusout='validbatch(this)' autocomplete="off" required>
								<datalist id="sample_no<?php //echo$index;?>" name="sample_no<?php //echo$index;?>" class='batchno'>

								</datalist>
							</td>
							<td>
							  old code commented by anjali omkar:24/01/2021: jira task 46
	              <input type='hidden' class='post_row_count' id='post_row_count<?php //echo"[".$index."]";?>' name='post_row_count<?php // echo"[".$index."]";?>' value=''>
	            </td>
						 </tr>
	          </tbody> -->
						</table>
						<!-- // code added by anjali omkar:24/01/2021: jira task 46 starts here  -->
						<input type="hidden" class='post_row_count' id='post_row_count' name='post_row_count' value=''>
						<!-- // code added by anjali omkar:24/01/2021: jira task 46 ends here  -->


						<div class="form-group">
						  <label class="col-md-4 control-label"></label>
						  <div class="col-md-4">	<br><br>
							<button type="submit" class="btn btn-primary" name="submit" value="view" onclick='return validatewo_galai();'>submit</button>
						  </div>
						</div>
	            </div>
			<?php }
			else {
			?>
			<h1>No Records Found!</h1>
			<?php }

			}?>
			</center>
	</form>
</div>
<br>
<br>
@endsection
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
<script>
//=====================================================================================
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
		xmlhttp.open("GET", "wo_galai/get_melting_batchno?q=" + casting_id ,true);
		xmlhttp.send();
}

//======================================================================================
//function added by Anjali Omkar0:15/05/2023:
//check if at least one checkbox is checked if del button is clicked
function validateCheckbox_selection()
{



        var chkcountern1 = 0;
        var checkboxs=document.getElementsByClassName("chklistdel");
        //alert(checkboxs.length);

        for(var i=0,l=checkboxs.length;i<l;i++)
          {
                      if(checkboxs[i].checked)
                      {
                        chkcountern1++;

                      }
          }
        if(chkcountern1 <=0)
          {
            alert("Please check at least one checkbox at to delete a sales order");
            return false;
          }
       else
          {
            let text = "Are you sure  ?";
            if (confirm(text) == true)
                {
                  return true;
                }
            else{
                  return false;
                }
          }


}
</script>
<script>
//=========================================================================

//Anjali Omkar : 14-08-2023
function validatewo_galai()
	{
	  var index = document.getElementById("myTable").rows.length;

	  var temp =  $(".post_row_count").val(index);

	  var count = 0;
		var nooftextboxes = document.querySelectorAll(".batchno");
		for(var i = 0; i < nooftextboxes.length; i++) {
				if(nooftextboxes[i].value > 0 )
					{
					count++;
					}
				}
		//alert(count);
		if(nooftextboxes.length > 0)
		{
			if(count <=  0)
			{
				alert('Please enter a non zero value at least in one textbox.');
				return false;
			}
		}
		/* else
		{
			return true;
		} */

	  //alert(index);
	}

//============================================================================================
function showUser(str)
{
  if (str.value=="") {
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
  xmlhttp.open("GET","wo_galai/batch?q="+str.value,true);
  xmlhttp.send();
}
//====================================================================================================
</script>

<script>

    var item_array = <?php echo $work_order_composition;?>;
	var wo_array   = <?php echo $work_orders;?>;

	function insertRow()
    {
      flag_sub = 0;
      var index = document.getElementById("myTable").rows.length;
      var x     = document.getElementById("myTable").rows[index - 1].cells;
      var row   = $(x).closest('tr');

	  $(".post_row_count").val(index);
			if(index > 1 && (row.find('.w_id').val() == ''))
      {
        alert('Please select Work Order Number');
        $(row.find('.w_id')).focus();
      }
		 else if(index > 1 && (row.find('.compo').val() == ''))
     {
       alert('Please select Composition');
       $(row.find('.compo')).focus();
     }
     else if(index > 1 && (row.find('.batchno').val() == ''))
     {
       alert('Please enter Batch No');
       $(row.find('.batchno')).focus();
     }
     else
     {
      	var markup = "<tr class='success'><td><input onfocus='this.select();' list='w_id"+index+"' name='w_id"+index+"' id='work_id"+index+"' style='width:100%' class='w_id form-control input-sm' onchange='validwo(this);' autofocus required><datalist id='w_id"+index+"' name='w_id"+index+"'>";

		  for(i = 0; i < wo_array.length; i++)
         {
		  var wo = wo_array[i].id;
          markup += "<option value="+wo+">"+ wo_array[i].id % 1000 +"</option>";
         }
         markup += "</select></td><input type='hidden' name='post_w_id"+index+"' id='post_w_id"+index+"' class='post_w_id'><td><input onfocus='this.select();' list='compo"+index+"' name='compo"+index+"' id='composition"+index+"' style='width:100%' class='compo form-control input-sm' onchange='getautobatch(this)' autofocus required><datalist id='compo"+index+"' name='compo"+index+"'>";
          for(i = 0; i < item_array.length; i++)
         {
          markup += "<option>"+ item_array[i].Composition +"</option>";
         }
         markup += "</select></td><td><input  list='sample_no"+index+"' onfocus='this.select();' class='batchno form-control input-sm' name='sample_no"+index+"' id='sample"+index+"' style='width:100%;'  required/><datalist name='sample_no"+index+"' id='sample_no"+index+"'></datalist></td>";
				 markup += "<td><input type='hidden' class='post_row_count' id='post_row_count["+index+"]' name='post_row_count["+index+"]' value=''><input type='button' class='btn-danger btn-xs' id='btndel'  onClick='deleteRow(this)' value='X'></input></td></tr>";
         //document.getElementById('partydis').innerHTML = partydis;
         $("#myTable tbody").append(markup);
         index++;

     }

    }
</script>
<script>
function deleteRow(x)
{
        var index = document.getElementById("myTable").rows.length;
        var current_row_no = x.parentNode.parentNode.rowIndex;
        var row = $(x).closest('tr');
      	for(var i = current_row_no;i < index; i++)
        {
          //alert(i);
          var j=i+1;
          var row_no = document.getElementById("myTable").rows[i].cells;
          var current_tr = $(row_no).closest('tr');
          if(j < index)
          {
            //transfering the next row data into current row
            var nxt_row_no = document.getElementById("myTable").rows[j].cells;
            var nxt_tr = $(nxt_row_no).closest('tr');
            current_tr.find('.w_id').val(nxt_tr.find('.w_id').val());
            current_tr.find('.compo').val(nxt_tr.find('.compo').val());
            current_tr.find('.batchno').val(nxt_tr.find('.batchno').val());
						current_tr.find('.post_w_id').val(nxt_tr.find('.post_w_id').val());
					//	current_tr.find('.post_row_count').val(nxt_tr.find('.post_row_count').val());
         }
      }
        //deleting last row
        var last_row_no = document.getElementById("myTable").rows[index - 1].cells;
        var last_tr = $(last_row_no).closest('tr');
        last_tr.remove();

}
</script>
<script>
function validwo(woobject)
{
	var wono = woobject.value;
	var woid = woobject.id;
	var woflag = 0;
	var current_row_no = woobject.parentNode.parentNode.rowIndex;
   var table_length = document.getElementById("myTable").rows.length;
  var row = $(woobject).closest('tr');
  for (var i = 1; i < table_length; i++)
   {
     var other_cells = document.getElementById("myTable").rows[i].cells;
      var other_rows = $(other_cells).closest('tr');
   //alert(row.find('.modelcode').val());
     if(row.index() != other_rows.index())
   {
    // alert(other_rows.find('.post_modelcodeid').val());
     if(other_rows.find('.post_w_id').val() == wono)
     {

       alert('Work order already exists');
       row.find('.w_id').val('');
       row.find('.w_id').focus();
       row.find('.compo').val('');
       row.find('.batchno').val('');

         exit();
     }
   }
  }
	for(var i=0; i < wo_array.length; i++)
	{
		if(wono == wo_array[i].id)
		{
			$('#'+woid).val(wono % 1000);
			row.find('.post_w_id').val(wono);
			row.find('.compo').val(wo_array[i].Composition);
			//alert(row.find('.post_w_id').val());
			getautobatch(woobject);
			woflag = 1;
			break;
		}
		else
		{
				woflag = 0;
		}
	}
	if(woflag == 0 && wono != '')
	{
		alert('Please select valid Work order number');
		$('#'+woid).val('');
		$('#'+woid).focus();

	}
}


</script>
<script>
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
// 					//if(batchlength < 10)//condition for only last 10 record allow in datalist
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
</script>
<script>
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
</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
