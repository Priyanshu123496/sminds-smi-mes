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

<!--------------------------------------------------------------------------------------------------------------------------------------->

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


<!--------------------------------------------------------------------------------------------------------------------------------------->


<div class='form-group' >
        <label class="control-label col-sm-3">Sample No</label>
        
        <div class="col-sm-9" style='text-align:left'>
        <select name='sample_no' id='sample_no' class='form-control' required>
          <option value="">Select</option>
        </select> 
		    
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->


<div class='form-group' >
        <label class="control-label col-sm-3">Date</label>
        
        <div class="col-sm-9" style='text-align:left'>
		<input type="date" name="date_s" id="date_s" autocomplete="off"  class='form-control' required>
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->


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


<!--------------------------------------------------------------------------------------------------------------------------------------->


<div class='form-group' >
        <label class="control-label col-sm-3">Silicon (Si)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="Si" name="Si" step="any" class='form-control input-sm' autocomplete="off" style='width:48%;display:inline'>&nbsp;
                <input type="text" readonly='true' id='SiMinMax' class='form-control input-sm' style='width:49%;display:inline'>
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->


<div class='form-group' >
        <label class="control-label col-sm-3">Manganese (Mn)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="Mn" name="Mn" step="any" class='form-control input-sm' style='width:48%;display:inline' autocomplete="off" >&nbsp;
                <input type="text" readonly='true' id='MnMinMax' class='form-control input-sm' style='width:49%;display:inline'>
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->



<div class='form-group' >
        <label class="control-label col-sm-3">Phosphorus (P)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="P" name="P"  step="any"  class='form-control input-sm' autocomplete="off" style='width:49%;display:inline'>&nbsp;
                <input type="text" readonly='true' id='PMinMax' class='form-control input-sm' style='width:48%;display:inline'>
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->



<div class='form-group' >
        <label class="control-label col-sm-3">Nickel (Ni)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="Ni" name="Ni" step="any"  class='form-control input-sm'  autocomplete="off" style='width:49%;display:inline'>&nbsp;
                <input type="text" readonly='true' id='NiMinMax' class='form-control input-sm' style='width:48%;display:inline'>
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->


<div class='form-group' >
        <label class="control-label col-sm-3">copper (Cu)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="Cu" name="Cu"  step="any"  class='form-control input-sm' autocomplete="off" style='width:49%;display:inline'>&nbsp;
                <input type="text" readonly='true' id='CuMinMax' class='form-control input-sm' style='width:48%;display:inline'>
                
        </div>
</div>




<!--------------------------------------------------------------------------------------------------------------------------------------->

<div class='form-group' >
        <label class="control-label col-sm-3">Iron (Fe)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="Fe" name="Fe" step="any" class='form-control input-sm' autocomplete="off" style='width:49%;display:inline' >&nbsp;
                <input type="text" readonly='true' id='FeMinMax' class='form-control input-sm' style='width:48%;display:inline'>
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->


<div class='form-group' >
        <label class="control-label col-sm-3">Lead (Pb)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="Pb" name="Pb" step="any"  class='form-control input-sm' autocomplete="off" style='width:49%;display:inline' >&nbsp;
                <input type="text" readonly='true' id='PbMinMax' class='form-control input-sm' style='width:48%;display:inline'>
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->

<div class='form-group' >
        <label class="control-label col-sm-3">Tin (Sn)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="Sn" name="Sn" step="any" class='form-control input-sm' autocomplete="off" style='width:49%;display:inline' >&nbsp;
                <input type="text" readonly='true' id='SnMinMax' class='form-control input-sm' style='width:48%;display:inline'>
        </div>
</div>

<!--------------------------------------------------------------------------------------------------------------------------------------->

<div class='form-group' >
        <label class="control-label col-sm-3">Zinc (Zn)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="Zn" name="Zn" step="any" class='form-control input-sm' autocomplete="off" style='width:49%;display:inline' >&nbsp;
                <input type="text" readonly='true' id='ZnMinMax' class='form-control input-sm' style='width:48%;display:inline'>
        </div>
</div>

<!--------------------------------------------------------------------------------------------------------------------------------------->

<div class='form-group' >
        <label class="control-label col-sm-3">Arsenic (As)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="As" name="As" step="any" class='form-control input-sm' autocomplete="off" style='width:49%;display:inline' >&nbsp;
                <input type="text" readonly='true' id='AsMinMax' class='form-control input-sm' style='width:48%;display:inline'>
        </div>
</div>

<!--------------------------------------------------------------------------------------------------------------------------------------->


<div class='form-group' >
        <label class="control-label col-sm-3">Alluminium (Al)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="Al" name="Al" step="any"  class='form-control input-sm' autocomplete="off" style='width:49%;display:inline' >&nbsp;
                <input type="text" readonly='true' id='AlMinMax' class='form-control input-sm' style='width:48%;display:inline'>
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->


<div class='form-group' >
        <label class="control-label col-sm-3">Bismuth (Bi)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="Bi" name="Bi" step="any" class='form-control input-sm' autocomplete="off" style='width:49%;display:inline' >&nbsp;
                <input type="text" readonly='true' id='BiMinMax' class='form-control input-sm' style='width:48%;display:inline'>
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->

<div class='form-group' >
        <label class="control-label col-sm-3">Sulfur (S)</label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="number" step="any" id="S" name="S" step="any" class='form-control input-sm' autocomplete="off" style='width:49%;display:inline' >&nbsp;
                <input type="text" readonly='true' id='SMinMax' class='form-control input-sm' style='width:48%;display:inline'>
        </div>
</div>

<!--------------------------------------------------------------------------------------------------------------------------------------->

<div class='form-group' >
        <label class="control-label col-sm-3"></label>        
        <div class="col-sm-9" style='text-align:left'>
		<input type="submit" id="submit" name="submit" class="btn btn-primary"  value="Submit">
        </div>
</div>


<!--------------------------------------------------------------------------------------------------------------------------------------->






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
        else
        {//
                //25-06-2023 : Anjali omkar : bring min max rang of elements on selection of composition
                        if (compo=="" ) 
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
                                if (this.readyState==4 && this.status==200) 
                                {
                                //alert(this.responseText);
                                if(this.responseText != '0')
                                    {
                                     var temp = this.responseText;
                                     var tempobject = JSON.parse(temp);   
                                     
                                     

                                     
                                     if(typeof parseFloat(tempobject[0].simin) == 'number' &&  typeof parseFloat(tempobject[0].simax) == 'number')
                                     {
                                        document.getElementById("Si").min = parseFloat(tempobject[0].simin);
                                        document.getElementById("Si").max = parseFloat(tempobject[0].simax);                                        
                                     }
                                     else
                                     {
                                        document.getElementById("Si").min = 0;
                                        document.getElementById("Si").max = 0;   
                                     }
                                    
                                     document.getElementById("SiMinMax").value = tempobject[0].simin + '-' +tempobject[0].simax;
                                    

                                    
                                     if(typeof parseFloat(tempobject[0].mnmin) == 'number' &&  typeof parseFloat(tempobject[0].mnmax) == 'number')
                                     {
                                        document.getElementById("Mn").min = parseFloat(tempobject[0].mnmin);
                                        document.getElementById("Mn").max = parseFloat(tempobject[0].mnmax);                                      
                                     }   
                                     else
                                     {
                                        document.getElementById("Mn").min = 0;
                                        document.getElementById("Mn").max = 0;   
                                     }
                                     document.getElementById("MnMinMax").value = tempobject[0].mnmin + '-' +tempobject[0].mnmax;


                                     if(typeof parseFloat(tempobject[0].pmin) == 'number' &&  typeof parseFloat(tempobject[0].pmax) == 'number')
                                     {
                                     document.getElementById("P").min = parseFloat(tempobject[0].pmin);
                                     document.getElementById("P").max = parseFloat(tempobject[0].pmax);
                                     }   
                                     else
                                     {
                                     document.getElementById("P").min = 0;
                                     document.getElementById("P").max = 0;
                                     }
                                     document.getElementById("PMinMax").value = tempobject[0].pmin + '-' +tempobject[0].pmax;



                                     if(typeof parseFloat(tempobject[0].nimin) == 'number' &&  typeof parseFloat(tempobject[0].nimax) == 'number')
                                     {
                                     document.getElementById("Ni").min = parseFloat(tempobject[0].nimin);
                                     document.getElementById("Ni").max = parseFloat(tempobject[0].nimax);
                                     }
                                     else
                                     {
                                     document.getElementById("Ni").min = 0;
                                     document.getElementById("Ni").max = 0;
                                     }
                                     document.getElementById("NiMinMax").value = tempobject[0].nimin + '-' +tempobject[0].nimax;



                                    
                                     if(typeof parseFloat(tempobject[0].cumin == 'number') &&  typeof parseFloat(tempobject[0].cumax == 'number'))
                                     {
                                     document.getElementById("Cu").min = parseFloat(tempobject[0].cumin);
                                     document.getElementById("Cu").max = parseFloat(tempobject[0].cumax);
                                     }
                                     else
                                     {
                                     document.getElementById("Cu").min = 0;
                                     document.getElementById("Cu").max = 0;
                                     }
                                     document.getElementById("CuMinMax").value = tempobject[0].cumin + '-' +tempobject[0].cumax;



                                     if(typeof parseFloat(tempobject[0].femin == 'number') &&  typeof parseFloat(tempobject[0].femax == 'number'))
                                     {
                                     document.getElementById("Fe").min = parseFloat(tempobject[0].femin);
                                     document.getElementById("Fe").max = parseFloat(tempobject[0].femax);
                                     }
                                     else
                                     {
                                        document.getElementById("Fe").min = 0;
                                        document.getElementById("Fe").max = 0;
                                     }
                                     document.getElementById("FeMinMax").value = tempobject[0].femin + '-' +tempobject[0].femax;

                                     if(typeof parseFloat(tempobject[0].pbmin) == 'number' &&  typeof parseFloat(tempobject[0].pbmax) == 'number')
                                     {
                                     document.getElementById("Pb").min = parseFloat(tempobject[0].pbmin);
                                     document.getElementById("Pb").max = parseFloat(tempobject[0].pbmax);
                                     }
                                     else
                                     {
                                        document.getElementById("Pb").min = 0;
                                        document.getElementById("Pb").max = 0;
                                     }
                                     document.getElementById("PbMinMax").value = tempobject[0].pbmin + '-' +tempobject[0].pbmax;
                                    
                                     if(typeof parseFloat(tempobject[0].snmin) == 'number' &&  typeof parseFloat(tempobject[0].snmax) == 'number')
                                     {
                                     document.getElementById("Sn").min = parseFloat(tempobject[0].snmin);
                                     document.getElementById("Sn").max = parseFloat(tempobject[0].snmax);
                                     }
                                     else
                                     {
                                        document.getElementById("Sn").min = 0;
                                        document.getElementById("Sn").max = 0;
                                     }
                                     document.getElementById("SnMinMax").value = tempobject[0].snmin + '-' +tempobject[0].snmax;

                                     if(typeof parseFloat(tempobject[0].znmin == 'number') &&  typeof parseFloat(tempobject[0].znmax == 'number'))
                                     {
                                     document.getElementById("Zn").min = parseFloat(tempobject[0].znmin);
                                     document.getElementById("Zn").max = parseFloat(tempobject[0].znmax);
                                     }
                                     else
                                     {
                                        ocument.getElementById("Zn").min = 0;
                                        document.getElementById("Zn").max = 0;
                                     }
                                     document.getElementById("ZnMinMax").value = tempobject[0].znmin + '-' +tempobject[0].znmax;

                                    
                                     if(typeof parseFloat(tempobject[0].Arsmin) == 'number' &&  typeof parseFloat(tempobject[0].Arsmax) == 'number')
                                     {
                                     document.getElementById("As").min = parseFloat(tempobject[0].Arsmin);
                                     document.getElementById("As").max = parseFloat(tempobject[0].Arsmax);
                                     }
                                     else
                                     {
                                        ocument.getElementById("As").min = 0;
                                        document.getElementById("As").max = 0;
                                     }
                                     document.getElementById("AsMinMax").value = tempobject[0].Arsmin + '-' +tempobject[0].Arsmax;
                                    
                                     if(typeof parseFloat(tempobject[0].almin) == 'number' &&  typeof parseFloat(tempobject[0].almax) == 'number')
                                     {
                                     document.getElementById("Al").min = parseFloat(tempobject[0].almin);
                                     document.getElementById("Al").max = parseFloat(tempobject[0].almax);
                                     }
                                     else
                                     {
                                        document.getElementById("Al").min = 0;
                                        document.getElementById("Al").max = 0;

                                     }
                                     document.getElementById("AlMinMax").value = tempobject[0].almin + '-' +tempobject[0].almax;
                                    
                                     if(typeof parseFloat(tempobject[0].bimin) == 'number' &&  typeof parseFloat(tempobject[0].bimax) == 'number')
                                     {
                                     document.getElementById("Bi").min = parseFloat(tempobject[0].bimin);
                                     document.getElementById("Bi").max = parseFloat(tempobject[0].bimax);
                                     }
                                     else
                                     {
                                        document.getElementById("Bi").min = 0;
                                        document.getElementById("Bi").max = 0;
                                     }
                                     document.getElementById("BiMinMax").value = tempobject[0].bimin + '-' +tempobject[0].bimax;
                                    
                                     if(typeof parseFloat(tempobject[0].smin) == 'number' &&  typeof parseFloat(tempobject[0].smax) == 'number')
                                     {
                                     document.getElementById("S").min = parseFloat(tempobject[0].smin);
                                     document.getElementById("S").max = parseFloat(tempobject[0].smax);
                                     }
                                     else
                                     {
                                        document.getElementById("S").min = 0;
                                        document.getElementById("S").max = 0;
                                     }
                                     document.getElementById("SMinMax").value = tempobject[0].smin + '-' +tempobject[0].smax;                           


                                    
                                     //alert(tempobject[0].simin);
                                    }    

                                else{
                                        alert('no record found');
                                    }    
                                
                                }
                        }
                        xmlhttp.open("GET","Spectro/get_compo_specification?q="+compo,true);
                        xmlhttp.send();

        }//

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
