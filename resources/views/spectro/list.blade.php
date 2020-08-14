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

<form method="post" action="{{url('/Spectro/list')}}"  class="form" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">
--><div class="float-left">
    <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Display'>
    <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Clear Selection">

<!--
  </div>
<div class="float-left">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
-->
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <font size='5px'><b>Spectro Details</b></font>
        </div>
<!--<div class="float-right">
-->  <?php
error_reporting(0);
$year=date('Y');
?>
<center>
  <h5>Melting Date From : <input type="date" name="from" style="font-size:20px;height:5%;" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31"  value='<?php echo $from;?>'>
    				To : <input type="date" name="to" style="font-size:20px;height:5%;" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31" value='<?php echo $to;?>'>&nbsp;

          </h5>

<hr/>
</center>

<table class="table table-bordered" id='demo'>

    <thead class="bg-dark">

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Batch no
            </th>
        <th style="vertical-align: middle">
              Sn
            </th>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Pb
              </th>
      <th style="vertical-align: middle">
                Zn
                    </th>
      <th style="vertical-align: middle">
                  Ni
                          </th>
      <th style="vertical-align: middle">
         Fe
        </th>
      <th style="vertical-align: middle">
          p
                        </th>
      <th style="vertical-align: middle">
        Al
      </th>

      <th style="vertical-align: middle">
        Mn

       </th>
        <th style="vertical-align: middle">
          Bi
        </th>
        <th style="vertical-align: middle">
            Si
        </th>
        <th style="vertical-align: middle">
          S
        </th>
        <th style="vertical-align: middle">
          Cu
        </th>

          </tr>
    </thead>
      </nav>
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

</form>
@endguest
@stop
</div>
