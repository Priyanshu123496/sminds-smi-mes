<!--Anjali Omkar :07-06-2022 : SMI-143 : Design servo_load page under shopfloor menu -->
@include('shopfloor.shopfloorhome')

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
         #Switch2_Label_Div
         {
             text-align:right;
         }
}
@media (max-width: 767px)
 {
    #Switch2_Label_Div
         {
             text-align:left;
         }
}
</style>



<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline" autocomplete='off'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<center>
<font size='5px'><b>सर्वो लोड</b></font>

<div class='row' >
            <div class='col-sm-6 col-md-3' style="text-align:left"><label >Composition<font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-9'>
            <select name="newcompositioncmb" id="newcompositioncmb"  class="form-control input-sm selectpicker" style='width:100%' >
                    <option value='CuZn40'>60/40</option>
                    <option value='CuZn37'>63/37</option>
                    <option value='CuZn35'>65/35</option>
                    <option value='CuZn30'>70/30</option>
                    <option value='CuZn25'>75/25</option>
                    <option value='CuZn20'>80/20</option>
                    <option value='CuZn10'>90/10</option>
                    <option value='Copper'>कॉपर </option>
                    <option value='CuSn2'>PB2</option>
                    <option value='CuSn5'>PB5</option>
                    <option value='CuSn7'>PB7</option>
                    </select> 
            </div>
</div>


<div class='row' >
            <div class='col-sm-6 col-md-3'  style="text-align:left"><label>Size<font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-9'>
            <select name="newsizecmb" id="newsizecmb" class="form-control input-sm selectpicker" style='width:100%' >
                    <option> 8 </option>
                    <option> 10 </option>
                    <option> 12 </option>
            </select>
            </div>
</div>


<div class='row' >
            <div class='col-sm-6 col-md-3'  style="text-align:left"><label>Switch 1<font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-3' style="text-align:left">
            <input type="number" id="newswitch1text" name="newswitch1text"  value="<?php echo $New_switch1;?>"  class='form-control input-sm'   min="1" max="3" />
            </div>
            <div class='col-sm-6 col-md-3' id="Switch2_Label_Div" ><label >Switch 2<font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-3' style="text-align:left">
            <input type="number" id="newswitch2text" name="newswitch2text"  value="<?php echo $New_switch2;?>"  class='form-control input-sm'   min="1" max="3" />
            </div>
</div>


<div class='row' >
            <div class='col-sm-6 col-md-3' ></div>
            <div class='col-sm-6 col-md-9' style='text-align:left'>
            <input type='submit' name='submit1' id='submit1' value='Save' class='btn btn-primary' onclick='return validate_servoload();' />
            </div>
     </div>



</center>
</form>
</div>


<script>
function validate_servoload()
{
 
 var temp_newcompositioncmb = document.getElementById('newcompositioncmb').value;
 var temp_newsizecmb        = document.getElementById('newsizecmb').value;  newswitch2text
 var temp_newswitch1text    = document.getElementById('newswitch1text').value;
 var temp_newswitch2text    = document.getElementById('newswitch2text').value;
    if(temp_newcompositioncmb == '')
    {
        alert('Please select composition');
        document.getElementById('newcompositioncmb').focus();
        return false;
    }
    else if(temp_newsizecmb == '')
    {
        alert('Please select size');
        document.getElementById('newsizecmb').focus();
        return false;
    }
    else if(temp_newswitch1text == '')
    {
        alert('Please select switch 1');
        document.getElementById('newswitch1text').focus();
        return false;
    }
    else if(temp_newswitch2text == '')
    {
        alert('Please select switch 2');
        document.getElementById('newswitch2text').focus();
        return false;
    }
    else
    {
        return true;
    }
}
</script>     