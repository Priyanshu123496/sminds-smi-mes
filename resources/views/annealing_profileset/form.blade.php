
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
      <td><center><input class='form-control input-sm' type='number' name='e_sv1' value='0'  style='width:65px' ></center>&nbsp;</td>
      <td><center><input  class='form-control input-sm'type='number' name='rt1' value='0' style='width:65px' ></center>&nbsp;</td>
      <td></td>
      <td><center><input class='form-control input-sm' type='number' name='e_out1' value='0' style='width:65px' ></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>2</center>&nbsp;</td>
      <td><center><input class='form-control input-sm' type='number' name='e_sv2' value='0' style='width:65px' ></center>&nbsp;</td>
      <td></td>
      <td><center><input class='form-control input-sm' type='number' name='st2' value='0' style='width:65px' ></center>&nbsp;</td>
      <td><center><input class='form-control input-sm' type='number' name='e_out2' value='0' style='width:65px'></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>3</center></td>
      <td><center><input class='form-control input-sm'  type='number' name='e_sv3' value='0' style='width:65px' ></center>&nbsp;</td>
      <td><center><input class='form-control input-sm' type='number' name='rt3' value='0' style='width:65px' ></center>&nbsp;</td>
      <td></td>
      <td><center><input class='form-control input-sm' type='number' name='e_out3' value='0' style='width:65px' ></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>4</center></td>
      <td><center><input class='form-control input-sm' type='number' name='e_sv4' value='0' style='width:65px'></center>&nbsp;</td>
      <td></td>
      <td><center><input class='form-control input-sm' type='number' name='st4' value='0' style='width:65px' ></center>&nbsp;</td>
      <td><center><input class='form-control input-sm' type='number' name='e_out4' value='0' style='width:65px' ></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>5</center></td>
      <td><center><input class='form-control input-sm' type='number' name='e_sv5' value='0' style='width:65px' ></center>&nbsp;</td>
      <td><center><input class='form-control input-sm' type='number' name='rt5' value='0' style='width:65px' ></center>&nbsp;</td>
      <td></td>
      <td><center><input class='form-control input-sm' type='number' name='e_out5' value='0' style='width:65px' ></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>6</center></td>
      <td><center><input class='form-control input-sm' type='number' name='e_sv6' value='0' style='width:65px' ></center>&nbsp;</td>
      <td></td>
      <td><center><input class='form-control input-sm' type='number' name='st6' value='0' style='width:65px' ></center>&nbsp;</td>
      <td><center><input class='form-control input-sm' type='number' name='e_out6' value='0' style='width:65px' ></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>7</center>&nbsp;</td>
      <td><center><input type='number' class='form-control input-sm' name='e_sv7' value='0' style='width:65px' ></center>&nbsp;</td>
      <td><center><input type='number' class='form-control input-sm' name='rt7' value='0' style='width:65px'></center>&nbsp;</td>
      <td></td>
      <td><center><input type='number' class='form-control input-sm' name='e_out7' value='0' style='width:65px'></center>&nbsp;</td>
    </tr>

    <tr>
      <td><center>8</center></td>
      <td><center><input type='number' class='form-control input-sm' name='e_sv8' value='0' style='width:65px'></center>&nbsp;</td>
      <td></td>
      <td><center><input type='number' class='form-control input-sm' name='st8' value='0' style='width:65px'></center>&nbsp;</td>
      <td><center><input type='number' class='form-control input-sm' name='e_out8' value='0' style='width:65px' ></center>&nbsp;</td>
    </tr>

<!-- 
    <tr><br>
    <td colspan='5'><center><br><input type='submit' name='submit' value='submit' class='btn btn-primary' style='font-size:14px;'  ></center></td>
    </tr> -->
    </table>

    </div>


</div>

<div class="modal-footer" style='justify-content:center'><!--  -->
    {!! Form::submit("Save",["class"=>"btn btn-primary" , 'style'=>'padding-left:15px;padding-right:15px' , 'onclick'=>'return validate_form();'])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>

{!! Form::close() !!}