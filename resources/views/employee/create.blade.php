{!! Form::open(['id'=>'frm']) !!}


<div class="modal-header">
    <h5 class="modal-title">{{'New'}} Employee</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<div class="modal-body">
<font color='red'><b>* Mandatory Fields</b></font>

<?php //print_r($employees_data);?>

<div class="form-group row">  
        
        <label for="emp_name" class='col-form-label col-sm-3' >Employee Name <font color='red'>*</font> </label> 
        <div class="col-sm-7">      
        <input type='text' name='emp_name' id='emp_name' class='form-control input-sm' required/>
        </div> 
</div>


<div class="form-group row">  
        
        <label for="emp_name" class='col-form-label col-sm-3' >Employee role <font color='red'>*</font> </label> 
        <div class="col-sm-7">      
        <select name='emp_role' id='emp_role' class='form-control input-sm' >
        <?php foreach($employees_role_data as $ekey => $evalue) { ?>    
        <option value="<?php echo $employees_role_data[$ekey]->role ; ?>"><?php echo $employees_role_data[$ekey]->role ; ?></option>
        <?php  } ?>  
        </select>
        </div> 
</div>


</div>
<div class="modal-footer" style='justify-content:flex-start;'>
    
    {!! Form::submit("Save",["class"=>"btn btn-primary","onclick"=>"return consolidate();"])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>
{!! Form::close() !!}


<script>
function consolidate()
{
    //alert('in conso');
   
}   

</script>