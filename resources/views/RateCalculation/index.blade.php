@extends('layouts.dashboard')
@section('section')
<style>
</style>

<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline" autocomplete='off'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
<font size='5px'><b>Rate List</b></font>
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
            if(count($ratecalculation_data) > 0)
            {
                ?>
            <td><input type="number" step='any'   class='form-control input-sm'    required   name="cu_rate" id="cu_rate" value="<?php echo $ratecalculation_data[0]->cu_rate; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="zn_rate" id='zn_rate' value="<?php echo $ratecalculation_data[0]->zn_rate; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="sn_rate" id='sn_rate' value="<?php echo $ratecalculation_data[0]->sn_rate; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="si_rate" id='si_rate' value="<?php echo $ratecalculation_data[0]->si_rate; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="mn_rate" id='mn_rate' value="<?php echo $ratecalculation_data[0]->mn_rate; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="p_rate" id='p_rate' value="<?php echo $ratecalculation_data[0]->p_rate; ?>"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="al_rate" id='al_rate' value="<?php echo $ratecalculation_data[0]->al_rate; ?>"></td>

               <?php
            }
            else
            {
                ?>
            <td><input type="number" step='any'   class='form-control input-sm'    required   name="cu_rate" id="cu_rate" value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="zn_rate" id='zn_rate' value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="sn_rate" id='sn_rate' value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="si_rate" id='si_rate' value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="mn_rate" id='mn_rate' value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="p_rate" id='p_rate'  value="0"></td>
            <td><input type="number" step='any'   class='form-control input-sm'    required  name="al_rate" id='al_rate' value="0"></td>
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