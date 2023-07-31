@extends ('layouts.dashboard')
@section('section')
<form method="post" name="frm" id="frm" action="{{action('paymentController@payment_trs')}}" class="form-horizontal" enctype='multipart/form-data'>
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size: 2.5rem">Payment</h1></center><br>
<hr>

@if (\Session::has('success'))
    <div class="alert alert-danger">
        <ul>
            <li>{!! \Session::get('success') !!}</li>
        </ul>
    </div>
@endif

<div class="form-group">
        <label class="control-label col-sm-2">Party *</label>   
        <div class="col-sm-4">
        <select name='partycmb' id='partycmb' class='form-control input-sm' >
        <option value="">Select</option>
        <?php         
        foreach($sundry_data as $key =>$value)
            {
                ?>
                    <option value="<?php echo $sundry_data[$key]->id;?>"><?php echo $sundry_data[$key]->party_name;?></option>
                <?php
            }
        ?>
        </select>
        </div>    
   
</div>

<!------------------------------------------------------------------------------------------------------------>

<div class="form-group">
    <label class="control-label col-sm-2">Upload File *</label>   
    <div class="col-sm-4">
    <input type='file' name='file' id='file'  > 
    </div>  
</div>

<!------------------------------------------------------------------------------------------------------------>

<div class="form-group">
        <label class="control-label col-sm-2"></label>   
        <div class="col-sm-4">
       <input type="submit" name="submit" id="submit" value="Save" onclick='return validatePaymentrs();' class='btn btn-primary' style='margin-top:2%' />
        </div>    
   
</div>

<!------------------------------------------------------------------------------------------------------------>

<div id='invoice_div' style='width:100%;background:pink'>

</div>



</form>
@stop
<script>
 
//=======================================================================================
function validatePaymentrs()
{
    var partyid = document.getElementById('partycmb').value ;
    var fname   = document.getElementById('file').value;
    alert(fname);
    //var fname = "the file name here.ext";
    var re = /(\.xls|\.xlsx)$/i;
    if(partyid == '')
    {
        alert('Please select Party');
        return false;
    }
    else if (!re.exec(fname)) 
    {

      alert("Please upload excel file only!");
      return false;
    }   
    else
    {
        return true;
    }

}
</script>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>

@endsection