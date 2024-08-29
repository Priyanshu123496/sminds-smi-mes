@include('shopfloor.Shopfloorhome')  <!--Anjali Omkar : 18-06-2022 : SMI-148 : add meubar to casting page  -->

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
        td {
              padding: 5px;
              text-align:center;
            }
    </style>


<form method="post" action="{{action('meltingController@index')}}"  class="form form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
  <div class="table-responsive" style='overflow:auto'>

   <!--Anjali Omkar : 20-04-2022 : SMI-125 : added new controls composition , size , switch1 , switch2   -->
  &nbsp;&nbsp;  <font size='5px'><b>Casting-ढलाई</b></font>&nbsp;&nbsp;

  <?php if(strtoupper($casting_process_status) == 'STARTED') { ?>

<!--<button type="submit" id="login-button" class="btn btn-primary" style="color: white">OK</button>-->
<input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Update' style="font-size:15px">
<?php if((float)$casting_start_reading <=0) { ?>
	<input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Start Reading' style="font-size:15px">
<?php } 
else {	
	?>
<input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Stop Reading' style="font-size:15px">
<?php 
     } 
?>
<input type="hidden" name="servo_program" id="servo_program" value="<?php echo $servo_program; ?>" />
&nbsp;
<?php if ($servo_program >  0)
   {
	?>
	<!-- <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Stop' style="font-size:15px" >&nbsp;&nbsp;&nbsp;&nbsp; -->
	<label>Composition</label><input type="text" id="newcompotext" name="newcompotext" readOnly  class='form-control input-sm' value="<?php echo $newcompo;?>"/> &nbsp;
	<label>Size</label><input type="text" id="newsizetext" name="newsizetext" readOnly class='form-control input-sm' value="<?php echo $newsize; ?>"/>
	<?php
   }
if ($servo_program <= 0){
?>

<!-- <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Start' style="font-size:15px;" > -->
&nbsp;&nbsp;&nbsp;&nbsp;
<label>Composition</label>
        <select name="newcompositioncmb" id="newcompositioncmb"  class="form-control selectpicker" >
        <option value='CuZn40'>60/40</option>
		<option value='CuZn37'>63/37</option>
		<option value='CuZn35'>65/35</option>
		<option value='CuZn30'>70/30</option>
		<option value='CuZn25'>75/25</option>
		<option value='CuZn20'>80/20</option>
		<option value='CuZn10'>90/10</option>
		<option value='Copper'>कॉपर </option>
		<option value='CuSn2'>PB2</option>
		<option value='CuSn5'>PB5</option>
		<option value='CuSn7'>PB7</option>
        </select>

<label>Size</label>
		<select name="newsizecmb" id="newsizecmb" class="form-control selectpicker" >
		<option> 8 </option>
		<option> 10 </option>
		<option> 12 </option>
		</select>


<?php } ?>

&nbsp;<label>Switch 1</label><input type="number" id="newswitch1text" name="newswitch1text"   class='form-control input-sm' <?php if ($servo_program > 0) { ?> readOnly <?php } ?> value="<?php echo $New_switch1;?>" style="width:40px" min="1" max="3" step='1'/>


&nbsp;<label>Switch 2</label><input type="number" id="newswitch2text" name="newswitch2text"  class='form-control input-sm' <?php if ($servo_program > 0) { ?> readOnly <?php } ?> value="<?php echo $New_switch2;?>" style="width:40px" min="1" max="3" step='1'/>
  <hr/>
    <center>
  		<br><br>


  			<table style="width:90%;height:20%; font-size:20;text-align:left"  cellpadding='0'>
  			<tr>
                <td style="text-align:left;"> ढलाई न.<br>(Casting No.)</td>
  				<td style="text-align:left"> मशीन न.<br>(Machine No.)</td>
  				<td style="text-align:left">गलाइ न.<br>(Galai No.)</td>
                <td style="text-align:left"> गलाइ रेश्यो<br>(Composition)</td>
                <td style="text-align:left">टोटल वजन (सेन्सर)<br>(Total Casted Qty (Sensor))</td>
				<td style="text-align:left">टोटल वजन (मॅन्युअल)<br>(Total Casted Qty (Manual))</td>
  			</tr>

  			<tr>
                <td style="text-align:left"><input type="number" name="casting_no" class="form-control" value="<?php echo $casting_no; ?>" id="casting_no" autocomplete="off"  style="width:110px; height:50px; font-size:20;" required ></td>
  				<td style="text-align:left"><input type="number" name="crucible_no" class="form-control" value="<?php echo $Crucible_No; ?>" id="crucible_no" autocomplete="off"  style="width:110px; height:50px; font-size:20;" required value = 1 readonly></td>
  				<td style="text-align:left"><input type="number" name="galai_no" class="form-control" value="<?php echo $Batch_No;?>" id="galai_no" autocomplete="off" style="width:110px; height:50px; font-size:20;" required readOnly></td>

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
          <td style="text-align:left"><input type="number" class="form-control" name="compo" value="<?php echo $com;?>" id="compo" autocomplete="off" style="width:110px; height:50px; font-size:20;" required readOnly></td>

		  <td style="text-align:left"><input type="number" class="form-control" step="any" name="total_qty" value="<?php echo $Total_Kg_Casted_Sensor;?>" id="total_qty" style="width:110px; height:50px; font-size:20;" autocomplete="off" readonly ></td>
          <td style="text-align:left"><input type="number" class="form-control" step="any" name="total_qty_manual"  id="total_qty_manual" value="<?php echo $Total_Kg_Casted_Manual;?>" style="width:110px; height:50px; font-size:20;" autocomplete="off" readonly ></td>
  			  <?php
				//commented by anjali omkar:28/3/2022:jira smi 116
  			/* 	if($Total_Kg_Melted == 0)
  					{
  				?>
  				<td><center><input type="number" class="form-control" step="0.01" name="total_qty" value="<?php echo $total_mela;?>" id="total_qty" style="width:110px; height:50px; font-size:20;" autocomplete="off" readOnly ></td>
  				<?php
  					}
  					else
  					{
  				?>
  				<td><center>
					  <input type="number" class="form-control" step="0.01" name="total_qty" value="<?php echo $Total_Kg_Melted;?>" id="total_qty" style="width:110px; height:50px; font-size:20;" autocomplete="off" readOnly></td>
  				<?php
  					} */

  				?>
  			</tr>

  			</table>
  			<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
  <script src="http://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/jquery-ui.js" type="text/javascript"></script>
  <link href="http://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/themes/blitzer/jquery-ui.css"
      rel="stylesheet" type="text/css" />

  			<br><br>
        <center>
            <font size='5px'><b>Motor-1</b></font>
          </ceter>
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
  				<td><input type="number" class="form-control" step="0.1" name="rod1" value="<?php echo $D_C_die_Size_1;?>" id="rod1" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" step="0.1" name="rod2" value="<?php echo $D_C_die_Size_2;?>" id="rod2" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" step="0.1" name="rod3" value="<?php echo $D_C_die_Size_3;?>" id="rod3" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" step="0.1" name="rod4" value="<?php echo $D_C_die_Size_4;?>" id="rod4" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>

  			</tr>

  			<tr>
  				<td>डाई कूलर न.<br>(Die Cooler No.)</td>
  				<td><input type="number" class="form-control" name="dia1" id="dia1" value="<?php echo $D_C_No_1;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="dia2" id="dia2" value="<?php echo $D_C_No_2;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="dia3" id="dia3" value="<?php echo $D_C_No_3;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="dia4" id="dia4" value="<?php echo $D_C_No_4;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>

  			</tr>

			  <tr>
  				<td>पानी का लाइन नं.<br>(Water Line No.)</td>
  				<td>
				<select class="form-control" name="water_line_no_1" id="water_line_no_1" style="width:110px; height:50px; font-size:20;">

				    <option  <?php if($water_line_no_1 == 'lineA') { ?>selected <?php } ?>  value="lineA" >lineA</option>
					<option  <?php if($water_line_no_1 == 'line1' || $water_line_no_1 == '') { ?>selected <?php } ?> value="line1">line1</option>
					<option  <?php if($water_line_no_1 == 'line2') { ?>selected <?php } ?>  value="line2">line2</option>
					<option <?php if($water_line_no_1 == 'line3') { ?>selected <?php } ?> value="line3">line3</option>
					<option <?php if($water_line_no_1 == 'line4') { ?>selected <?php } ?> value="line4">line4</option>
          			<option <?php if($water_line_no_1 == '0') { ?>selected <?php } ?> value="0">Off</option>
				</select>
				</td>
  				<td>
				  <select class="form-control" name="water_line_no_2" id="water_line_no_2" style="width:110px; height:50px; font-size:20;">

				    <option  <?php if($water_line_no_2 == 'lineA') { ?>selected <?php } ?>  value="lineA" >lineA</option>
					<option  <?php if($water_line_no_2 == 'line1') { ?>selected <?php } ?> value="line1">line1</option>
					<option  <?php if($water_line_no_2 == 'line2' || $water_line_no_2 == '') { ?>selected <?php } ?>  value="line2">line2</option>
					<option <?php if($water_line_no_2 == 'line3') { ?>selected <?php } ?> value="line3">line3</option>
					<option <?php if($water_line_no_2 == 'line4') { ?>selected <?php } ?> value="line4">line4</option>
          			<option <?php if($water_line_no_2 == '0') { ?>selected <?php } ?> value="0">Off</option>
				</select>
				</td>
  				<td>
				  <select class="form-control" name="water_line_no_3" id="water_line_no_3" style="width:110px; height:50px; font-size:20;">

				    <option  <?php if($water_line_no_3 == 'lineA') { ?>selected <?php } ?>  value="lineA" >lineA</option>
					<option  <?php if($water_line_no_3 == 'line1') { ?>selected <?php } ?> value="line1">line1</option>
					<option  <?php if($water_line_no_3 == 'line2') { ?>selected <?php } ?>  value="line2">line2</option>
					<option <?php if($water_line_no_3 == 'line3' || $water_line_no_3 == '') { ?>selected <?php } ?> value="line3">line3</option>
					<option <?php if($water_line_no_3 == 'line4') { ?>selected <?php } ?> value="line4">line4</option>
          		 <option <?php if($water_line_no_3 == '0') { ?>selected <?php } ?> value="0" >Off</option>
				</select>
				</td>
  				<td>
				  <select class="form-control" name="water_line_no_4" id="water_line_no_4" style="width:110px; height:50px; font-size:20;">
				  <option  <?php if($water_line_no_4 == 'lineA') { ?>selected <?php } ?>  value="lineA" >lineA</option>
					<option  <?php if($water_line_no_4 == 'line1') { ?>selected <?php } ?> value="line1">line1</option>
					<option  <?php if($water_line_no_4 == 'line2') { ?>selected <?php } ?>  value="line2">line2</option>
					<option <?php if($water_line_no_4 == 'line3') { ?>selected <?php } ?> value="line3">line3</option>
					<option <?php if($water_line_no_4 == 'line4' || $water_line_no_4 == '') { ?>selected <?php } ?> value="line4">line4</option>
          			<option value="0" <?php if($water_line_no_4 == '0') { ?>selected <?php } ?> >Off</option>
      	</select>
				</td>

  			</tr>
         <?php
          if($coiler_no1 == '' || $coiler_no1 <=0){ $coiler_no1 = 1;}
          if($coiler_no2 == '' || $coiler_no2 <=0){ $coiler_no2 = 2;}
          if($coiler_no3 == '' || $coiler_no3 <=0){ $coiler_no3 = 3;}
          if($coiler_no4 == '' || $coiler_no4 <=0){ $coiler_no4 = 4;}
          if($coiler_no5 == '' || $coiler_no5 <=0){ $coiler_no5 = 5;}
          if($coiler_no6 == '' || $coiler_no6 <=0){ $coiler_no6 = 6;}
          if($coiler_no7 == '' || $coiler_no7 <=0){ $coiler_no7 = 7;}
          if($coiler_no8 == '' || $coiler_no8 <=0){ $coiler_no8 = 8;}

         ?>
			<tr>
  				<td>कॉयलर नं.<br>(Coiler No.)</td>
  				<td>
					<select class="form-control" name="coiler_no_1" id="coiler_no_1" style="width:110px; height:50px; font-size:20;">
						<option value="">Select</option>
						<option <?php if($coiler_no1 == 1) { ?>selected <?php } ?> value="1">1</option>
						<option <?php if($coiler_no1 == 2) { ?>selected <?php } ?> value="2">2</option>
						<option <?php if($coiler_no1 == 7) { ?>selected <?php } ?> value="7">7</option>
						<option <?php if($coiler_no1 == 8) { ?>selected <?php } ?> value="8">8</option>
				    </select>
				</td>
				<td>
					<select class="form-control" name="coiler_no_2" id="coiler_no_2" style="width:110px; height:50px; font-size:20;">
						<option value="">Select</option>
						<option  <?php if($coiler_no2 == 1) { ?>selected <?php } ?> value="1">1</option>
						<option  <?php if($coiler_no2 == 2) { ?>selected <?php } ?> value="2">2</option>
						<option  <?php if($coiler_no2 == 7) { ?>selected <?php } ?>value="7">7</option>
						<option  <?php if($coiler_no2 == 8) { ?>selected <?php } ?>value="8">8</option>
				    </select>
				</td>
				<td>
					<select class="form-control" name="coiler_no_3" id="coiler_no_3" style="width:110px; height:50px; font-size:20;">
						<option value="">Select</option>
						<option <?php if($coiler_no3 == 3) { ?>selected <?php } ?> value="3">3</option>
						<option <?php if($coiler_no3 == 4) { ?>selected <?php } ?> value="4">4</option>
						<option <?php if($coiler_no3 == 5) { ?>selected <?php } ?> value="5">5</option>
						<option <?php if($coiler_no3 == 6) { ?>selected <?php } ?> value="6">6</option>
				    </select>
				</td>
				<td>
					<select class="form-control" name="coiler_no_4" id="coiler_no_4" style="width:110px; height:50px; font-size:20;">
						<option value="">Select</option>
						<option <?php if($coiler_no4 == 3) { ?>selected <?php } ?> value="3">3</option>
						<option <?php if($coiler_no4 == 4) { ?>selected <?php } ?> value="4">4</option>
						<option <?php if($coiler_no4 == 5) { ?>selected <?php } ?> value="5">5</option>
						<option <?php if($coiler_no4 == 6) { ?>selected <?php } ?> value="6">6</option>
					</select>
				</td>
			</tr>

  			<tr>
  				<td>नया डाई<br>(New Die)</td>
  				<td><input type="number" class="form-control" name="new1" id="new1" value="<?php echo $New_Die_added_1;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="new2" id="new2" value="<?php echo $New_Die_added_2;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="new3" id="new3" value="<?php echo $New_Die_added_3;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="new4" id="new4" value="<?php echo $New_Die_added_4;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>

  			</tr> 	</table>
        <center>
            <font size='5px'><b>Motor-2</b></font>
          </ceter>

        <table style="width:80%;height:20%; font-size:20;">
  			<tr>
  				<td>डाई कूलर पोजीशन<br>(Die Cooler Position)</td>
  				<td class="centerText">5</td>
  				<td class="centerText">6</td>
  				<td class="centerText">7</td>
  				<td class="centerText">8</td>
  			</tr>
  			<tr>
  				<td>रोड साइज <br>(Rod Size)</td>
  				<td><input type="number" class="form-control" step="0.1" name="rod5" value="<?php echo $D_C_die_Size_5;?>" id="rod5" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" step="0.1" name="rod6" value="<?php echo $D_C_die_Size_6;?>" id="rod6" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" step="0.1" name="rod7" value="<?php echo $D_C_die_Size_7;?>" id="rod7" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" step="0.1" name="rod8" value="<?php echo $D_C_die_Size_8;?>" id="rod8" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  			</tr>
  			<tr>
  				<td>डाई कूलर न.<br>(Die Cooler No.)</td>
  				<td><input type="number" class="form-control" name="dia5" id="dia5" value="<?php echo $D_C_No_5;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="dia6" id="dia6" value="<?php echo $D_C_No_6;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="dia7" id="dia7" value="<?php echo $D_C_No_7;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="dia8" id="dia8" value="<?php echo $D_C_No_8;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  			</tr>

			<tr>
  				<td>पानी का लाइन नं.<br>(Water Line No.)</td>
  				<td>
				<select class="form-control" name="water_line_no_5" id="water_line_no_5" style="width:110px; height:50px; font-size:20;">

				    <option  <?php if($water_line_no_5 == 'line5' || $water_line_no_5 == '') { ?>selected <?php } ?> value="line5">line5</option>
					<option  <?php if($water_line_no_5 == 'line6') { ?>selected <?php } ?>  value="line6">line6</option>
					<option  <?php if($water_line_no_5 == 'line7') { ?>selected <?php } ?> value="line7">line7</option>
					<option  <?php if($water_line_no_5 == 'line8') { ?>selected <?php } ?> value="line8">line8</option>
					<option  <?php if($water_line_no_5 == 'lineB') { ?>selected <?php } ?> value="lineB">lineB</option>
					<option value="0" <?php if($water_line_no_5 == '0') { ?>selected <?php } ?> >Off</option>
				</select>
				</td>
  				<td>
				  <select class="form-control" name="water_line_no_6" id="water_line_no_6" style="width:110px; height:50px; font-size:20;">

				    <option  <?php if($water_line_no_6 == 'line5') { ?>selected <?php } ?> value="line5">line5</option>
					<option  <?php if($water_line_no_6 == 'line6' || $water_line_no_6 == '') { ?>selected <?php } ?>  value="line6">line6</option>
					<option  <?php if($water_line_no_6 == 'line7') { ?>selected <?php } ?> value="line7">line7</option>
					<option  <?php if($water_line_no_6 == 'line8') { ?>selected <?php } ?> value="line8">line8</option>
					<option  <?php if($water_line_no_6 == 'lineB') { ?>selected <?php } ?> value="lineB">lineB</option>
					<option value="0" <?php if($water_line_no_6 == '0') { ?>selected <?php } ?> >Off</option>
				</select>
				</td>
  				<td>
				  <select class="form-control" name="water_line_no_7" id="water_line_no_7" style="width:110px; height:50px; font-size:20;">

				    <option  <?php if($water_line_no_7 == 'line5') { ?>selected <?php } ?> value="line5">line5</option>
					<option  <?php if($water_line_no_7 == 'line6') { ?>selected <?php } ?>  value="line6">line6</option>
					<option  <?php if($water_line_no_7 == 'line7' || $water_line_no_7 == '') { ?>selected <?php } ?> value="line7">line7</option>
					<option  <?php if($water_line_no_7 == 'line8') { ?>selected <?php } ?> value="line8">line8</option>
					<option  <?php if($water_line_no_7 == 'lineB') { ?>selected <?php } ?> value="lineB">lineB</option>
					<option value="0" <?php if($water_line_no_7 == '0') { ?>selected <?php } ?> >Off</option>
				</select>
				</td>
  				<td>
				  <select class="form-control" name="water_line_no_8" id="water_line_no_8" style="width:110px; height:50px; font-size:20;">

				    <option  <?php if($water_line_no_8 == 'line5') { ?>selected <?php } ?> value="line5">line5</option>
					<option  <?php if($water_line_no_8 == 'line6') { ?>selected <?php } ?>  value="line6">line6</option>
					<option  <?php if($water_line_no_8 == 'line7') { ?>selected <?php } ?> value="line7">line7</option>
					<option  <?php if($water_line_no_8 == 'line8' || $water_line_no_8 == '') { ?>selected <?php } ?> value="line8">line8</option>
					<option  <?php if($water_line_no_8 == 'lineB' ) { ?>selected <?php } ?> value="lineB">lineB</option>
				    <option value="0" <?php if($water_line_no_8 == '0') { ?>selected <?php } ?> >Off</option>
				</select>
				</td>

  			</tr>

			<tr>
  				<td>कॉयलर नं.<br>(Colier No.)</td>
  				<td>
					<select class="form-control" name="coiler_no_5" id="coiler_no_5" style="width:110px; height:50px; font-size:20;">
						<option value="">Select</option>
						<option value="3" <?php if($coiler_no5 == 3) { ?>selected <?php } ?> >3</option>
						<option value="4" <?php if($coiler_no5 == 4) { ?>selected <?php } ?> >4</option>
						<option value="5" <?php if($coiler_no5 == 5) { ?>selected <?php } ?>>5</option>
						<option value="6" <?php if($coiler_no5 == 6) { ?>selected <?php } ?>>6</option>
				    </select>
				</td>
				<td>
					<select class="form-control" name="coiler_no_6" id="coiler_no_6" style="width:110px; height:50px; font-size:20;">
						<option value="">Select</option>
						<option value="3" <?php if($coiler_no6 == 3) { ?>selected <?php } ?> >3</option>
						<option value="4" <?php if($coiler_no6 == 4) { ?>selected <?php } ?> >4</option>
						<option value="5" <?php if($coiler_no6 == 5) { ?>selected <?php } ?> >5</option>
						<option value="6" <?php if($coiler_no6 == 6) { ?>selected <?php } ?> >6</option>
				    </select>
				</td>
				<td>
					<select class="form-control" name="coiler_no_7" id="coiler_no_7" style="width:110px; height:50px; font-size:20;">
						<option value="">Select</option>
						<option value="1"  <?php if($coiler_no7 == 1) { ?>selected <?php } ?>>1</option>
						<option value="2"  <?php if($coiler_no7 == 2) { ?>selected <?php } ?>>2</option>
						<option value="7" <?php if($coiler_no7 == 7) { ?>selected <?php } ?>>7</option>
						<option value="8" <?php if($coiler_no7 == 8) { ?>selected <?php } ?>>8</option>
				    </select>
				</td>
				<td>
					<select class="form-control" name="coiler_no_8" id="coiler_no_8" style="width:110px; height:50px; font-size:20;">
						<option value="">Select</option>
						<option value="1" <?php if($coiler_no8 == 1) { ?>selected <?php } ?> >1</option>
						<option value="2" <?php if($coiler_no8 == 2) { ?>selected <?php } ?> >2</option>
						<option value="7" <?php if($coiler_no8 == 7) { ?>selected <?php } ?>>7</option>
						<option value="8" <?php if($coiler_no8 == 8) { ?>selected <?php } ?>>8</option>
				    </select>
				</td>
			</tr>

  			<tr>
  				<td>नया डाई<br>(New Die)</td>
  				<td><input type="number" class="form-control" name="new5" id="new5" value="<?php echo $New_Die_added_5;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="new6" id="new6" value="<?php echo $New_Die_added_6;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="new7" id="new7" value="<?php echo $New_Die_added_7;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  				<td><input type="number" class="form-control" name="new8" id="new8" value="<?php echo $New_Die_added_8;?>" autocomplete="off"  style="width:110px; height:50px; font-size:20;"></td>
  			</tr>
    		</table>
      </div>
				<?php }
					else
					  {
				?>
                      <center><div class='alert alert-danger' role='alert' style='font-size:16px;width:90%;margin-top:2%'>पहले गलाई मेले में एंट्री करिये ! </div></center>  
				<?php 
					  }
				?>
  		</center>
  	</form>

</div>
