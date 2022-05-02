@extends('layouts.dashboard')
@section('section')
<style>

.form-group{
   
  padding-left:10px
}

label{
    font-size:14px;font-weight:normal; 
}

#temptable
{
   padding-left:330px;
   
}
#tablediv
{
   margin-left:350px;
   width:250px;
}

@media only screen and (min-width: 401px) {
  input[type="text"]{
     
      margin-top:10px;
   }

   
}

@media only screen and (max-width: 300px) {

#temptable
{
   padding-left:0px;
}

#tablediv
{
   width:100%;
   margin-left:0px;
}

.form-group{
   padding-left:0px;
  
}

input[type="text"]{
      width:100%;
      margin-top:0px;

   }

}
</style>

<form method="post"  name="myform" class="form-inline" autocomplete='off'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
<font size='5px'><b>Rate Calculation</b></font>
</center>
<br><br>
<?php //echo sizeof($compoarr);?>

<div  id='temptable' >

<div class="form-group" >
<label >Alloy<font style='color:red'>*</font></label>&nbsp;&nbsp;&nbsp;
       
       
               <select name='alloytypecmb' id='alloytypecmb' class='form-control input-sm' onchange='displayalloycontrols(this.value);' >
                        <option value=''>Select</option>
                        <option value='1'  <?php if($alloytype == 1){ ?> selected='selected'  <?php } ?> >Brass</option>
                        <option value='2'  <?php if($alloytype == 2){ ?> selected='selected'  <?php } ?> >Pbronze</option>
                        <option value='3'  <?php if($alloytype == 3){ ?> selected='selected'  <?php } ?> >Sbronze</option> 
               </select>
        

</div><br>

<div class="form-group"  >
        <label >Copper</label>
        <input type="text" class='form-control input-sm decimal' onfocus='this.select();' name='copperrate' id='copperrate' value="<?php echo $copperrate ; ?>"   />
</div>

<div class='form-group' id='zincdiv'>
        <label >Zinc&nbsp;&nbsp;&nbsp;&nbsp;</label>
        <input type='text' class='form-control input-sm decimal'  name='zincrate' id='zincrate'  value="<?php echo $zincrate ; ?>"  />
</div>

<div class='form-group' id='tindiv'> 
        <label>Tin&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
        <input type='text' class='form-control input-sm decimal' name='tinrate' id='tinrate'  value="<?php echo $tinrate ; ?>"  />
</div>

<div class='form-group' id='Pcopperdiv'>  
         <label> Pcopper</label>
         <input type='text' class='form-control input-sm decimal' name='pcopperate' id='pcopperate'  value="<?php echo $pcopperate ; ?>"   />
</div>

<div class='form-group' id='Sidiv'> 
         <label>Si</label>
          <input type="text" class='form-control input-sm decimal' value="<?php echo $sirate; ; ?>" name='sirate' id='sirate'   />
</div>

<div class='form-group' id='Mndiv'>
          <label>Mn</label>
          <input type="text" class='form-control input-sm decimal' value="<?php echo $mnrate; ; ?>" name='mnrate' id='mnrate'   />
</div>
 
       
<br>
<div class='form-group' id='Fabrication1div'>
         <label>Fabri.1&nbsp;</label>
           <input type="text" class='form-control input-sm decimal' value="<?php echo $fabrication1; ; ?>"  name="fabrication1" id="fabrication1"   />
</div>

 
<div class='form-group' id='Fabrication2div'>
<label>Fabri.2</label>
           <input type="text" class='form-control input-sm decimal' value="<?php echo $fabrication2; ; ?>"  name="fabrication2" id="fabrication2"   >
        
</div>

<br><br>
<div class="form-group" >
        
       
      
           <input type='submit'  name='submit' id='submit' value='Calculate' class='btn btn-primary' onclick='return validate_rateCalculation();' style='display:inline' >
           <input type='button'  name='clear' id='clear' value='Clear' class='btn btn-primary' onclick='resetform();' style='display:inline' >
       
</div>

</div>
<br><br><br><br>

<?php if( sizeof($compoarr) > 0) { ?>
<div  class='table-responsive' style='overflow-x:auto;overflow-y:auto;border:1px solid #ddd;max-height:30em;' id='tablediv'>
        <table id='compotable' class='table-bordered table-condensed' style='border:1px solid #ddd;line-height:12px' cellpadding='0' cellspacing='0' style='text-align:right;overflow:auto;padding:0px;margin:0px'>
          <thead>
  			 <tr>
                <th>Composition</th>
                <th>Rate</th>
          </tr>  
          <?php
             foreach($compoarr as $key => $value)
                {
                     ?>
                     <tr>
                           <td><?php echo $key ; ?></td>
                           <td><?php echo $value ; ?></td>
                     </tr>
                     <?php
                }
          ?>
   
   </table>

</div>
<?php } ?>

</form>
<script>

 //Anjali Omkar : 28-4-2022: smi-130: validation to allow only numbers and restrict only one number after decimal point in textbox  
$('.decimal').keypress(function (e) {
  // alert('in1');
    var character = String.fromCharCode(e.keyCode)
    var newValue = this.value + character;
    if(isNaN(newValue) || hasDecimalPlace(newValue, 2)) {
        e.preventDefault();
        return false;
    }
});

$(document).ready(function(){
      var valloytype = <?php echo $alloytype;?>;
      displayalloycontrols(valloytype);
      
});   

function hasDecimalPlace(value, x) {
    var pointIndex = value.indexOf('.');
    return  pointIndex >= 0 && pointIndex < value.length - x;
}

function resetform()
{
       document.getElementById('alloytypecmb').value = ''; 
       document.getElementById('copperrate').value = '0';
       document.getElementById('zincrate').value = '0';
       document.getElementById('tinrate').value = '0';
       document.getElementById('pcopperate').value = '0';
       document.getElementById('sirate').value = '0';
       document.getElementById('mnrate').value = '0';
       document.getElementById('fabrication1').value = '0';
       document.getElementById('fabrication2').value = '0';
}

function displayalloycontrols(comboval)
{
   //alert(comboval);
   

   if(comboval == '' || comboval == 0)
   {
      document.getElementById('zincdiv').style.display = 'none';
      document.getElementById('tindiv').style.display = 'none';
      document.getElementById('Pcopperdiv').style.display = 'none';
      document.getElementById('Mndiv').style.display = 'none';
      document.getElementById('Sidiv').style.display = 'none'; 
      document.getElementById('submit').style.display = 'none';
      document.getElementById('fabrication1').value = 0;
      document.getElementById('fabrication2').value = 0;
      document.getElementById('Fabrication1div').style.display = 'none';
      document.getElementById('Fabrication2div').style.display = 'none';

       document.getElementById('copperrate').value = '0';
       document.getElementById('zincrate').value = '0';
       document.getElementById('tinrate').value = '0';
       document.getElementById('pcopperate').value = '0';
       document.getElementById('sirate').value = '0';
       document.getElementById('mnrate').value = '0';
       document.getElementById('fabrication1').value = '0';
       document.getElementById('fabrication2').value = '0';
      return;
   }
   if(comboval == 1)
   {
      document.getElementById('zincdiv').style.display = 'inline';

      document.getElementById('tindiv').style.display = 'none';
      document.getElementById('Pcopperdiv').style.display = 'none';
      document.getElementById('Mndiv').style.display = 'none';
      document.getElementById('Sidiv').style.display = 'none'; 
      document.getElementById('submit').style.display = 'inline';
      
      document.getElementById('Fabrication1div').style.display = 'inline';
      document.getElementById('Fabrication2div').style.display = 'inline';

       document.getElementById('tinrate').value = '0';
       document.getElementById('pcopperate').value = '0';
       document.getElementById('sirate').value = '0';
       document.getElementById('mnrate').value = '0';
   }

   if(comboval == 2)
   {
      document.getElementById('tindiv').style.display = 'inline';
      document.getElementById('Pcopperdiv').style.display = 'inline';
      document.getElementById('zincdiv').style.display = 'none';
      document.getElementById('Mndiv').style.display = 'none';
      document.getElementById('Sidiv').style.display = 'none';
      document.getElementById('submit').style.display = 'inline';

      document.getElementById('Fabrication1div').style.display = 'inline';
      document.getElementById('Fabrication2div').style.display = 'inline';

       document.getElementById('zincrate').value = '0';
       document.getElementById('sirate').value = '0';
       document.getElementById('mnrate').value = '0';
   }

   if(comboval == 3)
   {
      document.getElementById('Mndiv').style.display = 'inline';
      document.getElementById('Sidiv').style.display = 'inline';
      document.getElementById('zincdiv').style.display = 'none';
      document.getElementById('tindiv').style.display = 'none';
      document.getElementById('Pcopperdiv').style.display = 'none';
      document.getElementById('submit').style.display = 'inline';
      document.getElementById('Fabrication1div').style.display = 'inline';
      document.getElementById('Fabrication2div').style.display = 'inline';

      document.getElementById('zincrate').value = '0';
      document.getElementById('tinrate').value = '0';
      document.getElementById('pcopperate').value = '0';
   }
   
}


function validate_rateCalculation()
{          var valloytypecmb =  document.getElementById('alloytypecmb').value;
           var copperrate  =   document.getElementById('copperrate').value;
           var zincrate    =   document.getElementById('zincrate').value;
           var tinrate     =   document.getElementById('tinrate').value;
           var pcopperate =   document.getElementById('pcopperate').value;
           var sirate      =   document.getElementById('sirate').value;
           var mnrate      =   document.getElementById('mnrate').value;
           var fabrication1 =  document.getElementById('fabrication1').value;
           var fabrication2 =  document.getElementById('fabrication2').value;

           if(valloytypecmb == '')
             {
                alert('Please select alloy type');
                document.getElementById('alloytypecmb').focus();
                return false;
             }
           else if(copperrate =='' || copperrate <=0)
             {
                alert('Please enter copper rate');
                document.getElementById('copperrate').value = '';
                document.getElementById('copperrate').focus();
                return false;
             }
           else if(valloytypecmb == 1 &&   (zincrate == ''  || zincrate <=0 ))  
             {
                alert('Please enter zinc rate');
                document.getElementById('zincrate').value = '';
                document.getElementById('zincrate').focus();
                return false;
             }
           else if(valloytypecmb == 2 )  
             {
                  if(tinrate == 0 ||  tinrate == '')
                        {
                           alert('Please enter tin rate');
                           document.getElementById('tinrate').value = '';
                           document.getElementById('tinrate').focus();
                           return false;
                        }
                  if(pcopperate == 0 ||  pcopperate == '')
                        {
                           alert('Please enter Pcopper rate');
                           document.getElementById('pcopperate').value = '';
                           document.getElementById('pcopperate').focus();
                           return false;
                        }    
             }  
            else if(valloytypecmb == 3 )  
             {
                  if(sirate == 0 ||  sirate == '')
                        {
                           alert('Please enter Silicon rate');
                           document.getElementById('sirate').value = '';
                           document.getElementById('sirate').focus();
                           return false;
                        }
                  if(mnrate == 0 ||  mnrate == '')
                        {
                           alert('Please enter manganese rate');
                           document.getElementById('mnrate').value = '';
                           document.getElementById('mnrate').focus();
                           return false;
                        }    
             }            
          else
             {
                return true;
             }   
          
}
</script>
@stop
@section('js')

@endsection
