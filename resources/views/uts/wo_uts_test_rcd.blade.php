@guest

@else
@extends('layouts.dashboard')

@section('section')
<!-- display all pending work order for uts record -->
<form method="post" action="{{action('uts_testController@wo_uts_rcd')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">
-->
<div class="float-right">
    <input type="submit"  name = 'submit' id="login-button" class="btn btn-primary" style="color: white" value='Submit'></button>
<!--
</div>

  <center><h2>UTS testing Record</h2></center>

  <hr/>

    </div>
  --><table class="table table-bordered" id='demo'>

      <thead class="bg-dark">
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              वर्क आर्डर न.
              </th>

          <th style="vertical-align: middle">
              पार्टी नाम
              </th>
          <th style="vertical-align: middle">
              बुकिंग
                </th>
          <th style="vertical-align: middle">
                रेश्यो
                </th>
          <th style="vertical-align: middle">
              फाइनल साइज
            </th>
          <th style="vertical-align: middle">
              सेमि फाइनल साइज
              </th>
          <th style="vertical-align: middle">
              क्वांटिटी(Kg)
            </th>
          <th style="vertical-align: middle">
                Show UTS Data
          </th>



      </tr>
      </thead>
        </nav>
      <tbody>

        @php
            $i=1;
            $quantity=0;
        @endphp

      @foreach($work_orders as $work_order)
        <tr>
        <td style="vertical-align: middle" align="center">{!! Form::label("id",($work_order->id) % 1000,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("party_name",$work_order->party_name,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("booking",$work_order->booking,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Composition",$work_order->Composition,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Size",$work_order->Size,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("semi_final",$work_order->semi_final,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("$work_order->Quantity",$work_order->Quantity,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">
          <input type="checkbox"  name= "chklisttest[]" id="chklisttest"  value= "{{
$work_order->id }} " style='width:50%; height:20px;' >
        </td>
        <?php

            $quantity = $quantity + $work_order->Quantity;
            ?>
    </tr>
        @endforeach
        <tr>
          <td style="vertical-align: middle" align="center">Total</td><td></td><td></td><td></td>
          <td></td><td></td><td style="vertical-align: middle" align="center"><?php echo $quantity; ?></td><td></td>
        </tr>
        </tbody>

    </table>
  </form>
@endguest
@stop
</div>
