@extends('layouts.dashboard')
@section('section')
<style>
</style>

<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline" autocomplete='off'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
<font size='5px'><b>Rate Difference List</b></font>
</center>
<table  class='table-bordered table-responsive table-condensed'>
    <thead>
        <tr>
        <th>Copper</th>
        <th>Zinc</th>
        <th>Tin</th>
        <th>Silicon</th>
        <th>Manganese</th>
        <th>Phosphorus</th>
        <th>Alluminium</th>

        </tr>
   </thead>
   <tbody>
        <tr>
            <?php
            if(count($rate_diff_data) > 0)
            {
                ?>
            <td><input type="number" step='any'   class='form-control input-sm'    required   name="cu_rate_diff" id="cu_rate_diff" value="<?php echo $rate_diff_data[0]->cu_rate_diff; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="zn_rate_diff" id='zn_rate_diff' value="<?php echo $rate_diff_data[0]->zn_rate_diff; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="sn_rate_diff" id='sn_rate_diff' value="<?php echo $rate_diff_data[0]->sn_rate_diff; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="si_rate_diff" id='si_rate_diff' value="<?php echo $rate_diff_data[0]->si_rate_diff; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="mn_rate_diff" id='mn_rate_diff' value="<?php echo $rate_diff_data[0]->mn_rate_diff; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="p_rate_diff" id='p_rate_diff' value="<?php echo $rate_diff_data[0]->p_rate_diff; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="al_rate_diff" id='al_rate_diff' value="<?php echo $rate_diff_data[0]->al_rate_diff; ?>"></td>

               <?php
            }
            else
            {
                ?>
            <td><input type="number" step='any'   class='form-control input-sm'    required   name="cu_rate_diff" id="cu_rate_diff" value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="zn_rate_diff" id='zn_rate_diff' value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="sn_rate_diff" id='sn_rate_diff' value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="si_rate_diff" id='si_rate_diff' value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="mn_rate_diff" id='mn_rate_diff' value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="p_rate_diff" id='p_rate_diff'  value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="al_rate_diff" id='al_rate' value="0"></td>
                <?php
            }
            ?>
          
        </tr>
   </tbody>
</table>
<br><br>
<center>
<input type='submit' name='submit' id='submit' value='Save' class='btn btn-primary' />
</center>
</form>
</div>
@stop