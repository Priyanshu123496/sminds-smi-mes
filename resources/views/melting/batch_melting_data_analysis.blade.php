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

.flex-container {
  display: flex;
  flex-wrap: wrap;
  font-size: 30px;
  text-align: center;
  padding-top:0px;
  margin:0px
}

.flex-item-left {

  flex:36%;
  overflow:auto;
  margin-top:1%;
  margin-right:1%;
}

.flex-item-right {

  flex:63%;
  overflow:auto;
  margin-top:1%;
}

/* Responsive layout - makes a one column-layout instead of a two-column layout */
@media (max-width: 800px) {
  .flex-item-right, .flex-item-left {
    flex: 100%;
  }
  .flex-item-left {
	margin-right:0px
  }
}

</style>

<center><h2>Melting Data Analysis Graph</h2></center><br>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chance/1.0.18/chance.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>

<form method="post" action="{{action('meltingController@batch_melting_data_analysis')}}" class="form form-inline" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div  class='container-fluid' >

<div class="userflex-container">
    <div style='margin-top:5px'>
            <label for="batchnocmb">Batch No :</label>
            <select name="batchnocmb" id="batchnocmb"  class="form-control input-sm"   >
                <option value=''>Select</option>
                <?php
                foreach ($batch_no as $key => $value)
                    {
                   ?>
                    <option value='<?php echo $batch_no[$key]->batch_no; ?>' <?php if($posted_batch_no == $batch_no[$key]->batch_no)  { ?> selected<?php } ?> ><?php echo $batch_no[$key]->batch_no; ?></option>
                    <?php
                    }
                ?>
            </select>
    </div>



      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Display">
      </div>

      <div>
      <a href="{{url('/melting/batch_melting_data_analysis')}}"><input type="button" name="submit" value="Clear Selection"  class="btn btn-primary" ></a>
      </div>

</div>

<br><br>
<?php
//echo 'recflag'.$recordexistsFlag;
 if($recordexistsFlag <= 0) { ?>
<div class="alert alert-danger" style="text-align:center;font-size:14px">
  No Records Found!
</div>
<?php } ?>


<canvas id="myChart" style="margin:0px;padding:0px"></canvas>


</div>
</form>
<script>
 let TimeStampArr      =   JSON.parse('<?php echo json_encode($TimeStampQry); ?>');
 let MoltenPVArr       =   JSON.parse('<?php echo json_encode($MoltenPvarr); ?>');
 let MoltenSVarr       =   JSON.parse('<?php echo json_encode($MoltenSvarr); ?>');
 let temp_timeframearr =   JSON.parse('<?php echo json_encode($temp_timeframearr); ?>');
 let MeltingStatus     =   JSON.parse(<?php echo $MeltingStatus; ?>);
 let batchno           =   JSON.parse(<?php echo $posted_batch_no; ?>);

 var timespan_txt      =  <?php echo json_encode($timespan_txt);?>

 var txtbatchno        = 'Batch No. ' + batchno + ' - ' + timespan_txt;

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


 //===================================================================================

 ctx = document.getElementById("myChart").getContext("2d");


var myLineChart = new Chart(ctx,{                         // draw the graph
    type: 'line',
    data: {
            labels: temp_timeframearr,
            datasets: [{
                          data: k,
                          borderColor: "red",
                          label:txtbatchno,      
                          fill: true
                       },
                      {      
                        data: sv2,
                        borderColor: "green",
                        label:'Molten SV',
                        fill: false
                      }]

          },
  options: {
    legend: {display: true
            },
    /* tooltips: {
        callbacks: {
            label: function(tooltipItem) {
                console.log(tooltipItem);
                return "Molten PV : " + Number(tooltipItem.yLabel);
            }
        }
    }, */

    scales: {
                    yAxes: [{
                            display: true,
                            ticks: {

                               // max: 600
                            }
                        }]
            }

  }
});

</script>
@stop
@section('js')




@endsection
