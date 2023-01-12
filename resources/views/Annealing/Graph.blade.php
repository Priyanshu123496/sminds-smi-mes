@extends('layouts.dashboard')
@section('section')
<style>
    label {
    font-weight: normal;
    font-size: 13px;
}

</style>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script> -->

<form method="post"  name="myform" class="form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
<font size='5px'><b>Annealing Graph</b></font>
</center>
<br>

<?php 
//print_r($Timearr);

?>

<div class="userflex-container">
       <div>
          <label for="from">From Date:</label>
          <input type="date" class="form-control input-sm" name="from" id="from" value='' >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      </div>
  
      <div>
          <label for="from">To Date:</label>
          <input type="date" class="form-control input-sm" name="to" id='to' value='' >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      </div>

      <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Display' onclick="return validategraphform();" style='margin-top:0px'>
      </div>
      
      <div>
      <input type="button" id="btn1" name="btn1" class="btn btn-primary"  value="Clear Selection" style='margin-top:0px' onclick='location.reload();'>
      </div>

</div>    

       <div  class='table-responsive' style='width:100%;margin:0;padding:0;overflow-x:auto;overflow-y:auto;border:1px solid #ddd;max-height:30em;padding:0px'>
        <table class='table-bordered table-condensed' style='width:100%;margin:0;padding:0;border:1px solid #ddd;line-height:12px' cellpadding='0' cellspacing='0' style='text-align:right;overflow:auto;padding:0px;margin:0px'>
          <thead>
  			<tr>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>An No</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>Date</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>Heat On Time</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>Heat Off Time</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>WO No 1</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>Size 1</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>WT 1</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>WO No 2</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>Size 2</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>WT 2</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>WO No 3</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>Size 3</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>WT 3</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>WO No 4</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>Size 4</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>WT 4</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>WO No 5</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>Size 5</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>WT 5</th>
                <th style='position:sticky;top:0;background:#fff;box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;'>Total</th>
            </tr>
          </thead>
          <tbody>
                 <?php if($flag > 0){ ?>
                    @foreach($annealingdata as $tempdata)   
                 <tr>
                      <td>{{ $tempdata->An_no}}</td>
                      <td>{{ date('d-m-Y', strtotime($tempdata->date)) }}</td> 
                      <td>{{ $tempdata->Heat_on_Time}}</td>
                      <td>{{ $tempdata->Heat_off_Time}}</td>
                      <td>{{ $tempdata->M_O_No_1 }}</td>
                      <td>{{ $tempdata->Size_1}}</td>
                      <td>{{ $tempdata->W_T_1}}</td>
                      <td>{{ $tempdata->M_O_No_2 }}</td>
                      <td>{{ $tempdata->Size_2}}</td>
                      <td>{{ $tempdata->W_T_2}}</td>
                      <td>{{ $tempdata->M_O_No_3 }}</td>
                      <td>{{ $tempdata->Size_3}}</td>
                      <td>{{ $tempdata->W_T_3}}</td>
                      <td>{{ $tempdata->M_O_No_4 }}</td>
                      <td>{{ $tempdata->Size_4}}</td>
                      <td>{{ $tempdata->W_T_4}}</td>
                      <td>{{ $tempdata->M_O_No_5 }}</td>
                      <td>{{ $tempdata->Size_5}}</td>
                      <td>{{ $tempdata->W_T_5}}</td>
                      <td>{{ $tempdata->Total}}</td>
                 </tr>  
                    @endforeach
                 <?php } 
                  else { ?>

                    <tr>
                      <td colspan='3'><font><?php echo 'No Records found!' ?></font></td>
                     
                 </tr>  

                 <?php } ?>     
          </tbody>
          </table>
        </div>

        <br><br>
        <canvas  id="myChart" style='width:700px'></canvas>


        <script src="https://cdnjs.cloudflare.com/ajax/libs/hammer.js/2.0.8/hammer.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.6.0/Chart.min.js"></script>
<script src='https://npmcdn.com/Chart.Zoom.js@0.3.0/Chart.Zoom.min.js'></script>

<script>
 
<?php if($flag > 0){ ?> 
let AnnealingPvarr = JSON.parse('<?php echo json_encode($AnnealingPvarr); ?>');
let xValues        = JSON.parse('<?php echo json_encode($xaxisvals); ?>');
let Timearrobj        = JSON.parse('<?php echo json_encode($Timearr); ?>');
var Timearr = [];

Object.keys(Timearrobj).forEach(function(key) {
  Timearr.push(Timearrobj[key]); // copy all annealing numbers
})
//Timearr.reverse();
console.log(Timearr);
console.log(xValues);
//============================================================================================

var  labels = [];
Object.keys(AnnealingPvarr).forEach(function(key) {
  labels.push(key); // copy all annealing numbers
})
console.log(AnnealingPvarr);
console.log(labels);

lineChartData = {}; //declare an object  2,3
lineChartData.labels = []; //add 'labels' element to object (X axis)
lineChartData.datasets = []; //add 'datasets' array element to object

const bordercolors = [ "#f00" , "#006400" , "#FF8C00" , "#4B0082" , "#B22222" , "#FF00FF" ,"#66CDAA" , "#66CDAA" , "#FFFF00" , "#FFC0CB" ] ;

for(var i = 0 ; i< labels.length ; i++) // annealing numbers array length checking
{
  y = [];
  color = [];
  var temp = labels[i]; //2
  var timeelement = Timearr[i];
  lineChartData.datasets.push({});
  dataset = lineChartData.datasets[i];             // create dataset object 
  if(timeelement != 'NA')
  {
    dataset.label = 'Annealing No.' + temp + ' : ' + timeelement ;    // make label for relevent an no and assign it to obj property
  }
  else
  {
    dataset.label = 'Annealing No.' + temp + ' : ' + timeelement ; 
  }
  
  dataset.borderColor = bordercolors[i];           // fetch bordercolors from bordercolors arr and assign it to obj property
  dataset.fill= 'false';
  dataset.data = [];                               // create new array in object
  
  for(j=0; j< AnnealingPvarr[temp].length ; j++)   // copy all annealingpv values  in array
  {
    y.push(AnnealingPvarr[temp][j]);
  }
  
  if (i == 0)                                      // provide x axis values once in begining
  Object.keys(xValues).forEach(function(key) {
  lineChartData.labels.push(xValues[key]); // copy all annealing numbers
  })
 
  lineChartData.datasets[i].data = y;              // copy annealingpv values to dataset array
}

//console.log(lineChartData);

ctx = document.getElementById("myChart").getContext("2d"); 


var myLineChart = new Chart(ctx,{                         // draw the graph
    type: 'line',
    data: lineChartData,                                  // assign lineChartData object to data of linechart
    //options: lineChartOption
    tooltips: {
      enabled: true,
      mode: 'single',
      callbacks: {
        label: function(tooltipItems, data) {
          var text = tooltipItems.datasetIndex === 0 ? 'some text 1' : 'some text 2'
          return tooltipItems.yLabel + ' ' + text;
        }
      }
    },
    options: {
    scales: {
                   
                    yAxes: [{
                            display: true,
                            ticks: {
                                beginAtZero: true,
                                stepSize: 25                               
                               // max: 600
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

              },
        
    
})



<?php } ?>
//========================================================================================
</script>

<script>
function validategraphform()
{
 var fromdate = document.getElementById('from').value;
 var todate   = document.getElementById('to').value;

   if(fromdate =='' && todate =='')
    {
      alert('Please enter at least one date');
      document.getElementById('from').focus();
      return false;   
    }  
   else if(fromdate !='' && todate !='')
          {
            var d1 = new Date(fromdate);   
            var d2 = new Date(todate);   

            var fromyear  = d1.getFullYear();
            var toyear    = d2.getFullYear();

            var frommonth = d1.getMonth();
            var tomonth   = d2.getMonth(); 

            var fromday  = d1.getDate();
            var today   = d2.getDate();

          //  alert(fromyear);alert(toyear);
          //  alert(frommonth);alert(tomonth);

            if((fromyear > toyear) || (fromyear == toyear && frommonth > tomonth ) ||  ((fromyear == toyear) &&  (frommonth == tomonth) &&  (fromday > today)  ) )
                 {
                     alert('Please enter valid dates');
                     document.getElementById('from').focus();
                     return false;
                 }
            else
                {
                    return true;
                }       
           
            /*else 
                 {
                  const oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                  const firstDate = new Date(fromdate);
                  const secondDate = new Date(todate);

                  const diffDays = Math.round(Math.abs((firstDate - secondDate) / oneDay));
                  //alert(diffDays);
                   if(diffDays > 14)
                     {
                       alert('Select dates with maximum 15 days span');
                       document.getElementById('to').focus();
                       return false;
                     }
                   else
                     {
                       return true;
                     }  

                 } */      
                
            
          }
    
}
</script>
      
       

</form>

@stop
@section('js')

@endsection
