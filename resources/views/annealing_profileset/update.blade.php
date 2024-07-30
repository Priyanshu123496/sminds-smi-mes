
{!! Form::open(['id'=>'frm']) !!}

<?php
error_reporting(0);

//echo $item_ledger->SWG;
?>
   
<style>
.form-control{

}
</style>
<?php

      $sv1   = $selectedprofiledata[0]->Sv1;
      $ramp1 = $selectedprofiledata[0]->Ramp1;
      $out1  = $selectedprofiledata[0]->Out1;

      $sv2   = $selectedprofiledata[0]->Sv2;
      $soak2 = $selectedprofiledata[0]->Soak2;
      $out2  = $selectedprofiledata[0]->Out2;

      $sv3   = $selectedprofiledata[0]->Sv3;
      $ramp3 = $selectedprofiledata[0]->Ramp3;
      $out3 =  $selectedprofiledata[0]->Out3;

      $sv4  =  $selectedprofiledata[0]->Sv4;
      $soak4 = $selectedprofiledata[0]->Soak4;
      $out4 = $selectedprofiledata[0]->Out4;

      $sv5   =  $selectedprofiledata[0]->Sv5;
      $ramp5 =  $selectedprofiledata[0]->Ramp5;
      $out5  =  $selectedprofiledata[0]->Out5;

      $sv6   =  $selectedprofiledata[0]->Sv6;
      $soak6 =  $selectedprofiledata[0]->Soak6;
      $out6  =  $selectedprofiledata[0]->Out6;

      $sv7   = $selectedprofiledata[0]->Sv7;
      $ramp7 =  $selectedprofiledata[0]->Ramp7;
      $out7  =  $selectedprofiledata[0]->Out7;

      $sv8   = $selectedprofiledata[0]->Sv8;
      $soak8 =  $selectedprofiledata[0]->Soak8;
      $out8  =  $selectedprofiledata[0]->Out8;

?>
<div class="modal-header">
    <h5 class="modal-title">New Annealing Profile</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body" >
     <p style='color:red'><b>* Mandatory Fields</b></p>


      <div  class='table-responsive' style='width:100%;overflow:auto;'>
      <table  id='anntable' cellpadding='5'>
      <tr>
				<td><center></center></td>
				<td><center>SV</center>&nbsp;</td>
				<td><center>Ramp Time</center>&nbsp;</td>
				<td><center>Soak Time</center>&nbsp;</td>
				<td><center>Out<center>&nbsp;</td>

			</tr>



     <tr>
     <td><center>1</center>&nbsp;</td>    
     <td><center><font color='red'> * </font><input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_sv1' id='e_sv1' value='<?php echo $sv1; ?>' required min='1' ></center>&nbsp;</td>
     <td><center><font color='red'> * </font><input  class='form-control input-sm'type='number'  style='width:60px;display:inline'   name='rt1'  value='<?php echo $ramp1; ?>' required min='1' ></center>&nbsp;</td>
     <td></td>
     <td><center><font color='red'> * </font><input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_out1' value='<?php echo $out1; ?>' required min='1' ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>2</center>&nbsp;</td>
     <td><center><font color='red'> * </font><input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_sv2' value='<?php echo $sv2; ?>' required min='1'  ></center>&nbsp;</td>
     <td></td>
     <td><center><font color='red'> * </font><input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='st2' value='<?php echo $soak2; ?>' required min='1' ></center>&nbsp;</td>
     <td><center><font color='red'> * </font><input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_out2' value='<?php echo $out2; ?>'  required min='1'></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>3</center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm'  type='number'  style='width:60px;display:inline'   name='e_sv3' value='<?php echo $sv3; ?>'  ></center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='rt3' value='<?php echo $ramp3; ?>'></center>&nbsp;</td>
     <td></td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_out3' value='<?php echo $out3; ?>'  ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>4</center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_sv4' value='<?php echo $sv4; ?>'  ></center>&nbsp;</td>
     <td></td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='st4' value='<?php echo $soak4; ?>'  ></center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_out4' value='<?php echo $out4; ?>'  ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>5</center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_sv5' value='<?php echo $sv5; ?>'  ></center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='rt5' value='<?php echo $ramp5; ?>'  ></center>&nbsp;</td>
     <td></td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_out5' value='<?php echo $out5; ?>'  ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>6</center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_sv6' value='<?php echo $sv6; ?>'  ></center>&nbsp;</td>
     <td></td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='st6' value='<?php echo $soak6; ?>'  ></center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number'  style='width:60px;display:inline'   name='e_out6' value='<?php echo $out6; ?>' ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>7</center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input type='number'  style='width:60px;display:inline'   class='form-control input-sm' name='e_sv7' value='<?php echo $sv7; ?>'  ></center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input type='number'  style='width:60px;display:inline'   class='form-control input-sm' name='rt7' value='<?php echo $ramp7; ?>'></center>&nbsp;</td>
     <td></td>
     <td><center>&nbsp;&nbsp;<input type='number'  style='width:60px;display:inline'   class='form-control input-sm' name='e_out7' value='<?php echo $out7; ?>'  ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>8</center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input type='number'  style='width:60px;display:inline'   class='form-control input-sm' name='e_sv8' value='<?php echo $sv8; ?>'  ></center>&nbsp;</td>
     <td></td>
     <td><center>&nbsp;&nbsp;<input type='number'  style='width:60px;display:inline'   class='form-control input-sm' name='st8' value='<?php echo $soak8; ?>'  ></center>&nbsp;</td>
     <td><center>&nbsp;&nbsp;<input type='number'  style='width:60px;display:inline'   class='form-control input-sm' name='e_out8' value='<?php echo $out8; ?>'  ></center>&nbsp;</td>
   </tr>


    </table>

    </div>


</div>

<div class="modal-footer" style='justify-content:center'><!--  -->
    {!! Form::submit("Update",["class"=>"btn btn-primary" , 'style'=>'padding-left:15px;padding-right:15px' , 'onclick'=>'return validate_form();'])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>

<div style='padding-left:10px;'>
      Note: For any value in Out1 to Out8 enter its 10th multiple. <br>
      eg 100 * 10 = 1000 (actual value 100 . Entered value 1000)
</div><br><br>


{!! Form::close() !!}