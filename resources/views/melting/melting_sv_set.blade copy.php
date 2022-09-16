@extends('layouts.dashboard')
@section('section')

<form method="post"  class="form form-inline">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php

?>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center><h1 style="font-size: 2.5rem">Melting SV Set</h1></center>

<hr>

<div class="userflex-container">

    <div>
            <label style='font-weight: normal;font-size: 13px;'>Composition :&nbsp;</label>
            <input onfocus="this.select();" list="compo" name="compo" id='compo1'  value="{{ $compo_name }}" class="form-control input-sm" required <?php if($btn_name == 'Display') { ?> readonly <?php } ?>>
            <datalist id="compo" name="compo">
                            <?php
                            foreach($compositions as $temp)
                            {
                                ?>
                                <option value='<?php echo $temp->compo_name ; ?>'>
                                <?php    
                            }
                            ?>
                </datalist>
    </div>

    <div>
            &nbsp;&nbsp;<label style='font-weight: normal;font-size: 13px;'>Rod Size :&nbsp;</label>
            <select name="newsizecmb" id="newsizecmb" class="form-control selectpicker" required <?php if($btn_name == 'Display') { ?> disabled <?php } ?>>
            <option value=''> Select</option>
            <option <?php if($rod_size == 8) { ?>selected <?php } ?>> 8 </option>
            <option <?php if($rod_size == 10) { ?>selected <?php } ?>> 10 </option>
            <option <?php if($rod_size == 12) { ?>selected <?php } ?>> 12 </option>
            </select>
    </div>     
    
    <div>
    <input type="submit" id="submit" name='submit' class="btn btn-primary display"  value='Display' style="margin-top:0">
    </div>

    <div>
          <a href="{{url('/melting/melting_sv_set')}}" class="btn btn-primary" style="margin-top:0">Clear Selection</a>
    </div>

</div>     

<?php  if($btn_name == 'Display') { ?>

<div class="container">

<div>
<label style='font-weight: normal;font-size: 13px;'>Set Value :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
<input type='number'  name="set_value" id='set_value' step='any' min='1' value="<?php if($m_data){ echo $m_data[0]->set_value;} ?>" class="form-control input-sm" >
</div>

<br>
<div >
<label style='font-weight: normal;font-size: 13px;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>    
<input type="submit" id="submit" name='submit' class="btn btn-primary save"  value='Save' style="margin-top:0" onclick="return validateSetVal();">
</div>



<?php } ?>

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