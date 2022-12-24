@extends('layouts.dashboard')
@section('section')
<form method="post" action="{{action('meltingController@svpv_alarm_setack')}}" class="form" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div  class='container-fluid' >

<div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary"  value="Acknowledge" onclick="return confirm('Are you sure?')" >
</div>

</div>


@stop
@section('js')




@endsection