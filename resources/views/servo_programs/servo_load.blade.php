<!--Anjali Omkar :07-06-2022 : SMI-143 : Design servo_load page under shopfloor menu -->
@include('shopfloor.Shopfloorhome')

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

<?php  //print_r($servo_latest_running); echo '<br>';

$latest_compo    =  $servo_latest_running[0]->composition;
$latest_size     =  $servo_latest_running[0]->size;
$latest_switch1  =  $servo_latest_running[0]->switch1;
$latest_switch2  =  $servo_latest_running[0]->switch2;
$latest_min_temp =  $servo_latest_running[0]->min_temp;
$latest_max_temp =  $servo_latest_running[0]->max_temp;

if($latest_min_temp == 27)
{
    $latestcomboval = 1;
}

if($latest_min_temp == 37)
{
    $latestcomboval = 2;
}


?>


<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline" autocomplete='off'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<center>
<font size='5px'><b>सर्वो लोड</b></font>

<div class='row' >
            <div class='col-sm-6 col-md-3' style="text-align:left"><label >Composition<font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-9'>
            <select name="newcompositioncmb" id="newcompositioncmb"  class="form-control input-sm selectpicker" style='width:100%' >
                    <option <?php if($latest_compo == 'CuZn40') { ?> selected  <?php } ?> value='CuZn40'>60/40</option>
                        <option <?php if($latest_compo == 'CuZn39') { ?> selected  <?php } ?> value='CuZn39'>61/39</option>
                      <option <?php if($latest_compo == 'CuZn38') { ?> selected  <?php } ?> value='CuZn38'>62/38</option>
                    <option <?php if($latest_compo == 'CuZn37') { ?> selected  <?php } ?> value='CuZn37'>63/37</option>
                    <option <?php if($latest_compo == 'CuZn35') { ?> selected  <?php } ?> value='CuZn35'>65/35</option>
                    <option <?php if($latest_compo == 'CuZn30') { ?> selected  <?php } ?> value='CuZn30'>70/30</option>
                    <option <?php if($latest_compo == 'CuZn25') { ?> selected  <?php } ?> value='CuZn25'>75/25</option>
                    <option <?php if($latest_compo == 'CuZn20') { ?> selected  <?php } ?> value='CuZn20'>80/20</option>
                    <option <?php if($latest_compo == 'CuZn10') { ?> selected  <?php } ?> value='CuZn10'>90/10</option>
                    <option <?php if($latest_compo == 'Copper') { ?> selected  <?php } ?> value='Copper'>कॉपर </option>
                    <option <?php if($latest_compo == 'CuSn2') { ?> selected  <?php } ?> value='CuSn2'>PB2</option>
                    <option <?php if($latest_compo == 'CuSn5') { ?> selected  <?php } ?> value='CuSn5'>PB5</option>
                    <option <?php if($latest_compo == 'CuSn7') { ?> selected  <?php } ?> value='CuSn7'>PB7</option>
                    </select>
            </div>
</div>


<div class='row' >
            <div class='col-sm-6 col-md-3'  style="text-align:left"><label>Size<font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-9'>
            <select name="newsizecmb" id="newsizecmb" class="form-control input-sm selectpicker" style='width:100%' >
                    <option <?php if($latest_size == 8 ) { ?> selected  <?php } ?> > 8 </option>
                    <option <?php if($latest_size == 10 ) { ?> selected  <?php } ?> > 10 </option>
                    <option <?php if($latest_size == 12 ) { ?> selected  <?php } ?> > 12 </option>
            </select>
            </div>
</div>


<div class='row' >
            <div class='col-sm-6 col-md-3'  style="text-align:left"><label>Switch 1<font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-3' style="text-align:left">
            <input type="number" id="newswitch1text" name="newswitch1text"  value="<?php echo $latest_switch1;?>"  class='form-control input-sm'   min="1" max="3" />
            </div>
            <div class='col-sm-6 col-md-3' id="Switch2_Label_Div" ><label >Switch 2<font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-3' style="text-align:left">
            <input type="number" id="newswitch2text" name="newswitch2text"  value="<?php echo $latest_switch2;?>"  class='form-control input-sm'   min="1" max="3" />
            </div>
</div>


<div class='row' >
            <div class='col-sm-6 col-md-3'  style="text-align:left"><label>Temperature<font style='color:red'>*</font></label></div>
            <div class='col-sm-6 col-md-2'>
            <select name="newtempcmb" id="newtempcmb" class="form-control input-sm " style='width:100%' required >
            <option value='1' <?php if($latestcomboval == 1) { ?>selected <?php } ?> >27-37</option>
            <option value='2' <?php if($latestcomboval == 2) { ?>selected <?php } ?> >37-47</option>
            </select>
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
 var temp_newtempcmb        = document.getElementById('newtempcmb').value; 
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
    else if(temp_newtempcmb =='')
    {
        alert('Please select temperature');
        document.getElementById('newtempcmb').focus();
        return false;   
    }
    else
    {
        return true;
    }
}
</script>
