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
<div class="float-left">
<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <font size='5px'><b>Pre Dispatch Mail</b></font>
        </div>

<div class="float-right">
    &nbsp;&nbsp;&nbsp;--><input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="OK">

</div>
<table class="table table-bordered" id='demo'>

    <thead class="bg-dark">

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              SO_ID
            </th>
        <th style="vertical-align: middle">
              WO_ID
            </th>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Party Name
              </th>
      <th style="vertical-align: middle">
                    Composition
                    </th>
      <th style="vertical-align: middle">
                          Final Size
                          </th>

      <th style="vertical-align: middle">
            Quantity<br>(In Kg.)
                        </th>
        <th style="vertical-align: middle">
                Enter Pre Dispatch(Kg)
      </th>
        <th style="vertical-align: middle">
                      Checkbox
        </th>

          </tr>
    </thead>
      </nav>
    <tbody>



@foreach($work_order as $wvalue)
<tr>
      <td style="vertical-align: middle" align="center">{{$wvalue->so_id}}</td>
      <td style="vertical-align: middle" align="center">{{$wvalue->id % 1000}}</td>
      <td style="vertical-align: middle" align="center">{{$wvalue->party_name}}</td>
      <td style="vertical-align: middle" align="center">{{$wvalue->Composition}}</td>
      <td style="vertical-align: middle" align="center">{{$wvalue->Size}}</td>
      <td style="vertical-align: middle" align="center">{{$wvalue->Quantity}}</td>
      <td style="vertical-align: middle" align="center"><input type='number' step='0.01' name='textid[]'></td>
      <input type='hidden' name='hide[]' value="{{ $wvalue->id }}">
      <td style="vertical-align: middle" align="center"><input type='checkbox' name='chklistpre[]' id='chklistpre[]'  value="{{ $wvalue->id }}" style='width:50%; height:20px;'></td>
</tr>
@endforeach
  </tbody>
  </table>
</form>
@endguest
@stop
</div>
