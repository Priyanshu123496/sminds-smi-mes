@extends ('layouts.dashboard')
<!-- display list of all sundry debtors -->

@section('section')

<form method="post" action="{{action('servoprogramsController@servo_programs')}}" class="form form-inline">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php

?>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size: 2.5rem">Servo Programs</h1></center>

        <?php //echo $flag ;?>   


<div class="userflex-container">
     <input type="hidden" value="{{ $compo_name }}" id="compo1hidden">
     <input type="hidden" value="{{ $rod_size }}" id="newsizecmbhidden">
     <input type="hidden" value="{{ $tempcomboval }}" id="newtempcmbhidden"> 

    <div>
            <label style='font-weight: normal;font-size: 13px;'>(From) Composition :&nbsp;</label>
            <input onfocus="this.select();" list="compo" name="compo" id='compo1'  value="{{ $compo_name }}" class="form-control input-sm" required <?php if($btn_name == 'Display'){?> readOnly <?php } ?> >
            <datalist id="compo" name="compo">
                            <?php
                            foreach($compositions as $temp)
                            {
                                ?>
                                <option value='<?php echo $temp->compo_name ; ?>'>
                                <?php    
                            }
                            ?>
                </datalist>
    </div>

    <div>
            &nbsp;&nbsp;<label style='font-weight: normal;font-size: 13px;'>Rod Size :&nbsp;</label>
            <select name="newsizecmb" id="newsizecmb" class="form-control input-sm" required <?php if($btn_name == 'Display'){?> disabled <?php } ?>>
            <option value=''> Select</option>
            <option <?php if($rod_size == 8) { ?>selected <?php } ?>> 8 </option>
            <option <?php if($rod_size == 10) { ?>selected <?php } ?>> 10 </option>
            <option <?php if($rod_size == 12) { ?>selected <?php } ?>> 12 </option>
            </select>
    </div>        

    <div>
            &nbsp;&nbsp;<label style='font-weight: normal;font-size: 13px;'>Temperature :&nbsp;</label>
            <select name="newtempcmb" id="newtempcmb" class="form-control input-sm" required <?php if($btn_name == 'Display'){?> disabled <?php } ?>>
            <option value=''> Select</option>    
            <option value='1' <?php if($tempcomboval == 1) { ?>selected <?php } ?> >27-37</option>
            <option value='2' <?php if($tempcomboval == 2) { ?>selected <?php } ?> >37-47</option>
            </select>
    </div>    



    <div>
    <input type="submit" id="submit" name='submit' class="btn btn-primary display"  value='Display' style="margin-top:0">
    </div>

    <div>
          <a href="{{url('/servo_programs')}}" class="btn btn-primary" style="margin-top:0">Clear Selection</a>
    </div>
</div>

<hr/>

<input type="hidden" class='post_row_count' id='post_row_count' name='post_row_count' value=''>


 
 <?php if($flag != -1) { ?>  
    <center><label style='font-size:15px'>Program No . {{ $programno }} </label> </center>     
<div class="tableFixHead" style='padding:0px;margin:0px;min-height:48em' >
<table id='myTable' >
    <thead>
           <th style="width:30px;vertical-align:top">Cycle No</th>
           <th style="width:30px;vertical-align:top">Cycle Time</th>
           <th style="width:30px;vertical-align:top">Req Length</th>

           <th style="width:30px;vertical-align:top">Fwd Stk</th>
           <th style="width:30px;vertical-align:top">Fwd Stk <br>Time</th>
           <th style="width:30px;vertical-align:top">Fwd Dwel <br>Time</th>
          
           <th style="width:30px;vertical-align:top">Rev Stk <br>Time</th>
           <th style="width:30px;vertical-align:top">Rev Dwel <br>Time</th>
           <th style="width:30px;vertical-align:top">Rev Stk</th>
           
           <th style="width:30px;vertical-align:top">Rev2 Stk <br>Time</th>
           <th style="width:30px;vertical-align:top">Rev2 Dwel <br>Time</th>
           <th style="width:30px;vertical-align:top">Rev2 Stk</th>
          
          

           <th style="width:30px;vertical-align:top">Rd Cycle <br>Time</th>
           <th style="width:30px;vertical-align:top">Rd Req <br>Length</th>
           <th style="width:30px;vertical-align:top">Rd Fwd <br>Stk</th>

           <th style="width:30px;vertical-align:top">Rd Fwd <br>Stk Time</th>
           <th style="width:30px;vertical-align:top">Rd Fwd <br>Dwel Time</th>
           <th style="width:30px;vertical-align:top">Rd Rev <br>Stk Time</th>

           <th style="width:30px;vertical-align:top">Rd Rev <br>Dwel Time</th> 
           <th style="width:30px;vertical-align:top">Rd Rev <br>Stk</th> 

           <th style="width:30px;vertical-align:top">Rd Rev2 <br>Stk Time</th> 
           <th style="width:30px;vertical-align:top">Rd Rev2 <br>Dwel Time</th> 
           <th style="width:30px;vertical-align:top">Rd Rev2 <br>Stk </th> 

           <th style="width:30px;vertical-align:top">Ramp Up <br>laststep</th>
           <th style="width:30px;vertical-align:top">Ramp Down <br>laststep</th> 
           <!-- <th style="width:30px;vertical-align:top">Switch 1</th>
           <th style="width:30px;vertical-align:top">Switch 2</th>  -->
    </thead>


    <?php if($flag > 0) { ?> 
    <tbody>
    <?php  $i = 1; ?>
         @foreach($servo_qry as $temp)
            <tr> 
           <td>{{ $temp->cycle_no }} <input type='hidden' name = 'servopid[<?php echo $i;?>]' id = 'servopid[<?php echo $i;?>]' value="{{ $temp->id }}" class="servopid"/> </td>
           <td><input type="text" name='cycle_time[<?php echo $i;?>]' id='cycle_time[<?php echo $i;?>]' value=" {{ $temp->cycle_time }}" class="form-control input-sm cycle_time" onkeypress="return isNumber(this , event);" style="width:55px"  /></td>
           <td><input type="text" name='req_length[<?php echo $i;?>]' id='req_length[<?php echo $i;?>]' value=" {{ $temp->req_length }}" class="form-control input-sm req_length" onkeypress="return isNumber(this , event);" style="width:55px"/></td>

           <td><input type="text" name='fwd_stk[<?php echo $i;?>]' id='fwd_stk[<?php echo $i;?>]'  value=" {{ $temp->fwd_stk }} " class="form-control input-sm fwd_stk" onkeypress="return AllowDecimal(this , event);" style="width:55px" /></td> 
           <td><input type="text" name='fwd_stk_time[<?php echo $i;?>]' id='fwd_stk_time[<?php echo $i;?>]'  value=" {{ $temp->fwd_stk_time }} "  class="form-control input-sm fwd_stk_time"  onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='fwd_dwel_time[<?php echo $i;?>]' id='fwd_dwel_time[<?php echo $i;?>]' value=" {{ $temp->fwd_dwel_time }} " class="form-control input-sm fwd_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>

           <td><input type="text" name='rev_stk_time[<?php echo $i;?>]' id='rev_stk_time[<?php echo $i;?>]' value=" {{ $temp->rev_stk_time }} " class="form-control input-sm rev_stk_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='rev_dwel_time[<?php echo $i;?>]' id='rev_dwel_time[<?php echo $i;?>]' value=" {{ $temp->rev_dwel_time }}" class="form-control input-sm rev_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='rev_stk[<?php echo $i;?>]' id='rev_stk[<?php echo $i;?>]' value=" {{ $temp->rev_stk }}" class="form-control input-sm rev_stk" onkeypress="return AllowDecimal(this , event);" style="width:55px" /> </td>

           <td><input type="text" name='rev2_stk_time[<?php echo $i;?>]' id='rev2_stk_time[<?php echo $i;?>]' value=" {{ $temp->rev2_stk_time }}" class="form-control input-sm rev2_stk_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='rev2_dwel_time[<?php echo $i;?>]' id='rev2_dwel_time[<?php echo $i;?>]' value=" {{ $temp->rev2_dwel_time }} " class="form-control input-sm rev2_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='rev2_stk[<?php echo $i;?>]' id='rev2_stk[<?php echo $i;?>]' value=" {{ $temp->rev2_stk }} " class="form-control input-sm rev2_stk"  onkeypress="return AllowDecimal(this , event);" style="width:55px" /></td>

           <td><input type="text" name='rd_cycle_time[<?php echo $i;?>]' id='rd_cycle_time[<?php echo $i;?>]' value=" {{ $temp->rd_cycle_time }} " class="form-control input-sm rd_cycle_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='rd_req_length[<?php echo $i;?>]' id='rd_req_length[<?php echo $i;?>]' value=" {{ $temp->rd_req_length }} " class="form-control input-sm rd_req_length" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='rd_fwd_stk[<?php echo $i;?>]' id='rd_fwd_stk[<?php echo $i;?>]' value=" {{ $temp->rd_fwd_stk }} " class="form-control input-sm rd_fwd_stk" onkeypress="return AllowDecimal(this , event);" style="width:55px" /></td>

           <td><input type="text" name='rd_fwd_stk_time[<?php echo $i;?>]' id='rd_fwd_stk_time[<?php echo $i;?>]' value=" {{ $temp->rd_fwd_stk_time }} " class="form-control input-sm rd_fwd_stk_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='rd_fwd_dwel_time[<?php echo $i;?>]' id='rd_fwd_dwel_time[<?php echo $i;?>]' value=" {{ $temp->rd_fwd_dwel_time }} " class="form-control input-sm rd_fwd_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='rd_rev_stk_time[<?php echo $i;?>]' id='rd_rev_stk_time[<?php echo $i;?>]' value=" {{ $temp->rd_rev_stk_time }} " class="form-control input-sm rd_rev_stk_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>

           <td><input type="text" name='rd_rev_dwel_time[<?php echo $i;?>]' id='rd_rev_dwel_time[<?php echo $i;?>]' value=" {{ $temp->rd_rev_dwel_time }} " class="form-control input-sm rd_rev_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='rd_rev_stk[<?php echo $i;?>]' id='rd_rev_stk[<?php echo $i;?>]' value=" {{ $temp->rd_rev_stk }} " class="form-control input-sm rd_rev_stk" onkeypress="return AllowDecimal(this , event);" style="width:55px" /></td>
           <td><input type="text" name='rd_rev2_stk_time[<?php echo $i;?>]' id='rd_rev2_stk_time[<?php echo $i;?>]' value=" {{ $temp->rd_rev2_stk_time }} " class="form-control input-sm rd_rev2_stk_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>

           <td><input type="text" name='rd_rev2_dwel_time[<?php echo $i;?>]' id='rd_rev2_dwel_time[<?php echo $i;?>]' value=" {{ $temp->rd_rev2_dwel_time }} " class="form-control input-sm rd_rev2_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px"/></td>
           <td><input type="text" name='rd_rev2_stk[<?php echo $i;?>]' id='rd_rev2_stk[<?php echo $i;?>]' value=" {{ $temp->rd_rev2_stk}} " class="form-control input-sm rd_rev2_stk" onkeypress="return AllowDecimal(this , event);" style="width:55px" /></td>
           <td><input type="text" name='ramp_up_laststep[<?php echo $i;?>]' id='ramp_up_laststep[<?php echo $i;?>]' value=" {{ $temp->ramp_up_laststep }} " class="form-control input-sm ramp_up_laststep"  onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           
           <td><input type="text" name='ramp_down_laststep[<?php echo $i;?>]' id='ramp_down_laststep[<?php echo $i;?>]' value=" {{ $temp->ramp_down_laststep }} " class="form-control input-sm ramp_down_laststep" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <!-- <td><input type="text" name='switch1[<?php //echo $i;?>]' id='switch1[<?php //echo $i;?>]' value=" {{ $temp->switch1 }} " class="form-control input-sm switch1" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
           <td><input type="text" name='switch2[<?php //echo $i;?>]' id='switch2[<?php //echo $i;?>]' value=" {{ $temp->switch2 }} " class="form-control input-sm switch2" onkeypress="return isNumber(this , event);" style="width:55px" /></td> -->
           </tr>
           <?php  $i++; ?>
           @endforeach
    </tbody>
    <?php } 
else  
    {
                   ?>
                   <tbody>
                  <?php   for( $i = 1; $i <=10 ; $i++) 
                    { ?>
                                    
                                    <tr> 
                                <td><input type="text" name='cycle_no[<?php echo $i;?>]' id='cycle_no[<?php echo $i;?>]' value="{{ $i }}" class="form-control input-sm" readonly="readonly" style="width:30px" />  </td>
                                <td><input type="text" name='cycle_time[<?php echo $i;?>]' id='cycle_time[<?php echo $i;?>]'  class="form-control input-sm cycle_time" onkeypress="return isNumber(this , event);" style="width:55px"  /></td>
                                <td><input type="text" name='req_length[<?php echo $i;?>]' id='req_length[<?php echo $i;?>]'  class="form-control input-sm req_length" onkeypress="return isNumber(this , event);" style="width:55px"/></td>

                                <td><input type="text" name='fwd_stk[<?php echo $i;?>]' id='fwd_stk[<?php echo $i;?>]'   class="form-control input-sm fwd_stk" onkeypress="return AllowDecimal(this , event);" style="width:55px" /></td> 
                                <td><input type="text" name='fwd_stk_time[<?php echo $i;?>]' id='fwd_stk_time[<?php echo $i;?>]'    class="form-control input-sm fwd_stk_time"  onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='fwd_dwel_time[<?php echo $i;?>]' id='fwd_dwel_time[<?php echo $i;?>]'  class="form-control input-sm fwd_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>

                                <td><input type="text" name='rev_stk_time[<?php echo $i;?>]' id='rev_stk_time[<?php echo $i;?>]'  class="form-control input-sm rev_stk_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='rev_dwel_time[<?php echo $i;?>]' id='rev_dwel_time[<?php echo $i;?>]' class="form-control input-sm rev_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='rev_stk[<?php echo $i;?>]' id='rev_stk[<?php echo $i;?>]'  class="form-control input-sm rev_stk" onkeypress="return AllowDecimal(this , event);" style="width:55px" /> </td>

                                <td><input type="text" name='rev2_stk_time[<?php echo $i;?>]' id='rev2_stk_time[<?php echo $i;?>]'  class="form-control input-sm rev2_stk_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='rev2_dwel_time[<?php echo $i;?>]' id='rev2_dwel_time[<?php echo $i;?>]' class="form-control input-sm rev2_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='rev2_stk[<?php echo $i;?>]' id='rev2_stk[<?php echo $i;?>]'  class="form-control input-sm rev2_stk"  onkeypress="return AllowDecimal(this , event);" style="width:55px" /></td>

                                <td><input type="text" name='rd_cycle_time[<?php echo $i;?>]' id='rd_cycle_time[<?php echo $i;?>]' class="form-control input-sm rd_cycle_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='rd_req_length[<?php echo $i;?>]' id='rd_req_length[<?php echo $i;?>]'  class="form-control input-sm rd_req_length" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='rd_fwd_stk[<?php echo $i;?>]' id='rd_fwd_stk[<?php echo $i;?>]'  class="form-control input-sm rd_fwd_stk" onkeypress="return AllowDecimal(this , event);" style="width:55px" /></td>

                                <td><input type="text" name='rd_fwd_stk_time[<?php echo $i;?>]' id='rd_fwd_stk_time[<?php echo $i;?>]'  class="form-control input-sm rd_fwd_stk_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='rd_fwd_dwel_time[<?php echo $i;?>]' id='rd_fwd_dwel_time[<?php echo $i;?>]'  class="form-control input-sm rd_fwd_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='rd_rev_stk_time[<?php echo $i;?>]' id='rd_rev_stk_time[<?php echo $i;?>]'  class="form-control input-sm rd_rev_stk_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>

                                <td><input type="text" name='rd_rev_dwel_time[<?php echo $i;?>]' id='rd_rev_dwel_time[<?php echo $i;?>]'  class="form-control input-sm rd_rev_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='rd_rev_stk[<?php echo $i;?>]' id='rd_rev_stk[<?php echo $i;?>]'  class="form-control input-sm rd_rev_stk" onkeypress="return AllowDecimal(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='rd_rev2_stk_time[<?php echo $i;?>]' id='rd_rev2_stk_time[<?php echo $i;?>]'  class="form-control input-sm rd_rev2_stk_time" onkeypress="return isNumber(this , event);" style="width:55px" /></td>

                                <td><input type="text" name='rd_rev2_dwel_time[<?php echo $i;?>]' id='rd_rev2_dwel_time[<?php echo $i;?>]' class="form-control input-sm rd_rev2_dwel_time" onkeypress="return isNumber(this , event);" style="width:55px"/></td>
                                <td><input type="text" name='rd_rev2_stk[<?php echo $i;?>]' id='rd_rev2_stk[<?php echo $i;?>]'  class="form-control input-sm rd_rev2_stk" onkeypress="return AllowDecimal(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='ramp_up_laststep[<?php echo $i;?>]' id='ramp_up_laststep[<?php echo $i;?>]'  class="form-control input-sm ramp_up_laststep"  onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                
                                <td><input type="text" name='ramp_down_laststep[<?php echo $i;?>]' id='ramp_down_laststep[<?php echo $i;?>]'  class="form-control input-sm ramp_down_laststep" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <!-- <td><input type="text" name='switch1[<?php //echo $i;?>]' id='switch1[<?php //echo $i;?>]'  class="form-control input-sm switch1" onkeypress="return isNumber(this , event);" style="width:55px" /></td>
                                <td><input type="text" name='switch2[<?php// echo $i;?>]' id='switch2[<?php //echo $i;?>]'  class="form-control input-sm switch2" onkeypress="return isNumber(this , event);" style="width:55px" /></td> -->
                                </tr>
                                
                                
                                </tbody>
                        
                        <?Php
                        }
                
    }   
?>
</table>
</div>

<?php } ?>
<br>


<div class="userflex-container">
<?php if($flag  !=-1) { ?>
<div>
        <label style='font-weight: normal;font-size: 13px;'>(To) Composition :&nbsp;</label>
        <input onfocus="this.select();" list="compoto" name="compoto" id='compo2'   class="form-control input-sm" >
        <datalist id="compoto" name="compoto">
                        <?php
                        foreach($compositions as $temp)
                        {
                            ?>
                            <option value='<?php echo $temp->compo_name ; ?>'>
                            <?php    
                        }
                        ?>
        </datalist>
</div>

<div>
        &nbsp;&nbsp;<label style='font-weight: normal;font-size: 13px;'>Rod Size :&nbsp;</label>
        <select name="sizecmbto" id="sizecmbto" class="form-control input-sm" >
        <option value=''> Select</option>
        <option value='8'> 8 </option>
        <option value='10'> 10 </option>
        <option value='12'> 12 </option>
        </select>
</div>        

<div>
        &nbsp;&nbsp;<label style='font-weight: normal;font-size: 13px;'>Temperature :&nbsp;</label>
        <select name="tempcmbto" id="tempcmbto" class="form-control input-sm" >
        <option value=''> Select</option>    
        <option value='1'>27-37</option>
        <option value='2'>37-47</option>
        </select>
</div>    
<?php  } ?>

<?php if($flag > 0) { ?> 

      <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary copy"  value='Copy' style="margin-top:0" onclick="return validate_copydata();">
      </div>

      <div>

      <input type='submit' name='submit' id='submit' value='Update' class="btn btn-primary" style="margin-top:0" onclick="return validateservoprograms();" />
      </div>     

</div>

<?php  } 
else {
        if($flag  !=-1) { ?>
          
            <div>
                  &nbsp;&nbsp;<label style='font-weight: normal;font-size: 13px;'>Switch1 :&nbsp;</label>
                  <select name="switch1combo" id="switch1combo" class="form-control input-sm" >
                  <option value=''> Select</option>    
                  <option value='1'>1</option>
                  <option value='2'>2</option>
                  <option value='3'>3</option>
                  </select>
            </div>    

            <div>
                  &nbsp;&nbsp;<label style='font-weight: normal;font-size: 13px;'>Switch2 :&nbsp;</label>
                  <select name="switch2combo" id="switch2combo" class="form-control input-sm" >
                  <option value=''> Select</option>    
                  <option value='1'>1</option>
                  <option value='2'>2</option>
                  <option value='3'>3</option>
                  </select>
            </div>

      

            <div>
            <input type='submit' name='submit' id='submit' value='Save' class="btn btn-primary" onclick="return validateservoprograms();"/>
            </div>
         <?php          } 
     } ?>
<script type='text/javascript'>
 function validate_copydata()
 {
    /*
     <input type="hidden" value="{{ $compo_name }}" id="compo1hidden">
     <input type="hidden" value="{{ $rod_size }}" id="newsizecmbhidden">
     <input type="hidden" value="{{ $tempcomboval }}" id="newtempcmbhidden">   
     
    */  
   //alert('in');
    
     let txt = "Are you sure";

     if (confirm(txt) == true) 
            { 
                        var vfromcompo  =  document.getElementById("compo1hidden").value ;   
                        var vfromsize   =  document.getElementById("newsizecmbhidden").value ;  
                        var vfromtemp   =  document.getElementById("newtempcmbhidden").value ;   
                        var vtocompo    =  document.getElementById("compo2").value ;   
                        var vtosize     =  document.getElementById("sizecmbto").value ;  
                        var vtotemp     =  document.getElementById("tempcmbto").value ; 

                        if(vfromcompo == '')
                        {
                              alert('Please select (from)composition');
                              document.getElementById("compo").focus()
                              return false;
                        }
                        else if(vfromsize =='')
                        {
                              alert('Please select (from)rod size');
                              document.getElementById("newsizecmb").focus()
                              return false;
                        }
                        else if(vfromtemp =='')
                        {
                              alert('Please select (from)temperature');
                              document.getElementById("newtempcmb").focus()
                              return false;
                        }
                        else if(vtocompo =='')
                        {
                              alert('Please select (to)composition');
                              document.getElementById("compoto").focus()
                              return false;
                        }
                        else if(vtosize =='')
                        {
                              alert('Please select (to)rod size');
                              document.getElementById("sizecmbto").focus()
                              return false;
                        }
                        else if(vtotemp =='')
                        {
                              alert('Please select (to)temperature');
                              document.getElementById("tempcmbto").focus()
                              return false;
                        }
                        else
                        {
                                    //alert(vfromcompo); alert(vtocompo); alert(vfromsize); alert(vtosize);
                                    //alert(vfromtemp); alert(vtotemp);
                                    if((vfromcompo == vtocompo) &&  (vfromsize == vtosize)  &&  (vfromtemp == vtotemp))
                                    {                 
                                          alert("Please enter different combinations for copy functionality");
                                          return false;
                                    }
                                    else
                                    {
                                          var returnvalue = validateservoprograms();

                                          if(returnvalue == true)
                                          {
                                                document.getElementById('compo1').disabled = false;
                                                document.getElementById('newsizecmb').disabled = false;

                                                document.getElementById('newtempcmb').disabled = false; 
                                                return true;
                                          }
                                          if(returnvalue == false)
                                          {
                                          return false;
                                          } 
                                          
                                    }   
                        }

            }
            else
            {
                  return false;
            }

 }     
 //=================================================================================================   
 function validateservoprograms()
 {
    // alert('in');
     y = document.getElementById("myTable").rows.length;
    // alert(y);
    //  return false;
     for(var i= 1 ; i< y  ; i++)
         {
          var x = document.getElementById("myTable").rows[i].cells  ;
          var row = $(x).closest('tr');

          var vcycle_time  = row.find('.cycle_time').val();
          var vreq_length  = row.find('.req_length').val();
          var vfwd_stk     = row.find('.fwd_stk').val();

          var vfwd_stk_time  = row.find('.fwd_stk_time').val();
          var vfwd_dwel_time = row.find('.fwd_dwel_time').val();

          var vrev_stk_time  = row.find('.rev_stk_time').val();
          var vrev_dwel_time = row.find('.rev_dwel_time').val();
          var vrev_stk       = row.find('.rev_stk').val();

          var vrev2_stk_time  = row.find('.rev2_stk_time').val();
          var vrev2_dwel_time = row.find('.rev2_dwel_time').val();

          var vrev2_stk       = row.find('.rev2_stk').val();
          var vrd_cycle_time  = row.find('.rd_cycle_time').val();
          var vrd_req_length  = row.find('.rd_req_length').val();

          var vrd_fwd_stk          = row.find('.rd_fwd_stk').val();
          var vrd_fwd_stk_time     = row.find('.rd_fwd_stk_time').val();
          var vrd_fwd_dwel_time    = row.find('.rd_fwd_dwel_time').val();

          var vrd_rev_stk_time     = row.find('.rd_rev_stk_time').val();
          var vrd_rev_dwel_time    = row.find('.rd_rev_dwel_time').val();

          var vrd_rev_stk          =  row.find('.rd_rev_stk').val();

          var vrd_rev2_stk_time    = row.find('.rd_rev2_stk_time').val();
          var vrd_rev2_dwel_time   = row.find('.rd_rev2_dwel_time').val();

          var vrd_rev2_stk         = row.find('.rd_rev2_stk').val();

          var vramp_up_laststep    = row.find('.ramp_up_laststep').val();
          var vramp_down_laststep  = row.find('.ramp_down_laststep').val();

          var vswitch1             = row.find('.switch1').val();
          var vswitch2             = row.find('.switch2').val();

          var invalid = 0;

          if(vcycle_time =='')
          {
                alert('Please enter cycle time');
                row.find('.cycle_time').focus();
                row.find('.cycle_time').val('');
                invalid = invalid + 1 ;
                return false;
          } 
          else if(vreq_length =='' || vreq_length < 0)
          {
                alert('Please enter req_length');
                row.find('.req_length').focus();
                row.find('.req_length').val('');
                invalid = invalid + 1 ;
                return false;
          } 
          else if(vfwd_stk =='' || vfwd_stk < 0)
          {
                alert('Please enter fwd_stk');
                row.find('.fwd_stk').focus();
                row.find('.fwd_stk').val('');
                invalid = invalid + 1 ;
                return false;
          } 
          else if(vfwd_stk_time =='' || vfwd_stk_time < 0)
          {
                alert('Please enter fwd_stk_time');
                row.find('.fwd_stk_time').focus();
                row.find('.fwd_stk_time').val('');
                invalid = invalid + 1 ;
                return false;
          } 
          else if(vfwd_dwel_time =='' || vfwd_dwel_time < 0)
          {
                alert('Please enter fwd_dwel_time');
                row.find('.fwd_dwel_time').focus();
                row.find('.fwd_dwel_time').val(''); 
                invalid = invalid + 1 ;
                return false;
          } 
          else if(vrev_stk_time =='' || vrev_stk_time < 0)
          {
                alert('Please enter rev_stk_time');
                row.find('.rev_stk_time').focus();
                row.find('.rev_stk_time').val(''); 
                invalid = invalid + 1 ;
                return false;
          }  
          else if(vrev_dwel_time =='' || vrev_dwel_time < 0)
          {
                alert('Please enter rev_dwel_time');
                row.find('.rev_dwel_time').focus();
                row.find('.rev_dwel_time').val('');  
                invalid = invalid + 1 ;
                return false;
          }    
          else if(vrev_stk =='' || vrev_stk < 0)
          {
                alert('Please enter rev_stk');
                row.find('.rev_stk').focus();
                row.find('.rev_stk').val('');  
                invalid = invalid + 1 ; 
                return false;
          }  
          else if(vrev2_stk_time =='' || vrev2_stk_time < 0)
          {
                alert('Please enter rev2_stk_time');
                row.find('.rev2_stk_time').focus();
                row.find('.rev2_stk_time').val('');
                invalid = invalid + 1 ;
                return false;
          } 
          else if(vrev2_dwel_time =='' || vrev2_dwel_time < 0)
          {
                alert('Please enter rev2_dwel_time');
                row.find('.rev2_dwel_time').focus();
                row.find('.rev2_dwel_time').val('');
                invalid = invalid + 1 ;
                return false;
          } 
          else if(vrev2_stk == '' || vrev2_stk < 0 )
          {
                alert('Please enter rev2_stk');
                row.find('.rev2_stk').focus();
                row.find('.rev2_stk').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vrd_cycle_time == '')
          {
                alert('Please enter rd_cycle_time');
                row.find('.rd_cycle_time').focus();
                row.find('.rd_cycle_time').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vrd_req_length == '' ||  vrd_req_length < 0 )
          {
                alert('Please enter rd_req_length');
                row.find('.rd_req_length').focus();
                row.find('.rd_req_length').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vrd_fwd_stk == '' ||  vrd_fwd_stk < 0 )
          {
                alert('Please enter rd_fwd_stk');
                row.find('.rd_fwd_stk').focus();
                row.find('.rd_fwd_stk').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vrd_fwd_stk_time == '' ||  vrd_fwd_stk_time < 0 )
          {
                alert('Please enter rd_fwd_stk_time');
                row.find('.rd_fwd_stk_time').focus();
                row.find('.rd_fwd_stk_time').val('');
                invalid = invalid + 1 ;
                return false;  
          }
          else if(vrd_fwd_dwel_time == '' ||  vrd_fwd_dwel_time < 0 )
          {
                alert('Please enter rd_fwd_dwel_time');
                row.find('.rd_fwd_dwel_time').focus();
                row.find('.rd_fwd_dwel_time').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vrd_rev_stk_time == '' ||  vrd_rev_stk_time < 0 )
          {
                alert('Please enter rd_rev_stk_time');
                row.find('.rd_rev_stk_time').focus();
                row.find('.rd_rev_stk_time').val('');
                invalid = invalid + 1 ;
                return false;  
          }
          else if(vrd_rev_dwel_time == '' ||  vrd_rev_dwel_time < 0 )
          {
                alert('Please enter rd_rev_dwel_time');
                row.find('.rd_rev_dwel_time').focus();
                row.find('.rd_rev_dwel_time').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vrd_rev_stk == '' || vrd_rev_dwel_time < 0)
          {
                alert('Please enter rd_rev_stk');
                row.find('.rd_rev_stk').focus();
                row.find('.rd_rev_stk').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vrd_rev2_stk_time == '' ||  vrd_rev2_stk_time < 0 )
          {
                alert('Please enter rd_rev2_stk_time');
                row.find('.rd_rev2_stk_time').focus();
                row.find('.rd_rev2_stk_time').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vrd_rev2_dwel_time == '' ||  vrd_rev2_dwel_time < 0 )
          {
                alert('Please enter rd_rev2_dwel_time');
                row.find('.rd_rev2_dwel_time').focus();
                row.find('.rd_rev2_dwel_time').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vrd_rev2_dwel_time == '' ||  vrd_rev2_dwel_time < 0 )
          {
                alert('Please enter rd_rev2_dwel_time');
                row.find('.rd_rev2_dwel_time').focus();
                row.find('.rd_rev2_dwel_time').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vrd_rev2_stk == '' || vrd_rev2_stk <=0)
          {
                alert('Please enter rd_rev2_stk');
                row.find('.rd_rev2_stk').focus();
                row.find('.rd_rev2_stk').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vramp_up_laststep == '' ||  vramp_up_laststep <=0)
          {
                alert('Please enter ramp_up_laststep');
                row.find('.ramp_up_laststep').focus();
                row.find('.ramp_up_laststep').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vramp_down_laststep == '' ||  vramp_down_laststep <=0)
          {
                alert('Please enter ramp_down_laststep');
                row.find('.ramp_down_laststep').focus();
                row.find('.ramp_down_laststep').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vswitch1 == '' ||  vswitch1 <=0)
          {
                alert('Please enter switch1');
                row.find('.switch1').focus();
                row.find('.switch1').val('');
                invalid = invalid + 1 ;
                return false;
          }
          else if(vswitch2 == '' ||  vswitch2 <=0)
          {
                alert('Please enter switch2');
                row.find('.switch2').focus();
                row.find('.switch2').val('');
                invalid = invalid + 1 ;
                return false;
          }
            

         } 

         if(invalid == 0)
          {
            $(".post_row_count").val(y);
            document.getElementById('compo1').disabled = false;
            document.getElementById('newsizecmb').disabled = false;
            document.getElementById('newtempcmb').disabled = false;

            var xhttp = new XMLHttpRequest();
            var url = '/servo_programs';
            xhttp.open('POST', url);
            xhttp.setRequestHeader('X-CSRF-TOKEN',   $('meta[name="csrf-token"]').attr('content'));
            xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhttp.onreadystatechange = function() {//Call a function when the state changes.
            if(xhttp.readyState == 4 && xhttp.status == 200)
            {
            alert(xhttp.responseText);
            }
            }
            xhttp.send();  
            return true;
          }
 }   
 //=================================================================================================
function compovalidation()
{
    var compo = document.getElementById('compo1').value;
    
    var compoarray = <?php echo $compositions;?>;
    var compo_flag = 0;
    for(var i=0; i < compoarray.length; i++)
    {
        if(compoarray[i] == compo)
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
}

function isNumber(el , evt) {
    evt = (evt) ? evt : window.event;
    var number = el.value.split('.');
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    
    if (charCode < 48 || charCode > 57) {
        return false;
    }
    return true;
}

function AllowDecimal(el , evt) {
    evt = (evt) ? evt : window.event;
    var number = el.value.split('.');
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if(number.length > 1 && charCode == 46){
         return false;
    }
    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}
</script>

@stop
@section('js')
  
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>

@endsection