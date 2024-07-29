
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

     echo  $sv1   = $selectedprofiledata[0]->Sv1;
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
    <h5 class="modal-title">New Annealing Type</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body" >
     <font color='red'><b>* Mandatory Fields</b></font>


      <div  class='table-responsive' style='width:100%;overflow:auto;'>
      <table  id='anntable' cellpadding='5'>
      <tr>
				<td><center></center></td>
				<td><center>SV</center></td>
				<td><center>Ramp Time</center></td>
				<td><center>Soak Time</center></td>
				<td><center>Out<center></td>

			</tr>



     <tr>
     <td><center>1</center>&nbsp;</td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_sv1' value='{{ $sv1 }}'  ></center>&nbsp;</td>
     <td><center><input  class='form-control input-sm'type='number'  style='width:65px'   name='rt1' value='{{ $ramp1 }}'  ></center>&nbsp;</td>
     <td></td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_out1' value='{{ $out1 }}'  ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>2</center>&nbsp;</td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_sv2' value='{{ $sv2 }}'  ></center>&nbsp;</td>
     <td></td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='st2' value='{{ $soak2 }}'  ></center>&nbsp;</td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_out2' value='{{ $out2 }}'  ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>3</center></td>
     <td><center><input class='form-control input-sm'  type='number'  style='width:65px'   name='e_sv3' value='{{ $sv3 }}'  ></center>&nbsp;</td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='rt3' value='{{ $ramp3 }}'></center>&nbsp;</td>
     <td></td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_out3' value='{{ $out3 }}'  ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>4</center></td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_sv4' value='{{ $sv4 }}'  ></center>&nbsp;</td>
     <td></td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='st4' value='{{ $soak4 }}'  ></center>&nbsp;</td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_out4' value='{{ $out4 }}'  ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>5</center></td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_sv5' value='{{ $sv5 }}'  ></center>&nbsp;</td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='rt5' value='{{ $ramp5 }}'  ></center>&nbsp;</td>
     <td></td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_out5' value='{{ $out5 }}'  ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>6</center></td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_sv6' value='{{ $sv6 }}'  ></center>&nbsp;</td>
     <td></td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='st6' value='{{ $soak6 }}'  ></center>&nbsp;</td>
     <td><center><input class='form-control input-sm' type='number'  style='width:65px'   name='e_out6' value='{{ $out6}}' ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>7</center>&nbsp;</td>
     <td><center><input type='number'  style='width:65px'   class='form-control input-sm' name='e_sv7' value='{{ $sv7 }}'  ></center>&nbsp;</td>
     <td><center><input type='number'  style='width:65px'   class='form-control input-sm' name='rt7' value='{{ $ramp7 }}'></center>&nbsp;</td>
     <td></td>
     <td><center><input type='number'  style='width:65px'   class='form-control input-sm' name='e_out7' value='{{ $out7 }}'  ></center>&nbsp;</td>
   </tr>

   <tr>
     <td><center>8</center></td>
     <td><center><input type='number'  style='width:65px'   class='form-control input-sm' name='e_sv8' value='{{ $sv8 }}'  ></center>&nbsp;</td>
     <td></td>
     <td><center><input type='number'  style='width:65px'   class='form-control input-sm' name='st8' value='{{ $soak8 }}'  ></center>&nbsp;</td>
     <td><center><input type='number'  style='width:65px'   class='form-control input-sm' name='e_out8' value='{{ $out8 }}'  ></center>&nbsp;</td>
   </tr>


    </table>

    </div>


</div>

<div class="modal-footer" style='justify-content:center'><!--  -->
    {!! Form::submit("Update",["class"=>"btn btn-primary" , 'style'=>'padding-left:15px;padding-right:15px' , 'onclick'=>'return validate_form();'])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>

{!! Form::close() !!}