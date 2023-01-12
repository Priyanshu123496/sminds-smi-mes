@extends('layouts.dashboard')
@section('section')
<style>
    label {
    font-weight: normal;
    font-size: 13px;

}
* {
  box-sizing: border-box;
}



</style>

<center><h2>Melting Data Analysis Graph</h2></center><br>




<form method="post" action="{{action('meltingController@batch_melting_data_analysis')}}" class="form form-inline" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div  class='container-fluid' >

<div class="userflex-container">
        <div>
            <label for="from">From Date:</label>
            <input type="date" class="form-control input-sm" name="from" id="from" value='{{ $fromdate }}'  onchange='getBatchNos();'>
        </div>

        <div>
            <label for="from">Time (Hr:Min ).:</label>
            <input type="time" class="form-control input-sm" name="fromtime" id="fromtime" value='<?php echo $fromtime;?>'  >
        </div>

       
    
        <div>
            <label for="from">To Date:</label>
            <input type="date" class="form-control input-sm" name="to" id='to' value='{{ $todate }}' onchange='getBatchNos();'  >
        </div>

        <div>
            <label for="from">Time (Hr:Min ).:</label>
            <input type="time" class="form-control input-sm" name="totime" id="totime" value='<?php echo $totime;?>'  >
        </div>

    <div >
            <label for="batchnocmb">Batch No :</label>
            <select name="batchnocmb" id="batchnocmb"  class="form-control input-sm" required >
                <option value=''>Select</option>
                <?php
                foreach ($batch_no as $key => $value)
                    {
                   ?>
                    <option value='<?php echo $batch_no[$key]->MELTING_ID; ?>' <?php if($posted_batch_no == $batch_no[$key]->MELTING_ID)  { ?> selected<?php } ?> ><?php echo $batch_no[$key]->MELTING_ID; ?></option>
                    <?php
                    }
                ?>
            </select>
    </div>



      <div style="padding:0px">
      <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Display" style="margin-top:0px">
      </div>

      <div style="margin-left:0px">
      <a href="{{url('/melting/batch_melting_data_analysis')}}" ><input type="button" name="submit" value="Clear Selection"  class="btn btn-primary" style="margin:0px"></a>
      </div>

</div>

<br><br>
<?php
//echo 'recflag'.$recordexistsFlag;
 if($recordexistsFlag <= 0) { ?>
<div class="alert alert-danger" style="text-align:center;font-size:14px">
  No Records Found!
</div>
<?php } 


else
{
  ?>
  <canvas id="canvas"></canvas>
  <?php
}
?>

<script language="JavaScript" type="text/javascript" src="/js/jquery-1.2.6.min.js"></script>
<script language="JavaScript" type="text/javascript" src="/js/jquery-ui-personalized-1.5.2.packed.js"></script>
<script language="JavaScript" type="text/javascript" src="/js/sprinkle.js"></script>

<script>
//====================================================================================================== 
$(document).ready(function(){
  getBatchNos();
});
//======================================================================================================
function getBatchNos()
{

var vfromdate = document.getElementById('from').value;
var vtodate   = document.getElementById('to').value; //fromtime totime
var vfromtime = document.getElementById('fromtime').value;
var vtotime   = document.getElementById('totime').value;

if(vfromtime == '')
{
  vfromtime = '-1';
}
if(vtotime == '')
{
  vtotime = '-1';
}


if (vfromdate == "" && vtodate == '')
	 {
      return;
   }
if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
		} else { // code for IE6, IE5
			xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
		}

if(vfromdate !='' || vtodate !='')
   {
   
        xmlhttp.onreadystatechange=function() {
              if (this.readyState == 4 && this.status == 200) 
              {
                // alert(this.responseText);
                 var temp       = this.responseText;
                 var tempobject = JSON.parse(temp);
				         var x = document.getElementById('batchnocmb');

                 while(x.length != 0) // remove old
                 {
                  x.remove(x.length-1);
                 }

                 var tempoption       = document.createElement('option');
                 tempoption.innerHTML = 'Select';
                 tempoption.value     = '';
                 x.appendChild(tempoption);

                // alert(tempobject.length);

                 for(var ancounter = 0 ; ancounter < tempobject.length ; ancounter++)
					      { 
                  var MELTING_ID  =  tempobject[ancounter].MELTING_ID ; //convertDate(po_data[ancounter].date);
                                    var option = document.createElement('option');
                                      option.innerHTML = tempobject[ancounter].MELTING_ID ;
                                      option.value = tempobject[ancounter].MELTING_ID ;
									  x.appendChild(option);
                }



              }
        }

   }
     
	 
		xmlhttp.open("GET","/melting/getBatchNos/?vfromdate=" + vfromdate + "&vtodate=" + vtodate + "&vfromtime=" + vfromtime + "&vtotime=" + vtotime ,true);
		xmlhttp.send();

}


let TimeStampArr      =   JSON.parse('<?php echo json_encode($TimeStampQry); ?>');
 let MoltenPVArr       =   JSON.parse('<?php echo json_encode($MoltenPvarr); ?>');
 let MoltenSVarr       =   JSON.parse('<?php echo json_encode($MoltenSvarr); ?>');
 let temp_timeframearr =   JSON.parse('<?php echo json_encode($temp_timeframearr); ?>');
 let MeltingStatus     =   JSON.parse(<?php echo $MeltingStatus; ?>);
 let batchno           =   JSON.parse(<?php echo $posted_batch_no; ?>);

 var timespan_txt      =  <?php echo json_encode($timespan_txt);?>

 var txtbatchno        = 'Casting ID ' + batchno + ' - ' + timespan_txt;

 console.log(MeltingStatus);

var vborderColor = '';
var textStatus = '';
 if(MeltingStatus == 1)
{
vborderColor = 'green';
textStatus   = 'Started';
}
else
{
vborderColor = 'red';
textStatus   = 'Completed';
}

 console.log(TimeStampArr);
 console.log(MoltenPVArr);


var y = [];
var k = [];
var sv =[];
var sv2 = [];

var  labels = [];
Object.keys(MoltenPVArr).forEach(function(key) {
  labels.push(key); // copy all annealing numbers
})

var labels2 =[];
Object.keys(MoltenSVarr).forEach(function(key) {
  labels2.push(key); // copy all annealing numbers
})



var labels3  = [];
Object.keys(TimeStampArr).forEach(function(key) {
  labels3.push(key); // copy all annealing numbers
})


Object.keys(MoltenPVArr).forEach(function(key) {
  y.push(MoltenPVArr[key]); // copy all annealing numbers
})

Object.keys(MoltenSVarr).forEach(function(key) {
  sv.push(MoltenSVarr[key]); // copy all annealing numbers
})


  for(j=0; j< y[0].length ; j++)   // copy all pv values  in array
  {
    k.push(y[0][j]);
  }

  for(j=0; j< sv[0].length ; j++)   // copy all sv values  in array
  {
    sv2.push(sv[0][j]);
  }

  //===========================================================================================
 


</script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/hammer.js/2.0.8/hammer.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.6.0/Chart.min.js"></script>
<script src='https://npmcdn.com/Chart.Zoom.js@0.3.0/Chart.Zoom.min.js'></script>
<script>
 var ctx = document.getElementById("canvas").getContext('2d');
var myChart = new Chart(ctx, {
   type: 'line',
   data: {
      /*  labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sept'],
      datasets: [{
         label: '# of Votes',
         data: [12, 19, 3, 5, 2, 5, 9, 4, 11]
      }]  */
       labels: temp_timeframearr,
            datasets: [{
                          data: k,
                          borderColor: "red",                         
                          label:txtbatchno 
                       },
                      {      
                        data: sv2,
                        borderColor: "green",                        
                        label:txtbatchno 
                        
                      }] 
   },
   options: {
      
    scales: {
                   
                   yAxes: [{
                           display: true,
                           ticks: {
                               beginAtZero: true,
                               stepSize: 25                           
                               //max: 600
                           }
                       }]
               },
      
      pan: {
         enabled: true,
         mode: 'xy',
      },
      zoom: {
         enabled: true,
         mode: 'xy',
      }
   }
});

</script>


</div>
</form>


@stop
@section('js')




@endsection
