@extends('layouts.dashboard')
@section('section')
<style>
   
</style>
<form method='post' action="{{action('companyconfController@index')}}" enctype="multipart/form-data" class="form-horizontal" style='min-height:1500px'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size:2.5rem;margin:0px;padding:0px">Company Configuration(s) </h1></center>
<hr>


<div class="form-group">
    <label class="control-label col-sm-5" >Company Name<font color='red'>*</font> </label>
    <div class="col-sm-3">
    <input type="text" id="name" <?php if($data){ ?> value="{{ $data[0]->name }}" <?php } ?> name="name" required class='form-control input-sm'>
    </div>
</div>

<div class="form-group">
    <label class="control-label col-sm-5" >Address<font color='red'>*</font> </label>
    <div class="col-sm-3">
    <textarea id="address" name="address" required class='form-control input-sm' ><?php if($data){ ?>{{ $data[0]->name }}<?php } ?> </textarea>
    </div>
</div>

<div class="form-group">
    <label class="control-label col-sm-5" >Email ID1<font color='red'>*</font> </label>
    <div class="col-sm-3">
    <input type="email" id="email_id1" <?php if($data){ ?> value="{{ $data[0]->email_id1 }}" <?php } ?> name="email_id1" required class='form-control input-sm'>
    </div>
</div>





<div class="form-group">
    <label class="control-label col-sm-5" >Contact Person<font color='red'>*</font> </label>
    <div class="col-sm-3">
    <input type="text" id="contact_person_name1" <?php if($data){ ?> value="{{ $data[0]->contact_person_name1 }}" <?php } ?> name="contact_person_name1" required class='form-control input-sm'>
    </div>
</div>


<div class="form-group">
    <label class="control-label col-sm-5" >Contact<font color='red'>*</font> </label>
    <div class="col-sm-3">
    <input type="number" id="contact_person1_contact" <?php if($data){ ?> value="{{ $data[0]->contact_person1_contact }}" <?php } ?> name="contact_person1_contact" minlength='10' required class='form-control input-sm'>
    </div>
</div>



<div class="form-group">
    <label class="control-label col-sm-5" >GST No <font color='red'>*</font> </label>
    <div class="col-sm-3">
    <input type="text" id="GST_no" <?php if($data){ ?> value="{{ $data[0]->GST_no }}" <?php } ?> name="GST_no" class='form-control input-sm' onchange="checkgstformat();" required>
    </div>

</div>


<div class="form-group">
    <label class="control-label col-sm-5" >Melting & Casting Fabrication <font color='red'>*</font> </label>
    <div class="col-sm-3">
    <input type="number" step='any' id="melting_casting_fabrication" <?php if($data){ ?> value="{{ $data[0]->melting_casting_fabrication }}" <?php } ?> name="melting_casting_fabrication" class='form-control input-sm'  required>
    </div>

</div>


<div class="form-group">
    <label class="control-label col-sm-5" >Annealing Fabrication <font color='red'>*</font> </label>
    <div class="col-sm-3">
    <input type="number" step='any' id="annealing_fabrication" <?php if($data){ ?> value="{{ $data[0]->annealing_fabrication }}" <?php } ?> name="annealing_fabrication" class='form-control input-sm'  required>
    </div>

</div>

<div class="form-group">
    <label class="control-label col-sm-5" >Draw Fabrication <font color='red'>*</font> </label>
    <div class="col-sm-3">
    <input type="number" step='any' id="draw_fabrication" <?php if($data){ ?> value="{{ $data[0]->draw_fabrication }}" <?php } ?> name="draw_fabrication" class='form-control input-sm'  required>
    </div>

</div>


<div class="form-group">
    <label class="control-label col-sm-5" >Rolling Fabrication <font color='red'>*</font> </label>
    <div class="col-sm-3">
    <input type="number" step='any' id="rolling_fabrication" <?php if($data){ ?> value="{{ $data[0]->rolling_fabrication }}" <?php } ?> name="rolling_fabrication" class='form-control input-sm'  required>
    </div>

</div>


 
<div class="form-group">
        <label class="control-label col-sm-5"></label>
        <div class="col-sm-4">
        <a href="/sales_order"><input type='button' id='submit' name='submit' value='Back'  class='btn btn-primary' style='font-size:14px' ></a> 
        <?php if($data){ ?>   <input type='submit'  name='submit' id='submit' value='Update' class='btn btn-primary'  > 
            <?php }
            else{
            ?>
            <input type='submit'  name='submit' id='submit' value='Save' class='btn btn-primary'  onclick='return validate_company_conf();' > 
           
            <?php } ?>
        </div>  
</div>





</form>

@stop
<script>
//====================================================================================================================    
function validate_company_conf()
{
    var vname    = document.getElementById('name');
    var vaddress = document.getElementById('address');
    var vemail_id1 =  document.getElementById('email_id1'); 
   
    var vcontact_person_name1    = document.getElementById('contact_person_name1');
    var vcontact_person1_contact = document.getElementById('contact_person1_contact');
  
    var vGST_no                  = document.getElementById('GST_no'); 

    var vmelting_casting_fabrication  = document.getElementById('melting_casting_fabrication');
    var vannealing_fabrication        = document.getElementById('annealing_fabrication');
    var vdraw_fabrication             = document.getElementById('draw_fabrication');
    var vrolling_fabrication          = document.getElementById('rolling_fabrication');

    if(vname.value.trim() == '')
        {
            alert("Please enter company name.");
            return false;
        }
    else if(vaddress.value.trim() == '')
        {
            alert("Please enter address.");
            return false;
        }    
    else if(vemail_id1.value.trim() == '')
        {
            alert("Please enter email id");
            return false;
        } 
    else if(vcontact_person_name1.value.trim() =='')
        {
            alert("Please enter contact person.");
            return false;
        } 
    else if(vcontact_person1_contact.value.trim()=='' || vcontact_person1_contact.value.length < 10)
        {
            alert("Please enter valid (10 digit) mobile number.");
            return false;
        } 
    
    else if(vGST_no.value.trim() =='')
        {
            alert("Please enter gst no");
            return false;
        }
    else if(vmelting_casting_fabrication.value.trim() =='')
        {
            alert("Please melting & casting fabrication");
            return false;
        }
    else if(vannealing_fabrication.value.trim() =='')
        {
            alert("Please enter annealing fabrication");
            return false;
        }
    else if(vdraw_fabrication.value.trim() =='')
        {
            alert("Please enter draw fabrication");
            return false;
        }
    else if(vrolling_fabrication.value.trim() =='')
        {
            alert("Please enter rolling fabrication");
            return false;
        }    

    else{
        return true;
        }    

    }    
//====================================================================================================================    
function checkgstformat()
{
    var gst = document.getElementById('GST_no').value;
    if(gst == '')
        {
        gst = '11AAAAA1111Z1A1';
        $('#GST_no').val(gst);
        }
    
   
        var reggst = /^([0-9]){2}([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}([0-9]){1}([a-zA-Z]){1}([a-zA-Z0-9]){1}?$/;
         if(!reggst.test(gst) && gst!='')
          {
                alert('GST Identification Number is not valid. It should be in this "11AAAAA1111Z1A1" format');
                $('#GST_no').val('');
                $('#GST_no').focus();
            return false;
          }

}
//======================================================================================================================
</script>
