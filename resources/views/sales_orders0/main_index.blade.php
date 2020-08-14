@extends ('layouts.dashboard')
@section('section')
@guest
@else
<style>
 td {
   border:solid 1px #fab;
    width:100px;
   word-wrap:break-word;
 }
</style>
<!-- This file is not used  -->
<?php
error_reporting(0);
?>
<form method="post" action="{{action('SalesController@index')}}"  class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">


  <div class="float-left">
      <a onclick="printDiv();"
         class="btn btn-primary" style="color: white">Print</a>

      <a href="{{url('sales_order/create')}}"
         class="btn btn-primary">New Sales Order</a>

    <a href='{{url("/sales_order")}}'><input type="button" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Clear Selection'></a>

      <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Display'>

      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Combined List'>
  <button type="submit" id="login-button" class="btn btn-primary" style="color: white">Submit</button>
  </div>
</div>
  <div class="table-responsive">
    <table class="table table-bordered d"  id="myTable">
      <thead>

      <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
                सेल्स आर्डर न.
              </th>
            <th style="vertical-align: middle">
                  तारीख़
                </th>
            <th style="vertical-align: middle">
                  पार्टी नाम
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
                  टोटल आर्डर(Kg)
              </th>
            <th style="vertical-align: middle">
                टोटल डिस्पैच
              </th>
            <th style="vertical-align: middle">
                  पेंडिंग आर्डर
                </th>
            <th style="vertical-align: middle">
                  वर्क आर्डर आपेल
                </th>
            <th style="vertical-align: middle">
                  वर्क आर्डर बाकी
              </th>
            <!--<th style="vertical-align: middle">
                न्यू वर्क आर्डर
              </th>-->
            <th style="vertical-align: middle">
                नोट
                </th>
            <!--
            <th width="130px" style="vertical-align: middle">डिस्पैच</th>
            <th width="130px" style="vertical-align: middle">डिलीट</th>
          -->
        </tr>
        </thead>
          </nav>
        <tbody>
          <?php
          $year=date('Y');
           ?>

          <tr>
            <td></td>
            <td>

                      <input class="form-control" id="searchdate"
                             value="{{ request()->session()->get('searchdate') }}"

                             placeholder="Search Date" name="searchdate"
                             type="date" id="searchdate" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31" style='width:100px'/>

            </td>
            <td>
              <input list='searchname' id="searchname1"  class="form-control" name="searchname" value="{{ $p_name }}"  style="width:70px">
              <datalist id='searchname' name='searchname'>

                <?php

                  foreach ($sundry_data as $key => $value)
                  {
                    echo "<option value='".$sundry_data[$key]->name."' >".$sundry_data[$key]->name."</option>";
                  }

                  ?>
                </datalist>


            </td>

            <td>

              <input  list='searchcompo' id="searchcompo1"  class="form-control" name="searchcompo" value="{{ $compo_name }}" style="width:70px">
              <datalist id='searchcompo' name='searchcompo'>
                  <?php

                  foreach ($compo_data as $key => $value)
                  {
                    echo "<option value='".$compo_data[$key]->composition."' >".$compo_data[$key]->composition."</option>";
                  }

                  ?>
                </datalist>
            </td>
            <td></td>
            <td>

              <input list='searchsize' id="searchsize1" class="form-control" name="searchsize"  value="{{ $size_name }}" style="width:70px">
              <datalist id='searchsize' name='searchsize'>
                    <?php

                  foreach ($size_data as $key => $value)
                  {
                    echo "<option value='".$size_data[$key]->size."' >".$size_data[$key]->size."</option>";
                  }

                  ?>
                </datalist>

            </td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>


          </tr>
          @php
              $i=1;
              $quantity=0;
              $Total_dispatched=0;
              $Pending_order=0;
              $work_order_qauntity=0;
              $work_order_pending_to_dispatch=0;
              if(empty($sales_orders[0]))
              {
                @endphp
                <td style="vertical-align: middle" align="center" colspan="13">

                      <h2><font color='RED'><b>No Data Found</b></font></h2>
                    </td>
                @php
              }
          @endphp

          @foreach($sales_orders as $sales_order)
              <tr>
                  @php
                if($sales_order->Total_dispatched == '0')
                  {
                  @endphp


                  <td style="vertical-align: middle" align="center">
                      <a class="btn btn-primary btn-sm"  href="{{url('sales_order/update/'.$sales_order->id)}}">
                        {{ $sales_order->id  }} </a>
                      </td>
                    @php
                  }

                  else
                  {
                @endphp
                <td style="vertical-align: middle" align="center">{!! Form::label("id",$sales_order->id,["class"=>"form-control btn-sm",'id'=>'focus','readonly']) !!}</td>

                  @php
                  }
                  @endphp
                          <td style="vertical-align: middle" align="center">{!! Form::label("so_date",date('d-m-Y',strtotime($sales_order->so_date)),['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("name",$sales_order->name,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("composition",$sales_order->composition,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("rate",$sales_order->rate,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("size",$sales_order->size,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("hardness",$sales_order->hardness,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("$sales_order->quantity",$sales_order->quantity,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("$sales_order->Total_dispatched",$sales_order->Total_dispatched,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("$sales_order->Pending_order",$sales_order->Pending_order,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("$sales_order->work_order_qauntity",$sales_order->work_order_qauntity,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("$sales_order->work_order_pending_to_dispatch",$sales_order->work_order_pending_to_dispatch,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">{!! Form::label("$sales_order->note",$sales_order->note,['id'=>'focus','readonly']) !!}</td>

<?php
    $exp_compo = explode('|',$sales_order->composition);
    $exp_count = count($exp_compo);
    $exp_qty = explode('|',$sales_order->quantity);
    $exp_totdis =explode('|',$sales_order->Total_dispatched);
    $exp_pending_order = explode('|',$sales_order->Pending_order);
    $exp_wo_qty = explode('|',$sales_order->work_order_qauntity);
    $exp_wo_pen_qty = explode('|',$sales_order->work_order_pending_to_dispatch);
    for($k=0 ;$k<$exp_count;$k++)
    {
      $quantity = $quantity + $exp_qty[$k];
      $Total_dispatched=$Total_dispatched + $exp_totdis[$k];
      $Pending_order=$Pending_order + $exp_pending_order[$k];
      $work_order_qauntity=$work_order_qauntity + $exp_wo_qty[$k];
      $work_order_pending_to_dispatch=$work_order_pending_to_dispatch + $exp_wo_pen_qty[$k];
    }


?>              </tr>
          @endforeach
          <tr>
            <td align='center'><font color='red'><b>Total</b></font></td><td></td><td></td><td></td><td></td>
            <td></td><td></td><td align='center'><b><?php echo $quantity; ?></td><td align='center'><b><?php echo $Total_dispatched; ?></td><td align='center'><b><?php echo $Pending_order; ?></td>
            <td align='center'><b><?php echo $work_order_qauntity; ?></td><td align='center'><b><?php echo $work_order_pending_to_dispatch; ?></td>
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
              <a href="javascript:ajaxLoad('{{url('sales_order?field=id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  सेल्स आर्डर न.
              </a>
              {{request()->session()->get('field')=='id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=so_date&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                तारीख़
              </a>
              {{request()->session()->get('field')=='so_date'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=name&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                पार्टी नाम
              </a>
              {{request()->session()->get('field')=='name'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=composition&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                रेश्यो
              </a>
              {{request()->session()->get('field')=='composition'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=rate&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              रेट
              </a>
              {{request()->session()->get('field')=='rate'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=size&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                फाइनल साइज
              </a>
              {{request()->session()->get('field')=='size'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=hardness&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                सेमि फाइनल साइज
              </a>
              {{request()->session()->get('field')=='hardness'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=quantity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                टोटल आर्डर(Kg)
              </a>
              {{request()->session()->get('field')=='quantity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=Total_dispatched&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                टोटल डिस्पैच
              </a>
              {{request()->session()->get('field')=='Total_dispatched'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=Pending_order&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                पेंडिंग आर्डर
              </a>
              {{request()->session()->get('field')=='Pending_order'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=work_order_qauntity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              वर्क आर्डर आपेल
              </a>
              {{request()->session()->get('field')=='work_order_qauntity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order?field=work_order_pending_to_dispatch&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                वर्क आर्डर बाकी
              </a>
              {{request()->session()->get('field')=='work_order_pending_to_dispatch'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

      </tr>
      </thead>
        </nav>
      <tbody>

        @php
            $i=1;
            $quantity=0;
            $Total_dispatched=0;
            $Pending_order=0;
            $work_order_qauntity=0;
            $work_order_pending_to_dispatch=0;
        @endphp

        @foreach($sales_orders as $sales_order)
            <tr>

                    <td style="vertical-align: middle">{{$sales_order->id}}</td>

                <td style="vertical-align: middle">{{$sales_order->so_date}}</td>
                <td style="vertical-align: middle">{{$sales_order->name}}</td>
                <td style="vertical-align: middle">{{$sales_order->composition}}</td>
                <td style="vertical-align: middle">{{$sales_order->rate}}</td>
                <td style="vertical-align: middle">{{$sales_order->size}}</td>
                <td style="vertical-align: middle">{{$sales_order->hardness}}</td>
                <td style="vertical-align: middle">{{$sales_order->quantity}}</td>
                <td style="vertical-align: middle">{{$sales_order->Total_dispatched}}</td>
                <td style="vertical-align: middle">{{$sales_order->Pending_order}}</td>
                <td style="vertical-align: middle">{{$sales_order->work_order_qauntity}}</td>
                <td style="vertical-align: middle">{{$sales_order->work_order_pending_to_dispatch}}</td>
                <?php
                    $exp_compo = explode('|',$sales_order->composition);
                    $exp_count = count($exp_compo);
                    $exp_qty = explode('|',$sales_order->quantity);
                    $exp_totdis =explode('|',$sales_order->Total_dispatched);
                    $exp_pending_order = explode('|',$sales_order->Pending_order);
                    $exp_wo_qty = explode('|',$sales_order->work_order_qauntity);
                    $exp_wo_pen_qty = explode('|',$sales_order->work_order_pending_to_dispatch);
                    for($k=0 ;$k<$exp_count;$k++)
                    {
                      $quantity = $quantity + $exp_qty[$k];
                      $Total_dispatched=$Total_dispatched + $exp_totdis[$k];
                      $Pending_order=$Pending_order + $exp_pending_order[$k];
                      $work_order_qauntity=$work_order_qauntity + $exp_wo_qty[$k];
                      $work_order_pending_to_dispatch=$work_order_pending_to_dispatch + $exp_wo_pen_qty[$k];
                    }


                ?>                  </tr>
                          @endforeach
                          <tr>
                            <td>Total</td><td></td><td></td><td></td><td></td><td></td>
                            <td></td><td></td><td><?php echo $quantity; ?></td><td><?php echo $Total_dispatched; ?></td><td><?php echo $Pending_order; ?></td>
                            <td><?php echo $work_order_qauntity; ?></td><td><?php echo $work_order_pending_to_dispatch; ?></td>
                          </tr>
        </tbody>

    </table>


</div>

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
