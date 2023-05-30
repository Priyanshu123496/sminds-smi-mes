@extends('shopfloor.shopfloorhome')
@section('section')

<style>
 /* styles for browsers larger than and equal to 768px; */
@media (min-width: 768px)
 {
      form {
               text-align:left;
               margin: 0 auto;
               width:610px;
               min-height:2000px;


               }
               #mytable {
               width:300px;
               }

      input[type="text"]{

         margin-top:10px;
      }

}

/* styles for browsers less than 768px; */
@media (max-width: 767px)
{
  form {
      text-align:left;
      margin: 0 auto;
      width:auto;
      min-height:2000px;


   }

      #mytable{
      width:auto;
      }

}
</style>

<?php

?>

<!-- spectro data entry -->
<form method="post" action="{{url('/Spectro')}}"   class="form-horizontal" name="form">
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container-fluid">
<center><h1 style="font-size:2.5rem;margin:0px;padding:0px">Spectro Entry </h1></center>
<hr>

<div class='form-group' >
        <label class="control-label col-sm-3">Batch No</label>
        
        <div class="col-sm-9" style='text-align:left'>
		    <select name='batch_no' id='batch_no' class='form-control' required>
          <option value="">Select</option>
          <?php foreach($batch_nos_data as $key=>$value) { ?>
                <option value="<?php echo $batch_nos_data[$key]->batch_no ;?>"><?php  echo $batch_nos_data[$key]->batch_no ;?></option>
          <?php 
          } 
          ?>
        </select>  
        </div>
</div>

<div class='form-group' >
        <label class="control-label col-sm-3">Sample No</label>
        
        <div class="col-sm-9" style='text-align:left'>
        <select name='sample_no' id='sample_no' class='form-control' required>
          <option value="">Select</option>
        </select> 
		    
        </div>
</div>

<div class='form-group' >
        <label class="control-label col-sm-3">Date</label>
        
        <div class="col-sm-9" style='text-align:left'>
		<input type="date" name="date_s" id="date_s" autocomplete="off"  class='form-control' required>
        </div>
</div>

<div class='form-group' >
        <label class="control-label col-sm-3">Composition</label>
        
        <div class="col-sm-9" style='text-align:left'>
		<input list="compo" name="compo" id="composition" class='form-control' onchange='validcompo()' autocomplete="off" required>
      	<datalist id='compo' name='compo'>
        @foreach($composition as $compo)
        <option value='{{$compo->compo_name}}'>{{$compo->compo_name}}</option>
        @endforeach
      </datalist>
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">Sn</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="Sn" name="Sn" value='0' class='form-control' autocomplete="off" >
        </div>
</div>

<div class='form-group' >
        <label class="control-label col-sm-3">Pb</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="Pb" name="Pb" value='0' class='form-control' autocomplete="off" >
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">Zn</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="Zn" name="Zn" value='0' class='form-control' autocomplete="off" >
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">Ni</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="Ni" name="Ni" value='0'  class='form-control' autocomplete="off" >
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">Fe</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="Fe" name="Fe" value='0' class='form-control' autocomplete="off" >
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">P</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="P" name="P"  value='0'  class='form-control' autocomplete="off" >
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">Al</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="Al" name="Al" value='0'  class='form-control' autocomplete="off" >
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">Mn</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="Mn" name="Mn" value='0' class='form-control' autocomplete="off" >
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">Bi</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="Bi" name="Bi" value='0' class='form-control' autocomplete="off" >
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">Si</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="Si" name="Si" value='0' class='form-control' autocomplete="off" >
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">As</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="As" name="As" value='0' class='form-control' autocomplete="off">
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">S</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="S" name="S" value='0' class='form-control' autocomplete="off">
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3">Cu</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="0.0001" id="Cu" name="Cu"  value='0' class='form-control' autocomplete="off">
        </div>
</div>


<div class='form-group' >
        <label class="control-label col-sm-3"></label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="submit" id="submit" name="submit" class="btn btn-primary"  value="Submit">
        </div>
</div>






</div>


@stop
@section('js')




@endsection

<script>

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
function validcompo()
{
  	var compo = document.getElementById('composition').value;
  	var compoflag = 0;
    var compoarray = <?php echo$composition;?>;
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

}
</script>
<script>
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
</script>
