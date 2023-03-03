@if(isset($user))
    {!! Form::model($user,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
<?php error_reporting(0);
 //print_r($sundry_debtor_data);
 $temp = (int)$user->company_name;
?>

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
    <label for='User Name'  class='col-form-label col-md-3' >User Name *</label>  
    <div class="col-md-9">
        <input type="text" value='<?php echo $user->name;?>' name="name" id="name" class="form-control input-sm" placeholder='user Name' onfocus="this.select();" required/>  
        <span id="error-name" class="invalid-feedback"></span>
    </div>
</div>
@else
<div class="form-group row required">
    <label for='User Name'  class='col-form-label col-md-3' >User Name *</label> 
    <div class="col-md-9">
    <input type="text"  name="name" id="name" class="form-control input-sm" placeholder='user name' onfocus="this.select();" onfocusout = "validation();" required/>  
    <span id="error-name" class="invalid-feedback"></span>
    </div>
</div>
@endif

<div class="form-group row">
    <label for='companyname' class="col-form-label col-md-3" >Company Name*</label>
    <div class="col-md-9">
      <input  onfocus="this.select();" list="companyname" class="form-control companyname" name="companyname" id="companyname1" value="<?php echo $fetched_party_name ;?>" required onchange="validationform(this)" />
        <datalist id="companyname" name="companyname">
          <?php
          foreach ($sundry_debtor_data as $key => $value)
          {
            //if($sundry_debtor_data[$key]->status != 'delete')
            {
                echo "<option value='".$sundry_debtor_data[$key]->id."' >".$sundry_debtor_data[$key]->party_name."</option>";
            }

          }
          ?>
        </datalist>
      <input type='hidden' id='partyid' name='partyid' class='partyid' value="<?php echo $user->company_name; ?>"> 
    </div>
</div>

<div class="form-group row ">
<label for='email' class="col-form-label col-md-3" >Email*</label>          
    <div class="col-md-9">
        <input type="email" name="email" value='<?php echo $user->email;?>'class="form-control qty3" placeholder='Email' id='email' onfocus='this.select();' required />
        <span id="error-email" class="invalid-feedback"></span>
        </div>
</div>

<div class="form-group row">
        <label for="password" class="col-form-label col-md-3">{{ __('Password*') }}</label>
        <div class="col-md-9">
            <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" value="{{$user->password}}" onfocus='this.select();' placeholder="password" required />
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
            <input id="password-confirm" type="password" class="form-control password_confirm" name="password_confirmation" placeholder="Confirm password" value="{{$user->password}}" onfocus='this.select();' required onfocusout="validationform(this);" />
        </div>
</div>

<div class="form-group row"> <!-- Anjali Omkar :02-06-2022 :Add user type analyst to datalist -->
       <label class="col-form-label col-md-3" for="type" >User Type*</label>
        <div class="col-md-9">
            <select name="type" id="type" class="form-control input-sm" required value='<?php echo $user->type;?>'>
            <option value=''>Select User Type</option>  
            <option value='Admin' <?php if($user->type == 'Admin') { ?> selected='selected' <?php } ?> >Admin</option>  
            <option value='Reviewer' <?php if($user->type == 'Reviewer') { ?> selected='selected' <?php } ?> >Reviewer</option> 
            <option value='user' <?php if($user->type == 'user') { ?>selected='selected' <?php } ?> >user</option>
            <option value='customer' <?php if($user->type == 'customer') { ?>selected='selected' <?php } ?> >customer</option>
            <option value='ShopFloor' <?php if($user->type == 'ShopFloor') { ?>selected='selected' <?php } ?> >ShopFloor</option>
            <option value='Analyst' <?php if($user->type == 'Analyst') { ?>selected='selected' <?php } ?> >Analyst</option>
            <option value='MES' <?php if($user->type == 'MES') { ?>selected='selected' <?php } ?> >MES</option>
            </select>           
        </div>
</div>

</div>
<div class="modal-footer">   
    <!-- {!! Form::submit("Save",["class"=>"btn btn-primary"])!!} -->
    <button type="submit" class="btn btn-primary" name="submit" id="submit" >Save</button>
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
  
function copycompany()
{
  var companyname = document.getElementById('companyname1').value;
  var partyarray = <?php echo $sundry_debtor_data;?>;
  console.log(partyarray);  
 
  //alert(partyarray);
  var party_flag=0;
  for (var i = 0; i < partyarray.length; i++)
  {
    if(partyarray[i].id == companyname )
    {
      document.getElementById('partyid').value = partyarray[i].id;
      document.getElementById('companyname1').value = partyarray[i].party_name;

       party_flag = 1;
       break;
    }
    else
    {
     party_flag = 0;
    }
   
  }
} 
//============================================================================== 

function validationform(x)
{
 
  var companyname = document.getElementById('companyname1').value;
  
  var pwd = document.getElementById('password').value;
 
  var conf_pwd = document.getElementById('password-confirm').value; 
  
  var partyarray = <?php echo $sundry_debtor_data ;?>;
 
  //alert(partyarray);
  
  var party_flag=0;
  for (var i = 0; i < partyarray.length; i++)
  {
    if(partyarray[i].id == companyname )
    {
      document.getElementById('partyid').value = partyarray[i].id;
      document.getElementById('companyname1').value = partyarray[i].party_name;

      // $('.partyid').val(partyarray[i].id);
     // $('.companyname').val(partyarray[i].party_name);

       party_flag = 1;
       break;
    }
    else
    {
     party_flag = 0;
    }
    //alert('partyid', document.getElementById('partyid').value)
  }
  //alert('party_flag' , party_flag);
  if(party_flag == 0 && companyname != '' && (x.id == 'companyname1'))
  {
    alert('Please Select Valid Partyname');
    document.getElementById('companyname1').value = '';
    document.getElementById('companyname1').focus(); 

     /* $('.companyname').val('');
     $('.companyname').focus(); */
     return false;
     //break;
  }
  if(pwd != conf_pwd && conf_pwd != '' && (x.id == 'password-confirm'))
  {
    alert('Confirm Password is not Match');
    document.getElementById('password-confirm').value = '';
    document.getElementById('password-confirm').focus(); 
    //$('.password_confirm').val('');
    //$('.password_confirm').focus();
    //break;
    //return false;
  }
}
</script>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
