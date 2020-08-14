@guest

@else
@extends('layouts.header')
@section('css')
<!-- melting entry -->
    <style>
    body
    {
      background-color: CDE0E0;
      font-size: 14px;
    }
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
@section('content')
<form method="post" action="{{action('meltingController@index')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
  <div class="table-responsive">
  <body>
<center>
    <font size='5px'><b>Melting</b></font>
  </ceter>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="submit" id="login-button" class="btn btn-primary" style="color: white">OK</button>

  <hr/>
    <center>
  		<br><br>


  			<table style="width:90%;height:20%; font-size:20;">
  			<tr>
  				<td><center>क्रूसिबल न.<br>(Crucible No.)</center></td>
  				<td><center> गलाइ न.<br>(Galai No.)</center></td>
  				<td><center> गलाइ शुरू<br>टाइम <br>(Melting start <br>time)</center></td>

  				<td><center>गलाइ शुरू <br>(गैस रीडिंग )<br>(Melting Start<br>Gas Reading)</center></td>
  				<td><center>गलाइ रेश्यो<br>(Composition)</center></td>
  			</tr>

  			<tr>
  				<td><center><input type="number" name="crucible_no" value="<?php echo $Crucible_No; ?>" id="crucible_no" autocomplete="off"  style="width:110px; height:50px; font-size:20;" required></center></td>
  				<td><center><input type="number" name="galai_no" value="<?php echo $Batch_No;?>" id="galai_no" autocomplete="off" style="width:110px; height:50px; font-size:20;" required></center></td>
  				<td><center><input type="time" name="start_time" value="<?php echo $Melting_Start_time;?>" id="start_time" style="width:110px; height:50px; font-size:20;" autocomplete="off" required></center></td>
  				<td><center><input type="number" step="0.01" name="gas_read_start" value="<?php echo $Gas_reading_Melting_Start_time; ?>" id="gas_read_start" style="width:110px; height:50px; font-size:20;" autocomplete="off" required></center></td>
  				<?php
  					if($Grade == "CuZn40")
  					{
  						$com = "60";
  					}
  					if($Grade == "CuZn37")
  					{
  						$com = "63";
  					}
  					if($Grade == "CuZn35")
  					{
  						$com = "65";
  					}
  					if($Grade == "CuZn30")
  					{
  						$com = "70";
  					}
            if($Grade == "CuZn25")
  					{
  						$com = "75";
  					}
  					if($Grade == "CuZn20")
  					{
  						$com = "80";
  					}
  					if($Grade == "CuZn15")
  					{
  						$com = "85";
  					}
            if($Grade == "CuZn10")
  					{
  						$com = "90";
  					}
  					if($Grade == "Cu")
  					{
  						$com = "100";
  					}
  					if($Grade == "CuSn2")
  					{
  						$com = "Pb2";
  					}
  					if($Grade == "CuSn5")
  					{
  						$com = "Pb5";
  					}
  					if($Grade == "CuSi1")
  					{
  						$com = "Si1";
  					}
  				?>
  				<td><center>
  				<select name="compo" id="compo" style="width:110px; height:50px; font-size:14s;" required>
  					<option value="<?php echo $Grade;?>"><?php echo $com;?></option>
  					<option value="CuZn40">60</option>
  					<option value="CuZn37">63</option>
  					<option value="CuZn35">65</option>
            <option value="CuZn30">70</option>
            <option value="CuZn25">75</option>
  					<option value="CuZn15">85</option>
  					<option value="CuZn20">80</option>
            <option value="CuZn10">90</option>
  					<option value="Cu">100</option>
  					<option value="CuSn2">Pb2</option>
  					<option value="CuSn5">Pb5</option>
            <option value="CuSn7">Pb7</option>
  					<option value="CuSi1">Si1</option>
  				</select></center></td>
  			</tr>

  			<tr>
  				<td><center>मशीन शुरू<br>टाइम <br>(Machine Start<br>Time)</center></td>
  				<td><center>मशीन शुरू<br>(गैस रीडिंग )<br>(Machine Start<br>Gas Reading)</center></td>
  				<td><center>मशीन ख़तम<br>टाइम <br>(Machine Stop<br>Time)</center></td>
  				<td><center>मशीन ख़तम<br>(गैस रीडिंग )<br>(Machine Stop<br>Gas Reading)</center></td>
  				<td><center>टोटल वजन<br>(Total QTY)</center></td>
  			</tr>

  			<tr>
  				<td><center><input type="time" name="machine_start" value="<?php echo $M_C_Start_time;?>" id="machine_start" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></center></td>
  				<td><center><input type="number" step="0.01" name="machine_gas_start" value="<?php echo $Gas_Reading_On_M_C_Start_time;?>" id="machine_gas_start" autocomplete="off" style="width:110px; height:50px; font-size:20;" ></center></td>
  				<td><center><input type="time" name="machine_stop" value="<?php echo $M_C_Stop_time;?>" id="machine_stop" style="width:110px; height:50px; font-size:20;" autocomplete="off" ></center></td>
  				<td><center><input type="number" step="0.01" name="machine_gas_stop" value="<?php echo $Gas_Reading_On_M_C_STOP_time;?>" id="machine_gas_stop" style="width:110px; height:50px; font-size:20;" autocomplete="off" ></center></td>
  				<?php
  				if($Total_Kg_Melted == 0)
  					{
  				?>
  				<td><center><input type="number" step="0.01" name="total_qty" value="<?php echo $total_mela;?>" id="total_qty" style="width:110px; height:50px; font-size:20;" autocomplete="off" ></td>
  				<?php
  					}
  					else
  					{
  				?>
  				<td><center><input type="number" step="0.01" name="total_qty" value="<?php echo $Total_Kg_Melted;?>" id="total_qty" style="width:110px; height:50px; font-size:20;" autocomplete="off" ></td>
  				<?php
  					}

  				?>
  			</tr>

  			</table>
  			<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
  <script src="http://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/jquery-ui.js" type="text/javascript"></script>
  <link href="http://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/themes/blitzer/jquery-ui.css"
      rel="stylesheet" type="text/css" />

  			<br><br>
  			<table style="width:80%;height:20%; font-size:20;">
  			<tr>
  				<td>डाई कूलर पोजीशन<br>(Die Cooler Position)</td>
  				<td class="centerText">1</td>
  				<td class="centerText">2</td>
  				<td class="centerText">3</td>
  				<td class="centerText">4</td>

  			</tr>

  			<tr>
  				<td>रोड साइज <br>(Rod Size)</td>
  				<td><input type="number" step="0.1" name="rod1" value="<?php echo $D_C_die_Size_1;?>" id="rod1" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" step="0.1" name="rod2" value="<?php echo $D_C_die_Size_2;?>" id="rod2" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" step="0.1" name="rod3" value="<?php echo $D_C_die_Size_3;?>" id="rod3" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" step="0.1" name="rod4" value="<?php echo $D_C_die_Size_4;?>" id="rod4" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>

  			</tr>

  			<tr>
  				<td>डाई कूलर न.<br>(Die Cooler No.)</td>
  				<td><input type="number" name="dia1" id="dia1" value="<?php echo $D_C_No_1;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="dia2" id="dia2" value="<?php echo $D_C_No_2;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="dia3" id="dia3" value="<?php echo $D_C_No_3;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="dia4" id="dia4" value="<?php echo $D_C_No_4;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>

  			</tr>

  			<tr>
  				<td>नया डाई<br>(New Die)</td>
  				<td><input type="number" name="new1" id="new1" value="<?php echo $New_Die_added_1;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="new2" id="new2" value="<?php echo $New_Die_added_2;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="new3" id="new3" value="<?php echo $New_Die_added_3;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="new4" id="new4" value="<?php echo $New_Die_added_4;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>

  			</tr>
  			<tr>
  				<td>डाई कूलर पोजीशन<br>(Die Cooler Position)</td>
  				<td class="centerText">5</td>
  				<td class="centerText">6</td>
  				<td class="centerText">7</td>
  				<td class="centerText">8</td>
  			</tr>
  			<tr>
  				<td>रोड साइज <br>(Rod Size)</td>
  				<td><input type="number" step="0.1" name="rod5" value="<?php echo $D_C_die_Size_5;?>" id="rod5" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" step="0.1" name="rod6" value="<?php echo $D_C_die_Size_6;?>" id="rod6" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" step="0.1" name="rod7" value="<?php echo $D_C_die_Size_7;?>" id="rod7" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" step="0.1" name="rod8" value="<?php echo $D_C_die_Size_8;?>" id="rod8" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  			</tr>
  			<tr>
  				<td>डाई कूलर न.<br>(Die Cooler No.)</td>
  				<td><input type="number" name="dia5" id="dia5" value="<?php echo $D_C_No_5;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="dia6" id="dia6" value="<?php echo $D_C_No_6;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="dia7" id="dia7" value="<?php echo $D_C_No_7;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="dia8" id="dia8" value="<?php echo $D_C_No_8;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  			</tr>
  			<tr>
  				<td>नया डाई<br>(New Die)</td>
  				<td><input type="number" name="new5" id="new5" value="<?php echo $New_Die_added_5;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="new6" id="new6" value="<?php echo $New_Die_added_6;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="new7" id="new7" value="<?php echo $New_Die_added_7;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" name="new8" id="new8" value="<?php echo $New_Die_added_8;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  			</tr>
    		</table>
      </div>
  		</center>
  	</form>
@endguest
</div>
