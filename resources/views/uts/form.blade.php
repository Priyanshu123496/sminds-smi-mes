@extends('layouts.header')
@section('content')
<style>
body
{
		background-color: BC8F8F;
}
</style>
<!-- uts Entry pagr-->
<li style="font-Size:20px">
    <a class="dropdown-item" href="{{ url ('/net_weight') }}">
           <b> Net Weight </b>
       </a>
       &nbsp;&nbsp;
       <a class="dropdown-item" href="{{ url ('/gross_weight') }}">
           <b> Gross Weight </b>
       </a>
       &nbsp;&nbsp;
       <a class="dropdown-item" href="{{ url ('/work_order/bun_trans') }}">
           <b> Bundle Transfer </b>
       </a>
       &nbsp;&nbsp;
       <a class="dropdown-item" href="{{ url ('/uts') }}">
           <b> Uts Testing Entry </b>
       </a>
       &nbsp;&nbsp;
<a class="dropdown-item" href="{{ route('logout') }}"
             onclick="event.preventDefault();
                           document.getElementById('logout-form').submit();">
              <b> {{ __('Logout') }} </b>
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
              @csrf
          </form>
  </li>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<body>
	  <center><h2>UTS Testing Entry</h2></center>
		<div class="table responsive">
		<div style="float:left;width:200px; height:100%;">
				<form method="post" action="{{action('uts_testController@utsentry')}}" class="form">

	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

	<table style="width:90%; height:70%; font-size:20;">

	<td><p style="width:200px; font-size:30;">WO No.</p></td>
	<td><select name="w_id" style="width:150px; font-size:24; height:100px;" onchange="showUser(this);" required >
	<option value="no">Select WO</option>
  @foreach($work_orders as $work_order)
<option value="{{ $work_order->id }}">{{ $work_order->id % 1000 }}</option>
@endforeach
	</select></td>
	</tr>

	<tr>
	<td><p style="width:200px; font-size:30;">Bundle No.</p></td>
	<td><input type="number" step="0.01" name="bundle_no" style="width:150px; height:50px; font-size:24;" autocomplete="off" required></td>
	</tr>

	<tr>
	<td><p style="width:200px; font-size:30;">wire size</p></td>
	<td><input type="number" step="0.01" name="f_size" style="width:150px; height:50px; font-size:24;" autocomplete="off" required></td>
	</tr>

	<tr>
	<td><p style="width:200px; font-size:30;">Get Values</p></td>
  <td><button type="button" name="read_uts" style="font-size:24; height:50px;" id="read_uts" onclick="get_uts();">START</button</td>
  </tr>

	<tr>
	<td><p style="width:200px; font-size:30;">Max Load</p></td>
	<td><input type="number" step="0.01" name="m_load" style="width:150px; height:50px; font-size:24;" autocomplete="off" required></td>
	</tr>

	<tr>
	<td><p style="width:200px; font-size:30;">Max Elogation</p></td>
	<td><input type="number" step="0.01" name="m_elog" style="width:150px; height:50px; font-size:24;" autocomplete="off" required></td>
	</tr>

	<tr>
	<td><p style="width:200px; font-size:30;">Break Load</p></td>
	<td><input type="number" step="0.01" name="b_load" style="width:150px; height:50px; font-size:24;" autocomplete="off" required> </td>
	</tr>

	<tr>
	<td><p style="width:200px; font-size:25;">Break Elogation</p></td>
	<td><input type="number" step="0.01" name="b_elog" style="width:150px; height:50px; font-size:24;" autocomplete="off" required></td>
	</tr>
	<tr>
	<td colspan="2"><center><br><input type="submit" name="submit" value="submit" style="font-size:24; height:50px;"></center></td>
	</tr>

	</table>
	</form>

</div>
<br>
<br>
<div id="txtHint" style="height:300px;float:left; width:300px; margin-left:170px"></div>


</body>
@endsection
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
<script>

	function showUser(str) {
  if (str.value=="" && str.value=="no") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }


  if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
  } else { // code for IE6, IE5
    xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET", "uts/uts_detail?q=" + str.value,true);
  xmlhttp.send();
}
</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
<script type="text/javascript">
function get_uts()
{
		//$.get('net_weight/pytn_wht', function(data)
			//{
//$(document).ready(function(){
  //      $('#read_uts').click(function(){
					alert('Clicked');
            $.get('uts/get_utsvalues', function(data) {
		if(data==6 || data==7)
		{
			alert('Error');
		}
		else
		{
			uts = data.split("|");
			$('[name=m_load]').val(uts[0]);
			$('[name=m_elog]').val(uts[1]);
			$('[name=b_load]').val(uts[2]);
			$('[name=b_elog]').val(uts[3]);
		}
});
}
//})
</script>
