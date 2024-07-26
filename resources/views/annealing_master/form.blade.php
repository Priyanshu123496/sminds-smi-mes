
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
        <input type='text' autocomplete='off' class='form-control input-sm' name='annealing_type' id='annealing_type' required onchange="return check_unique_name(this);"/>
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
                    $temp_val = $profiles[$key]->p_value.'_'.$profiles[$key]->Sv1.'Sv1_'.$profiles[$key]->Ramp1.'Ramp1_'.$profiles[$key]->Out1.'Out1_'.$profiles[$key]->Sv2.'Sv2_'.$profiles[$key]->Soak2.'Soak2_'.$profiles[$key]->Out2.'Out2';
					
                    echo "<option value='".$profiles[$key]->profile_id."' >".$temp_val."</option>";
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
   var temp_type =   document.getElementById('annealing_type').value.trim() ;
   var profile   =   document.getElementById('profile_cmb').value;

   if(temp_type =='')
   {
        alert('Please enter annealing type');
        document.getElementById('annealing_type').value = '';
        document.getElementById('annealing_type').focus();
        return false;
   }
   else if(profile =='')
   {
        alert('Please select profile');       
        document.getElementById('profile_cmb').focus();
        return false;
   }
   else
   {
    return true;
   }
    
}
function check_unique_name(obj)
{
   var vname = obj.name;
   var vid   = obj.id;
   var vval  = obj.value;
   var trimmed_value = vval.trim();
   var existing_type_arr = <?php if($annealing_type){echo json_encode($annealing_type);}?>;
   var flag = 0;
   console.log(existing_type_arr.length);
   for(var i=0 ; i < existing_type_arr.length ; i++)
        {
            var trimmed_existing_type = existing_type_arr[i].annealing_type;
            if(vval.toUpperCase() == trimmed_existing_type.toUpperCase())
              {
                flag++;
                break;
              }
        }

   if(flag > 0)
   {
        alert('This annealing type already exists.Please enter another name');
        document.getElementById(vid).value = '';
        return false;
   }
   else
   {
    return true;
   }
   

}


//=======================================================================================
</script>