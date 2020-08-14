@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- post dispatch mail -->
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

<form method="post" action="{{url('/Mail/PostMail')}}"  class="form" name="form" enctype="multipart/form-data">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">
-->
<div class="float-left">
<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <font size='5px'><b>Post Dispatch Mail</b></font>
        </div>

<div class="float-right">
    &nbsp;&nbsp;&nbsp;--><input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="OK">

</div>
<table class="table table-bordered" id='demo'>

    <thead class="bg-dark">

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Invoice No.
            </th>
        <th style="vertical-align: middle">
              Date
            </th>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Party Name
              </th>
      <th style="vertical-align: middle">
                    Size
                    </th>
      <th style="vertical-align: middle">
                        Composition
                          </th>

      <th style="vertical-align: middle">
            Quantity<br>(In Kg.)
                        </th>
      <th style="vertical-align: middle">Bundle
      </th>

      <th style="vertical-align: middle">
                  LR No.
      </th>

          </tr>
    </thead>
      </nav>
    <tbody>
<?php
if($flag == 1)
{
?>
@foreach($post_data as $final_data)
  <tr>
    <td style="vertical-align: middle" align="center">
      {{ $final_data->inv_no  }}
        </td>
      <td style="vertical-align: middle" align="center">{{date('d-m-Y',strtotime($final_data->date))}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->party_name}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->size}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->compo}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->quantity}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->total_bundle}}</td>
      <td style="vertical-align: middle" align="center"><input type='textbox' name='textid[]' id='textid[]'></td>
      <input type='hidden' name='hide[]' value="{{ $final_data->inv_no  }}">
  	  </tr>
  @endforeach
  <?php
}
 ?>
  </tbody>

</table>
</form>
@endguest
@stop
</div>
