
{!! Form::open(['id'=>'frm']) !!}

<?php
error_reporting(0);

//echo $item_ledger->SWG;
?>
   
<style>

</style>
<div class="modal-header">
    <h5 class="modal-title">New Annealing Type</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body" >
<font color='red'><b>* Mandatory Fields</b></font>


  <!--------------------------------------------------------------------------------------------------------------------------------------------------->

  <div class="form-group row">
      <label class="col-form-label col-sm-2">Annealing Type <font color='red'>*</font></label>

     
      <div class="col-sm-10">
        <input type='text' class='form-control input-sm' name='annealing_type' id='annealing_type' value='{{ $annealing_type[0]->annealing_type }}'required/>
       </div>
  </div>
  <!--------------------------------------------------------------------------------------------------------------------------------------------------->

  <div class="form-group row">
      <label class="col-form-label col-sm-2">Profile Id <font color='red'>*</font></label>
      <div class="col-sm-10">
     
		<select id="profile_cmb" name="profile_cmb" class='form-control input-sm' required>
                <option value="">Select</option>
				<?php
				foreach ($profiles as $key => $value)
				{
                    $temp_profile_id = $annealing_type[0]->profile_id;
                    $temp_val        = $profiles[$key]->p_value.'_'.$profiles[$key]->Sv1.'Sv1_'.$profiles[$key]->Ramp1.'Ramp1_'.$profiles[$key]->Out1.'Out1_'.$profiles[$key]->Sv2.'Sv2_'.$profiles[$key]->Soak2.'Soak2_'.$profiles[$key]->Out2.'Out2';
					?>
                    <option value='<?php echo $profiles[$key]->profile_id;?>' <?php if($temp_profile_id == $profiles[$key]->profile_id) { ?>selected<?php } ?>><?php echo $temp_val;?></option>
                    <?php
				}
				?>
			</select>

   
       </div>
  </div>



  <!--------------------------------------------------------------------------------------------------------------------------------------------------->

</div>
<div class="modal-footer" style='justify-content:center'><!--  -->
    {!! Form::submit("Save",["class"=>"btn btn-primary" , 'style'=>'padding-left:15px;padding-right:15px' , 'onclick'=>'return validate_form();'])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>

{!! Form::close() !!}
<!-- number validation -->
<script type="text/javascript">
//======================================================================================
function validate_form()
{
   
}


//=======================================================================================
</script>