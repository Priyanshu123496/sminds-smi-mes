@extends ('layouts.dashboard')
@section('section')
@guest
@else
<!-- list of pending work order -->
<form method="post" action="{{action('work_orderController@index')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<div class="float-left">
    <a onclick="printDiv();"
       class="btn btn-primary" style="color: white">Print</a>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <a onclick="printDivqc();"
       class="btn btn-danger navbar-btn" style="color: white">QC</a>

<?php
if(!empty($work_orders[0]))
{
  ?>

      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Back'>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Combined List'></button>


  <?php
}
 ?>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <a onclick="printDivsf();"
       class="btn btn-success" style="color: white">અંદર આપેલ વર્ક ઓર્ડર</a>
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       <?php
       if(!empty($work_orders[0]))
       {
         ?>
            <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value=' Submit ( OK )'>

        <?php
        }
          ?>
</div>
    </div>
  <table class="table table-bordered " id='demo'>

      <thead class="bg-dark">
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle">
              सेल्स आर्डर न.
              </th>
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
              रेट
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
              डिस्पैच(Kgs)
                </th>

          <th width="130px" style="vertical-align: middle">डिस्पैच</th>
          <th width="130px" style="vertical-align: middle">डिलीट</th>

      </tr>
      </thead>
        </nav>
      <tbody>

        @php
            $i=0;
            $quantity=0;
            if(empty($work_orders[0]))
            {
              @endphp
              <tr>
                <td style="vertical-align: middle" align="center" colspan="12"><font color='RED'><h2><b>No Data Found</b></h2></font></td>
                <tr>
              @php

            }

        @endphp

      @foreach($work_orders as $work_order)

        <tr>
        <td style="vertical-align: middle" align="center">{!! Form::label("so_id",$work_order->so_id,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("id",($work_order->id) % 1000,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("party_name",$work_order->party_name,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("booking",$work_order->booking,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Composition",$work_order->Composition,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("rate",$work_order->rate,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Size",$work_order->Size,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("semi_final",$work_order->semi_final,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("$work_order->Quantity",$work_order->Quantity,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::number("text_id[]",$work_order->wo_dispatched,["class"=>"form-control1".($errors->has('person_name')?" is-invalid":""),'id'=>'focus','readonly','style'=>'width:70px']) !!}
          {!! Form::hidden("hide[]",$work_order->id,['id'=>'focus','readonly']) !!}
        </td>
<input type="hidden" id="flag" name="flag" style="width:60%" value='0'>
        <td style="vertical-align: middle" align="center">
          <input type="checkbox"  name= "chklistitem[]" id="chklistitem"  value= "{{
$work_order->id }} " style='width:50%; height:20px;' >
        </td>
        <td style="vertical-align: middle" align="center">
            <input type='checkbox' name='chklistdel[]' id='chklistdel[]'  value= "{{
$work_order->id }} " style='width:50%; height:20px;'>
        </td>
        <?php

            $quantity = $quantity + $work_order->Quantity;

            ?>
    </tr>
    @php
    $i=$i+1;
   @endphp
        @endforeach
        <tr>
          <td style="vertical-align: middle" align="center">Total</td><td style="vertical-align: middle" align="center"><?php echo $i;?></td><td></td><td></td><td></td><td></td>
          <td></td><td></td><td style="vertical-align: middle" align="center"><?php echo $quantity; ?></td><td></td><td></td>
          <td></td>
        </tr>
        </tbody>

    </table>
  </form>

<div id="DivIdToPrint" class="details" style="display:none">
<table border='1' id='test' >


      <thead class="bg-dark" style="color: white">
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=so_id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  सेल्स आर्डर न.
              </a>
              {{request()->session()->get('field')=='so_id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                वर्क आर्डर न.
              </a>
              {{request()->session()->get('field')=='id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=party_name&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                पार्टी नाम
              </a>
              {{request()->session()->get('field')=='party_name'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=booking&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                बुकिंग
              </a>
              {{request()->session()->get('field')=='booking'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Composition&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                रेश्यो
              </a>
              {{request()->session()->get('field')=='Composition'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=rate&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              रेट
              </a>
              {{request()->session()->get('field')=='rate'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Size&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                फाइनल साइज
              </a>
              {{request()->session()->get('field')=='Size'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=semi_final&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                सेमि फाइनल साइज
              </a>
              {{request()->session()->get('field')=='semi_final'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Quantity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                क्वांटिटी(Kg)
              </a>
              {{request()->session()->get('field')=='Quantity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=wo_dispatched&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              Note
              </a>
              {{request()->session()->get('field')=='wo_dispatched'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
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
        <td style="vertical-align: middle" align="center">{!! Form::label("so_id",$work_order->so_id,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("id",($work_order->id) % 1000,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("party_name",$work_order->party_name,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("booking",$work_order->booking,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Composition",$work_order->Composition,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("rate",$work_order->rate,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Size",$work_order->Size,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("semi_final",$work_order->semi_final,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("$work_order->Quantity",$work_order->Quantity,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("$work_order->note",$work_order->note,['id'=>'focus','readonly']) !!}</td>
        <?php

            $quantity = $quantity + $work_order->Quantity;
            ?>
            </tr>
        @endforeach
        <tr>
          <td style="vertical-align: middle" align="center">Total</td><td></td><td></td><td></td><td></td><td></td>
          <td></td><td></td><td style="vertical-align: middle" align="center"><?php echo $quantity; ?></td><td></td>
        </tr>
        </tbody>

    </table>


</div>
<div id="qcDivIdToPrint" class="details" style="display:none">
<table border='1' id='test' >


      <thead class="bg-dark" style="color: white">
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                વર્ક ઓર્ડર ન.
              </a>
              {{request()->session()->get('field')=='id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=party_name&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                પાર્ટી નામ
              </a>
              {{request()->session()->get('field')=='party_name'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=booking&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              Booking
              </a>
              {{request()->session()->get('field')=='booking'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Composition&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              રેશિયો
              </a>
              {{request()->session()->get('field')=='Composition'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Size&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                ફાઇનલ સાઈઝ
              </a>
              {{request()->session()->get('field')=='Size'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=semi_final&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                સેમી ફાઇનલ સાઈઝ
              </a>
              {{request()->session()->get('field')=='semi_final'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Quantity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                ટોટલ (Kg)
              </a>
              {{request()->session()->get('field')=='Quantity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Quantity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              UTS મીનીમમ
              </a>
              {{request()->session()->get('field')=='Quantity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Quantity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              UTS મેક્ઝીમમ
              </a>
              {{request()->session()->get('field')=='Quantity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Quantity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              Elog. મીનીમમ
              </a>
              {{request()->session()->get('field')=='Quantity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Quantity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                Elog. મેક્ઝીમમ
              </a>
              {{request()->session()->get('field')=='Quantity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

      </tr>
      </thead>
        </nav>
      <tbody>

        @php
            $i=1;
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
        <td style="vertical-align: middle" align="center">{!! Form::label("$work_order->min_uts",$work_order->min_uts,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("$work_order->max_uts",$work_order->max_uts,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("$work_order->min_elog",$work_order->min_elog,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("$work_order->max_elog",$work_order->max_elog,['id'=>'focus','readonly']) !!}</td>

        @endforeach
        </tbody>

    </table>


</div>
<div id="sfDivIdToPrint" class="details" style="display:none">
<table border='1' id='test' >


      <thead class="bg-dark" style="color: white">
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->

          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                વર્ક ઓર્ડર ન.
              </a>
              {{request()->session()->get('field')=='id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=party_name&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              રેશિયો
              </a>
              {{request()->session()->get('field')=='party_name'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=booking&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              ફાઇનલ સાઈઝ
              </a>
              {{request()->session()->get('field')=='booking'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Composition&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              સેમી ફાઇનલ સાઈઝ
              </a>
              {{request()->session()->get('field')=='Composition'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=rate&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              ટોટલ (Kg)
              </a>
              {{request()->session()->get('field')=='rate'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Size&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              પ્રાયોરિટી&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              </a>
              {{request()->session()->get('field')=='Size'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=semi_final&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              Note&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              </a>
              {{request()->session()->get('field')=='semi_final'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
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
        <td style="vertical-align: middle" align="center">{!! Form::label("Composition",$work_order->Composition,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Size",$work_order->Size,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("semi_final",$work_order->semi_final,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("$work_order->Quantity",$work_order->Quantity,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center"></td>
        <td style="vertical-align: middle" align="center"></td>
        <?php

            $quantity = $quantity + $work_order->Quantity;
            ?>
            </tr>
        @endforeach
        <tr>
          <td style="vertical-align: middle" align="center">Total</td><td></td><td></td><td>
          <td style="vertical-align: middle" align="center"><?php echo $quantity; ?></td><td></td><td></td>
        </tr>
        </tbody>

    </table>


</div>
    <nav>
        <ul class="pagination justify-content-end">
            {{$work_orders->links('vendor.pagination.bootstrap-4')}}
        </ul>
    </nav>
@endguest
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
</div>
<script>
function printDiv()
{

var divToPrint=document.getElementById('DivIdToPrint');

var newWin=window.open('','Print-Window');

newWin.document.open();

newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

newWin.document.close();

setTimeout(function(){newWin.close();},10);

}
</script>
<script>
function printDivsf()
{

  var divToPrint=document.getElementById('sfDivIdToPrint');

  var newWin=window.open('','Print-Window');

  newWin.document.open();

  newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

  newWin.document.close();

  setTimeout(function(){newWin.close();},10);

}
</script>
<script>
  function printDivqc()
  {

    var divToPrint=document.getElementById('qcDivIdToPrint');

    var newWin=window.open('','Print-Window');

    newWin.document.open();

    newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

    newWin.document.close();

    setTimeout(function(){newWin.close();},10);

  }
  </script>
