@if(isset($user))
    {!! Form::model($user,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
<?php error_reporting(0);?>
<div class="modal-header">
    <h5 class="modal-title">{{isset($user)?'Edit':'New'}} User</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
  <font color='red'>* Mandatory Fields</font>
@if(isset($user))

<div class="form-group row required">
    {!! Form::label("name","User Name*",["class"=>"col-form-label col-md-3"]) !!}
    <div class="col-md-9">
      {!! Form::text("name",null,["class"=>"form-control".($errors->has('name')?" is-invalid":""),'placeholder'=>'user Name','id'=>'name','onfocus'=>'this.select();','required']) !!}
        <span id="error-name" class="invalid-feedback"></span>
    </div>
</div>
@else
<div class="form-group row required">
    {!! Form::label("name","User Name*",["class"=>"col-form-label col-md-3"]) !!}
    <div class="col-md-9">
        {!! Form::text("name",null,["class"=>"form-control".($errors->has('name')?" is-invalid":""),'placeholder'=>'user Name','id'=>'name','onfocus'=>'this.select();','onfocusout'=>'validation();','required']) !!}
        <span id="error-name" class="invalid-feedback"></span>
    </div>
</div>
@endif
<div class="form-group row">
    {!! Form::label("companyname","Company Name*",["class"=>"col-form-label col-md-3"]) !!}
    <div class="col-md-9">
      <input  onfocus="this.select();" list="companyname" class="form-control companyname" name="companyname" id="companyname1" value="{{ $sundry_debtor_data[$user->company_name -1]->party_name }}" required onchange="validationform(this);">
        <datalist id="companyname" name="companyname">
          <?php
          foreach ($sundry_debtor_data as $key => $value)
          {
            if($sundry_debtor_data[$key]->status != 'delete')
            {
                echo "<option value='".$sundry_debtor_data[$key]->id."' >".$sundry_debtor_data[$key]->party_name."</option>";
            }

          }
          ?>
  </datalist>
      <input type='hidden' id='partyid' name='partyid' class='partyid' value='{{$user->companyname -1}}'>
    </div>
</div>
    <div class="form-group row ">
        {!! Form::label("email","Email*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::email("email",null,["class"=>"form-control qty3".($errors->has('email')?" is-invalid":""),'placeholder'=>'Email','id'=>'email','onfocus'=>'this.select();','required']) !!}
            <span id="error-email" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
        <label for="password" class="col-form-label col-md-3">{{ __('Password*') }}</label>
        <div class="col-md-9">
            <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" value="{{$user->password}}" 'onfocus'='this.select();' placeholder="password" required>
            @if ($errors->has('password'))
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $errors->first('password') }}</strong>
                </span>
            @endif
        </div>
    </div>

    <div class="form-group row">
        <label for="password-confirm" class="col-form-label col-md-3">{{ __('Confirm Password*') }}</label>
        <div class="col-md-9">
            <input id="password-confirm" type="password" class="form-control password_confirm" name="password_confirmation" placeholder="Confirm password" value="{{$user->password}}" 'onfocus'='this.select();' required onfocusout="validationform(this);">
        </div>
    </div>
    <div class="form-group row"> <!-- Anjali Omkar :02-06-2022 :Add user type analyst to datalist -->
        {!! Form::label("type","User Type*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("type",[''=>'Select User Type',
                                      'Admin'=>'Admin',
                                      'Reviewer'=>'Reviewer',
                                      'user'=>'user',
                                      'customer'=>'customer',
                                      'ShopFloor'=>'ShopFloor',
                                      'Analyst'=>'Analyst', 'MES' => 'MES'
                                      ],null,["class"=>"form-control",'required']) !!}
        </div>
    </div>

</div>
<div class="modal-footer">
   
    {!! Form::submit("Save",["class"=>"btn btn-primary"])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>
{!! Form::close() !!}

<script type="text/javascript">
function validation()
{
  //alert('hello');
  var userdata = <?php echo$user_data;?>;
  var username = document.getElementById('name').value;
  var email = document.getElementById('email').value;

  //alert(username);
  //alert(email);
  for(var i=0; i<userdata.length; i++)
  {
    if(userdata[i].name == username)
    {

        alert('User Is Already Exist');
        $('#name').val('');
        document.getElementById('name').focus();
        exit();

    }
  }
}
</script>

<script>
function validationform(x)
{
  //alert('hello');
  var companyname = document.getElementById('companyname1').value;
  var pwd = document.getElementById('password').value;
  var conf_pwd = document.getElementById('password-confirm').value;
  //alert(companyname);
  var partyarray=<?php echo $sundry_debtor_data;?>;
  var party_flag=0;
  for (var i = 0; i < partyarray.length; i++)
  {
    if(partyarray[i].id == companyname && (partyarray[i].status != 'delete'))
    {
      $('.partyid').val(partyarray[i].id);
      $('.companyname').val(partyarray[i].party_name);
       party_flag = 1;
       break;
    }
    else
    {
     party_flag = 0;
    }
  }
  //alert(companyname);
  if(party_flag == 0 && companyname != '' && x.id == 'companyname1')
  {
    alert('Please Select Valid Partyname');
    $('.companyname').val('');
     $('.companyname').focus();
     return false;
     //break;
  }
  if(pwd != conf_pwd && conf_pwd != '' && x.id == 'password-confirm')
  {
    alert('Confirm Password is not Match');
    $('.password_confirm').val('');
    $('.password_confirm').focus();
    //break;
    //return false;
  }
}
</script>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
