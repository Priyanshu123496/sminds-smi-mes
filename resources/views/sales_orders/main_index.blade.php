@extends ('layouts.dashboard')
@section('section')
@guest
@else

<!-- This file is not used  -->
<?php
error_reporting(0);
?>
<form method="post" action="{{action('SalesController@mainindex')}}"  class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5%'><b>Main Sales Order &nbsp;&nbsp;</b></font></center><br>

  <div class="userflex-container">
      <div>
      <a onclick="printDiv();"
         class="btn btn-primary" >Print</a>
      </div>
      
      <div>
      <a href='{{url("/sales_order/main")}}' class="btn btn-primary" >Clear Selection</a>
      </div>

      <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Display'>
      </div>
     
      <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Combined List'>
      </div>
      
      <div>
      <button type="submit" id="login-button" class="btn btn-primary" >Submit</button>
      </div>
     
  </div>
</div>


<div class="tableFixHead" style='width:96%;margin:2%;padding:0px;'>
    <table class='table table-bordered' style='padding-left:0px;margin-left:0px' id="myTable">
      <thead>
       <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th><div style='width:60px;text-align:left;'>सेल्स आर्डर न.</div></th>
            <th><div style='width:70px;'>तारीख़</div></th>
            <th><div style='width: 175px;'>पार्टी नाम</div></th>
            <th><div style='width:50px;'>  रेश्यो</div></th>
            <th class='numericvalcol'><div style='width:60px;' >रेट</div></th>
            <th class='numericvalcol'><div>फाइनल साइज</div></th>
            <th class='numericvalcol'><div>सेमि फाइनल साइज</div></th>
            <th class='numericvalcol'><div  style='width:100px;'>टोटल आर्डर(Kg)</div></th>
            <th><div style='width:100px;'>नोट</div></th>
            <th><div style='width:50px;'>डिलीट</div></th>
           
        </tr>
        </thead>
         
        <tbody>
          <?php
          $year=date('Y');
           ?>

          <tr>
            <td style='padding:5px;'></td>
            <td style='margin-right:0px;'>
                    
                      <input class="form-control input-sm" id="searchdate"
                             value="{{ request()->session()->get('searchdate') }}"

                             placeholder="Search Date" name="searchdate"
                             type="date" id="searchdate" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31"  style='line-height:15px;padding:0px;margin-right:0px;font-size:10px;width:100px'/>
                     

            </td>
            <td>
              <input list='searchname' id="searchname1"  class="form-control input-sm" name="searchname" value="{{ $p_name }}" >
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

              <input  list='searchcompo' id="searchcompo1"  class="form-control input-sm" name="searchcompo" value="{{ $compo_name }}" style='width:50px;' >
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
            <td style='padding-right:0px' >

              <input list='searchsize' id="searchsize1" class="form-control input-sm" name="searchsize"  value="{{ $size_name }}" style='width:110px;'>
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
            <td></td><td></td>
          </tr>


          @php
              $i=1;
              $quantity=0;
              if(empty($sales_orders[0]))
              {
                @endphp
                <tr>    
                <td style="vertical-align: middle" align="center" colspan="13">

                      <h2><font color='RED'><b>No Data Found</b></font></h2>
                    </td>
                </tr>    
                @php
              }
          @endphp

          @foreach($sales_orders as $sales_order)
              <tr>
                  <td align="center">
                      <a class="btn btn-primary"  href="{{url('sales_order/mainupdate/'.$sales_order->id)}}">
                        {{ $sales_order->id  }} </a>
                      </td>

                  <td><div style='width:100px;padding-right:0px'>{!! Form::label("so_date",date('d-m-Y',strtotime($sales_order->so_date)),['id'=>'focus','readonly']) !!}</div></td>
                  <td><div style='width: 175px;'>{!! Form::label("name",$sales_order->name,['id'=>'focus','readonly']) !!}</div></td>
                  <td ><div style='width:50px;'>{!! Form::label("composition",$sales_order->composition,['id'=>'focus','readonly']) !!}</div></td>
                  <td class='numericvalcol'><div style='width:60px;' >{!! Form::label("rate",$sales_order->rate,['id'=>'focus','readonly']) !!}</div></td>
                  <td class='numericvalcol'><div>{!! Form::label("size",$sales_order->size,['id'=>'focus','readonly']) !!}</div></td>
                  <td><div>{!! Form::label("$sales_order->hardness",$sales_order->hardness,['id'=>'focus','readonly']) !!}</div></td>
                  <td class='numericvalcol'><div  style='width:100px;'>{!! Form::label("$sales_order->quantity",$sales_order->quantity,['id'=>'focus','readonly']) !!}</div></td>
                  <td><div style='width:80px;'>{!! Form::label("$sales_order->note",$sales_order->note,['id'=>'focus','readonly']) !!}</div></td>
                  <td align="center"><div style='width:70px;text-align:center'>
                      <input type='checkbox' name='chklistdel[]' id='chklistdel[]'  value= "{{
                  $sales_order->id }} " >
                  </div></td>

<?php
    $exp_compo = explode('|',$sales_order->composition);
    $exp_count = count($exp_compo);
    $exp_qty = explode('|',$sales_order->quantity);
    for($k=0 ;$k<$exp_count;$k++)
    {
      $quantity = $quantity + $exp_qty[$k];
    }


?>              </tr>
          @endforeach
          <tr>
            <td align='center'><font color='red'><b>Total</b></font></td><td></td><td></td><td></td><td></td>
            <td></td><td></td><td class='numericvalcol'><b><?php echo $quantity; ?></td>
            <td></td><td></td>
          </tr>
          </tbody>

      </table>
    </form>

<div id="DivIdToPrint" class="details" style="display:none">
  <table border='1' id='test' >

      <thead class="bg-dark" >
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order/main?field=id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  सेल्स आर्डर न.
              </a>
              {{request()->session()->get('field')=='id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order/main?field=so_date&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                तारीख़
              </a>
              {{request()->session()->get('field')=='so_date'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order/main?field=name&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                पार्टी नाम
              </a>
              {{request()->session()->get('field')=='name'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order/main?field=composition&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                रेश्यो
              </a>
              {{request()->session()->get('field')=='composition'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order/main?field=rate&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              रेट
              </a>
              {{request()->session()->get('field')=='rate'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order/main?field=size&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                फाइनल साइज
              </a>
              {{request()->session()->get('field')=='size'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order/main?field=hardness&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                सेमि फाइनल साइज
              </a>
              {{request()->session()->get('field')=='hardness'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sales_order/main?field=quantity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                टोटल आर्डर(Kg)
              </a>
              {{request()->session()->get('field')=='quantity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
      </tr>
      </thead>
        </nav>
      <tbody>

        @php
            $i=1;
            $quantity=0;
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
                <?php
                    $exp_compo = explode('|',$sales_order->composition);
                    $exp_count = count($exp_compo);
                    $exp_qty = explode('|',$sales_order->quantity);
                    for($k=0 ;$k<$exp_count;$k++)
                    {
                      $quantity = $quantity + $exp_qty[$k];
                    }


                ?>                  </tr>
                          @endforeach
                          <tr>
                            <td>Total</td><td></td><td></td><td></td><td></td><td></td>
                            <td></td><td></td><td><?php echo $quantity; ?></td>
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
