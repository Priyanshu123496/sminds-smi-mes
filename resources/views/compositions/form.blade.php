@if(isset($composition))
    {!! Form::model($composition,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
  <!-- For Insert and Update composition data -->
<div class="modal-header">
    <h5 class="modal-title">{{isset($composition)?'Edit':'New'}} Composition</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>

</div>
<?php error_reporting(0);?>
<div class="modal-body">


      <div class="col-md-12">

  </div>
    <div class="form-group row required">
    {!! Form::label("compo_name","Composition Name",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("compo_name",null,["class"=>"form-control qty1".($errors->has('compo_name')?" is-invalid":""),'placeholder'=>'Composition Name','id'=>'compo','required']) !!}
            <span id="error-name" class="invalid-feedback"></span>
            
        </div>
    </div>

    <div class="form-group row">
    {!! Form::label("cu","Copper(Cu)",["class"=>"col-form-label col-md-3"]) !!}
        
        <div class="col-md-3">
            {!! Form::text("cumin",null,["class"=>"form-control qty1".($errors->has('cu')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'cu' ]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("cumax",null,["class"=>"form-control qty1".($errors->has('cu')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'cumax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='cu_required' id='cu_required' <?php if($composition->cu_required >= 1) { ?> checked <?php }  ?> onclick='toggle_textbox(this.id , "cu_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='cu_per' id='cu_per' class='form-control input-sm' value='<?php echo $composition->cu;?>' min='0' <?php if((float)$composition->cu_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/>
        </div>

    </div>

    <div class="form-group row">
    {!! Form::label("zn","Zinc(Zn)",["class"=>"col-form-label col-md-3"]) !!}
        
        <div class="col-md-3">
            {!! Form::text("znmin",null,["class"=>"form-control qty1".($errors->has('zn')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'znmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("znmax",null,["class"=>"form-control qty1".($errors->has('zn')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'znmax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='zn_required' id='zn_required' <?php if($composition->zn_required >= 1) { ?> checked <?php } ?> onclick='toggle_textbox(this.id , "zn_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='zn_per' id='zn_per' class='form-control input-sm' value='<?php echo $composition->zn_per;?>'  min='0' <?php if((float)$composition->zn_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/>
        </div>

    </div>

    <div class="form-group row">
    {!! Form::label("sn","Tin(Sn)",["class"=>"col-form-label col-md-3"]) !!}
       
        <div class="col-md-3">
            {!! Form::text("snmin",null,["class"=>"form-control qty1".($errors->has('sn')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'snmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("snmax",null,["class"=>"form-control qty1".($errors->has('sn')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'snmax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='sn_required' id='sn_required' <?php if($composition->sn_required >= 1) { ?> checked <?php } ?> onclick='toggle_textbox(this.id , "sn_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='sn_per' id='sn_per' class='form-control input-sm' value='<?php echo $composition->sn_per;?>'  min='0' <?php if((float)$composition->sn_per <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?> />
        </div>

    </div>

    <div class="form-group row">
    {!! Form::label("pb","Led(Pb)",["class"=>"col-form-label col-md-3"]) !!}
       
        <div class="col-md-3">
            {!! Form::text("pbmin",null,["class"=>"form-control qty1".($errors->has('pb')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'pbmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("pbmax",null,["class"=>"form-control qty1".($errors->has('pb')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'pbmax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='pb_required' id='pb_required' <?php if($composition->pb_required >= 1) { ?> checked <?php } ?> onclick='toggle_textbox(this.id , "pb_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='pb_per' id='pb_per' class='form-control input-sm' value='<?php echo $composition->pb_per;?>'  min='0' <?php if((float)$composition->pb_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/>
        </div>


    </div>

    <div class="form-group row">
    {!! Form::label("ni","Nickle(Ni)",["class"=>"col-form-label col-md-3"]) !!}
        
        <div class="col-md-3">
            {!! Form::text("nimin",null,["class"=>"form-control qty1".($errors->has('ni')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'nimin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("nimax",null,["class"=>"form-control qty1".($errors->has('ni')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'nimax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='ni_required' id='ni_required' <?php if($composition->ni_required >= 1) { ?> checked <?php } ?> onclick='toggle_textbox(this.id , "ni_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='ni_per' id='ni_per' class='form-control input-sm'  value='<?php echo $composition->ni_per;?>'  min='0' <?php if((float)$composition->ni_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/>
        </div>

    </div>

    <div class="form-group row">
    {!! Form::label("fe","Iron(Fe)",["class"=>"col-form-label col-md-3"]) !!}
        
        <div class="col-md-3">
            {!! Form::text("femin",null,["class"=>"form-control qty1".($errors->has('fe')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'femin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("femax",null,["class"=>"form-control qty1".($errors->has('fe')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'femax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='fe_required' id='fe_required' <?php if($composition->fe_required >= 1) { ?> checked <?php } ?> onclick='toggle_textbox(this.id , "fe_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='fe_per' id='fe_per' class='form-control input-sm' value='<?php echo $composition->fe_per;?>'  min='0'  <?php if((float)$composition->fe_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/>
        </div>

    </div>

    <div class="form-group row">
    {!! Form::label("p","P Copper(p)",["class"=>"col-form-label col-md-3"]) !!}
       
        <div class="col-md-3">
            {!! Form::text("pmin",null,["class"=>"form-control qty1".($errors->has('p')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'pmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("pmax",null,["class"=>"form-control qty1".($errors->has('p')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'pmax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='p_required' id='p_required' <?php if($composition->p_required >= 1) { ?> checked <?php } ?> onclick='toggle_textbox(this.id , "p_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='p_per' id='p_per' class='form-control input-sm' value='<?php echo $composition->p_per;?>'  min='0' <?php if((float)$composition->p_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?> />
        </div>

    </div>

    <div class="form-group row">
    {!! Form::label("al","Aluminum(al)",["class"=>"col-form-label col-md-3"]) !!}
       
        <div class="col-md-3">
            {!! Form::text("almin",null,["class"=>"form-control qty1".($errors->has('al')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'almin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("almax",null,["class"=>"form-control qty1".($errors->has('al')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'almax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='al_required' id='al_required' <?php if($composition->al_required >= 1) { ?> checked <?php } else { ?> readOnly <?php } ?> onclick='toggle_textbox(this.id , "al_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='al_per' id='al_per' class='form-control input-sm' value='<?php echo $composition->al_per;?>'  min='0' <?php if((float)$composition->al_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/>
        </div>

    </div>

    <div class="form-group row">
    {!! Form::label("mn","Manganese(Mn)",["class"=>"col-form-label col-md-3"]) !!}
       
        <div class="col-md-3">
            {!! Form::text("mnmin",null,["class"=>"form-control qty1".($errors->has('mn')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'mnmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("mnmax",null,["class"=>"form-control qty1".($errors->has('mn')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'mnmax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='mn_required' id='mn_required' <?php if($composition->mn_required >= 1) { ?> checked <?php } ?> onclick='toggle_textbox(this.id , "mn_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='mn_per' id='mn_per' class='form-control input-sm' value='<?php echo $composition->mn_per;?>'   min='0' <?php if((float)$composition->mn_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/> 
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("bi","Bismuth(Bi)",["class"=>"col-form-label col-md-3"]) !!}
        
        <div class="col-md-3">
            {!! Form::text("bimin",null,["class"=>"form-control qty1".($errors->has('bi')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'bimin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("bimax",null,["class"=>"form-control qty1".($errors->has('bi')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'bimax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='bi_required' id='bi_required' <?php if($composition->bi_required >= 1) { ?> checked <?php } ?> onclick='toggle_textbox(this.id , "bi_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='bi_per' id='bi_per' class='form-control input-sm' value='<?php echo $composition->bi_per;?>'  min='0' <?php if((float)$composition->bi_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("si","Silicon(Si)",["class"=>"col-form-label col-md-3"]) !!}
       
        <div class="col-md-3">
            {!! Form::text("simin",null,["class"=>"form-control qty1".($errors->has('si')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'simin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("simax",null,["class"=>"form-control qty1".($errors->has('si')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'simax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='si_required' id='si_required' <?php if($composition->si_required >= 1) { ?> checked <?php } ?>  onclick='toggle_textbox(this.id , "si_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='si_per' id='si_per' class='form-control input-sm' value='<?php echo $composition->si_per;?>'  min='0' <?php if((float)$composition->si_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("as","Arsenic(As)",["class"=>"col-form-label col-md-3"]) !!}
       
        <div class="col-md-3">
            {!! Form::text("Arsmin",null,["class"=>"form-control qty1".($errors->has('as')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'asmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("Arsmax",null,["class"=>"form-control qty1".($errors->has('as')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'cumax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='as_required' id='as_required' <?php if($composition->Ars_required >= 1) { ?> checked <?php } ?>  onclick='toggle_textbox(this.id , "as_per");'/>
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='as_per' id='as_per' class='form-control input-sm' value='<?php echo $composition->Ars_per;?>'  min='0'  <?php if((float)$composition->Ars_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("s","Sulfur(S)",["class"=>"col-form-label col-md-3"]) !!}
       
        <div class="col-md-3">
            {!! Form::text("smin",null,["class"=>"form-control qty1".($errors->has('s')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'smin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("smax",null,["class"=>"form-control qty1".($errors->has('s')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'smax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-1" >
            <input type='checkbox' name='s_required' id='s_required' <?php if($composition->s_required >= 1) { ?> checked <?php } ?> onclick='toggle_textbox(this.id , "s_per");' />
        </div>
        <div class="col-md-2">
            <input type='number'  step='any'    onkeypress='return validatefloatinput(this);'     name='s_per' id='s_per' class='form-control input-sm'  value='<?php echo $composition->s_per;?>'  min='0' <?php if((float)$composition->s_required <=0) {  ?> readOnly='true' <?php } else { ?> required <?php  } ?>/>
        </div>
    </div>
    <div class="form-group row">
    {!! Form::label("density","Density",["class"=>"col-form-label col-md-3"]) !!}
        
        <div class="col-md-3">
            {!! Form::text("density",null,["class"=>"form-control qty1".($errors->has('density')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'density']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>


</div>
<div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
    <input type='submit' id='submit' name='submit' value='Save' class='btn btn-primary'>
</div>
{!! Form::close() !!}


<script>
 //==========================================================================================================   
function validatefloatinput(inputElement)
{
    var inputValue = inputElement.value;
  
  // Remove leading zeros and non-numeric characters
  var cleanedValue = inputValue ;

  // Limit decimal places to two
  var decimalIndex = cleanedValue.indexOf('.');
 // alert(decimalIndex);
  if (decimalIndex == -1)
   {
    return;        
   } 
   else
   {  
      var integerPart = cleanedValue.substring(0, decimalIndex);
      var decimalPart = cleanedValue.substring(decimalIndex + 1);

      // Ensure no more than two digits after the decimal point
      decimalPart = decimalPart.substring(0, 1);
      cleanedValue = integerPart + (decimalPart.length > 0 ? '.' + decimalPart : '');
  }

  // Update the input value
  inputElement.value = cleanedValue;

}
//============================================================================================================

function toggle_textbox(checkboxid , percentage_textbox)
        {
            
            if(document.getElementById(checkboxid).checked)// enable form controls if checkbox checked
                {
                    document.getElementById(percentage_textbox).readOnly = false;
                    document.getElementById(percentage_textbox).required = true;
                }
            else
                {
                    document.getElementById(percentage_textbox).readOnly = true;
                    document.getElementById(percentage_textbox).value = 0;
                    document.getElementById(percentage_textbox).required = false;
                }    
        }
</script>