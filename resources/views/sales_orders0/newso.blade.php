@extends ('layouts.dashboard')
@section('section')
<!--Sales order insert and update-->
<form method="post" class="form" onsubmit="consolidate()">
  <input type="hidden"  name="_token" value="{{ csrf_token() }}">
  <div class="modal fade" id="modalForm" tabindex="-1" role="dialog" data-backdrop="static">
      <div class="modal-dialog" role="document">
          <div class="modal-content" id="modal_content"></div>
      </div>
  </div>
<?php
error_reporting(0);/*for disable all the errors*/
?>
<script>
var partyarray=<?php echo $p_name;?>;
</script>
    <h4>{{isset($sales_order)?'Edit':'New'}} Sales Order details</h4>
  <div class="col-sm-12 ">
  <div class="row">

      <div class="col-lg-6">
        <!-- For order number -->
            <div class="form-group">
                      Order No : @if(isset($sales_order))  <!-- For Update -->
                      <input  type='text' id="orderno" name='orderno' value='{{$sales_order->id}}' disabled>
                      @else  <!-- For Insert -->
                      <input  type='text' id="orderno" name='orderno' value='' disabled>
                      @endif

               </div>

               <!-- For BillingTo -->
              <div class="form-group">
                  <label>Billing To:</label>
                  <input onfocus="this.select();"  list="billing" class="billing" name="billing" id="billing1" value="{{$sales_order->name}}" style="width:70%" onfocusout='validateparty(this)' autofocus>
                  <datalist id="billing" name="billing">
                  <?php
                      foreach ($p_name as $key => $value)
                      {
                        $party = htmlspecialchars($p_name[$key]->party_name);
                        echo "<option value=' $party ' > $party </option>";
                      }
                      ?>
                  </datalist>
              </div>
      </div>

      <div class="col-lg-6">
        <!-- For Date -->
                <div class="form-group">
                      Date :@if(isset($sales_order))<!-- For update -->
                      <input   type='date' id="odate" name='odate' value='{{ $sales_order->so_date}}'  style="height:25px" >
                      @else<!-- For insert -->
                      <input   type='date' id="odate" name='odate' value='{{ today()->format('Y-m-d')}}'  style="height:25px">
                      @endif
                  </div>
                    <!-- For Shipping To -->
                  <div class="form-group">
                      <label>Shipping To:</label>
                      <?php
                      if(isset($sales_order))
                      {
                        $shipping = $sales_order->shippingto;

                      }
                      else
                      {
                        $shipping = '';
                      }
                      ?>
                      <input onfocus="this.select();"  list="shipping" name="shipping" id="shipping1" value='{{$shipping}}' style="width:70%" onfocusout="validateshippingparty(this)">
                      <datalist id="shipping" name="shipping">
                      <?php
                          foreach ($p_name as $key => $value)
                          {
                            echo "<option value='".$p_name[$key]->party_name."' >".$p_name[$key]->party_name."</option>";
                          }
                          ?>
                      </datalist>
                  </div>
      </div>
  </div>
    <!-- Row Insert Design -->
  <div class="row table-responsive">
      <table class="table table-bordered"  id="myTable" name='myTable'>
        <thead>
          <tr>
            <th style="width:8%">Composition</th>
            <th style="width:8%">Size</th>
            <th style="width:8%">SemiFinalSize</th>
            <th style="width:8%">Quantity</th>
            <th style="width:8%">Rate</th>
            <th style="width:8%">Sub Total</th>
            @if(isset($sales_order))
            @else
              <th style="width:2%"><input type="button"class="form-control btn btn-success btn-xs" id="btnAdd"  onClick="insertRow()" value="+"></input></th>
            @endif
          </tr>
        </thead>
        <tbody>
            <!-- For Update loading current data-->
          <?php
          if(isset($sales_order))
          {
            $exp_compo = explode('|',$sales_order->composition);
            $exp_count = count($exp_compo);
            //print_r($exp_count);
            $exp_size = explode('|',$sales_order->size);
            $exp_semisize = explode('|',$sales_order->hardness);
            $exp_qty = explode('|',$sales_order->quantity);
            $exp_rate = explode('|',$sales_order->rate);
            $final_tot = 0;
            for($k=0 ;$k<$exp_count;$k++)
            {
              $index = $k+1;
              ?>
              <tr class='success'>
                <td>
                  <input onfocus="this.select();"  list="compo<?php echo$index;?>" class="composition" name="compo<?php echo$index;?>" id="model_code<?php echo$index;?>" value="{{$exp_compo[$k]}}" style="width:100%" onchange="fun_price(this);" onfocusout='validcompo(this)' required>
                  <datalist id="compo<?php echo$index;?>" name="compo<?php echo$index;?>">

                <?php
                      for($m=0; $m<count($composition); $m++)
                      {
                        echo "<option value=".$composition[$m]->compo_name.">".$composition[$m]->compo_name."</option>";
                      }

                    ?>
          </datalist>
            </td>
            <td>
              <input onfocus="this.select();"  list="size<?php echo$index;?>" class="size" name="size<?php echo$index;?>" id="model_size<?php echo$index;?>" value="{{$exp_size[$k]}}" style="width:100%" onchange="fun_price(this);" onfocusout='validsize(this)' required>
              <datalist id="size<?php echo$index;?>" name="size<?php echo$index;?>">

            <?php
                  for($m=0; $m<count($size_list); $m++)
                  {
                    echo "<option value=".$size_list[$m]->size_mm.">".$size_list[$m]->size_mm."</option>";
                    echo "<option value=".$size_list[$m]->size_mmw.">".$size_list[$m]->size_mmw."</option>";
                    echo "<option value=".$size_list[$m]->size_th.">".$size_list[$m]->size_th."</option>";
                    echo "<option value=".$size_list[$m]->size_thw.">".$size_list[$m]->size_thw."</option>";
                  }

                ?>
      </datalist>

            </td>
            <td>
              <input type='text' class='semifinalsize' name='semifinalsize<?php echo$index;?>'id='semifinalsize<?php echo$index;?>' style='width:70%'onfocus='this.select();'value="{{$exp_semisize[$k]}}"  required/>
            </td>
            <td>
              <input onfocus='this.select();'type='text' onkeypress='return isNumber(event)'  step='0.001' name='quantity<?php echo$index;?>' id='quantity<?php echo$index;?>' value="{{$exp_qty[$k]}}" class='quantity' style='width:70%' onchange='basic_amt(this);' required/>
            </td>
            <td>
              <input type='text' class='rate' name='rate<?php echo$index;?>' id='rate<?php echo$index;?>' style='width:70%' onchange='basic_amt(this);' value="{{$exp_rate[$k]}}" onkeypress='return isNumber(event)' required/>
           </td>
           <td>
             <input type="text" name='basamt<?php echo$index;?>' id='basamt<?php echo$index;?>'class='basamt' value="{{$exp_rate[$k] * $exp_qty[$k]}}" step='0.001'style='width:70%' disabled>
           </td>

             <input type='hidden' class='post_row_count' id='post_row_count' name='post_row_count' value='{{$exp_count}}'>

         </tr>
         <?php
         $final_tot = $final_tot + ($exp_rate[$k] * $exp_qty[$k]);
            }
          }
        ?>
          @php
          $sub_tot = 0;
          @endphp
        </tbody>
          <!-- complete loading function -->
      </table>
        </div>
        <center>
        <div class="row">
        <!--  <b>Subtotal::</b><input type="number" step='0.001'  class="subtot" name="subtot" id="subtot" style="width:10%" disabled/>
        -->
          <!-- For final total -->
        <b>Finaltotal::</b><input type="number" step='0.001'  class="finaltot" name="finaltot" id="finaltot"  style="width:10%" value="{{$final_tot}}" disabled />
<input type="hidden" class='party_flag' id='party_flag' name='party_flag' value=''>  <!-- error handling for partyname -->
        </div>
      </center>
    <div class="Row">
    <h3><b>*Terms And Conditions</b></h3>
    <font color='red'>* Mandatory Fields</font>
    <div class="form-group">
      <ul >
    <table>
      <tr style='font-size:15px'>
        <td>
          <label > 1) Packing Charges   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </label>

          @if($sales_order->packcharge == '2%')
          <label class="radio-inline">
              <input type="radio" name="packcharge" id="twop" value="2%" checked onclick='fun_packcharge(this)'><b>2%</b>
          </label>
          @else
          <label class="radio-inline">
              <input type="radio" name="packcharge" id="twop" value="2%"  onclick='fun_packcharge(this)'><b>2%</b>
          </label>
          @endif
          @if($sales_order->packcharge == 'Actual')
          <label class="radio-inline">
              <input type="radio" name="packcharge" id="Actual"  onclick='fun_packcharge(this)' value='Actual' checked><b>Actual</b>
          </label>
          @else
          <label class="radio-inline">
              <input type="radio" name="packcharge" id="Actual" value='Actual' onclick='fun_packcharge(this)'><b>Actual</b>
          </label>
          @endif
          @if($sales_order->packcharge == 'Nill')
          <label class="radio-inline">
              <input type="radio" name="packcharge" id="Nill" value="Nill" onclick='fun_packcharge(this)' checked><b>Nill</b>
          </label>
          @else
          <label class="radio-inline">
              <input type="radio" name="packcharge" id="Nill" value="Nill" onclick='fun_packcharge(this)' checked><b>Nill</b>
          </label>
          @endif
          <label>
              <input type ='number' style="display:none;width:40%" id='actualpackcharge' name='actualpackcharge' value='0' required>
        </label>
        </td>
      </tr>

      <tr style='font-size:15px'>

        <td>
          <label><br>2) Mode Of Payment(In Days) : </label>
          <label class="radio-inline">
            @if($sales_order->mop == 'cash')
            <input type="radio" name="modep" id="casdis" value="cash" checked><b>Cash</b>
            @else
            <input type="radio" name="modep" id="casdis" value="cash"><b>Cash</b>
            @endif
          </label>
          <label class="radio-inline">
              @if($sales_order->mop == '15')
                  <input type="radio" name="modep" id="fifteen" value="15" onclick='distxt(this)' checked><b>15</b>
              @else
                  <input type="radio" name="modep" id="fifteen" value="15" onclick='distxt(this)' ><b>15</b>
              @endif

          </label>
          <label class="radio-inline">
            @if($sales_order->mop == '30')
             <input type="radio" name="modep" id="thirty" value='30' onclick='distxt(this)' checked><b>30</b>
            @else
            <input type="radio" name="modep" id="thirty" value='30' onclick='distxt(this)'><b>30</b>
            @endif
          </label>
          <label class="radio-inline">
            @if($sales_order->mop == '60')
            <input type="radio" name="modep" id="sixty" value="60" onclick='distxt(this)' checked><b>60</b>
            @else
            <input type="radio" name="modep" id="sixty" value="60" onclick='distxt(this)'><b>60</b>
            @endif
          </label>
          <label class="radio-inline">
            @if($sales_order->mop == '90')
              <input type="radio" name="modep" id="ninty" value="90" onclick='distxt(this)' checked><b>90</b>
            @else
              <input type="radio" name="modep" id="ninty" value="90" onclick='distxt(this)'><b>90</b>
            @endif
          </label>
          <label class="radio-inline">
              @if($sales_order->mop == 'Againproforma')
                  <input type="radio" name="modep" id="Againproforma" value="Againproforma" onclick='distxt(this)' checked><b>Against Proforma</b>
              @else
                  <input type="radio" name="modep" id="Againproforma" value="Againproforma" onclick='distxt(this)' checked ><b>Against Proforma</b>
              @endif

          </label>
          <label class="radio-inline">
              @if($sales_order->mop == 'Advance')
                  <input type="radio" name="modep" id="Advance" class='Advance' value="Advance" onclick='distxt(this)' checked><b>Advance(%)</b>
              @else
                  <input type="radio" name="modep" id="Advance" class='Advance' value="Advance" onclick='distxt(this)' ><b>Advance(%)</b>
              @endif
            </label>
            <label>
                <input type ='number' style="display:none;width:30%" class='adtxt' id='adtxt' name='adtxt' value='0' required>
          </label>
        </td>
        <td>
        </td>
      </tr>
      <tr style='font-size:15px'>
        <td>
          <label><br>
            3) Order Ref &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </label>
          <label class="radio-inline">
          @if($sales_order->orderref == 'PO')
          <input type="radio" name="orderref" id="po" value="PO" checked ><b>PO</b>
          @else
          <input type="radio" name="orderref" id="po" value="PO" ><b>PO</b>
          @endif
          </label>
          <label class="radio-inline">
            @if($sales_order->orderref == 'Verbal')
              <input type="radio" name="orderref" id="verbal" value='Verbal' checked><b>Verbal</b>
          @else
                <input type="radio" name="orderref" id="verbal" value='Verbal' checked><b>Verbal</b>
          @endif
          </label>
          <label class="radio-inline">
            @if($sales_order->orderref == 'Telephone')
            <input type="radio" name="orderref" id="tele" value="Telephone" checked><b>Telephone</b>
          @else
          <input type="radio" name="orderref" id="tele" value="Telephone"><b>Telephone</b>

          @endif
          </label>
          <label class="radio-inline">
            @if($sales_order->orderref == 'WhatsApp')
              <input type="radio" name="orderref" id="whatsapp" value="WhatsApp" checked><b>WhatsApp</b>
            @else
              <input type="radio" name="orderref" id="whatsapp" value="WhatsApp"><b>WhatsApp</b>
            @endif
          </label>
          <label class="radio-inline">
           @if($sales_order->orderref == 'Mail')
            <input type="radio" name="orderref" id="mail" value="Mail"><b>Mail</b>
          @else
            <input type="radio" name="orderref" id="mail" value="Mail"><b>Mail</b>
          @endif
          </label>
          <label>
            <input type="Text" name="person" id="person" value='{{ $so_data[0]->orefperson }}' placeholder="Description">
          </label>
        </td>
      </tr>
      <tr style='font-size:15px'>
        <td>
          <div class="form-group">
              <label><br>4) Freight Charges&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;</label><input type="number" step='0.001' name="fcharge" id="fcharge" value='{{ $sales_order->paid }}'>
            </div>
        </td>
      </tr>
      <!--<tr style='font-size:15px'>
        <td>
          <div class="form-group">
              <label>7) Fumigation Charges*&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;</label><input type="number" step='0.001' name="fumicharge" id="fumicharge" value='{{ $so_data[0]->fumi_charge }}' required>
            </div>
        </td>
      </tr>-->
      <tr style='font-size:15px'>
        <td>
          <div class="form-group">
              <label>5)  Booking*&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</label>   <input  type='text' id="destination" name='destination' value='{{$sales_order->booking}}'required>
          </div>
        </td>
      </tr>
      <tr style='font-size:15px'>
        <td>
          <div class="form-group">
              <label>6)  Note&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</label>   <input  type='text' id="note" name='note' value='{{$sales_order->note}}'>
          </div>
        </td>
      </tr>
    </table>

    </ul>
  </div>
    </div>
<center>
  <!-- Save Button -->
    <input type='submit' id='submit'  name='submit' value='save'  class='btn btn-success'>
  <!-- Back button -->
    <a href="/sales_order"><input type='button' id='submit' name='submit'value='Back'  class='btn btn-primary'></a>
</center>
{!! Form::close() !!}
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
@endsection
  <!-- For validating shipping partyname -->
<script>
var shippingparty_flag = 0;
function validateshippingparty(x)
{

  var pname = x.value;
  //var id = '#'+ x.id;
//alert(id);
  var partyarray=<?php echo $p_name;?>;

for (var i = 0; i < partyarray.length; i++)
{
  if(partyarray[i].party_name.trim() == pname.trim())
  {
    //$('#'+ x.id).val(partyarray[i].party_name);
    shippingparty_flag = 1;
    break;
  }
 else
 {
  shippingparty_flag = 0;
 }

}
//$('.party_flag').val(shippingparty_flag);
//alert(party_flag);

 if(shippingparty_flag == 0 && pname != '')
 {

    alert('Please Select Valid ShippingTo Partyname');
    $('#'+ x.id).val('');
    $('#'+ x.id).focus();
    //window.reload(true);
 }
}
</script>
  <!-- For validating billing partyname -->
<script>
var party_flag = 0;
function validateparty(x)
{

  var pname = x.value;
  //var id = '#'+ x.id;
//alert(id);
  var partyarray=<?php echo $p_name;?>;

for (var i = 0; i < partyarray.length; i++)
{
 if(partyarray[i].party_name.trim() == pname.trim())
 {
    party_flag = 1;
    break;
 }
 else
 {
  party_flag = 0;
 }

}
$('.party_flag').val(party_flag);
//alert(party_flag);

 if(party_flag == 0 && pname != '')
 {

    alert('Please Select Valid BillingTo Partyname');
    $('#'+ x.id).val('');
    $('#'+ x.id).focus();
    //window.reload(true);
 }
}
</script>
  <!-- For Delete Row -->
<script>
function deleteRow(x)
{
        var index = document.getElementById("myTable").rows.length;
        var current_row_no = x.parentNode.parentNode.rowIndex;
        var row = $(x).closest('tr');
        var party_id = document.getElementById('post_billing');
        //var j=0,i;
        for(var i = current_row_no;i < index; i++)
        {
          //alert(i);
          var j=i+1;
          var row_no = document.getElementById("myTable").rows[i].cells;
          var current_tr = $(row_no).closest('tr');
          if(j < index)
          {
            //transfering the next row data into current row
            var nxt_row_no = document.getElementById("myTable").rows[j].cells;
            var nxt_tr = $(nxt_row_no).closest('tr');
            current_tr.find('.composition').val(nxt_tr.find('.composition').val());
            current_tr.find('.size').val(nxt_tr.find('.size').val());
            current_tr.find('.semifinalsize').val(nxt_tr.find('.semifinalsize').val());
            current_tr.find('.quantity').val(nxt_tr.find('.quantity').val());
            current_tr.find('.rate').val(nxt_tr.find('.rate').val());
            current_tr.find('.basamt').val(nxt_tr.find('.basamt').val());
          }
        }
        //deleting last row
        var last_row_no = document.getElementById("myTable").rows[index - 1].cells;
        var last_tr = $(last_row_no).closest('tr');
        //alert('last:'+last_tr.find('.modelcode').val());
         last_tr.remove();
        sub_total();
}
</script>
  <!-- For validate composition -->
<script>
function validcompo(compo)
{
  var y = compo.parentNode.parentNode.rowIndex;
  var x = document.getElementById("myTable").rows[y].cells;
  var row = $(compo).closest('tr');
  var item_flag = 0;
  //alert('hello');
    for(var item_for=0; item_for < item_array.length;item_for++)
    {
      if(item_array[item_for].compo_name == row.find('.composition').val())
      {
         item_flag = 1;
        break;
      }
      else
      {
         item_flag = 0;
      }
    }
    if(item_flag == 0 && row.find('.composition').val() != '')
    {
      alert('please Enter Valid composition');
      row.find('.composition').val('');
      row.find('.composition').focus();

    }
}
</script>
  <!-- For Validate size -->
<script>
function validsize(size)
{
  var y = size.parentNode.parentNode.rowIndex;
  var x = document.getElementById("myTable").rows[y].cells;
  var row = $(size).closest('tr');
  var size_flag = 0;
  //alert('hello');
    for(var size_for=0; size_for < size_array.length;size_for++)
    {
      if(size_array[size_for].size_mm == row.find('.size').val() || size_array[size_for].size_mmw == row.find('.size').val() || size_array[size_for].size_th == row.find('.size').val() || size_array[size_for].size_thw == row.find('.size').val() )
      {
         size_flag = 1;
        break;
      }
      else
      {
         size_flag = 0;
      }
    }
    if(size_flag == 0 && row.find('.size').val() != '')
    {
      alert('please Enter Valid size');
      row.find('.size').val('');
      row.find('.size').focus();

    }
}
</script>
  <!-- For packing charge -->
<script>
function fun_packcharge(x)
{
  //final_tot();

  if(x.value == 'Actual')
  {
    document.getElementById("actualpackcharge").style.display = "block";
    document.getElementById("actualpackcharge").class = "required";
  }

  else
  document.getElementById("actualpackcharge").style.display = "none";
}
</script>
  <!-- For opening textbox of advance mode of payment -->
<script>
function distxt(x)
{
  final_tot();

  if(x.value == 'Advance')
  {
    document.getElementById("adtxt").style.display = "block";
    document.getElementById("adtxt").class = "required";
  }

  else
  document.getElementById("adtxt").style.display = "none";
}
</script>

  <!-- For fetching semi final size from master record based on party name,size and composition -->
<script type='text/javascript'>
function fun_price(id)
{
  var y = id.parentNode.parentNode.rowIndex;
  var x = document.getElementById("myTable").rows[y].cells;
  var masterarray = <?php echo $master_rcd;?>;
  var partyname = document.getElementById('billing1').value;
  var row = $(id).closest('tr');
  var composition = row.find('.composition').val();
  var size = row.find('.size').val();

  for(var i=0; i<masterarray.length; i++)
  {

    if(masterarray[i].party_name.toUpperCase() == partyname)
    {

      if(masterarray[i].composition == composition)
      {
        if(masterarray[i].size == size)
        {

          row.find('.semifinalsize').val(masterarray[i].semi_final);
        }
        else
        {
            return false;
        }
      }
      else
      {
          return false;
      }
    }
    else
    {
      return false;
    }
  }
}
</script>
  <!-- For Display Basic amount  -->
<script>
function basic_amt(id)
{
  var y = id.parentNode.parentNode.rowIndex;
  var x = document.getElementById("myTable").rows[y].cells;
  var row = $(x).closest('tr');
  var rate = 0;
  var qty = 0;
   rate = row.find('.rate').val();
   qty = row.find('.quantity').val();
   //alert(rate);
   //alert(qty);
   row.find('.basamt').val((rate * qty).toFixed(2));
  //x[5].innerHTML = (rate * qty).toFixed(2);
  sub_total();

}
</script>
  <!-- For Display sub total value -->
<script>
function sub_total()
{
  var y = document.getElementById("myTable").rows.length;

    var sum=0;
    for (var i = 1; i < y; i++)
    {
      var x = document.getElementById("myTable").rows[i].cells;
      var row = $(x).closest('tr');

        sum += parseFloat(row.find('.basamt').val());


    }
    var final_sum = (sum).toFixed(2);
    //alert(final_sum);
  $(".finaltot").val(final_sum);

}
</script>
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
  <!-- For not allowing character in number input field -->
<script type="text/javascript">
function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;

    if (charCode > 31 && charCode !=46  && (charCode < 48  || charCode > 57))
    {
        return false;
    }
    return true;
}
</script>
  <!-- For inserting new row -->
<script>

    var item_array =<?php echo $composition;?>;
    var size_array =<?php echo $size_list;?>;
    function insertRow()
    {
      flag_sub = 0;
      var index = document.getElementById("myTable").rows.length;
       var partyname = document.getElementById('billing1').value;
       var shippingpartyname = document.getElementById('shipping1').value;
       var partyarray=<?php echo $p_name;?>;
       //alert(partyname.trim());
       //alert(partyarray[0].party_name.trim());
      // var model_val='composition'+ (index - 1);
       var x = document.getElementById("myTable").rows[index - 1].cells;
       var row = $(x).closest('tr');
       $(".post_row_count").val(index);
       //alert($(".post_row_count").val());
       var party_flag = 0;
       var sp_party_flag = 0;
      // var composition = document.getElementsByClassName('modelcode1').value;

     if(partyname == ' ')
     {
       alert('Please Select Billing To Party');
        document.getElementById('billing1').focus();
      //window.location.replace('/sales_order/create');
     }


              //alert((partyarray.name).includes(partyname));


     else if(index > 1 && (row.find('.composition').val() == ''))
     {
       alert('Please Select Composition');
       $(row.find('.composition')).focus();
     }
     else if(index > 1 && (row.find('.quantity').val() == 0))
     {
       alert('Please Enter Quantity');
       $(row.find('.quantity')).focus();
     }
     else
     {
       for (var i = 0; i < partyarray.length; i++)
       {
         if(partyarray[i].party_name.trim() == partyname.trim())
         {
            party_flag = 1;
           break;
         }
         else
         {
          party_flag = 0;
         }
       }
       for (var i = 0; i < partyarray.length; i++)
       {
         if(partyarray[i].party_name.trim() == shippingpartyname.trim())
         {
            sp_party_flag = 1;
           break;
         }
         else
         {
          sp_party_flag = 0;
         }

       }
       //alert(party_flag);
       if(party_flag == 0)
       {

         alert('Please Select Valid Billing Partyname');
          $('#billing1').focus();
       }
       else if (sp_party_flag == 0 && shippingpartyname != '')
       {
         alert('Please Select Valid Shipping Partyname');
          $('#shipping1').focus();
       }
       else
       {
         var markup = "<tr class='success'><td><input onfocus='this.select();''  list='compo"+index+"' class='composition' name='compo"+index+"' id='model_code"+index+"'  style='width:100%' onchange='fun_price(this);' onfocusout='validcompo(this)' required><datalist id='compo"+index+"' name='compo"+index+"'>";
          for(i = 0; i < item_array.length; i++)
         {
           var item=item_array[i];
           var model_c = item_array[i].compo_name;
           markup += "<option>"+ item_array[i].compo_name +"</option>";
         }
         markup += "</select></td><td><input onfocus='this.select();''  list='size"+index+"' class='size' name='size"+index+"' id='model_size"+index+"'  style='width:100%' onchange='fun_price(this);' onfocusout='validsize(this)' required><datalist id='size"+index+"' name='size"+index+"'>";
          for(i = 0; i < size_array.length; i++)
         {
           markup += "<option>"+ size_array[i].size_mm +"</option>";
           markup += "<option>"+ size_array[i].size_mmw +"</option>";
           markup += "<option>"+ size_array[i].size_th +"</option>";
           markup += "<option>"+ size_array[i].size_thw +"</option>";
         }
         markup += "</select></td><td><input type='text' class='semifinalsize' name='semifinalsize"+index+"'id='semifinalsize"+index+"' style='width:70%'onfocus='this.select();' required/></td><td><input onfocus='this.select();'type='text' onkeypress='return isNumber(event)'  step='0.001' name='quantity"+index+"' id='quantity"+index+"' value='0' class='quantity' style='width:70%' onchange='basic_amt(this);'/></td><td><input type='text' class='rate' name='rate"+index+"' id='rate"+index+"' style='width:70%' onkeypress='return isNumber(event)' onchange='basic_amt(this);' required/>";
         markup += "</td><td><input type='text' name='basamt"+index+"' id='basamt"+index+"'class='basamt' step='0.001'style='width:70%' disabled/></td>";
         if(index > 1)
         {
           markup += "<td><input type='button'class='form-control btn btn-danger btn-xs' id='btndel'  onClick='deleteRow(this)' value='X'></input></td>";
         }
         markup += "</tr>";
         //document.getElementById('partydis').innerHTML = partydis;
         $("#myTable tbody").append(markup);
         var y = document.getElementById("myTable").rows.length;
         var x = document.getElementById("myTable").rows[y - 1].cells;
         var row = $(x).closest('tr');
         row.find('.basamt').val(0);
         index++;

       }

     }

    }
</script>
  <!-- For fetching packing charge value -->
<script>
function fun_pack_charge()
{
  var pack_charge = "";
  if (document.getElementById('twop').checked)
  {
    pack_charge = document.getElementById('twop').value;
  }
  if (document.getElementById('Actual').checked)
  {
    pack_charge = document.getElementById('actualpackcharge').value;
  }
  if (document.getElementById('Nill').checked)
  {
    pack_charge = document.getElementById('Nill').value;
  }
  return pack_charge;
}
</script>
  <!-- For assigning value of mode of payment -->
<script>
function fun_mode_pmt()
{
  var mode_pmt = "";
  if (document.getElementById('casdis').checked)
  {
    mode_pmt = document.getElementById('casdis').value;
  }
  if (document.getElementById('fifteen').checked)
  {
    mode_pmt = document.getElementById('fifteen').value;
  }
  if (document.getElementById('thirty').checked)
  {
    mode_pmt = document.getElementById('thirty').value;
  }
  if (document.getElementById('sixty').checked)
  {
    mode_pmt = document.getElementById('sixty').value;
  }
  if (document.getElementById('ninty').checked)
  {
    mode_pmt = document.getElementById('ninty').value;
  }
  if (document.getElementById('Againproforma').checked)
  {
    mode_pmt = document.getElementById('Againproforma').value;
  }
  if (document.getElementById('Advance').checked)
  {
    mode_pmt = document.getElementById('adtxt').value;
  }
  return mode_pmt;
}
</script>
  <!-- assigning value for order refrences -->
<script>
function fun_od_ref()
{
  var od_ref = "";
  if (document.getElementById('po').checked)
  {
    od_ref = document.getElementById('po').value;
  }
  if (document.getElementById('verbal').checked)
  {
    od_ref = document.getElementById('verbal').value;
  }
  if (document.getElementById('tele').checked)
  {
    od_ref = document.getElementById('tele').value;
  }
  if (document.getElementById('whatsapp').checked)
  {
    od_ref = document.getElementById('whatsapp').value;
  }
  if (document.getElementById('mail').checked)
  {
    od_ref = document.getElementById('mail').value;
  }
  return od_ref;
}
</script>
  <!-- on submit validate function -->
<script>
function consolidate()
{
  var y = document.getElementById("myTable").rows.length;
  var so_no = document.getElementById('orderno').value;
  var so_date = document.getElementById('odate').value;
  var billingto = document.getElementById('billing1').value;
  var shippingto = document.getElementById('shipping1').value;
  var sub_val = document.getElementById('submit').value;
  $(".post_row_count").val(y);
/*  alert(so_no);
  alert(so_date);
  alert(billingto);
  alert(shippingto);*/
if(y <= 1 && sub_val!='Back')
{
  alert('Please Enter atleast one Item record');
  $('.billing').focus();
//  break;
  //window.location.replace('/sales_order/create');
}

  //alert(so_date);
  //alert(billingto);
  var composition = "";
  var size = "";
  var semifinalsize = "";
  var quantity = "";
  var rate = "";

  var x = document.getElementById("myTable").rows[1].cells;
  var row = $(x).closest('tr');
  //alert(row.find('.composition').val());
  var partyarray=<?php echo$p_name;?>;
  var party_flag=0;
  var item_flag = 0;
  //alert(partyarray[179].party_name);
  //alert(billingto);
  for (var i = 0; i < partyarray.length; i++)
  {
    if(partyarray[i].party_name.trim() == billingto.trim())
    {
      //alert(partyarray[i].party_name);
      //alert(billingto);
       party_flag = 1;
       break;
    }
    else
    {
     party_flag = 0;
    }
  }
  $('.party_flag').val(party_flag);
//  alert($('.party_flag').val());
  if(row.find('.composition').val() == '' && y == 2)
  {
    alert('Please select composition');
    exit;
  }
  for (var i = 1; i < y; i++)
  {
    var x = document.getElementById("myTable").rows[i].cells;
    var row = $(x).closest('tr');
    if(row.find('.composition').val() != '')
    {
      if(i < (y - 1))
        {
          var q = document.getElementById("myTable").rows[i+1].cells;
          var row_temp = $(q).closest('tr');
        //  alert(row_temp.find('.spprice').val());
      //  alert(item_array.includes(row.find('.composition').val()));
          //alert(row.find('.composition').val());
          if(row_temp.find('.composition').val() != '')
          {

            for(var item_for=0; item_for < item_array.length;item_for++)
            {
              if(item_array[item_for].compo_name == row.find('.composition').val())
              {
                 item_flag = 1;
                break;
              }
              else
              {
                 item_flag = 0;
              }
            }
            if(item_flag == 0)
            {
              alert('please Enter Valid composition');
              row.find('.composition').focus();
            }

              composition += row.find('.composition').val() + '|';
              size += row.find('.size').val() + '|';
              semifinalsize += row.find('.semifinalsize').val() + '|';
              quantity += row.find('.quantity').val() + '|';
              rate +=  row.find('.rate').val() + '|';
            }

          else
          {
            composition += row.find('.composition').val();
            size += row.find('.size').val();
            semifinalsize += row.find('.semifinalsize').val();
            quantity += row.find('.quantity').val();
            rate +=  row.find('.rate').val();
          }

        }
        else
        {
          //var temp = "composition"+i;
          //var st = document.getElementById(temp);
          //composition += st.options[st.selectedIndex].text;

          composition += row.find('.composition').val();
          size += row.find('.size').val();
          semifinalsize += row.find('.semifinalsize').val();
          quantity += row.find('.quantity').val();
          rate +=  row.find('.rate').val();
        }
    }
  }

  /* alert(composition);
   alert(size);
  alert(semifinalsize);
  alert(quantity);
  alert(rate);
  /*alert(final_price);
  alert(bas_amt);*/
  //var subtotal = document.getElementById('subtot').value;
  //var cashdis = document.getElementById('cashdamt').value;
  var finaltotal = document.getElementById('finaltot').value;
  var pack_charge = fun_pack_charge();
  var mode_pmt = fun_mode_pmt();
  var order_ref = fun_od_ref();
  //var order_ref_person = document.getElementById('person').value;
//  var dispatch = document.getElementById('dispatch1').value;
  var fri_charge = document.getElementById('fcharge').value;
  //var fumi_charge =document.getElementById('fumicharge').value;
  var booking = document.getElementById('destination').value;
  var note = document.getElementById('note').value;
  if(party_flag == 0)
  {

    alert('Please Select Valid Partyname');
     $('.billing').focus();
     //window.reload(true);
  }

    if (window.XMLHttpRequest) {
      // code for IE7+, Firefox, Chrome, Opera, Safari
      xmlhttp=new XMLHttpRequest();
    } else { // code for IE6, IE5
      xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange=function() {
      if (this.readyState==4 && this.status==200) {

      }
    }
    xmlhttp.open("GET","create_post?sono="+so_no+"&date="+so_date+"&billing="+ billingto +"&shipping="+ shippingto +"&totcomposition="+ composition +"&totsize="+ size + "&totsemifinalsize="+ semifinalsize +"&totqty="+ quantity + "&totrate="+ rate +"&packcharge="+ pack_charge +"&mop="+ mode_pmt + "&orderref="+ order_ref +"&booking="+ booking + "&fricharge="+ fri_charge +"&note="+ note,true);
    xmlhttp.send();



/*  alert(subtotal);
  alert(cashdis);
  alert(finaltotal);
  */
}
</script>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{asset('js/tab.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
