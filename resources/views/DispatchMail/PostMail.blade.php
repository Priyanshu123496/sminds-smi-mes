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

<center><font size='5px'><b>Post Mail List</b></font><br><br>

<div class="userflex-container" style='float:right'>
<div>
<input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="OK">
</div>
</div>


      <br><br>

<div class="tableFixHead"  style='padding:0px'>
  <table  id='demo'  class="table table-bordered table-responsive" style='border:1px solid #ddd;' >
      <thead>

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th>
              Invoice No.
            </th>
        <th>
              Date
            </th>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th>
              Party Name
              </th>
      <th>
                    Size
                    </th>
      <th>
                        Composition
                          </th>

      <th>
            Quantity<br>(In Kg.)
                        </th>
      <th>Bundle
      </th>

      <th>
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
