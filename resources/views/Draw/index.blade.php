@include ('shopfloor.shopfloorhome')

 <style>

@media (min-width: 400px) {

input[type="number"],
input[type="text"],
input[type="submit"],
.form-control {
  width:100px;
}



}
  </style>
@section('content')
<form method="post" action="{{action('DrawController@index')}}" class="form" style="min-height:1200px">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container">
<div class="float-left" align='center'>
    <font size='5px'><b>Draw Data</b></font>
        </div>
  <hr/>

    </div>
    <center>

        <div style="color:#0000FF">

        		<table style="width:10%;font-size:40;">
        			<tr>
        				<td>
                <?php  if(count($DistinctMachineNo) == 7) {
                   ?>
                <select name="draw"  onchange="showUser(this);" required class='form-control' style='width:120px'>
        					<option value=''>Select</option>
                            @foreach($DistinctMachineNo as $key => $value)
                            <option value="{{ $DistinctMachineNo[$key]->Machine_no }}">{{ $DistinctMachineNo[$key]->Machine_no }}</option>
                            @endforeach
        					</select>
                        <?php
                               }
                              else
                        {
                        ?>
                          <select name="draw" onchange="showUser(this);" required  class='form-control' style='width:120px'>
                            <option value="no">Select Draw</option>
                            <option value="1">Draw 1</option>
                            <option value="2">Draw 2</option>
                            <option value="3">Draw 3</option>
                            <option value="4">Draw 4</option>
                            <option value="5">Draw 5</option>
                            <option value="6">Draw 6</option>
                            <option value="7">Draw 7</option>
                          </select>
                         <?php } ?>
        				</td>

        			</tr>
        		</table>

        	</div>

                        </center>
        	<br><br>
        	<div id="txtHint" style="color:#0000FF"></div>


</div>
</form>


<script>
// Anjali Omkar 20-04-2022 : Added following function to check non zero value for weight on click of stop_time
function checkdrawweight()
  {
    var vwt = document.getElementById('WT').value;
    if(vwt == '' || vwt <= 0)
      {
        var newLine = "\r\n";
        var message = "Please enter quantity ";
        message += newLine;
        message += " कृपया वजन एंटर  करे.";
        alert(message);
        document.getElementById('WT').focus();
        return false;
      }
      else
      {
        return true;
      }
  }

  function CheckWOstatus()
  {
    //alert('hi');

    var x = document.getElementById("wo_id").selectedIndex;
    var y = document.getElementById("wo_id").options;

   // alert('x '+ x);
   // alert('y '+ y);

    //alert("Index: " + y[x].index + " is " + y[x].text);

    var wo =  y[x].text ; //document.getElementById("wo_id").value ;
    //alert('wo '+wo);
    var machine_no = document.getElementById("machine_no").value ;
   // alert('machine_no' + machine_no);

    var ex_flag = 0;
    var ex_flag2 = 0;

    //alert(wo);

    if(wo == '')
    {
      alert('Please select work order');
      $('#wo_id').focus();
    }

    var drawdataarray = <?php  echo $draw_data;?>;

    for(var i = 0; i < drawdataarray.length; i++)
    {
          if(drawdataarray[i].wo_no == wo  &&  wo > 0)
          {
            //alert('in1');
            for(var j = 0; j < drawdataarray.length; j++)
            {
                if(drawdataarray[j].planning_status == 'Started' || drawdataarray[j].planning_status == 'started')
                {
                  //alert('in2');
                  for(k =0 ; k < drawdataarray.length; k++)
                    {
                        if(machine_no == drawdataarray[k].machine_no)
                        {
                          //alert('in3');
                          ex_flag = 1;
                        }
                        else
                        {
                          ex_flag++;
                        }
                    }

                }
            }
          }
    }

    //alert('ex_flag '+ ex_flag);
    if(ex_flag > 1)
      {
        alert('Work order is already started on another machine');
        return false;
      }


  }
///=====================================================================================
function showdrawcompo(drawid)
{
  //alert(drawid.value);
        if (drawid.value =="" && drawid.value =="no") {
          document.getElementById('batch_no').value ="";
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
            document.getElementById('batch_no').value=this.responseText;
            temp = this.responseText;
            getCastingIds(temp);

            //alert(this.responseText);
          }
        }
        xmlhttp.open("GET","Draw/GetDrawcomposition?q="+drawid.value,true);
        xmlhttp.send();

}
///=====================================================================================
function showsdrawinletwiresize(drawid)
{
  //alert(drawid.value);
  if (drawid.value =="" && drawid.value =="no") {
    document.getElementById('Start_Size').value ="";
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

      document.getElementById('Start_Size').value=this.responseText;
      //alert(this.responseText);
    }
  }
  xmlhttp.open("GET","Draw/GetDrawinletwiresize?q="+drawid.value,true);
  xmlhttp.send();

}
//======================================================================================
function showdrawdiesize(drawid)
{
  //alert(drawid.value);
  if (drawid.value =="" && drawid.value =="no" ) {
    document.getElementById('Die_Size').value ="";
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
      document.getElementById('Die_Size').value=this.responseText;

     // alert(this.responseText);
    }
  }
  xmlhttp.open("GET","Draw/GetDrawDieSize?q="+drawid.value,true);
  xmlhttp.send();
}
///========================================================================================
function getCoilNo(casting_id)
{
  //alert('casting id = '+ casting_id );
  if(casting_id == '') {
  //  document.getElementById("coil_no_cmb").innerHTML="";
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
        var temp       = this.responseText;
        var tempobject = JSON.parse(temp);
        var x = document.getElementById('coil_no_cmb');
        if(this.responseText != '0')
              {
                  while(x.length != 0) // remove old
                                      {
                                        x.remove(x.length-1);
                                      }
                  var tempoption = document.createElement('option');
                  tempoption.innerHTML = 'Select';
                  tempoption.value     = '';
                  x.appendChild(tempoption);

                  for(var i = 0 ; i < tempobject.length ; i++)
                     {
                          var option = document.createElement('option');
                          option.innerHTML = tempobject[i].coil_no + '_' + tempobject[i].coil_wt;
                          option.value =tempobject[i].coil_no;
                          x.appendChild(option);
                     }
              }




    }
  }
  xmlhttp.open("GET","Draw/Coilno_data?q="+casting_id,true);
  xmlhttp.send();
}

//============================================================================

function getCastingIds(componamestr)
{
    if(componamestr == '') {
      //document.getElementById("castingno_cmb").innerHTML="";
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
          var temp       = this.responseText;
          var tempobject = JSON.parse(temp);
          var x = document.getElementById('castingno_cmb');
          if(this.responseText != '0')
                {
                    while(x.length != 0) // remove old
                                        {
                                          x.remove(x.length-1);
                                        }
                    var tempoption = document.createElement('option');
                    tempoption.innerHTML = 'Select';
                    tempoption.value     = '';
                    x.appendChild(tempoption);

                    for(var i = 0 ; i < tempobject.length ; i++)
                       {
                            var option = document.createElement('option');
                            option.innerHTML = tempobject[i].id;
                            option.value =tempobject[i].id;
                            x.appendChild(option);
                       }
                }
      }
    }
    xmlhttp.open("GET","Draw/Castingid_data?q="+componamestr,true);
    xmlhttp.send();
}

//=========================================================================================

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
  xmlhttp.open("GET","Draw/data?q="+str.value,true);
  xmlhttp.send();
}
 ///====================================================================================

</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
