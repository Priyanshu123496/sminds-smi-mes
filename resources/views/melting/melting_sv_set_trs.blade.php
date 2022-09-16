@extends('layouts.dashboard')
@section('section')
<style>
    .userflex-container{
        display:flex;
        flex-direction:column;
    }
</style>

<form method="post"  class="form form-inline">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php

?>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center><h1 style="font-size: 2.5rem">Melting SV Update </h1></center>

<hr>


<div class="userflex-container">

    <div>
    <label style='font-weight: normal;font-size: 13px;'>Composition :</label>    

    <input type="text"  name="compo"  id="compo"   value="<?php echo $m_data[0]->Grade ; ?>"   readonly class="form-control input-sm" >
    </div>

 
<div>
<label style='font-weight: normal;font-size: 13px;'>Set Value :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
<input type='number'  name="set_value" id='set_value' step='any' min='1' value="<?php if($flag > 0){ echo $latest_set_value_trs_data[0]->set_value;} else if($mcounter > 0){ echo $m_data[0]->set_value; } else {echo 0;}?>" class="form-control input-sm" >
</div>


<div style='margin-left:85px'>
<input type="submit" id="submit" name='submit' class="btn btn-primary save"  value='Save' style="margin-top:0" onclick="return validateSetVal();">
</div>





</div>

<script>
function validateSetVal()
    {
       if(document.getElementById('set_value').value == '' || document.getElementById('set_value').value <=0)
         {
            alert('Please enter valid set value');
            document.getElementById('set_value').value = 0;
            return false; 
        }
        else
        {
            document.getElementById('newsizecmb').disabled = false;
        }

    }
</script>

@stop
@section('js')

  
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>

@endsection