@guest

@else
@extends('layouts.dashboard')
@section('css')
  <!-- displying all work orders which net weight done -->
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
<form method="post" action="{{action('invoiceController@submit')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">
<div class="float-left">
    <font size='5px'><b>1)Work Order Selection</b></font>
        </div>

-->
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="submit" id="login-button" class="btn btn-primary" style="color: white">OK</button>

<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
--><center> <font size='4px'><b>Invoice No.<input type="number" name="inv_no"autocomplete="off" required value='{{$inv[0] + 1}}' ></b></font></center>
</br>
  <table class="table table-bordered" id='demo'>

      <thead class="bg-dark">

      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle">
                वर्क आर्डर न.(Work order No.)
          </th>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle">
                पार्टी नाम( Party name)
          </th>

          <th style="vertical-align: middle">
                रेश्यो(Ratio)
          </th>
          <th style="vertical-align: middle">
                आकार(Size)
          </th>
          <th style="vertical-align: middle">
              क्वांटिटी(Kg)
          </th>
          <th style="vertical-align: middle">
    Checkbox
              </a>

          </th>

      </tr>
      </thead>
        </nav>
      <tbody>

        @php
          $paid_status = 0;
        @endphp

      @foreach($work_orders as $work_order)



        <tr>
        <td style="vertical-align: middle" align="center">{!! Form::label("so_id",($work_order->id) % 1000,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("id",$work_order->party_name,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("party_name",$work_order->Composition,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("booking",$work_order->Size,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Composition",$work_order->Quantity,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center"><input type='checkbox' name='chklistdel[]' id='chklistdel[]'  value="{{ $work_order->id }}" style='width:50%; height:20px;'></td>
        <input type='hidden' name='paid' id='paid'  value="{{ $work_order->paid }}" style='width:50%; height:20px;'>
    </tr>
        @endforeach
        </tbody>

    </table>
  </form>
@endguest
@stop
</div>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
