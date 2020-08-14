@guest

@else
@extends('layouts.header')
@section('content')

<form method="post" action="{{url('/Spectro')}}"  class="form" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="main">
<div class="container">

<div class="float-left">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <font size='5px'><b>Spectro Entry</b></font>
        </div>



  <div class="float-right">
      <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Submit">
<?php
error_reporting(0);

?>
  </div>
  <br>
  <br>
  <?php
   $year=date('Y');
  ?>
  <div style="float:left;width:250px; height:80%; margin-top: 25px; margin-left: 200px;">
  	<form method="post">
  	<table style="width:90%; height:50%; font-size:15;">

  	<tr>
      <td><p style="width:250px; font-size:20;">Crucible No</p></td>
      <td>
        <select name="crucible_no" id="crucible_no"  class='select'style="width:250px; height:50px; font-size:24;" value='<?php echo $id?>' onchange="selectbatch(this)">

        <option value="no">select Crucible number</option>
        <?php
          foreach ($Crucible_id as $key => $value)
          {
            echo "<option value='".$Crucible_id[$key]->Crucible_No."' >".$Crucible_id[$key]->Crucible_No."</option>";
          }

         ?>
        </select>
        </td>
      </tr>
      <tr>
  	<td><p style="width:250px; font-size:20;">Batch No</p></td>
  	<td>
      <select name="sample_no" id="sample_no" style="width:250px; height:50px; font-size:24;">
      <option value="no">select sample number</option>
      </select>
      </td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Date</p></td>
  	<td><input type="date" name="date_s" id="date_s" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31" style="width:250px; height:50px; font-size:24;" autocomplete="off" required></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Sn</p></td>
  	<td><input type="number" step="0.0001" id="Sn" name="Sn" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off" ></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Pb</p></td>
  	<td><input type="number" step="0.0001" id="Pb" name="Pb" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off" ></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Zn</p></td>
  	<td><input type="number" step="0.0001" id="Zn" name="Zn" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off" ></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Ni</p></td>
  	<td><input type="number" step="0.0001" id="Ni" name="Ni" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off" ></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Fe</p></td>
  	<td><input type="number" step="0.0001" id="Fe" name="Fe" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off" ></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">P</p></td>
  	<td><input type="number" step="0.0001" id="P" name="P"  value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off" ></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Al</p></td>
  	<td><input type="number" step="0.0001" id="Al" name="Al" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off" ></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Mn</p></td>
  	<td><input type="number" step="0.0001" id="Mn" name="Mn" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off" ></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Bi</p></td>
  	<td><input type="number" step="0.0001" id="Bi" name="Bi" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off" ></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Si</p></td>
  	<td><input type="number" step="0.0001" id="Si" name="Si" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off" ></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">As</p></td>
  	<td><input type="number" step="0.0001" id="As" name="As" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off"></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">S</p></td>
  	<td><input type="number" step="0.0001" id="S" name="S" value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off"></td>
  	</tr>

  	<tr>
  	<td><p style="width:250px; font-size:20;">Cu</p></td>
  	<td><input type="number" step="0.0001" id="Cu" name="Cu"  value=0 style="width:250px; height:50px; font-size:24;" autocomplete="off"></td>

  	</tr>
  	</table>
  </div>

@endguest
</div>
</div>
<script>
function selectbatch(x)
{
  var Crucible_id = x.value;
  var meltingarray = <?php echo$Crucible_id?>;
  var markup ='';

  for (var i=0; i<meltingarray.length; i++)
  {
    if(meltingarray[i].Crucible_No == Crucible_id)
    {
      markup = '<option>'+ meltingarray[i].Batch_No +'</option>';
    }
  }
  $("#sample_no").prepend();

}
</script>
