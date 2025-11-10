@extends('layouts.header')
@section('content')
<style>
body{
	background-color: BC8F8F;
}
</style>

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
	<div style="width:100%;color:navy;">
	<center>
	<h1>
	Net WT
</h1>
</center>

</div>

<div class="table responsive">
<div style="float:left;width:200px; height:100%;">
    <form method="post" action="{{action('uts_testController@create')}}" class="form" enctype="multipart/form-data">
	<input type="hidden"  name="_token" value="{{ csrf_token() }}">
	<table style="width:90%; height:80%; font-size:80%;">
		<tr>
	<td><p style="width:200px; font-size:30;">Weighing Scale No <br>वजन काटा नं.</p></td>
	<td>
	<select name="d_id" id='d_id' style="width:150px; font-size:24; height:100px;" required >

	<option value="2">2</option>
	<option value="4">4</option>
	<option value="5">5</option>

    </select>
    </td>
	</tr>
		<tr>
	<td><p style="width:200px; font-size:30;">WO No. <br> वर्क आर्डर नं. </p></td>
	<td><select name="w_id" style="width:150px; font-size:24; height:100px;" onchange="showUser(this);getbundlenumber(this.value);" required >
	<option value="">Select WO</option>
					@foreach($work_orders as $work_order)
					<option value="{{ $work_order->id }}">{{ $work_order->id % 1000 }}</option>
					@endforeach
	</select></td>
	</tr>

	<tr>
	<td><p style="width:200px; font-size:30;">Bundle_no <br> बंडल नं </p></td>
	<td><input type="number" step="1" name="bundle_no" id="bundle_no" min='1' style="width:150px; height:100px; font-size:24;" autocomplete="off" required ></td>

	</tr>

	<tr>
	<td rowspan="2"><p style="width:200px; font-size:30;">WT <br> वजन</p></td>

	</tr>
	<tr>
		<!--
		Priyanshu : new weighing module is installed so commenting
	<td><input type="number" step="0.001" name="wt" id="wt" style="width:150px; height:100px; font-size:24;" autocomplete="off" required></td>
-->
	<!-- weighing scale no wo no/casting no bun no/coilno sensor wt manual wt wttype molten metal wt casted wt
	Priyanshu : new weighing module is installed -->

    <td>
    <input type="hidden" name='sensor_net_wt' id='sensor_net_wt' value='22'/>
    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
      <input type="number" step="any" name="wt" id="wt"  style="width:150px; height:100px; font-size:24;" autocomplete="off" required onclick="weight(this);">
      <input type="file" id="wtCapture" name="wt_image" accept="image/*" capture="environment" style="display:none">
      <button type="button" id="wtCaptureBtn" style="height:50px; font-size:16px;">Capture</button>
      <img id="wtPreview" alt="Preview" style="display:none; max-width:160px; max-height:120px; border:1px solid #ccc;" />
      <span id="ocrValue" style="display:none; font-size:18px; font-weight:bold; color:navy; margin-left:6px;"></span>
    </div>
    </td>

	</tr>
	<tr>
	<td colspan="2"><center><br><input type="submit" name="submit" value="submit" style="font-size:24; height:50px;"></center></td>
	</tr>

	</table>
	</form>
</div>
<div id="txtHint" style="height:300px;float:left; width:250px; margin-left:170px"></div>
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
  xmlhttp.open("GET", "net_weight/net_wht?q=" + str.value,true);
  xmlhttp.send();
}
</script>
<script>
// Camera capture + preview for Net WT
document.addEventListener('DOMContentLoaded', function() {
  var captureBtn = document.getElementById('wtCaptureBtn');
  var captureInput = document.getElementById('wtCapture');
  var previewImg = document.getElementById('wtPreview');
  var ocrValue = document.getElementById('ocrValue');

  if (captureBtn && captureInput) {
    captureBtn.addEventListener('click', function() {
      captureInput.click();
    });
    function optimizeImage(file, cb) {
      try {
        var reader = new FileReader();
        reader.onload = function() {
          var img = new Image();
          img.onload = function() {
            var w = img.naturalWidth, h = img.naturalHeight;
            var cx = Math.floor(w * 0.18), cy = Math.floor(h * 0.28);
            var cw = Math.floor(w * 0.64), ch = Math.floor(h * 0.37);
            if (cw <= 0 || ch <= 0) { cx = 0; cy = 0; cw = w; ch = h; }
            var scaleW = 480;
            var scaleH = Math.max(1, Math.floor(ch * (scaleW / cw)));
            var canvas = document.createElement('canvas');
            canvas.width = scaleW; canvas.height = scaleH;
            var ctx = canvas.getContext('2d');
            ctx.drawImage(img, cx, cy, cw, ch, 0, 0, scaleW, scaleH);
            canvas.toBlob(function(blob){ cb(null, blob || file); }, 'image/jpeg', 0.55);
          };
          img.onerror = function(){ cb(new Error('image load fail')); };
          img.src = reader.result;
        };
        reader.onerror = function(){ cb(new Error('read fail')); };
        reader.readAsDataURL(file);
      } catch (e) { cb(e); }
    }

    captureInput.addEventListener('change', function() {
      if (captureInput.files && captureInput.files[0]) {
        var url = URL.createObjectURL(captureInput.files[0]);
        previewImg.src = url;
        previewImg.style.display = 'inline-block';
        // Optimize then send
        try {
          optimizeImage(captureInput.files[0], function(err, blob){
            var fd = new FormData();
            fd.append('wt_image', blob || captureInput.files[0], 'capture.jpg');
          var tokenEl = document.querySelector('input[name="_token"]');
          if (tokenEl) { fd.append('_token', tokenEl.value); }
          if (ocrValue) { ocrValue.style.display = 'none'; ocrValue.textContent = ''; }
          var ocrUrl = "{{ url('net_weight/ocr_weight') }}";
          fetch(ocrUrl, {
              method: 'POST',
              body: fd,
              credentials: 'same-origin',
              headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': tokenEl ? tokenEl.value : ''
              }
            })
            .then(function(r){
              var status = r.status;
              var ok = r.ok;
              var ct = r.headers.get('content-type') || '';
              if (ct.indexOf('application/json') !== -1) {
                return r.text().then(function(t){
                  try { var j = JSON.parse(t); j.status = status; j.ok = ok; return j; }
                  catch(e){ return { error: 'bad_json', raw: t, status: status, ok: ok }; }
                });
              }
              return r.text().then(function(t){ return { error: 'non_json', raw: t, status: status, ok: ok }; });
            })
            .then(function(data){
              if (!data) { return; }
              if (data.value) {
                var w = document.getElementById('wt');
                if (w) { w.value = data.value; }
                if (ocrValue) { ocrValue.style.display = 'inline-block'; ocrValue.textContent = data.value; }
              } else if (data.error) {
                if (ocrValue) { ocrValue.style.display = 'none'; ocrValue.textContent = ''; }
                // Quiet on UI; details in console
                if (window && window.console) { console.warn('OCR error', data); }
              } else {
                if (ocrValue) { ocrValue.style.display = 'none'; ocrValue.textContent = ''; }
                if (window && window.console) { console.warn('OCR: No digits found'); }
              }
            })
            .catch(function(err){
              console.warn('OCR error', err);
              if (ocrValue) { ocrValue.style.display = 'none'; ocrValue.textContent = ''; }
            });
          });
        } catch (e) { console.warn('OCR exception', e); }
      } else {
        previewImg.src = '';
        previewImg.style.display = 'none';
        if (ocrValue) { ocrValue.style.display = 'none'; ocrValue.textContent = ''; }
      }
    });
  }
});
</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
<script type="text/javascript">

function getbundlenumber(woid)
{
//alert(CastingNo);
if (woid =="")
	{
    document.getElementById("bundle_no").value="";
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
			//alert(this.responseText);
		document.getElementById("bundle_no").value = this.responseText;
		document.getElementById("bundle_no").max = this.responseText;
		}
	}
	xmlhttp.open("GET", "net_weight/getbundlenumber?q=" + woid ,true);
	xmlhttp.send();
}

//=====================================================================================
//Anjali Omkar : 30-06-2023: the function replaces the last two numbers after decimal point of weight fetched

/* net weight Entry  .11 10  .12 10  .13 15   .14 15  .16 15 .17 15  .18 20  .19 20 */

function change_lasttwo_decimals(data)
{

	var strdata = data.toString();
	let part = strdata.slice(4,5);

	if(part == '')
		{
			strdata = strdata + '0';
			var  strdata2 = strdata;
		}

	if(parseInt(part) == 1 || parseInt(part) == 2 )
		{

		var  strdata2 = strdata.slice(0, -1) + '0';
		}
	if(parseInt(part) >= 3 && parseInt(part) <=7 )
		{
		var  strdata2 = strdata.slice(0, -1) + '5';
		}
	if(parseInt(part) == 8 || parseInt(part) == 9)
		{
			var part2 = strdata.slice(3,5);
			if(parseInt(part) == 8)
				{
				var part2inc = parseInt(part2) + 2;
				}
			else
				{
                  var part2inc = parseInt(part2) + 1 ;
				}
			var  strdata2 = strdata.slice(0,-2) +  part2inc;
		}

	data = strdata2;
	//alert(data);
	return data;
}
//=====================================================================================
function weight(x)
{

	var deviceid = document.getElementById("d_id").value;

	        if(deviceid == 2)
						{
									$.get('net_weight/pytn_wht', function(data)
									{
										//alert(data);
									if(data)
									{
										data = parseFloat(data);				//Parse the data as it is in string form
										data2 = parseFloat(data);

										//var result = data % 100;

										var result = (data - Math.floor(data)) !== 0 // check if number is decimal
										if(result)
										{
										data = change_lasttwo_decimals(data);	//Anjali Omkar : 30-06-2023:Change last two numbers after decimal point
										}
										else
										{
										data = data2;
										}


										if(data>200 && data<250)
										{
										alert('Overloaded WT');
										}
										else if(data == 60000)
										{
										//alert('Weighing machine is Off');
										alert('Please check the wiring' + ' ( वायरिंग चेक करे।  )');
										}
										// Date:14-10-2020 Shradhanjali sahu :: changed data == 655.35  to data > 655 to solve 0 -->

										else if(data > 655)
										{
										x.value = 0;
										}
										else
										{
										document.getElementById("sensor_net_wt").value =  data ;
										x.value = data ;

										}

									}
									else
									{
										document.getElementById("sensor_net_wt").value = -1;
										alert("Didn't receive net weight from weighing scale machine!");
									}



									});
						}
						if(deviceid == 4) //uts_testController - casted_pytnweight_4 function
						{
									$.get('casted_weight/pytn_wht', function(data)
										{

											if(data)
											{
												data = parseFloat(data);				//Parse the data as it is in string form
												data2 = parseFloat(data);

												var result = (data - Math.floor(data)) !== 0 // check if number is decimal
												if(result)
												{
												data = change_lasttwo_decimals(data);	//Anjali Omkar : 30-06-2023:Change last two numbers after decimal point
												}
												else
												{
												data = data2;
												}

												if(data>1500 && data<1550)
													{
													alert('Overloaded WT');
													return false;
													}
												else if(data == 60000)
													{
												//	alert('Weighing machine is Off');

												alert('Please check the wiring' + ' ( वायरिंग चेक करे।  )');
													return false;
													}
													// zero value -->
												else if(data > 65553)
													{
													x.value = 0;
													}
												else
													{
													document.getElementById("sensor_net_wt").value =  data ;
													x.value = data ;
													}
											}
										 else
											{
												document.getElementById("sensor_net_wt").value = -1;
												alert("Didn't receive net weight from weighing scale machine!");
											}

										});
						}
						if(deviceid == 5) //uts_testController - pytnweight function
						{
								$.get('melting/m_index/pytn_wht', function(data)
													{

														if(data)
															{
																data = parseFloat(data);				//Parse the data as it is in string form
																data2 = parseFloat(data);

																var result = (data - Math.floor(data)) !== 0 // check if number is decimal
																if(result)
																{
																data = change_lasttwo_decimals(data);	//Anjali Omkar : 30-06-2023:Change last two numbers after decimal point
																}
																else
																{
																data = data2;
																}

																if(data > 200 && data < 250)
																{
																	alert('Overloaded WT'); return false;
																}
																else if(data == 60000)
																{
																	//alert('Weighing machine is Off'); return false;
																	alert('Please check the wiring' + ' ( वायरिंग चेक करे।  )');
																}
																else if(data > 655)
																{
																x.value = 0;
																}
																else
																{
																	document.getElementById("sensor_net_wt").value =  data ;
																x.value = data ;
																}
															}
														else
															{
																document.getElementById("sensor_net_wt").value = -1;
																alert("Didn't receive net weight from weighing scale machine!");
															}
												  });
						}
}
</script>
