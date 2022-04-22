@guest

@else
@extends('layouts.header')
@section('css')
<!-- galai mela page -->
    <style>
        .loading {
            background: lightgrey;
            padding: 15px;
            position: fixed;
            border-radius: 4px;
            left: 50%;
            top: 50%;
            text-align: center;
            margin: -40px 0 0 -50px;
            z-index: 2000;
            display: none;
        }

        a, a:hover {
            color: white;
        }

        .form-group.required label:after {
            content: " *";
            color: red;
            font-weight: bold;
        }

        input[type='number']
        {
          -moz-appearance:textfield;
        }

        input[type='number']::-webkit-outer-spin-button,
        input[type='number']::-webkit-inner-spin-button
        {
          -webkit-appearance: none;
        }

    </style>
@endsection
@section('content')

<form method="post" action="{{url('/melting/weight')}}" name="myform">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<center>
<div class='main'>
  <div class="container">
<div class="float-left">
  <font size='5px'><b>Melting Weight</b></font>
        </div>

<div class="float-right">
    <input type="submit" id="submit" name="submit" class="btn btn-primary"  value="OK">

</div>

<hr/>


  <table align="center" width="350" height="100">

  	<th><font><b>क्रूसिबल :</th>

  	<th><font><b>&nbsp;&nbsp;&nbsp;बैच :</th>

  	<th><font><b>&nbsp;&nbsp;(1)&nbsp;ग्रेड:</th>

  	<th><font><b>&nbsp;&nbsp;(2)&nbsp;ग्रेड:</th>
  	</tr>
  	<tr>
  		<td><input type="number" id="txtcruce" name="txtcruce" style="width:60%" value = "1" readonly ></b></font>
  		</td>
  		<td><input type="Number" id="txtbatch" name="txtbatch" style="width:60%" readonly ></b></font></td>
  		<td><select name="compo" id="compo" style="width:60%;" required  onchange="admSelectCheck(this);">
  					<option value="null" >---select composition---</option>
  					<option value="CuZn40">60</option>
  					<option value="CuZn37">63</option>
  					<option value="CuZn35">65</option>
  					<option value="CuZn30">70</option>
            <option value="CuZn25">75</option>
  					<option value="CuZn20">80</option>
            <option value="CuZn15">85</option>
            <option value="CuZn10">90</option>
            <option value="CuSi1Mn">SiB-1</option>
            <option value="CuSi3Mn">SiB-3</option>
            <option value="CuSn2">Sn-2</option>
					</select></center></b></font></td>
  		<td><input type="Number" id="txtcompo" name="txtcompo" style="width:60%" step="0.001" ></b></font></td>
  	</tr>

  	<tr>
      <th>&nbsp;&nbsp;&nbsp;&nbsp;(6)कुल मेल </th>
         <th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  तांबा</th>
      <th><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;जस्ता/<br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;टिन</th>

    </tr>

    	<tr>
      <th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  <input type="number" id="txtatotal" name="txtatotal" style="width:60%" class='qty4' onchange="totalmela()"></b></font></th>
         <th>&nbsp;&nbsp;&nbsp;&nbsp;
  <input type="number" id="txtacop" name="txtacop" style="background-color:black; color:lime;font-weight: bold;width:60%" value=0 readonly></b></font></th>
      <th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  <input type="number" id="txtazinc" name="txtazinc" style="background-color:black; color:lime;font-weight: bold;width:60%" value=0 readonly></b></font></th>

    </tr>
    <tr>
  	<tr>
      <th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(7)तांबा</th>

      <th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(8)जस्ता /<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  टिन kg</th>
  	<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(9)पी <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;तांब kg</th>
  	<th>&nbsp;&nbsp;(3)निचे  <br>&nbsp;बचा
  माल वजन</th>
    </tr>

    <tr>
      <td>
  	&nbsp;&nbsp;&nbsp;&nbsp;<input type="number" step="0.001" name="txtec" id="txtec" class="expectcq" style="background-color:black; color:lime;font-weight: bold;width:60%"value=0 readonly></td>

      <td>&nbsp;&nbsp;&nbsp;&nbsp;<input type="number" step="0.001" name="txtez" id="txtez" class="expectcz" style="background-color:black; color:lime;font-weight: bold;width:60%" value=0 readonly></td>
  	<td>&nbsp;&nbsp;&nbsp;<input type="number" step="0.001" name="txtep" id="txtep" class="expectp" style="background-color:black; color:lime;font-weight: bold;width:60%" value=0 readonly></td>
  	<td>&nbsp;<input type="number" step="0.001" name="rmela" id="rmela" class="rmela" style="font-weight: bold;width:70%" value=0></td>
    </tr>
    <tr>
      <!--  // Date:14-10-2020 Shradhanjali sahu :: added onclick="weight(this)"; to get weight atomatically -->
      <td>
  	1)&nbsp;<input type="number" step='0.001' name="txtc1" id="txtc1" class="qty1"style ="width:60%" onclick="weight(this)"; onfocusout="coptextfun()"></td>
<!--  // Date:14-10-2020 Shradhanjali sahu :: added onclick="weight(this)"; to get weight atomatically -->
      <td>1)&nbsp;<input type="number" step='0.001'name="txtz1" id="txtz1" class="qty2" style ="width:60%" onclick="weight(this)"; onfocusout="zinctexfun()"></td>
  	<td>1)&nbsp;<input type="number" step='0.001'name="txtp1" id="txtp1" class="qty3" style="display:none;width:60%" onchange="pcoptextfun()">
  	</td>
  	<td><font><b>&nbsp;
  (4)उसका मेला (तांब%):</td>
    </tr>
    <tr>
      <!--  // Date:14-10-2020 Shradhanjali sahu :: added onclick="weight(this)"; to get weight atomatically -->
      <td>
  	2)&nbsp;<input type="number" step='0.001' name="txtc2" id="txtc2" class="qty1"style ="width:60%" onclick="weight(this)"; onfocusout="coptextfun()"></td>
<!--  // Date:14-10-2020 Shradhanjali sahu :: added onclick="weight(this)"; to get weight atomatically -->
      <td>2)&nbsp;<input type="number" step='0.001' name="txtz2" id="txtz2" class="qty2" style ="width:60%" onclick="weight(this)"; onfocusout="zinctexfun()"></td>
  	<td>2)&nbsp;<input type="number" step='0.001' name="txtp2" id="txtp2" class="qty3" style="display:none;width:60%" onchange="pcoptextfun()"></td></td>

  	<td><input type="number" step='0.001' name="compor" id="compor"  style ="width:60%"></td>
    </tr>
    <tr>
      <!--  // Date:14-10-2020 Shradhanjali sahu :: added onclick="weight(this)"; to get weight atomatically -->
      <td>
  	3)&nbsp;<input type="number" step='0.001' name="txtc3" id="txtc3" class="qty1"style ="width:60%" onclick="weight(this)"; onfocusout="coptextfun()"></td>
<!--  // Date:14-10-2020 Shradhanjali sahu :: added onclick="weight(this)"; to get weight atomatically -->
      <td>3)&nbsp;<input type="number" step='0.001' name="txtz3" id="txtz3" class="qty2" style ="width:60%" onclick="weight(this)"; onfocusout="zinctexfun()" ></td>
  	 <td></td>
  	<td><font><b>
  (5)स्क्रैप kg</td>
    </tr>
    <tr>
      <td>
        <!--  // Date:14-10-2020 Shradhanjali sahu :: added onclick="weight(this)"; to get weight atomatically -->
  	4)&nbsp;<input type="number" step='0.001' name="txtc4" id="txtc4" class="qty1"style ="width:60%" onclick="weight(this)"; onfocusout="coptextfun()"></td>
<!--  // Date:14-10-2020 Shradhanjali sahu :: added onclick="weight(this)"; to get weight atomatically -->
      <td>4)&nbsp;<input type="number" step='0.001' name="txtz4" id="txtz4" class="qty2" style ="width:60%" onclick="weight(this)"; onfocusout="zinctexfun()"></td>
  	<td></td>
  	 <td><input type="number" step='0.001' name="scrap" id="scrap"  style ="width:60%" value=0></td>
    </tr>
    <tr>
      <!--  // Date:14-10-2020 Shradhanjali sahu :: added onclick="weight(this)"; to get weight atomatically -->
      <td>
  	5)&nbsp;<input type="number" step='0.001' name="txtc5" id="txtc5" class="qty1"style ="width:60%" onclick="weight(this)"; onfocusout="coptextfun()"></td>
      <td></td>


    </tr>
    <tr>
      <!--  // Date:14-10-2020 Shradhanjali sahu :: added onclick="weight(this)"; to get weight atomatically -->
      <td>
  	6)&nbsp;<input type="number" step='0.001' name="txtc6" id="txtc6" class="qty1"style ="width:60%" onclick="weight(this)"; onfocusout="coptextfun()"></td>
      <td></td>
  	</td>
    </tr>
    <tr>
      <td>

  कुल</td>

  	<td>
  कुल</td>
       <td>
  कुल</td>
    </tr>
    <tr>
    <td><input type="number" step='0.001' name="txttotal" id="txttotal" class="total" style ="width:60%" value=0></td>
    <td><input type="number" step='0.001' name="txtztotal" id="txtztotal" class="totalz" style ="width:60%" value=0>
    </td>
    <td><input type="number" step='0.001' name="txtptotal" id="txtptotal" class="totalp" style ="width:60%" value=0>
    </td>
    </tr>
     <tr>
      <td>

              तांबा बाकी<input type="number" step='0.001' name="txtcr" id="txtcr" class="txtcr" style="background-color:black; color:lime;font-weight: bold;width:60%" value=0 readonly></td>

  	<td>जस्ता /
  टिन<br> बाकी<br><input type="number" step='0.001' name="txtzr" id="txtzr" class="txtzr" style="background-color:black; color:lime;font-weight: bold;width:70%" value=0 readonly></td>
  	<td>PB बाकी<input type="number" step='0.001' name="txtpbr" id="txtpbr" class="txtpbr" style="background-color:black; color:lime;font-weight: bold;width:60%" value=0 readonly></td>

    </tr>
    <tr>
      <td>
  	</td>
      <td> कुल मेला<input type="number" step='0.001' name="txttm" id="txttm" class="txttm" style="background-color:black; color:lime;font-weight: bold;width:60%" value=0 readonly></td></td>
  	<td></td>

    </tr>
    <tr>
    </tr>
    <tr>
    <br>
    <td>
    </td>
    <td>
    </tr>
  </table>

</div>
  	</form>


@endguest
</div>
<script>

	function admSelectCheck(nameSelect)
{
    console.log(nameSelect);
    if(nameSelect){
        admOptionValue = document.getElementById("compo").value;
        if(admOptionValue == 'CuSn2' || admOptionValue == 'CuSn5' || admOptionValue == 'CuSn7') {
            document.getElementById("txtp2").style.display = "block";
			      document.getElementById("txtp1").style.display = "block";
        }
        else{
            document.getElementById("txtp2").style.display = "none";
			      document.getElementById("txtp1").style.display = "none";
        }
    }
    else{
       document.getElementById("txtp2").style.display = "none";
			document.getElementById("txtp1").style.display = "none";
    }
}
</script>
<script type="text/javascript">
function round(x)
{
  var round_val=(Math.round( (x * 2) * 10 ) / 10) / 2;
  return round_val;
}
function totalmela()
{
    // 23092019 Priyanshu : Total expected weight to be taken
    var totmela = parseFloat(document.getElementById('txtatotal').value).toFixed(2);
    // 23092019 Priyanshu : % of copper to be taken if other than default
		var adcompo = document.getElementById("txtcompo").value;
    // 23092019 Priyanshu : Crucible no.
		var crucible_no = document.getElementById("txtcruce").value;
    // 23092019 Priyanshu : Batch No.
    var batch = document.getElementById("txtbatch").value;
    // 23092019 Priyanshu : Default composition to be taken
		var compo = document.getElementById("compo").value;
    // 23092019 Priyanshu : Weight of Previous batch remaining in the crucible
		var rmela = parseFloat(document.getElementById('rmela').value).toFixed(2);
    // 23092019 Priyanshu : % of copper in previous batch to calculate in this batch
    var pcompo = document.getElementById('compor').value;

		if(crucible_no == 0)
			{
				crucible_no = 0;
				alert("...क्रूसिबल नंबर दर्ज करें...");
				location. reload(true);
			}
		/*if(batch == 0)
			{
				batch = 0;
				alert("...बैच संख्या दर्ज करें...");
				location. reload(true);
			}*/
		if(compo == "null" && adcompo == "")
			{
				compo =null;
				alert("...Composition दर्ज करें ...");
				location. reload(true);
			}
		if(adcompo != null)
		  {
  			zince=0;
  			cope=0;
  			if(rmela != 0)
			     {
  					zincper=parseFloat(100 - pcompo)/100;
  					zince= parseFloat((rmela * zincper)).toFixed(2);
  					cope= parseFloat(rmela - zince).toFixed(2);
			      }
  			//alert(totmela);
  			var x = adcompo / 100;

  			var perc=round(parseFloat((totmela * x)).toFixed(2)) ;
  			var perz=round(parseFloat(totmela - perc).toFixed(2));
  			$("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
  			$("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
  		}
		 if(adcompo == "")
		   {
  			if(rmela != 0)
  			{
  					zincper=parseFloat(100 - pcompo)/100;
  					zince= parseFloat((rmela * zincper)).toFixed(2);
  					cope= parseFloat(rmela - zince).toFixed(2);
  			}
  			if(compo == 'CuZn40')
  			{
    			var perc=round(parseFloat((totmela * 0.61)).toFixed(2)) ;
    			var perz=round(parseFloat(totmela - perc).toFixed(2));
    			$("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
    			$("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
  			}
  			if(compo == 'CuZn37')
  			{
    			var perc=round(parseFloat((totmela * 0.63).toFixed(2))) ;
    			var perz=round(parseFloat(totmela - perc).toFixed(2));
    			$("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
    			$("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
  			}
  			if(compo == 'CuZn35')
  			{
    			var perc=round(parseFloat((totmela * 0.65) ).toFixed(2)) ;
    			var perz=round(parseFloat(totmela - perc).toFixed(2));
    			$("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
    			$("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
  			}
  			if(compo == 'CuZn30')
  			{
    			var perc=round(parseFloat((totmela * 0.70)).toFixed(2)) ;
    			var perz=round(parseFloat(totmela - perc).toFixed(2));
    			$("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
    			$("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
  			}
        if(compo == 'CuZn25')
  			{
    			var perc=round(parseFloat((totmela * 0.75)).toFixed(2)) ;
    			var perz=round(parseFloat(totmela - perc).toFixed(2));
    			$("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
    			$("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
  			}
  			if(compo == 'CuZn20')
  			{
    			var perc=round(parseFloat((totmela * 0.80)).toFixed(2)) ;
    			var perz=round(parseFloat(totmela - perc).toFixed(2));
    			$("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
    			$("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
  			}
        if(compo == 'CuZn10')
        {
          var perc=round(parseFloat((totmela * 0.90)).toFixed(2)) ;
          var perz=round(parseFloat(totmela - perc).toFixed(2));
          $("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
          $("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
        }
  			if(compo == 'CuSn2')
  			{
    			var perc=round(parseFloat((totmela * 0.975)).toFixed(2)) ;
    			var perz=round(parseFloat(totmela - perc).toFixed(2));
          // 23092019 Priyanshu : following line of code incorrect
          //$("#txtazinc").val(round(parseFloat(perc) - parseFloat(cope)));
    			//$("#txtacop").val(round(parseFloat(perz) - parseFloat(zince)));
          $("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
          $("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
  			}
  			if(compo == 'CuSn5')
  			{
    			var perc=round(parseFloat((totmela * 0.945)).toFixed(2)) ;
    			var perz=round(parseFloat(totmela - perc).toFixed(2));
          // 23092019 Priyanshu : following line of code incorrect
    			//$("#txtazinc").val(perz);
    			//$("#txtacop").val(perc);
          $("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
          $("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
  			}
        if(compo == 'CuSn7')
  			{
    			var perc=round(parseFloat((totmela * 0.925)).toFixed(2)) ;
    			var perz=round(parseFloat(totmela - perc).toFixed(2));
          // 23092019 Priyanshu : following line of code incorrect
          //$("#txtazinc").val(perz);
    			//$("#txtacop").val(perc);
          $("#txtacop").val(round(parseFloat(perc) - parseFloat(cope)));
          $("#txtazinc").val(round(parseFloat(perz) - parseFloat(zince)));
  			}
		}
}

function coptextfun()
{
  var sum = 0;
  // 23092019 To solve the problem of calucating P Bronze mela: Priyanshu

  //23092019 Priyanshu : extra line of code
  //var compo = document.getElementById('compo').value;
  //23092019 Priyanshu : Expected Copper Readonly parameter
  var accepc = document.getElementById('txtec').value;
  //23092019 Priyanshu : Expexted Zinc Readonly parameter
  var accepz = document.getElementById('txtez').value;
  //23092019 Priyanshu : Readonly Copper yet to be taken according to weights of current mela
  var copcr = document.getElementById('txtcr').value;
  //23092019 Priyanshu : Readonly running total of copper weight taken in current mela
  var copt= document.getElementById('txttotal').value;
  //23092019 Priyanshu : Readonly running total of zinc weight taken in current mela
  var zint= document.getElementById('txtztotal').value;
  //23092019 Priyanshu : Crucible No.
  var crucible_no = document.getElementById("txtcruce").value;
  //23092019 Priyanshu : Batch No.
  var batch = document.getElementById("txtbatch").value;
  //23092019 Priyanshu : Basic composition from the list
  var compo = document.getElementById("compo").value;
  //23092019 Priyanshu : Change in Cu percentage other than default
  var adcompo = document.getElementById("txtcompo").value;
 //23092019 Priyanshu : Readonly running total of copper weight taken in current mel
  var totalc = document.getElementById('txttotal').value;
  //23092019 Priyanshu : Readonly running total of zinc weight taken in current mela
  var totalz = document.getElementById('txtztotal').value;
    //23092019 Priyanshu : extra line of code
  var copcr = parseFloat(document.getElementById('txtcr').value).toFixed(2);
   //23092019 Priyanshu : Readoly Zinc yet to be taken according to weights of current mela
  var zinr = parseFloat(document.getElementById('txtzr').value).toFixed(2);
  //23092019 Priyanshu : Readoly Pcopper yet to be taken according to weights of current mela
  var pbr = parseFloat(document.getElementById('txtpbr').value).toFixed(2);
  //23092019 Priyanshu : weight of material of Previous batch remaining in the crucible
  var rmela = parseFloat(document.getElementById('rmela').value).toFixed(2);
  //23092019 Priyanshu : % of copper in previous batch to calculate copper in remaining material of last batch
  var pcompo = document.getElementById('compor').value;
  //23092019 Priyanshu : Weight of Scrape of same grade of material as this batch composition
  var scrap = parseFloat(document.getElementById('scrap').value).toFixed(2);


  if(crucible_no == 0)
    {
      crucible_no = 0;
      alert("...क्रूसिबल नंबर दर्ज करें...");
      location. reload(true);
    }
    /*if(batch == 0)
    {
      batch = 0;
      alert("...बैच संख्या दर्ज करें...");
      location. reload(true);
    }*/
    if(compo == "null")
    {
      compo =null;
      alert("...Composition दर्ज करें ...");
      location. reload(true);
    }
    //23092019 Priyanshu : Below code is not required as Silicon copper Mela is not yet implemented
    /*
    if((compo == 'CuZn40' || compo == 'CuZn37' || compo == 'CuZn35' || compo == 'CuZn30' || compo == 'CuZn20' || compo == 'CuZn10' ) && (pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7') )
    {
    alert("...सिलिकॉन तार के लिए जस्ता संभव नहीं है ...");
    location. reload(true);
    }
    */
    //23092019 Priyanshu : Adding/Substrating Newly added/removed value to final tatal
    $(".qty1").each(function()
    {
          sum += +$(this).val();
      $(".total").val(sum);


      if(accepc == 0)
      {
          var cr = 0;
          $(".txtcr").val(cr);

      }
      else
      {
      var cr = parseFloat(accepc - sum).toFixed(2);
      $(".txtcr").val(cr);
      //alert (cr);
      }

      });
      // 23092019 Priyanshu : If copper is not according to required qty
      var acc = parseFloat(accepc) + 0.200;
      //alert(acc);
      // 23092019 Priyanshu : to check whether it is brass
      //var compo_brass = compo.substring(0, 4);
      //alert(compo_brass);
      if(sum > acc && accepc!= 0)
      {
        var copex = sum - acc;
        alert('तांबा  जस्ता/टिन के मुताबिक  '+copex.toFixed(3) +'  किलोग्राम ज्यादा है' );
      }
      if(zinr == 0)
      {
        var per= 0;
        $(".expectcz").val(per);

      }

      if(accepc == 0)
      {
        var zince=0;
        var cope=0;
        if(adcompo != null)
        {
          var x =(adcompo)/100;
          var y = (100 - adcompo) / 100;
          zincper=parseFloat(100 - pcompo)/100;
          zince= parseFloat((rmela * zincper)).toFixed(2);
          cope= rmela - zince;
          var per= ((parseFloat(sum)+parseFloat(cope)) * y) / x;
          var per_t= (parseFloat(per) - parseFloat(zince));
          var per_round =round(per_t);
          $(".expectcz").val(per_round);
        }
      if(adcompo !=null && (compo =='CuSn2' || compo =='CuSn5' || compo =='CuSn7'))
      {
          // 23092019 Priyanshu : Below code is incorrect so commenting
          /*var zinc =(adcompo)/100;
          var cop = (100 - adcompo)/100;
          var per= parseFloat((sum * zinc) / cop).toFixed(2);
          zincper=parseFloat(100 - pcompo)/100;
          zince= parseFloat((rmela * (zincper / 100))).toFixed(2);
          cope= rmela - zince;
          var per_t= (parseFloat(per) - parseFloat(zince));
          var per_round =round(per_t);
          $(".expectcz").val(per_round);
          if(pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7')
          {
          var per1= (((sum+round(per_t)) * 0.02) / 2) ;
          }
          else
          {
            var per1= ((sum+round(per_t)) * 0.02) ;
          }
          $(".expectp").val(per1);*/
          // 23092019 Priyanshu : Copper % in the grade
          var cop =(adcompo)/100;
          // 23092019 Priyanshu : Tin % in the grade
          var zinc = (100 - adcompo)/100;
          // 23092019 Priyanshu : Weight of copper in the batch according to the grade
          var per= parseFloat((sum * zinc) / cop).toFixed(2);
          // 23092019 Priyanshu : % of Tin in previous batch
          zincper=parseFloat(100 - pcompo)/100;
          // 23092019 Priyanshu : Weight of Tin in previous batch according to weight
          zince= parseFloat((rmela * (zincper / 100))).toFixed(2);
          // 23092019 Priyanshu : Weight of copper in previous batch
          cope= rmela - zince;
          // 23092019 Priyanshu : Net Weight of copper to be taken after deduction of copper of previous batch
          var per_t= (parseFloat(per) - parseFloat(zince));
          var per_round =round(per_t);
          // 23092019 Priyanshu : load the value of copper in text
          $(".expectcz").val(per_round);
          if(pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7')
          {
          var per1= (((sum+round(per_t)) * 0.02) / 2) ;
          }
          else
          {
            var per1= ((sum+round(per_t)) * 0.02) ;
          }
          $(".expectp").val(per1);
        }
     if(adcompo == "")
      {
        //alert('hello');
        var zince=0;
        var cope=0;
        if(rmela != 0)
        {


            zincper=parseFloat(100 - pcompo)/100;
            zince= parseFloat((rmela * zincper)).toFixed(2);
            cope= rmela - zince;

        }
      if(compo == 'CuZn40')
      {

        var per= parseFloat(((parseFloat(sum)+parseFloat(cope)) * 0.39) / 0.61).toFixed(2);
        var per_t= (parseFloat(per) - parseFloat(zince));
        var per_round =round(per_t);
        //alert(per_t);

        $(".expectcz").val(per_round);
        var cr = parseFloat(per_round).toFixed(2);
        $(".txtzr").val(cr);


      }
      else if(compo == 'CuZn37')
      {

        var per= parseFloat(((parseFloat(sum)+parseFloat(cope)) * 0.37) / 0.63).toFixed(2);
        var per_t= (parseFloat(per) - parseFloat(zince));
        var per_round =round(per_t);
        $(".expectcz").val(per_round);
        var cr = parseFloat(per_round).toFixed(2);
        $(".txtzr").val(cr);
      }
      else if(compo == 'CuZn35')
      {

        var per= parseFloat(((parseFloat(sum)+parseFloat(cope)) * 0.34) / 0.66).toFixed(2);
        var per_t= (parseFloat(per) - parseFloat(zince));
        var per_round =round(per_t);
        $(".expectcz").val(per_round);
        var cr = parseFloat(per_round).toFixed(2);
        $(".txtzr").val(cr);

      }
      else if(compo == 'CuZn30')
      {

        var per= parseFloat(((parseFloat(sum)+parseFloat(cope)) * 0.29) / 0.71).toFixed(2);
        var per_t= (parseFloat(per) - parseFloat(zince));
        var per_round =round(per_t);
        $(".expectcz").val(per_round);
        var cr = parseFloat(per_round).toFixed(2);
        $(".txtzr").val(cr);
      }
      else if(compo == 'CuZn20')
      {
        var per= parseFloat(((parseFloat(sum)+parseFloat(cope)) * 0.20) / 0.80).toFixed(2);
        var per_t= (parseFloat(per) - parseFloat(zince));
        var per_round =round(per_t);
        $(".expectcz").val(per_round);
        var cr = parseFloat(per_round).toFixed(2);
        $(".txtzr").val(cr);
      }
      else if(compo == 'CuZn10')
      {
        var per= parseFloat(((parseFloat(sum)+parseFloat(cope)) * 0.10) / 0.90).toFixed(2);
        var per_t= (parseFloat(per) - parseFloat(zince));
        var per_round =round(per_t);
        $(".expectcz").val(per_round);
        var cr = parseFloat(per_round).toFixed(2);
        $(".txtzr").val(cr);
      }

       else if(compo == 'CuSn2')
        {

          var per= parseFloat(((parseFloat(sum)+parseFloat(cope)) * 2.5) / 97.5).toFixed(2);
          var per_t= (parseFloat(per) - parseFloat(zince));
          var per_round =round(per_t);
          $(".expectcz").val(per_round);
          var cr = parseFloat(per_round).toFixed(2);
          $(".txtzr").val(cr);
          if(pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7')
          {
          var per1= ((((parseFloat(sum)+parseFloat(cope))+round(per_t)) * 0.02) / 2) ;
          }
          else
          {
            var per1= (((parseFloat(sum)+parseFloat(cope))+round(per_t)) * 0.02) ;
          }
          //alert (per1);

          $(".expectp").val(per1);
          var cr = parseFloat(per1).toFixed(2);
          $(".txtpbr").val(cr);
        }
        else if(compo == 'CuSn5')
        {


          var per= parseFloat(((parseFloat(sum)+parseFloat(cope)) * 5.5) / 94.5).toFixed(2);
          var per_t= (parseFloat(per) - parseFloat(zince));
          var per_round =round(per_t);

          $(".expectcz").val(per_round);
          var cr = parseFloat(per_round).toFixed(2);
          $(".txtzr").val(cr);
          if(pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7')
          {
          var per1= ((((parseFloat(sum)+parseFloat(cope))+round(per_t)) * 0.02) / 2) ;
          }
          else
          {
            var per1= (((parseFloat(sum)+parseFloat(cope))+round(per_t)) * 0.02) ;
          }
          //alert (per1);

          $(".expectp").val(per1);
          var cr = parseFloat(per1).toFixed(2);
          $(".txtpbr").val(cr);
        }
        else if(compo == 'CuSn7')
         {

         var per= parseFloat(((parseFloat(sum)+parseFloat(cope)) * 7.5) / 92.5).toFixed(2);
           var per_t= (parseFloat(per) - parseFloat(zince));
           var per_round =round(per_t);

           $(".expectcz").val(per_round);
           var cr = parseFloat(per_round).toFixed(2);
           $(".txtzr").val(cr);
           if(pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7')
           {
           var per1= ((((parseFloat(sum)+parseFloat(cope))+round(per_t)) * 0.02) / 2) ;
           }
           else
           {
             var per1= (((parseFloat(sum)+parseFloat(cope))+round(per_t)) * 0.02) ;
           }
           //alert (per1);

           $(".expectp").val(per1);
           var cr = parseFloat(per1).toFixed(2);
           $(".txtpbr").val(cr);
         }
      }

    }
      if(compo == 'CuSn2' || compo == 'CuSn5' || compo == 'CuSn7')
      {
          var totalc = document.getElementById('txttotal').value;
          var totalz = document.getElementById('txtztotal').value;
           var totalp = document.getElementById('txtptotal').value;
           var prev_qty_r = document.getElementById('rmela').value;
          var totalmela = parseFloat(totalc) + parseFloat(totalz) + parseFloat(totalp) + parseFloat(scrap) + parseFloat(prev_qty_r);
          $(".txttm").val(totalmela);

      }
      else
      {
          var prev_qty_r = document.getElementById('rmela').value;
          var totalc = document.getElementById('txttotal').value;
          var totalz = document.getElementById('txtztotal').value;
          var totalmela = parseFloat(totalc) + parseFloat(totalz) + parseFloat(scrap) + parseFloat(prev_qty_r);
          $(".txttm").val(totalmela);

      }
    }

function zinctexfun()
{
  var sum1 = 0;
var compo = document.getElementById('compo').value;
var accepz = document.getElementById('txtez').value;
var accepc = document.getElementById('txtec').value;
var copcr = document.getElementById('txtcr').value;
var crucible_no = document.getElementById("txtcruce").value;
var batch = document.getElementById("txtbatch").value;
var compo = document.getElementById("compo").value;
var adcompo = document.getElementById("txtcompo").value;
var copcr = parseFloat(document.getElementById('txtcr').value).toFixed(2);
var zinr = parseFloat(document.getElementById('txtzr').value).toFixed(2);
var pbr = parseFloat(document.getElementById('txtpbr').value).toFixed(2);
var rmela = parseFloat(document.getElementById('rmela').value).toFixed(2);
var pcompo = document.getElementById('compor').value;
var scrap = parseFloat(document.getElementById('scrap').value).toFixed(2);

if(crucible_no == 0)
  {
    crucible_no = 0;
    alert("...क्रूसिबल नंबर दर्ज करें...");
    location. reload(true);
  }
  /*if(batch == 0)
  {
    batch = 0;
    alert("...बैच संख्या दर्ज करें...");
    location. reload(true);
  }*/
  if(compo == "null")
  {
    compo =null;
    alert("...Composition दर्ज करें ...");
    location. reload(true);
  }
if((compo == 'CuZn40' || compo == 'CuZn37' || compo == 'CuZn35' || compo == 'CuZn30' || compo == 'CuZn20' || compo == 'CuZn10' ) && (pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7') )
{
alert("...सिलिकॉन तार के लिए जस्ता संभव नहीं है ...");
location. reload(true);
}

$(".qty2").each(function(){
    sum1 += +$(this).val();
$(".totalz").val(sum1);
if(accepz == 0)
{
    var zr = 0;
    $(".txtzr").val(zr);
}
else
{
var zr = parseFloat(accepz - sum1).toFixed(2);
$(".txtzr").val(zr);
}

});
var accz = parseFloat(accepz) + 0.200;
//alert(acc);
if(sum1 > accz && accepz!= 0)
{
var zincex = sum1 - accz;
alert(' जस्ता तांबा  के मुताबिक  '+zincex.toFixed(3) +'  किलोग्राम ज्यादा है' );
}


if(accepz == 0)
{


if(adcompo != null)
{
  var x =(adcompo)/100;
  var y = (100 - adcompo) / 100;

  zince= parseFloat((rmela * x)).toFixed(2);
  cope= rmela - zince;
  zincper=parseFloat(100 - pcompo)/100;
  zince= parseFloat((rmela * zincper)).toFixed(2);
  cope= rmela - zince;
  var per= parseFloat(((parseFloat(sum1)+parseFloat(zince)) * x) / y).toFixed(2);
  var per_t= (parseFloat(per) - parseFloat(cope));
  var per_round =round(per_t);
  $(".expectcq").val(per_round);
}

if(adcompo !=null && (compo =='CuSn2' || compo =='CuSn5' || compo =='CuSn7'))
{
    var zinc =adcompo;
    var cop = 100 - adcompo;
    var per= parseFloat((sum1 * cop) / zinc).toFixed(2);

    cope= parseFloat((rmela * (pcompo / 100))).toFixed(2);
    zince= rmela - cope;
    var per_t= (parseFloat(per) - parseFloat(cope));
    var per_round =round(per_t);
    $(".expectcq").val(per_round);
    if(pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7')
    {
    var per1= (((sum1+round(per_t)) * 0.02) / 2) ;
    }
    else
    {
      var per1= ((sum1+round(per_t)) * 0.02) ;
    }
    $(".expectp").val(per1);



}

if(adcompo == "")
{
  var zince=0;
  var cope=0;

  if(rmela != 0)
  {


      zincper=parseFloat(100 - pcompo)/100;
      zince= parseFloat((rmela * zincper)).toFixed(2);
      cope= rmela - zince;

  }
   if(compo == 'CuZn40')
  {


    var per= parseFloat(((parseFloat(sum1)+parseFloat(zince)) * 0.61) / 0.39).toFixed(2);
    var per_t= (parseFloat(per) - parseFloat(cope));
    var per_round =round(per_t);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
  }
  else if(compo == 'CuZn37')
  {

    var per= parseFloat(((parseFloat(sum1)+parseFloat(zince)) * 0.63) / 0.37).toFixed(2);
    var per_t= (parseFloat(per) - parseFloat(cope));
    var per_round =round(per_t);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
  }
  else if(compo == 'CuZn35')
  {


    var per= parseFloat(((parseFloat(sum1)+parseFloat(zince)) * 0.66) / 0.34).toFixed(2);
    var per_t= (parseFloat(per) - parseFloat(cope));
    var per_round =round(per_t);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
  }
  else if(compo == 'CuZn30')
  {

    var per= parseFloat(((parseFloat(sum1)+parseFloat(zince)) * 0.71) / 0.29).toFixed(2);
    var per_t= (parseFloat(per) - parseFloat(cope));
    var per_round =round(per_t);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
  }
  else if(compo == 'CuZn20')
  {


    var per= parseFloat(((parseFloat(sum1)+parseFloat(zince)) * 0.80) / 0.20).toFixed(2);
    var per_t= (parseFloat(per) - parseFloat(cope));
    var per_round =round(per_t);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
  }
  else if(compo == 'CuZn10')
  {


    var per= parseFloat(((parseFloat(sum1)+parseFloat(zince)) * 0.90) / 0.10).toFixed(2);
    var per_t= (parseFloat(per) - parseFloat(cope));
    var per_round =round(per_t);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
  }

  else if(compo == 'CuSn2')
  {
    var per= parseFloat(((parseFloat(sum1)+parseFloat(zince)) * 97.5) / 2.5).toFixed(2);
    var per_t= (parseFloat(per) - parseFloat(cope));
    var per_round =round(per_t);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
    if(pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7')
    {
    var per1= ((((parseFloat(sum1)+parseFloat(zince))+round(per_t)) * 0.02) / 1) ;
    }
    else
    {
      var per1= (((parseFloat(sum1)+parseFloat(zince))+round(per_t)) * 0.02) ;
    }
    $(".expectp").val(per1);
    var cr = parseFloat(per1).toFixed(2);
    $(".txtpbr").val(cr);
  }
  else if(compo == 'CuSn5')
  {
    //alert(cope);
    //alert(zince);
    var per= parseFloat(((parseFloat(sum1)+parseFloat(zince)) * 94.5) / 5.5).toFixed(2);
    var per_t= (parseFloat(per) - parseFloat(cope));
    var per_round =round(per_t);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
    if(pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7')
    {
    var per1= ((((parseFloat(sum1)+parseFloat(zince))+round(per_t)) * 0.02) / 1) ;
    }
    else
    {
      var per1= (((parseFloat(sum1)+parseFloat(zince))+round(per_t)) * 0.02) ;
    }
    $(".expectp").val(per1);
    var cr = parseFloat(per1).toFixed(2);
    $(".txtpbr").val(cr);
  }
  else if(compo == 'CuSn7')
  {
    var per= parseFloat(((parseFloat(sum1)+parseFloat(zince)) * 92.5) / 7.5).toFixed(2);
    var per_t= (parseFloat(per) - parseFloat(cope));
    var per_round =round(per_t);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
    if(pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7')
    {
    var per1= ((((parseFloat(sum1)+parseFloat(zince))+round(per_t)) * 0.02) / 1) ;
    }
    else
    {
      var per1= (((parseFloat(sum1)+parseFloat(zince))+round(per_t)) * 0.02) ;
    }
    $(".expectp").val(per1);
    var cr = parseFloat(per1).toFixed(2);
    $(".txtpbr").val(cr);
  }
}
}
  if(compo == 'CuSn2' || compo == 'CuSn5' || compo == 'CuSn7')
  {
    var totalc = document.getElementById('txttotal').value;
    var totalz = document.getElementById('txtztotal').value;
     var totalp = document.getElementById('txtptotal').value;
     var prev_qty_r = document.getElementById('rmela').value;
    var totalmela = parseFloat(totalc) + parseFloat(totalz) + parseFloat(totalp)+parseFloat(scrap) + parseFloat(prev_qty_r);
    $(".txttm").val(totalmela);
  }
  else
  {
    var totalc = document.getElementById('txttotal').value;
    var totalz = document.getElementById('txtztotal').value;
    var prev_qty_r = document.getElementById('rmela').value;
    var totalmela = parseFloat(totalc) + parseFloat(totalz) + parseFloat(scrap) + parseFloat(prev_qty_r);
    $(".txttm").val(totalmela);
  }
}

function pcoptextfun()
{
  var sum2 = 0;
var compo = document.getElementById('compo').value;
var accepz = document.getElementById('txtez').value;
var accepc = document.getElementById('txtec').value;
var accepp = document.getElementById('txtep').value;
var copcr = document.getElementById('txtcr').value;
var crucible_no = document.getElementById("txtcruce").value;
var batch = document.getElementById("txtbatch").value;
var compo = document.getElementById("compo").value;
var adcompo = document.getElementById("txtcompo").value;
var rmela = parseFloat(document.getElementById('rmela').value).toFixed(2);
var pcompo = document.getElementById('compor').value;
var scrap = parseFloat(document.getElementById('scrap').value).toFixed(2);
if((compo == 'CuZn40' || compo == 'CuZn37' || compo == 'CuZn35' || compo == 'CuZn30' || compo == 'CuZn20' || compo == 'CuZn10' ) && (pcompo == 'CuSn2' || pcompo == 'CuSn5' || pcompo == 'CuSn7') )
{
alert("...सिलिकॉन तार के लिए जस्ता संभव नहीं है ...");
location. reload(true);
}
$(".qty3").each(function(){
    sum2 += +$(this).val();
$(".totalp").val(sum2);
if(accepp == 0)
{
    var pr = 0;
    $(".txtpbr").val(pr);
}
else
{
var pr = parseFloat(accepp - sum2).toFixed(2);
$(".txtpbr").val(pr);
}

});

if(crucible_no == 0)
  {
    crucible_no = 0;
    alert("...क्रूसिबल नंबर दर्ज करें...");
    location. reload(true);
  }
  /*if(batch == 0)
  {
    batch = 0;
    alert("...बैच संख्या दर्ज करें...");
    location. reload(true);
  }*/
  if(compo == "null")
  {
    compo =null;
    alert("...Composition दर्ज करें ...");
    location. reload(true);
  }

  var accp = parseFloat(accepp) + 0.200;
  //alert(acc);
  if(sum2 > accp && accepp!= 0)
  {
    var pcex = sum2 - accp;
    alert(' pतांबा    जस्ता  तथा तांबा   के मुताबिक '+pcex.toFixed(3) +'  किलोग्राम ज्यादा है' );
  }

if(accepp == 0)
{

if(adcompo !=null )
{
    var per= parseFloat((sum2 * 40)).toFixed(2);
    var per_round =round(per);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
    var per1= parseFloat((sum2 * 10)).toFixed(2) ;
    var per_round1 =round(per1);
    $(".expectcz").val(per_round1);
    var cr = parseFloat(per_round1).toFixed(2);
    $(".txtzr").val(cr);



}
if(adcompo == "")
{

  var zince=0;
  var cope=0;

  if(rmela != 0)
  {


      zincper=parseFloat(100 - pcompo)/100;
      zince= parseFloat((rmela * zincper)).toFixed(2);
      cope= rmela - zince;

  }


  if(compo == 'CuSn2')
  {
    var per= parseFloat((sum2 * 40)).toFixed(2);
    var per_round =round(per - cope);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
    var per1= parseFloat((sum2 * 10)).toFixed(2) ;
    var per_round1 =round(per1 - zince);
    $(".expectcz").val(per_round1);
    var cr = parseFloat(per_round1).toFixed(2);
    $(".txtzr").val(cr);
  }
  else if(compo == 'CuSn5')
  {
    var per= parseFloat((sum2 * 40)).toFixed(2);
    var per_round =round(per);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
    var per1= parseFloat((sum2 * 10)).toFixed(2) ;
    var per_round1 =round(per1);
    $(".expectcz").val(per_round1);
    var cr = parseFloat(per_round1).toFixed(2);
    $(".txtzr").val(cr);
  }
  if(compo == 'CuSn7')
  {
    var per= parseFloat((sum2 * 40)).toFixed(2);
    var per_round =round(per - cope);
    $(".expectcq").val(per_round);
    var cr = parseFloat(per_round).toFixed(2);
    $(".txtcr").val(cr);
    var per1= parseFloat((sum2 * 10)).toFixed(2) ;
    var per_round1 =round(per1 - zince);
    $(".expectcz").val(per_round1);
    var cr = parseFloat(per_round1).toFixed(2);
    $(".txtzr").val(cr);
  }
}
}
    var totalc = document.getElementById('txttotal').value;
    var totalz = document.getElementById('txtztotal').value;
    var totalp=	document.getElementById('txtptotal').value;
    var prev_qty_r = document.getElementById('rmela').value;
    var totalmela = parseFloat(totalc) + parseFloat(totalz)+ parseFloat(totalp)+parseFloat(scrap)+parseFloat(prev_qty_r);
    $(".txttm").val(totalmela);
}
</script>
<script type="text/javascript">
function weight(x)
{
						$.get('weight/pytn_wht', function(data)
							{

												 if(data>200 && data<250)
															 {
															 alert('Overloaded WT');
															 }
															 else if(data == 600)
															 {
															 alert('Weighing machine is Off');
															 }
                               <!--  // Date:14-10-2020 Shradhanjali sahu :: changed data == 655.35  to data > 655 to solve 0 -->
															 else if(data > 655)
															 {
																	x.value = 0;
															 }
															 else
															 {

																	x.value = data ;

															 }

});
}
</script>
