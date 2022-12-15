@extends('layouts.dashboard')
@section('section')
<style>
    label {
    font-weight: normal;
    font-size: 13px;
}

p{
    font-size:16px
}
</style>
<center><h2>Melting Data Analysis</h2></center><br>

<?php //print_r($casting_data) ; ?>

<form method="post" action="{{action('meltingController@melting_m_data_analysis')}}" class="form form-inline" > 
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
      <a href="{{url('/melting/melting_m_data_analysis')}}"><input type="button" name="submit" value="Clear Selection"  class="btn btn-primary" ></a>
      </div>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Display">  
      </div>
</div>

<br>
<br>

<?php if($weight_data) { ?>
<p>Melting Batch <?php echo $posted_batch_no ; ?> Start Weight = <?php if($weight_data) echo $weight_data[0]->Initial_melting_batch_wt ; ?> Kgs</p>

<p>Melting Batch <?php echo $posted_batch_no ; ?> Total continuous weight = <?php if($weight_data) echo  $weight_data[0]->total_kg  - $weight_data[0]->Initial_melting_batch_wt ; ?> Kgs</p>

<p>Total Melted weight = <?php  if($weight_data) echo $weight_data[0]->total_kg ; ?> Kgs</p>
<?php
$total_casted_wt = 0;
if($weight_data)
foreach ($casting_data as $key => $value)
{                    
?>
<p>Casting ID <?php echo $casting_data[$key]->melting_no;?> Weight = <?php echo $casting_data[$key]->casted_wt; ?> kgs</p>
<?php
   $total_casted_wt = $total_casted_wt + $casting_data[$key]->casted_wt;
}


?>

<p>Total Weight Casted of Melting Batch <?php echo $posted_batch_no ; ?> = <?php echo $total_casted_wt; ?> Kgs</p>


<?php 
if($weight_data[0]->status == 'completed'){
?>
<p>Total Remaining weight in furnace after Batch <?php echo $posted_batch_no ; ?> stopped = <?php if($weight_data) echo ($weight_data[0]->total_kg - $total_casted_wt) ; ?> Kgs </p>


<?php 

}

}?>
</div>
</form>

@endsection
