@extends('layouts.dashboard')
@section('section')
<style>
    label {
    font-weight: normal;
    font-size: 13px;

}


@media (min-width: 768px)
 {
      form {
               text-align:center;
               margin: 0 auto;
               width:450px;
               min-height:2000px;


               }



}

/* styles for browsers less than 768px; */
@media (max-width: 767px)
{
  form {
      text-align:left;
      margin: 0 auto;
      width:auto;
      min-height:2000px;


   }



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
      <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Display">
      </div>

      <div>
      <a href="{{url('/melting/melting_m_data_analysis')}}"><input type="button" name="submit" value="Clear Selection"  class="btn btn-primary" ></a>
      </div>

</div>

<br>
<br>

<?php if($weight_data) {




    ?>

<div class="tableFixHead" style='padding:0px;margin:0px;border-top:1px#ccc'>
<table>
<thead>
    <th>Batch No(s).</th>
    <th>Weight</th>
</thead>
<tbody>
<tr>
    <td  style="border-top:1px#ccc">Melting Batch <?php echo $posted_batch_no ; ?> Start Weight</td> <td > <?php if($weight_data) echo $weight_data[0]->Initial_melting_batch_wt ; ?> Kgs</td>
</tr>

<tr>
    <td  style="border-top:1px#ccc">Melting Batch <?php echo $posted_batch_no ; ?> Total continuous weight</td>
     <td > <?php echo $all_metal_sum  ; ?> Kgs</td>
</tr>


<tr>
    <td>Total Melted weight</td> <td><?php  if($weight_data) echo $all_metal_sum + $weight_data[0]->Initial_melting_batch_wt ;//$weight_data[0]->total_kg ; ?> Kgs</td>
</tr>

<?php
$total_casted_wt = 0;
if($weight_data)
foreach ($casting_data as $key => $value)
{
?>
<tr>
    <td>Casting ID <?php echo $casting_data[$key]->melting_no;?> Weight</td>
    <td>  <?php echo $casting_data[$key]->casted_wt; ?> kgs</td>
</tr>
<?php
   $total_casted_wt = $total_casted_wt + $casting_data[$key]->casted_wt;
}


?>

<tr>
    <td>Total Weight Casted of Melting Batch <?php echo $posted_batch_no ; ?></td>
     <td><?php echo $total_casted_wt; ?> Kgs</td>
</tr>

<tr>
    <td>Total Remaining weight in furnace for Batch <?php echo $posted_batch_no ; ?></td>
    <td><?php if($weight_data) echo (($all_metal_sum + $weight_data[0]->Initial_melting_batch_wt) - $total_casted_wt) ; ?> Kgs</td>
</tr>

</tbody>
</table>
</div>










<br><br>

<?php

}?>
</div>
</form>

@endsection
