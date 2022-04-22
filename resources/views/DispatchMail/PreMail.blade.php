@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- sending pre dispatch mail -->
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

<form method="post" action="{{url('/Mail/PreMail')}}"  class="form" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5px'><b>Pre Mail List</b></font><br><br>

<div class="userflex-container" style='float:right'>
<div>
<input type="submit" id="submit" name="submit" class="btn btn-primary" value="OK">
    </div>
</div>
<br><br>
<div class="tableFixHead"  style='padding:0px'>
  <table  id='demo'  class='table table-bordered' >
      <thead>

    <tr>
       
        <th> SO_ID</th>
        <th> WO_ID</th>
       
        <th>Party Name</th>
        <th>Composition</th>
        <th>Final Size</th>
        <th>Quantity<br>(In Kg.)</th>
        <th>Enter Pre Dispatch(Kg)</th>
        <th>Checkbox</th>
   </tr>
    </thead>
      
    <tbody>
    <?php
if(empty($work_order[0]))
{
    echo "<tr><td colspan='8'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
}
 ?>


@foreach($work_order as $wvalue)
<tr>
      <td style="vertical-align: middle" align="center">{{$wvalue->so_id}}</td>
      <td style="vertical-align: middle" align="center">{{$wvalue->id % 1000}}</td>
      <td style="vertical-align: middle" align="center">{{$wvalue->party_name}}</td>
      <td style="vertical-align: middle" align="center">{{$wvalue->Composition}}</td>
      <td style="vertical-align: middle" align="center">{{$wvalue->Size}}</td>
      <td style="vertical-align: middle" align="center">{{$wvalue->Quantity}}</td>
      <td style="vertical-align: middle" align="center"><input type='number' step='0.01' name='textid[]' class='form-control input-sm' style='width:120px'></td>
      <input type='hidden' name='hide[]' value="{{ $wvalue->id }}">
      <td style="vertical-align: middle" align="center"><input type='checkbox' name='chklistpre[]' id='chklistpre[]'  value="{{ $wvalue->id }}" ></td>
</tr>
@endforeach
  </tbody>
  </table>
</form>
@endguest
@stop
</div>
