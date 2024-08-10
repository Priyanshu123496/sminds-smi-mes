@extends('layouts.dashboard')
@section('section')
<style>
</style>

<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline" autocomplete='off'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center>
<font size='5px'><b>Rate Calculation</b></font>
<hr>

<div class='py-4'>

      <div>
      <label style='font-weight: normal;font-size: 13px;'>Composition :&nbsp;</label>
      <input list="compo"onfocus='this.select()' name="compo" id="compo1"  onchange='compovalidation();' class="form-control input-sm">
      <datalist id="compo" name="compo">
          <?php
          foreach ($compositions as $key => $value)
          {
            echo "<option value='".$compositions[$key]->compo_name."' >".$compositions[$key]->compo_name."</option>";
          }
          ?>
      </datalist>
      </div>

</div>

<div id='datadiv'>

</div>
</center>
</form>
</div>
<script>
function compovalidation()
{
  var compo = document.getElementById('compo1').value.trim();
  
  var compoarray = <?php echo json_encode($compositions);?>;
  
  var compo_flag = 0;

  for(var i=0; i < compoarray.length; i++)
  {
        if(compoarray[i].compo_name == compo)
        {
        compo_flag = 1;
        break;
        }
        else
        {
        compo_flag = 0;
        }
  }

    if(compo_flag == 0 && compo != '')
    {
        alert('Please Select Valid Composition');
        $('#compo1').val('');
        $('#compo1').focus();
    }
    else
    {
        
            if (window.XMLHttpRequest)
            {
                // code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp=new XMLHttpRequest();
            } 
            else 
            { // code for IE6, IE5
                xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
            }
            xmlhttp.onreadystatechange=function() {
                if (this.readyState==4 && this.status==200) {
                    document.getElementById("datadiv").innerHTML= '';    
                document.getElementById("datadiv").innerHTML=this.responseText;
                //alert(this.responseText);
                }
            }
            xmlhttp.open("GET","/rate_calculation/get_compo_data?q="+compo,true);
            xmlhttp.send();
  
    }
}

</script>
@stop