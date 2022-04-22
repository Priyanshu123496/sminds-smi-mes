@extends('layouts.header')
<link rel="stylesheet" href="/css/styles.css" />
<style>
  table > thead > tr > th
      {
         font-size:12px;
      }
 </style>
<link href="/css/bootstrap.min.css" rel="stylesheet">
<script src="/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
@section('content')
<?php //echo $DisplayWorkOrders ;?>
<form method="post" action="{{action('DrawController@rolling')}}" class="form">
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container" >
        <div class="float-left" align='center' >
            <font size='5px'><b>Rolling Data</b></font>
        </div>

        <center>
                    <div  class='table-responsive' style='width:98%;margin:1%;overflow:auto;border:1px solid #ddd;max-height:35em;padding:0px'>
                            <table class='table-bordered table-condensed' style='width:100%;border:1px solid #ddd;line-height:12px;' cellpadding='0' cellspacing='0' style='text-align:right;overflow:auto;padding:0px;margin:0px'>
                            <thead>
                                    <th >(वर्क आर्डर न.) <br> WO No</th>
                                    <th>(डाई साइज) <br>Die Size</th>

                                    <th>रोलिंग 1 मोटाई  <br> Rolling 1 Thickness  </th>
                                     <th>रोलिंग 1 चौड़ाई <br> Rolling 1 Width</th>

                                     <th>रोलिंग 2 मोटाई  <br> Rolling 2 Thickness  </th>
                                     <th>रोलिंग 2चौड़ाई <br> Rolling 2 Width</th>

                                     <th>रोलिंग 3 मोटाई  <br> Rolling 3 Thickness  </th>
                                     <th>रोलिंग 3 चौड़ाई <br> Rolling 3 Width</th>

                                     <th>रोलिंग 4 मोटाई  <br> Rolling 4 Thickness  </th>
                                     <th>रोलिंग 4 चौड़ाई <br> Rolling 4 Width</th>

                                    <th>(वजन) <br> Weight</th>
                                    <th>Status</th>


                            </thead>
                            <tbody>
                            @foreach($DisplayWorkOrders as $tempdata)
                                   <tr>
                                   <td>{{ $tempdata->wo_id }}</td>
                                   <td>{{ $tempdata->draw_size  }}</td>

                                   <td>{{ $tempdata->roll_1_thickness }}</td>
                                   <td>{{ $tempdata->roll_1_width }}</td>

                                   <td>{{ $tempdata->roll_2_thickness }}</td>
                                   <td>{{ $tempdata->roll_2_width }}</td>

                                   <td>{{ $tempdata->roll_3_thickness }}</td>
                                   <td>{{ $tempdata->roll_3_width }}</td>

                                   <td>{{ $tempdata->roll_4_thickness }}</td>
                                   <td>{{ $tempdata->roll_4_width }}</td>

                                   <td>{{ $tempdata->weight }}</td>
                                   <td>{{ $tempdata->status }}</td>
                                   </tr>
                            @endforeach
                            </tbody>
                            </table>
                    </div>
        </center>
 </div>

 <br><br>

 <center>
 <div class="row table-responsive" style='max-height:280px;clear:both;width:98%;margin:1%;overflow:auto;border:1px solid #ddd;max-height:35em;padding:0px'>
      <table class="table table-bordered"  id="myTable" name='myTable' style='border:1px solid #ddd'>
      <thead>
                <!-- //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens -->
                                <th>(वर्क आर्डर न.) <br> WO No</th>
                               <th>(डाई साइज) <br> Die Size</th>

                               <th>रोलिंग 1 मोटाई  <br> Rolling 1 Thickness  </th>
                               <th>रोलिंग 1 चौड़ाई <br> Rolling 1 Width</th>

                               <th>रोलिंग 2 मोटाई <br> Rolling 2 Thickness </th>
                               <th>रोलिंग 2 चौड़ाई <br> Rolling 2 Width</th>

                               <th>रोलिंग 3 मोटाई <br> Rolling 3 Thickness </th>
                               <th>रोलिंग 3 चौड़ाई <br> Rolling 3 Width</th>

                               <th>रोलिंग 4 मोटाई   <br> Rolling 4 Thickness </th>
                               <th>रोलिंग 4 चौड़ाई <br> Rolling 4 Width</th>

                               <th>(वजन) <br> Weight</th>
                               <th></th>

                            </thead>
                            <tbody>
                            <tr class='success'>

   <td>
   <input type='hidden' name='rollingidhidden' id='rollingidhidden' />       <!-- save rolling id here -->

   <input type="text" name="WOtxt" id="WOtxt" readOnly="readOnly" value="<?php echo $existwoid; ?>" class='form-control input-sm' style="width:65px" >
   <select  required name='WO' id='WO1' class='WO form-control input-sm' style="width:65px" >
         <option value=''>Select</option>
         <?php
         foreach($record as $key => $value)
            {
               ?>
               <option value="<?php echo $record[$key]->id; ?>"><?php echo $record[$key]->id; ?></option>
               <?php
            }

         ?>
    </select>

  </td>

   <td>
   <input type='number' autocomplete='off' class='diesize form-control input-sm' name='diesize'id='diesize' step='any' onfocus='this.select();' />
   </td>

   <td>
   <input onfocus='this.select();' autocomplete='off' type='number'   step='any' name='rollingsize1' id='rollingsize1'  class='rollingsize1 form-control input-sm'  />
   </td>

   <td>
   <input onfocus='this.select();' autocomplete='off'  type='number'   step='any' name='rollingwidth1' id='rollingwidth1'  class='rollingwidth1 form-control input-sm'  />
   </td>

   <td>
   <input onfocus='this.select();' autocomplete='off' type='number'   step='any' name='rollingsize2' id='rollingsize2'  class='rollingsize2 form-control input-sm'  />
    </td>

   <td>
   <input onfocus='this.select();' autocomplete='off' type='number'   step='any' name='rollingwidth2' id='rollingwidth2'  class='rollingwidth2 form-control input-sm'  />
   </td>

   <td>
   <input onfocus='this.select();' autocomplete='off' type='number'   step='any' name='rollingsize3' id='rollingsize3'  class='rollingsize3 form-control input-sm'  />
   </td>

   <td>
   <input onfocus='this.select();' autocomplete='off' type='number'   step='any' name='rollingwidth3' id='rollingwidth3'  class='rollingwidth3 form-control input-sm'  />
   </td>

   <td>
   <input onfocus='this.select();' autocomplete='off' type='number'   step='any' name='rollingsize4' id='rollingsize4'  class='rollingsize4 form-control input-sm'  />
   </td>

   <td>
   <input onfocus='this.select();' autocomplete='off' type='number'   step='any' name='rollingwidth4' id='rollingwidth4'  class='rollingwidth4 form-control input-sm'  />
   </td>

   <td>
   <input onfocus='this.select();' type='number'   step='any' name='weight' id='weight'  class='weight form-control input-sm'   />
   </td>

   <td style="background:#fff">
   <input type='submit' class='btn btn-primary' name='Start' id='Start'   value='Start' onclick="return validaterolling(this.value);" style='font-size:14px'>
   <input type='submit' class='btn btn-primary' name='Stop' id='Stop'   value='Stop' onclick="return validaterolling(this.value);"  style='display:none;font-size:14px'>
   </td>

   </tr>
   </tbody>

   </table>
 </div>
 </center>
</form>

<script>
$(document).ready(function(){

  var existrollingid = <?php echo $existrollingid ;?>;
  var existwoid      = <?php echo $existwoid; ?>;

  //alert(existrollingid);

  if(existrollingid > 0) // if wo is started
  {
   document.getElementById("WO1").value    = existwoid;
   document.getElementById("WOtxt").style.display = "block";
   document.getElementById("WO1").style.display = "none";
   document.getElementById("Start").style.display = 'none';
   document.getElementById("Stop").style.display  = 'block';
  }
  else
  {
   document.getElementById("WOtxt").style.display = "none";
   document.getElementById("WO1").style.display = "block";
   document.getElementById("Start").style.display = 'block';
   document.getElementById("Stop").style.display  = 'none';
  }

  displayrollingdetails(existrollingid);
});


 function displayrollingdetails(str)
 {
          document.getElementById("diesize").value       = '';
          document.getElementById("rollingsize1").value  = ''
          document.getElementById("rollingwidth1").value = '';
          document.getElementById("rollingsize2").value  = '';
          document.getElementById("rollingwidth2").value = '';
          document.getElementById("rollingsize3").value  = '';
          document.getElementById("rollingwidth3").value = '';
          document.getElementById("rollingsize4").value  = '';
          document.getElementById("rollingwidth4").value = '';
          document.getElementById("diesize").readOnly = false;
          document.getElementById("rollingsize1").readOnly = false;
          document.getElementById("rollingwidth1").readOnly = false;
          document.getElementById("rollingsize2").readOnly = false;
          document.getElementById("rollingwidth2").readOnly = false;
          document.getElementById("rollingsize3").readOnly = false;
          document.getElementById("rollingwidth3").readOnly = false;
          document.getElementById("rollingsize4").readOnly = false;
          document.getElementById("rollingwidth4").readOnly = false;


        if (str !="")
        if (window.XMLHttpRequest) {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp=new XMLHttpRequest();
        } else { // code for IE6, IE5
        xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange=function() {
        if (this.readyState==4 && this.status==200) {

         //alert(this.responseText);

          if(this.responseText != '0')
          {
          var temp = this.responseText;
          var tempobject = JSON.parse(temp);
          document.getElementById("WO1").style.display = "none";
          document.getElementById("WOtxt").style.display = "block";

          document.getElementById("diesize").readOnly = 'readOnly'; //rollingidhidden
          document.getElementById("rollingsize1").readOnly = 'readOnly';
          document.getElementById("rollingwidth1").readOnly = 'readOnly';
          document.getElementById("rollingsize2").readOnly = 'readOnly';
          document.getElementById("rollingwidth2").readOnly = 'readOnly';
          document.getElementById("rollingsize3").readOnly = 'readOnly';
          document.getElementById("rollingwidth3").readOnly = 'readOnly';
          document.getElementById("rollingsize4").readOnly = 'readOnly';
          document.getElementById("rollingwidth4").readOnly = 'readOnly';


          document.getElementById("rollingidhidden").value  = tempobject[0].rolling_id;
          document.getElementById("diesize").value       = tempobject[0].draw_size;
          document.getElementById("rollingsize1").value  = tempobject[0].roll_1_thickness;
          document.getElementById("rollingwidth1").value = tempobject[0].roll_1_width;
          document.getElementById("rollingsize2").value  = tempobject[0].roll_2_thickness;
          document.getElementById("rollingwidth2").value = tempobject[0].roll_2_width;
          document.getElementById("rollingsize3").value  = tempobject[0].roll_3_thickness;
          document.getElementById("rollingwidth3").value = tempobject[0].roll_3_width;
          document.getElementById("rollingsize4").value  = tempobject[0].roll_4_thickness;
          document.getElementById("rollingwidth4").value = tempobject[0].roll_4_width;

          }
          else
          {
            if (str !="")
            {

            document.getElementById("WO1").style.display = "block";
            document.getElementById("WOtxt").style.display = "none";
            }

          }


        }
        }
        xmlhttp.open("GET","Rollingdata?q="+str,true);
        xmlhttp.send();
}


function validaterolling(buttonname)
{

        var invaliddataflag = 0;
        var existrollingid = <?php echo $existrollingid ;?>;
        var vrollingsize1  = document.getElementById("rollingsize1").value;
        var vrollingwidth1 = document.getElementById("rollingwidth1").value;

        var vrollingsize2  = document.getElementById("rollingsize2").value;
        var vrollingwidth2 = document.getElementById("rollingwidth2").value;

        var vrollingsize3  = document.getElementById("rollingsize3").value;
        var vrollingwidth3 = document.getElementById("rollingwidth3").value;

        var vrollingsize4  = document.getElementById("rollingsize4").value;
        var vrollingwidth4 = document.getElementById("rollingwidth4").value;

        var vweight =  document.getElementById("weight").value;

        //alert(existrollingid);

        if(document.getElementById("WO1").value == '' && existrollingid <= 0)
        {
            //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
          var newLine = "\r\n";
          var message = "Please select work order";
              message += newLine;
              message += "कृपया वर्क आर्डर सिलेक्ट करे";
              alert(message);
           //alert('Please select work order');
           document.getElementById("WO1").focus();
           invaliddataflag = 1;
           return false;

        }

        else if(document.getElementById("diesize").value == '')
        {
             //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
             var newLine = "\r\n";
             var message = "Please enter die size ";
                message += newLine;
                message += " कृपया डाई साइज एंटर करे";
                alert(message);

            // alert('Please enter die size');
              document.getElementById("diesize").focus();
              invaliddataflag = 1;
              return false;
        }
        else if(vrollingsize1 == '' && vrollingwidth1=='' && vrollingsize2 == '' && vrollingwidth2=='' &&
        vrollingsize3 == '' && vrollingwidth3=='' && vrollingsize4 == '' && vrollingwidth4==''  )
        {
            //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
            var newLine = "\r\n";
            var message = "Please enter at least one rolling size and width ";
            message += newLine;
            message += " कृपया  किमान  1 रोलिंग  मोटाई और चौड़ाई एंटर करे  ";
            alert(message);

            //alert('Please enter at least one rolling size and width');
            document.getElementById("rollingsize1").focus();
            invaliddataflag = 1;
            return false;
        }
        else if(vrollingsize1 <= 0 && vrollingwidth1 <=0  && vrollingsize2 <=0 && vrollingwidth2 <=0 &&
        vrollingsize3 <=0 && vrollingwidth3 <=0 && vrollingsize4 <=0 && vrollingwidth4 <=0  )
        {
           //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
           var newLine = "\r\n";
                                    var message = "Please enter at least one rolling size and width ";
                                    message += newLine;
                                    message += " कृपया  किमान  1 रोलिंग  मोटाई और चौड़ाई एंटर करे  ";
                                    alert(message);

           //alert('Please enter at least one rolling size and width');
           document.getElementById("rollingsize1").focus();
           invaliddataflag = 1;
           return false;
        }

        else if((vrollingsize1 != '' && vrollingwidth1=='') || (vrollingsize1 == '' && vrollingwidth1!=''))
        {
            //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
            var newLine = "\r\n";
                                    var message = "Please enter  both rolling 1 thickness  and width ";
                                    message += newLine;
                                    message += " कृपया  रोलिंग 1 मोटाई और चौड़ाई एंटर करे  ";
                                    alert(message);

           // alert('Please enter  both rolling size1 and width1');
           document.getElementById("rollingsize1").focus();
           invaliddataflag = 1;
           return false;
        }
        else if((vrollingsize2 != '' && vrollingwidth2=='') || (vrollingsize2 == '' && vrollingwidth2!=''))
        {
          //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
          var newLine = "\r\n";
                                   var message = "Please enter  both rolling 2 thickness and width ";
                                   message += newLine;
                                   message += " कृपया  रोलिंग 2 मोटाई और चौड़ाई एंटर करे  ";
                                   alert(message);


         // alert('Please enter  both rolling size2 and width2');
          document.getElementById("rollingsize2").focus();
          invaliddataflag = 1;
          return false;
        }
        else if((vrollingsize3 != '' && vrollingwidth3=='') || (vrollingsize3 == '' && vrollingwidth3!=''))
        {
           //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
           var newLine = "\r\n";
                                    var message = "Please enter  both rolling 3 thickness and width ";
                                    message += newLine;
                                    message += " कृपया  रोलिंग 3 मोटाई और चौड़ाई एंटर करे  ";
                                    alert(message);


           //alert('Please enter at both rolling size3 and width3');
           document.getElementById("rollingsize3").focus();
           invaliddataflag = 1;
           return false;
        }
        else if((vrollingsize4 != '' && vrollingwidth4=='') || (vrollingsize4 == '' && vrollingwidth4!=''))
        {
           //Anjali Omkar :21-04-2022 : Append  hindi text message to all alerts for shopfloor screens
           var newLine = "\r\n";
                                    var message = "Please enter  both rolling 4 thickness and width ";
                                    message += newLine;
                                    message += " कृपया  रोलिंग 4 मोटाई और चौड़ाई एंटर करे  ";
                                    alert(message);
           // alert('Please enter at both rolling size4 and width4');
           document.getElementById("rollingsize4").focus();
           invaliddataflag = 1;
           return false;
        }
        else if(buttonname == 'Stop' && (vweight == '' || vweight <= 0))
        {
         alert('Please enter weight');
         document.getElementById("weight").focus();
         invaliddataflag = 1;
         return false;
        }
        else
        {
           return true;
        }


}
</script>
