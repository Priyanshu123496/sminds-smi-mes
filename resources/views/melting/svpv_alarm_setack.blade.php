@extends('layouts.dashboard')
@section('section')
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<form method="post" action="{{action('meltingController@svpv_alarm_setack')}}" class="form" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div  class='container-fluid' >

<?php if(count($svpvdata) > 0)
{
   $status =   $svpvdata[0]->status ; //alarm_raised
   $flag = 1;
}
else
{
   $status ='';   
   $flag = 0;
}


?>
<center><font size='5px'>SV-PV Alarm Acknowledgement</font></center>
<hr>
<div>
<button type="submit" id="submit" name="submit" class="btn btn-primary" <?php if($status != 'alarm_raised' || $status ='' ) { ?> disabled <?php } ?>   onclick="return confirm('Are you sure?')" style="font-size:16px">ACK SVPV  <i class="material-icons">alarm</i> </button>
     <!--  <input type="submit" id="submit" name="submit" class="btn btn-primary" <?php //if($status != 'alarm_raised' || $status ='' ) { ?> disabled <?php //} ?>  value="Acknowledge Alarm" onclick="return confirm('Are you sure?')" > -->
</div>

</div>


@stop
@section('js')




@endsection