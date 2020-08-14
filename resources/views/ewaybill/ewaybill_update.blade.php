@guest
@else
@extends('layouts.dashboard')
@section('css')
  <!-- For Updating ewaybill number  -->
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
<form method="post" action="{{url('/ewaybill/update')}}" enctype="multipart/form-data" class="form" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container">
  <div class="float-left">

      <input type="submit" name="submit" value="Back" id="login-button" class="btn btn-primary" style="color: white">

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <font size='5px'><b>EWB  Number Update</b></font>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white"  value="Update">

</div>
  </div>
  <br>
<table class="table table-bordered" id='demo'>

    <thead class="bg-dark" style="color: Black">

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Invoice Number
            </th>
        <th style="vertical-align: middle">
              Date
            </th>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Party Name
              </th>


        <th style="vertical-align: middle">
            Quantity
                        </th>

        <th style="vertical-align: middle">
                        EWay Bill No.


        </th>
          </tr>
    </thead>
      </nav>
    <tbody>
@foreach($eway_datas as $eway_data)
@foreach($eway_data as $final_data)
  <tr>
      <td style="vertical-align: middle" align="center">{{$final_data->inv_no}}</td>
      <td style="vertical-align: middle" align="center">{{date('d-m-Y',strtotime($final_data->date))}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->party_name}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->final_qty}}</td>
      <td><input type='number' name='textid[]' id='textid[]' step='0.001' value="{{$final_data->ebn}}"  ></td>

  	<input type='hidden' name='hide[]' value="{{$final_data->inv_no}}">
  </tr>
  @endforeach
@endforeach
          </tbody>

  </table>
            <input type="file" name="fileToUpload" id="fileToUpload">
</form>
@endguest
@stop
</div>
<script>
function checkfile()
{
  var file = document.getElementById('fileToUpload').value;
  if(file == '')
  {
    alert('Please select Excel File');
    window.location.replace('/ewaybill/update');
  }
}
</script>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>

@endsection
</div>
