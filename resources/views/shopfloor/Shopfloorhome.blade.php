@extends('layouts.plane')
@section('body')
<!DOCTYPE html>
<html>
<head>
<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.11/jquery-ui.min.js"></script>
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">



<link rel="stylesheet"  href="{{asset('css/styles.css')}}"  />
<link href="{{asset('css/bootstrap.min.css')}}"  rel="stylesheet"/>

</head>
<style>
  a.btn{
    font-size:14px;
  } 

  .modal{
    z-index:2002;
  }
  .nav-link{
    font-size:13px;
    padding:0px;
  }
</style>  

<nav class="navbar navbar-expand-lg navbar-light bg-light" style='padding:0px;'>
<a class="navbar-brand" href="{{ url ('/sales_order/main') }}" style="padding:0px"><img src="{{ asset('images/finallogo.png') }}" alt="SMINDS"  style='padding:0px;margin-left:0px;width:90px;'></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link"  href="{{ url ('/wo_galai') }}">वर्क आर्डर - गलाय (Wo V/S Galai)<span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url ('/Annealing') }}">तपाई (Annealing)</a>
      </li>

      <li class="nav-item">
        <a class="nav-link"  href="{{ url ('/Draw') }}">ड्रॉ एन्ट्री  (Draw Entry)</a>
      </li>

      <li class="nav-item">
        <a class="nav-link"  href="{{ url ('/Draw/planning') }}"> ड्रॉ प्लानिंग (Draw Planning)</a>
      </li>

      <li class="nav-item">
        <a class="nav-link"  href="{{ url ('/Draw/Rolling') }}">रोलिंग रेकॉर्ड (Rolling Record)</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ url ('/casted_weight') }}">भट्टी वजन (Casted Weight)</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ url ('/melting') }}">ढलाई  (Casting)</a> <!--Anjali Omkar : 18-06-2022 : SMI-148 :  casting page to add meubar  -->
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ url ('/melting/m_index') }}">गलाइ वजन (Melting)</a>
      </li>
      
      <li class="nav-item">
        <a class="nav-link"   href="{{ url ('/melting/weight') }}">गलाइ मेला (Melting Weight)</a>
      </li>

      <li class="nav-item"><a class="nav-link"  href="{{ url ('/melting/melting_sv_set_t') }}"> गलाइ एस व्ही <br> बदलाव  (Melting SV Change)</a></li>

      <li class="nav-item">
        <a class="nav-link"   href="{{ url ('/weight_calibration') }}">वजनकाटा कॅलिब्रेशन (Weight Calibrate)</a>
      </li>

      <li class="nav-item">
        <a class="nav-link"   href="{{ url ('/servo_programs/servo_load') }}">सर्वो लोड  (Servo Load)</a>
      </li>

      <li class="nav-item">
        <a class="nav-link"   href="{{ url ('/process_alarms/process_alarms_m') }}">अलार्म जानकारी   (Process Alarms)</a>
      </li>

     

      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          {{ Auth::user()->name }}
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">

           <li class="nav-item"><a class="nav-link"  href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
           <b> {{ __('Logout') }} </b></a></li>
           <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
             @csrf
            </form>



          </ul>
      </li>
      
      
    </ul>
    
  </div>
</nav>

<div  class="container">

@yield('section')

 
</div>
</div>
@stop
@section('js')
<script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
<script text="javascript">
setInterval(function(){
$(".blinker").fadeOut(500).fadeIn(500)
}, 1000);
</script>

@endsection

