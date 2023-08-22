@guest

@else
@extends('layouts.dashboard')

@section('section')

<!-- display all pending work order for uts record -->
<form method="post" action="{{action('uts_testController@wo_uts_rcd')}}" class="form form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
 <font size='5px'><b>UTS Testing List</b></font><br><br>
</center>


<div class="userflex-container" style='float:right' >
    <div> 
        <input type="submit"  name = 'submit' id="login-button" class="btn btn-primary"  value='Submit'/>
     </div>
      
</div>  

<br>

<div class="tableFixHead" style='overflow-x:scroll;margin:0.5%;padding:0px;'>
    <table  class='table table-bordered table-condensed' style='padding:0px;margin-left:0px;word-wrap:break-word;border:1px solid #ccc;vertical-align:top;' id='potable'>
       <thead>
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle;width:100px;">
              वर्क आर्डर न.
              </th>

          <th style="vertical-align: middle;width:100px;">
              पार्टी नाम
              </th>
          <th style="vertical-align: middle;width:100px;">
              बुकिंग
                </th>
          <th style="vertical-align: middle;width:100px;">
                रेश्यो
                </th>
          <th style="vertical-align: middle;width:100px;">
              फाइनल साइज
            </th>
          <th style="vertical-align: middle;width:100px;">
              सेमि फाइनल साइज
              </th>
          <th style="vertical-align: middle;width:100px;">
              क्वांटिटी(Kg)
            </th>
          <th style="vertical-align: middle;width:100px;">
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
        <td style="vertical-align: middle; word-wrap:break-word;" align="center">{!! Form::label("id",($work_order->id) % 1000,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle; word-wrap:break-word;" align="center">{!! Form::label("party_name",$work_order->party_name,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle; word-wrap:break-word;" align="center">{!! Form::label("booking",$work_order->booking,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle; word-wrap:break-word;" align="center">{!! Form::label("Composition",$work_order->Composition,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle; word-wrap:break-word;" align="center">{!! Form::label("Size",$work_order->Size,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle; word-wrap:break-word;" align="center">{!! Form::label("semi_final",$work_order->semi_final,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle; word-wrap:break-word;" align="center">{!! Form::label("$work_order->Quantity",$work_order->Quantity,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle; word-wrap:break-word;" align="center">
          <input type="checkbox"  name= "chklisttest[]" id="chklisttest"  value= "{{
$work_order->id }} ">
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
          </div>
  </form>
@endguest
@stop
</div>
