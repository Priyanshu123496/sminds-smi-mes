@extends('layouts.header')
@section('content')
<!-- page for inward party entry -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<div id=”container”>
	  <center><h2>Inward Party Entry</h2></center>
<div style="float:left;width:200px; height:80%; margin-top: 25px; margin-left: 200px;">
	<form method="post" action="{{action('InwardController@partycreate')}}" class="form">

	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

	<table style="width:200%;  font-size:20px	;">
<?php
error_reporting(0);
?>
	<td> <b> Party Name :</b></td>
	<td>  <input list="p_name" name="p_name" id='p_name1' class='form-control' value="{{ $pname }}"style="width:200px;">
		<datalist id="p_name" name="p_name">
				<?php
				foreach ($sundry_data as $key => $value)
				{
					echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
				}
				?>
			</datalist>
		</td>
	</tr>
	<tr>
		<td><b>Inv No</b></td>
		<td><input type="text" step="1" class='form-control' name="inv_no" style="width:200px; font-size:16;" autocomplete="off"></td>
		</tr>
		<tr>
		<td><b>Date:</b></td>
		<td><input type="date" class='form-control' name="Date" style="width:200px; font-size:16;" autocomplete="off"></td>
		</tr>
		<tr>
		<td><b>Item</b></td>
		<td><select name="item"class='form-control' id="item" style="width:200px; font-size:16;">


			<option value="Copper">Copper</option>
			<option value="Zinc">Zinc</option>
			<option value="Brass">Brass</option>
			<option value="Brass wire">Brass wire</option>
			<option value="Tin">Tin</option>

			</select>
		</td>
		<tr>
		<td><b>Item Type</b></td>
		<td><select name="itemt" class='form-control' id="itemt" style="width:200px; font-size:16;">

			<option value="Bora">Bora</option>
			<option value="Peti">Peti</option>
			<option value="Loose">Loose</option>


			</select>
		</td>
		</tr>
		<tr>
		<td><b>weight Type</b></td>
		<td><select name="wtt" id="wtt" class='form-control' style="width:200px; font-size:16;">

			<option value="Net">Net</option>
			<option value="Gross">Gross</option>


			</select>
		</td>
		</tr>
		<tr>
		<td><b>Party Net Weight</b></td>
		<td><input type="number" step='0.001'  name="pnt" class='form-control' style="width:200px; font-size:16;" autocomplete="off"></td>
		</tr>
		<tr>
		<td><center><input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Done"></center></td>
		<td><input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Update"></center></td>
		</tr>
	</table>
	</form>

</div>
<br>
<br>
</div>
@endsection
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
