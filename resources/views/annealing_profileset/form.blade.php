
{!! Form::open(['id'=>'frm']) !!}

<?php
error_reporting(0);

//echo $item_ledger->SWG;
?>
   
<style>
.form-control{

}
</style>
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
				<td><center></center>&nbsp;</td>
				<td><center>SV</center>&nbsp;</td>
				<td><center>Ramp Time</center>&nbsp;</td>
				<td><center>Soak Time</center>&nbsp;</td>
				<td><center>Out<center>&nbsp;</td>

			</tr>



      <tr>
      <td><center>1</center>&nbsp;</td>
      <td><center><font color='red'> * </font><input class='form-control input-sm' type='number' name='e_sv1' value='0'  style='width:60px;display:inline'  required min='1'></center>&nbsp;</td>
      <td><center><font color='red'> * </font><input  class='form-control input-sm'type='number' name='rt1' value='0' style='width:60px;display:inline'  required min='1' ></center>&nbsp;</td>
      <td></td>
      <td><center><font color='red'> * </font><input class='form-control input-sm' type='number' name='e_out1' value='0' style='width:60px;display:inline' required min='1' ></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>2</center>&nbsp;</td>
      <td><center><font color='red'> * </font><input class='form-control input-sm' type='number' name='e_sv2' value='0' style='width:60px;display:inline'  required min='1'></center>&nbsp;</td>
      <td></td>
      <td><center><font color='red'> * </font><input class='form-control input-sm' type='number' name='st2' value='0' style='width:60px;display:inline'  required min='1'></center>&nbsp;</td>
      <td><center><font color='red'> * </font><input class='form-control input-sm' type='number' name='e_out2' value='0' style='width:60px;display:inline'  required min='1'></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>3</center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm'  type='number' name='e_sv3' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='rt3' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
      <td></td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='e_out3' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>4</center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='e_sv4' value='0' style='width:60px;display:inline'></center>&nbsp;</td>
      <td></td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='st4' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='e_out4' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>5</center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='e_sv5' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='rt5' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
      <td></td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='e_out5' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>6</center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='e_sv6' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
      <td></td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='st6' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input class='form-control input-sm' type='number' name='e_out6' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>7</center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input type='number' class='form-control input-sm' name='e_sv7' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input type='number' class='form-control input-sm' name='rt7' value='0' style='width:60px;display:inline'></center>&nbsp;</td>
      <td></td>
      <td><center>&nbsp;&nbsp;<input type='number' class='form-control input-sm' name='e_out7' value='0' style='width:60px;display:inline'></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>8</center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input type='number' class='form-control input-sm' name='e_sv8' value='0' style='width:60px;display:inline'></center>&nbsp;</td>
      <td></td>
      <td><center>&nbsp;&nbsp;<input type='number' class='form-control input-sm' name='st8' value='0' style='width:60px;display:inline'></center>&nbsp;</td>
      <td><center>&nbsp;&nbsp;<input type='number' class='form-control input-sm' name='e_out8' value='0' style='width:60px;display:inline' ></center>&nbsp;</td>
    </tr>

<!-- 
    <tr><br>
    <td colspan='5'><center><br><input type='submit' name='submit' value='submit' class='btn btn-primary' style='font-size:14px;'  ></center>&nbsp;</td>
    </tr> -->
    </table>
    <br><br>
    

    </div>


</div>

<div class="modal-footer" style='justify-content:center'><!--  -->
    {!! Form::submit("Save",["class"=>"btn btn-primary" , 'style'=>'padding-left:15px;padding-right:15px' , 'onclick'=>'return validate_form();'])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
   
</div>
<div style='padding-left:10px;'>
      Note: For any value in Out1 to Out8 enter its 10th multiple. <br>
      eg 100 * 10 = 1000 (actual value 100 . Entered value 1000)
</div><br><br>

{!! Form::close() !!}