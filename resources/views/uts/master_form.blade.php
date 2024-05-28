@if(isset($mst_rcd_uts))
    {!! Form::model($mst_rcd_uts,['method'=>'post','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
<!-- insert or update uts master record -->
<?php error_reporting(0);?>
<?php // echo $exi_data;?>

<div class="modal-header">
    <h5 class="modal-title">{{isset($mst_rcd_uts)?'Edit':'New'}} Master Record</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<div class="modal-body">
  <font color='red' class="row">* All Fields are Mandatory</font>
  <div class="form-group row">
      {!! Form::label("party_name","Party Name*",["class"=>"col-form-label col-md-3"]) !!}
      <div class="col-md-9">

        <input onfocus="this.select();" list='party_name' name="party_name" id='party_name1' class="form-control " value="{{$mr_p_name}}" required onfocusout='partyvalidation(this,{{$p_name}});'>
        <datalist name="party_name" id='party_name'>
        @foreach ($p_name as $value)
              <option value="{{ $value->party_name }}" >{{$value->party_name}}</option>
           @endforeach
          </select>

      </div>
  </div>

 <div class="form-group row">
        {!! Form::label("product","Product",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("product",null,["class"=>"form-control",'placeholder'=>'Product','id'=>'product', "onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

  <div class="form-group row">
        {!! Form::label("annealing_profile","Annealing Profile",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("annealing_profile",null,["class"=>"form-control",'placeholder'=>'Annealing Profile','id'=>'annealing_profile','step'=>'1',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>  

  <div class="form-group row">
      {!! Form::label("composition","Composition*",["class"=>"col-form-label col-md-3"]) !!}
      <div class="col-md-9">

        <input onfocus="this.select();" list='composition' name="composition" id='composition1' class="form-control " value="{{$mst_rcd_uts->composition}}" required onfocusout='compovalidation(this,{{$compo}});'>
        <datalist name="composition" id='composition'>
        @foreach ($compo as $value)
              <option value="{{ $value->compo_name }}" >{{$value->compo_name}}</option>
        @endforeach
          </select>

      </div>
  </div>
    <div class="form-group row required">
    {!! Form::label("size","Final Size*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
          <input onfocus="this.select();" list='size' name="size" id='size1' class="form-control " value="{{$mst_rcd_uts->size}}" onfocusout='validsize(this,{{$sizelist}})'required>
          <datalist name="size" id='size'>
          @foreach ($sizelist as $value)
                <option value="{{ $value->size_mm }}" >{{$value->size_mm}}</option>
                <option value="{{ $value->size_th }}" >{{$value->size_th}}</option>
          @endforeach
            </select>
            <!--{!! Form::text("size",null,["class"=>"form-control qty1".($errors->has('size')?" is-invalid":""),'placeholder'=>'Size','id'=>'focus','required',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>-->
        </div>
    </div>


     <div class="form-group row">
        {!! Form::label("semi_size_percentage","Semi size % *",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("semi_size_percentage",null,["class"=>"form-control",'placeholder'=>'Semi size %', 'required' , "oninput"=>"calc_size_percentage('per');" , 'id'=>'semi_size_percentage','step'=>'any',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>



    <div class="form-group row required">
        {!! Form::label("semi_final","Semi Final*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("semi_final",null,["class"=>"form-control qty2".($errors->has('semi_final')?" is-invalid":""),  "oninput"=>"calc_size_percentage('semi');" ,  'placeholder'=>'Semi Final','id'=>'semi_final','required',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>



    <div class="form-group row">
        {!! Form::label('min_uts',"Final size Min. UTS*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("min_uts",null,["class"=>"form-control qty2".($errors->has('min_uts')?" is-invalid":""),'placeholder'=>'Minimum UTS','id'=>'focus','required','step'=>'0.001',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("max_uts","Final size  Max. UTS*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("max_uts",null,["class"=>"form-control qty3".($errors->has('max_uts')?" is-invalid":""),'placeholder'=>'Maximum UTS','id'=>'focus','required','step'=>'0.001',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row">
        {!! Form::label("min_elog","Final size Min. Elongation*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("min_elog",null,["class"=>"form-control qty3".($errors->has('min_elog')?" is-invalid":""),'placeholder'=>'Minimum Elongation','id'=>'focus','required','step'=>'0.001',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("max_elog","Final size Max. Elongation*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("max_elog",null,["class"=>"form-control qty3".($errors->has('max_elog')?" is-invalid":""),'placeholder'=>'Maximum Elongation','id'=>'focus','required','step'=>'0.001',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
</div>

<div class="form-group row">
        {!! Form::label('semifinal_min_uts',"SemiFinal size Min. UTS*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("semifinal_min_uts",null,["class"=>"form-control" ,'placeholder'=>'Minimum UTS','id'=>'semifinal_min_uts','required','step'=>'any',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row">
        {!! Form::label("semifinal_max_uts","Semifinal size  Max. UTS*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("semifinal_max_uts",null,["class"=>"form-control" ,'placeholder'=>'Maximum UTS','id'=>'semifinal_max_uts','required','step'=>'any',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row">
        {!! Form::label("semifinal_min_elog","Semifinal size Min. Elongation*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("semifinal_min_elog",null,["class"=>"form-control",'placeholder'=>'Minimum Elongation','id'=>'semifinal_min_elog','required','step'=>'any',"onfocus"=>"this.select();"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>




<div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
    <!-- <button type="submit" class="btn btn-primary" data-dismiss="modal" onclick="return checkduplicaterecord();"> Save</button> -->
    {!! Form::submit("Save",["class"=>"btn btn-primary"])!!}
</div>
{!! Form::close() !!}
@section('js')
      <script src="{{asset('js/tab.js')}}"></script>

@endsection


<script>
   var existingcombos = <?php echo $exi_data;?>;
   console.log(existingcombos);
function checkduplicaterecord()
 {
   //alert('hi');
   var ex_flag = 0;
   var vpname = document.getElementById('party_name1').value;
   //alert(vpname);
   var vcomposition = document.getElementById('composition1').value;
   //alert(vcomposition);
   var vsize =  document.getElementById('size1').value;
   //alert(vsize);
   var existingcombos = <?php echo $exi_data;?>;

   for(var i = 0; i < existingcombos.length; i++)
    {
        if(existingcombos[i].party_name == vpname)
            {
                  //Commnted by Anjali Omkar:29-05-2023
                  //for(var j = 0; j < existingcombos.length; j++)
                  {
                        if(existingcombos[i].composition == vcomposition)
                        {
                           //Commnted by Anjali Omkar:29-05-2023
                           //for(var k = 0; k < existingcombos.length; k++)
                              {
                                  if(parseFloat(existingcombos[i].size) == parseFloat(vsize))
                                  {
                                    ex_flag = 1;
                                    break;
                                  }

                              }

                        }
                  }
            }
    }

    if(ex_flag == 1)
      {
        alert('This combination of Party, composition and size Already Exists');
        return false;
      }


 }

//=========================================================================================================
function calc_size_percentage(ctrlname)
{

var final_size = document.getElementById("size1").value;
var semi_final_size =  document.getElementById("semi_final").value;
var semi_size_percentage = document.getElementById("semi_size_percentage").value;

if(final_size !='' && final_size > 0   && ctrlname == 'per' )
	{
          var product = parseFloat(semi_size_percentage)*parseFloat(final_size); 
	  document.getElementById("semi_final").value  = parseFloat(final_size) + (product/100) ;
        }
if(final_size !='' && final_size > 0 &&  ctrlname !='per'  )
	{
	  var vdivision = ( parseFloat(semi_final_size)/parseFloat(final_size)) -1;
	  document.getElementById("semi_size_percentage").value = (vdivision * 100).toFixed(2);  ; 
	}

}
//=========================================================================================================


function partyvalidation(x,array)
{
  var party_flag = 0;
  for (var i = 0; i < array.length; i++)
  {
    if(array[i].party_name == x.value)
    {
      party_flag = 1;
      break;
    }
    else
    {
        party_flag = 0;
    }
  }
  if(party_flag == 0 && x.value!= '')
  {
    alert('Please Select Valid Partyname');
    $('#'+x.id).val('');
    $('#'+x.id).focus();
  }
}
</script>
<script>
function compovalidation(x,array)
{
  var compo_flag = 0;
  for (var i = 0; i < array.length; i++)
  {
    if(array[i].compo_name == x.value)
    {
      compo_flag = 1;
      break;
    }
    else
    {
        compo_flag = 0;
    }
  }
  if(compo_flag == 0 && x.value!= '')
  {
    alert('Please Select Valid Composition');
    $('#'+x.id).val('');
    $('#'+x.id).focus();
  }
}
</script>
<script>
function validsize(x,array)
{
  var size_flag = 0;
  for (var i = 0; i < array.length; i++)
  {
    if(array[i].size_mm == x.value || array[i].size_th == x.value)
    {
      size_flag = 1;
      break;
    }
    else
    {
        size_flag = 0;
    }
  }
  if(size_flag == 0 && x.value!= '')
  {
    alert('Please Select Valid Size');
    $('#'+x.id).val('');
    $('#'+x.id).focus();
  }
}
</script>
