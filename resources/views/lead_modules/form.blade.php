@csrf
@if(isset($lead_module))
    {!! Form::model($lead_module,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
<!-- for create and update lead -->
<div class="modal-header">
    <h5 class="modal-title">{{isset($lead_module)?'Edit':'New'}} Lead</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">

  <?php
  $year=date('Y');
  error_reporting(0);
   ?>
  <div class="form-group row required">
      {!! Form::label("Date","Date",["class"=>"col-form-label col-md-3"]) !!}
      <div class="col-md-9">
          {!! Form::Date("Date",null,["class"=>"form-control".($errors->has('Date')?" is-invalid":""),'id'=>'focus','onfocus'=>'this.select()','required']) !!}
          <span id="error-name" class="invalid-feedback"></span>
      </div>
  </div>
    <div class="form-group row required">
        {!! Form::label("person_name","Person Name",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("person_name",null,["class"=>"form-control".($errors->has('person_name')?" is-invalid":""),'placeholder'=>'Person Name','id'=>'focus','onfocus'=>'this.select()']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row required">
        {!! Form::label("company_name","Company Name",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("company_name",null,["class"=>"form-control".($errors->has('company_name')?" is-invalid":""),'placeholder'=>'Company Name','id'=>'focus','required','onfocus'=>'this.select()']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row required">
        {!! Form::label("ph_no","Phone Number",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("ph_no",null,["class"=>"form-control".($errors->has('ph_no')?" is-invalid":""),'placeholder'=>'Mobile','id'=>'ph_no',"required",'onfocus'=>'this.select()']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row required">
        {!! Form::label("email_id","Email",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::email("email_id",null,["class"=>"form-control qty2",'placeholder'=>'Email','id'=>'email_id','onfocus'=>'this.select()']) !!}
            @if ($errors->has('email_id'))
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $errors->first('email_id') }}</strong>
                </span>
            @endif
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("address","Address",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::textarea("address",null,["class"=>"form-control".($errors->has('address')?" is-invalid":""),'placeholder'=>'Address', 'rows'=>'3' ,'onfocus'=>'this.select()']) !!}
            <span id="error-email" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row">
        {!! Form::label("product","Product",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("product",['brass wire > 1.2 mm'=>'brass wire > 1.2 mm',
                                        'brass wire < 1.2 mm'=>'brass wire < 1.2 mm',
                                        'brass strip'=>'brass strip',
                                        'phosphor bronze wire'=>'phosphor bronze wire',
                                        'copper wire'=>'copper wire',
                                        'no'=>'other(mention)'],
                                        null,["class"=>"form-control","onchange"=>"fun_otherproduct(this);"]) !!}
        </div>
    </div>
    @if($lead_module->otherproduct != '')
    <div class="form-group row">
        {!! Form::label("otherproduct","Other Product",["class"=>"col-form-label col-md-3","id"=>'otherproduct']) !!}
        <div class="col-md-9">
            {!! Form::text("otherproduct",
                                          null,["class"=>"form-control","id"=>'txtotherproduct','onfocus'=>'this.select()']) !!}
        </div>
    </div>
    @else

    <div class="form-group row">
        {!! Form::label("otherproduct","Other Product",["class"=>"col-form-label col-md-3","style"=>"display:none;","id"=>'otherproduct']) !!}
        <div class="col-md-9">
            {!! Form::text("otherproduct",
                                          null,["class"=>"form-control","id"=>'txtotherproduct',"style"=>"display:none;",'onfocus'=>'this.select()']) !!}
        </div>
    </div>
    @endif

    <div class="form-group row">
        {!! Form::label("source","Source",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("source",['indiamart'=>'indiamart',
                                        'tradeindia'=>'tradeindia',
                                        'google'=>'google',
                                        'cold call'=>'cold call',
                                        'copper wire'=>'copper wire',
                                        'no'=>'other(mention)'],
                                          null,["class"=>"form-control","onchange"=>"admSelectCheck(this);","id"=>'source']) !!}
        </div>
    </div>
    @if($lead_module->othersource != '')
    <div class="form-group row">
        {!! Form::label("othersource","Other Source",["class"=>"col-form-label col-md-3","id"=>'lblother']) !!}
        <div class="col-md-9">
            {!! Form::text("othersource",
                                          null,["class"=>"form-control","id"=>'txtother','onfocus'=>'this.select()']) !!}
        </div>
    </div>
    @else
    <div class="form-group row">
        {!! Form::label("othersource","Other Source",["class"=>"col-form-label col-md-3","style"=>"display:none;","id"=>'lblother']) !!}
        <div class="col-md-9">
            {!! Form::text("othersource",
                                          null,["class"=>"form-control","id"=>'txtother',"style"=>"display:none;",'onfocus'=>'this.select()']) !!}
        </div>
    </div>
    @endif
    <div class="form-group row">
        {!! Form::label("status","Status",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("status",['attempted to contact'=>'attempted to contact',
                                        'contacted'=>'contacted',
                                        'junk lead'=>'junk lead',
                                        'lost lead'=>'lost lead',
                                        'sample requested'=>'sample requested',
                                        'new product'=>'new product',
                                        'pre qualified'=>'pre qualified'],
                                        null,["class"=>"form-control"]) !!}
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("assign","Assign To",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("assign",['Pinky'=>'Pinky',
                                        'Komal'=>'Komal',
                                        'Jagruti'=>'Jagruti',
                                        'Nagashree Mam'=>'Nagashree Mam',
                                        'Priyanshu Sir'=>'Priyanshu Sir'],
                                        null,["class"=>"form-control"]) !!}
        </div>
    </div>
</div>
<div class="modal-footer">
{!! Form::submit("Save",["class"=>"btn btn-primary"])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>

</div>
{!! Form::close() !!}


<script type="text/javascript">

  $(document).on("change", ".qty2", function() {


    var email = document.getElementById('email_id').value;

    var email_val = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;

  if(!email_val.test(email) && email!='')
  {
			  alert("Invalid email format");
        $('#email_id').val('');
        $('#email_id').focus();

  }
});
</script>
<script>

	function admSelectCheck(nameSelect)
{
    console.log(nameSelect);
    if(nameSelect)
    {
        admOptionValue = document.getElementById("source").value;
        if(admOptionValue == 'no' )
        {
            document.getElementById("txtother").style.display = "block";
              document.getElementById("lblother").style.display = "block";

        }
        else
        {
              document.getElementById("txtother").style.display = "none";
              document.getElementById("lblother").style.display = "none";
        }
    }
    else
    {
       document.getElementById("txtother").style.display = "none";
       document.getElementById("lblother").style.display = "none";
    }
}
</script>
<script>

	function fun_otherproduct(currentobject)
{
    console.log(currentobject);
    if(currentobject)
    {
        currentvalue = document.getElementById("product").value;
        if(currentvalue == 'no' )
        {
            document.getElementById("txtotherproduct").style.display = "block";
            document.getElementById("otherproduct").style.display = "block";

        }
        else
        {
            document.getElementById("txtotherproduct").style.display = "none";
              document.getElementById("otherproduct").style.display = "none";
        }
    }
    else
    {
       document.getElementById("txtotherproduct").style.display = "none";
       document.getElementById("txtotherproduct").style.display = "none";
    }
}
</script>
