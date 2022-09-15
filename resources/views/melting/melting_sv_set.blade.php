@extends('layouts.dashboard')
@section('section')

<form method="post"  class="form form-inline">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php

?>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center><h1 style="font-size: 2.5rem">Melting SV Set</h1></center>

<hr>

<?php //print_r($m_data);?>

<center>
<div class="tableFixHead" style='padding:0px;margin:0px;max-height:65em;border:1px solid #ccc;width:350px' >
<table id='myTable' class='table-condensed' >
    <thead>
    
           <tr>
           <th style="width:100px;vertical-align:top">Composition</th>
           <th style="width:100px;vertical-align:top">Set Value</th>
           </tr>
           
    </thead>
    <tbody>
    <?php
        $index  = 0;
        
            foreach($m_data as $key=>$value)
                { 
                    $index = $index +1;
                    ?>
                    <tr>
                        <td><input type="text"  name="compo[<?php echo $index;?>]"  id="compo[<?php echo $index;?>]"   value="<?php echo $m_data[$key]->compo_name ; ?>"   readonly class="form-control input-sm" ></td>
                        <td>
                            <input type='number'  name="set_value[<?php echo $index;?>]" id='set_value<?php echo $index;?>' step='any' min='1' value="<?php if($m_data[$key]->set_value ==''){ echo 0; } else { echo $m_data[$key]->set_value; }  ?>"  class="SV form-control input-sm" style='width:100px'>
                        </td>
                    </tr>
                    <?php    
                } 
               
           ?>
    </tbody>
    </table>
</div>
<br>
<input type="submit" id="submit" name='submit' class="btn btn-primary save"  value='Save'  onclick="return validateSetVal();">
</center>

<script>
function validateSetVal()
{
    var nooftablerows = document.getElementById("myTable").rows.length;

    for(var r=1 ; r <= nooftablerows ; r++)
        {
          var elementid= 'set_value' + r; 
          if(document.getElementById(elementid).value == '' || document.getElementById(elementid).value <=0)
            {
                alert('Please enter set value');
                document.getElementById(elementid).focus();
                return false;
            }
             
        }  


}    

</script>

@stop
@section('js')

  
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>

@endsection