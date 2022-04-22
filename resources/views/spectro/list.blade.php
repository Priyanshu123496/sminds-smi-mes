@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- list all sectro data date wise -->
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
    </style>
@endsection
@section('section')

<style>
  /******************** flex csss **************************** */

label {
    font-weight: normal;
    font-size: 13px;
   
}


 
</style>

<form method="post" action="{{url('/Spectro/list')}}"  class="form-inline" name="form">

<?php
error_reporting(0);
$year=date('Y');
?>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
<font size='5px'><b>Spectro List</b></font><br><br>
</center>


<div class="userflex-container">
	


	<div><label for="from">From Date :&nbsp; </label><input type="date" class="form-control input-sm" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31" name="from" id="from" value='<?php echo $from;?>'></div>	
	<div><label for="from">To Date :&nbsp;</label><input type="date" class="form-control input-sm"   min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31" value='<?php echo $to;?>' name="to"   value='<?php echo $to;?>'></div>
     
	<div>
    <input type="submit" id="submit" name='submit' class="btn btn-primary" style="margin-top:0px"  value='Display'>
	</div>

	<div>
    <input type="submit" id="submit" name="submit" class="btn btn-primary" style="margin-top:0px" value="Clear Selection">
	</div>


	<div>
	<?php
			error_reporting(0);
			$year=date('Y');
			?>
	</div>



</div>


      <br>

<div class="tableFixHead" style='padding:0px'>
<table id='demo' class='table table-bordered'>

    <thead >

    <tr>
        <th>Batch no</th>
        <th>Sn</th>
       
        <th>Pb</th>
      <th>Zn</th>
      <th>Ni </th>
      <th>Fe</th>
      <th>p</th>
      <th>Al</th>

      <th>Mn</th>
        <th>Bi</th>
        <th>Si</th>
        <th>S</th>
        <th>Cu</th>

    </tr>
    </thead>
     
    <tbody>
      <?php
      if(empty($spectro_datas[0]))
      {

        echo "<tr><td colspan='13'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
      }
      ?>
      <?php
      foreach($spectro_datas as $key=>$value)
      		{
      			//echo "here";
      			foreach($melt_array AS $mkey => $mvalue)
      			{
      				if($spectro_datas[$key]->batch_no == $melt_array[$mkey]->Batch_No)
      				{
      					if($melt_array[$mkey]->status == "not_ok")
      					{
      						$cvalue = $melt_array[$mkey]->Grade;
      						echo "<tr  class='normalRow'>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->batch_no."</b></font></td>";
      						if($cvalue == 'CuSn2')
      						{
      							if($spectro_datas[$key]->sn > 3 || $spectro_datas[$key]->sn < 2)
      							{
      								echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->sn."</b></font></td>";
      							}
      							else
      							{
      								echo "<td><font color='RED'><b>".$spectro_datas[$key]->sn."</b></font></td>";
      							}
      						}
      						elseif($cvalue == 'CuSn5')
      						{
      							if($spectro_datas[$key]->sn > 6 || $spectro_datas[$key]->sn < 5)
      							{
      								echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->sn."</b></font></td>";
      							}
      							else
      							{
      								echo "<td><font color='RED'><b>".$spectro_datas[$key]->sn."</b></font></td>";
      							}
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->sn."</b></font></td>";
      						}
      						if($spectro_datas[$key]->pb > 0.1)
      						{
      							echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->pb."</b></font></td>";
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->pb."</b></font></td>";
      						}
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->zn."</b></font></td>";
      						if($spectro_datas[$key]->ni > 0.1)
      						{
      							echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->ni."</b></font></td>";
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->ni."</b></font></td>";
      						}
      						if($spectro_datas[$key]->fe > 0.1)
      						{
      							echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->fe."</b></font></td>";
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->fe."</b></font></td>";
      						}
      						if($spectro_datas[$key]->p > 0.3)
      						{
      							echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->p."</b></font></td>";
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->p."</b></font></td>";
      						}
      						if($spectro_datas[$key]->al > 0.1)
      						{
      							echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->al."</b></font></td>";
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->al."</b></font></td>";
      						}
      						if($spectro_datas[$key]->mn > 0.1)
      						{
      							echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->mn."</b></font></td>";
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->mn."</b></font></td>";
      						}
      						if($spectro_datas[$key]->bi > 0.1)
      						{
      							echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->bi."</b></font></td>";
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->bi."</b></font></td>";
      						}
      						if($spectro_datas[$key]->si > 0.1)
      						{
      							echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->si."</b></font></td>";
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->si."</b></font></td>";
      						}
      						if($spectro_datas[$key]->s > 0.1)
      						{
      							echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->s."</b></font></td>";
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->s."</b></font></td>";
      						}
      						if($cvalue == 'CuZn40')
      						{
      							if($spectro_datas[$key]->cu > 61 || $spectro_datas[$key]->cu < 60)
      							{
      								echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      							else
      							{
      								echo "<td><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      						}
      						elseif($cvalue == 'CuZn37')
      						{
      							if($spectro_datas[$key]->cu > 64 || $spectro_datas[$key]->cu < 63)
      							{
      								echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      							else
      							{
      								echo "<td><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      						}
      						elseif($cvalue == 'CuZn35')
      						{
      							if($spectro_datas[$key]->cu > 66 || $spectro_datas[$key]->cu < 65)
      							{
      								echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      							else
      							{
      								echo "<td><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      						}
      						elseif($cvalue == 'CuZn30')
      						{
      							if($spectro_datas[$key]->cu > 71 || $spectro_datas[$key]->cu < 70)
      							{
      								echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      							else
      							{
      								echo "<td><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      						}
      						elseif($cvalue == 'CuZn20')
      						{
      							if($spectro_datas[$key]->cu > 81 || $spectro_datas[$key]->cu < 80)
      							{
      								echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      							else
      							{
      								echo "<td><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      						}
      						elseif($cvalue == 'Copper')
      						{
      							if($spectro_datas[$key]->cu > 100 || $spectro_datas[$key]->cu < 99)
      							{
      								echo "<td bgcolor='yellow'><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      							else
      							{
      								echo "<td><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      							}
      						}
      						else
      						{
      							echo "<td><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      						}
      						echo "</tr>";
      					}
      					else
      					{
      						echo "<tr class='normalRow'>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->batch_no."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->sn."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->pb."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->zn."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->ni."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->fe."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->p."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->al."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->mn."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->bi."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->si."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->s."</b></font></td>";
      						echo "<td><font color='RED'><b>".$spectro_datas[$key]->cu."</b></font></td>";
      						echo "</tr>";
      					}
      				}

      			}
      		}
?>
  </tbody>

  </table>
</div>

</form>
@endguest
@stop
</div>
