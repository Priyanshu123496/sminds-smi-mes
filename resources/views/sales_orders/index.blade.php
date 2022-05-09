@extends ('layouts.dashboard')
@section('section')
@guest
@else
<script>
 function validateform()
 {
  //alert('hi');
 
  noofrows = document.getElementById("sotable").rows.length;

  if(noofrows  > 2) //  if no of rows are greater than 2
       {
        //alert('in1');
         for(var i= 2 ; i< noofrows  ; i++)
         {
          //alert('in2');
          var x = document.getElementById("sotable").rows[i].cells  ; // alert('x '+ x);  
          var row = $(x).closest('tr'); //alert('row '+ row);

          var selected_item_value = row.find('.WO').val(); //alert('selected_item_value '+ selected_item_value);

          if (selected_item_value !='' && selected_item_value <= 0)
              {
                //alert('in4');
                alert('Please enter valid work order');
                
                row.find('.WO').focus();
                row.find('.WO').val('');
                return false;
              }        


         }
       }   
    

 }

 function check_list(row)
 {
  var flag_correct = 0;
  
    var selected_item_value = row.find('.WO').val();

    for(i = 0; i < product_array.length; i++)
    {
      var array_item_value = product_array[i].product;

      if (selected_item_value == array_item_value)
      {
        flag_item_correct = 1;
      }
    }

 }
</script>
<!-- To Display list of sales order -->
<form method="post" action="{{action('SalesController@index')}}"  class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5%'><b>Sales Order &nbsp;&nbsp;</b></font></center>


<div class="userflex-container">
  <div class="userflex-item-left" >
        <a onclick="printDiv();"  class="btn btn-primary" >Print</a>
          
        <a href="{{url('sales_order/create')}}" class="btn btn-primary">New Sales Order</a>
          
        <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Display'>
  </div>

  <div class="userflex-item-right">
        <a href="{{url('sales_order/dielist')}}" class="btn btn-primary">Die List</a>

        <input type="submit" id="submit" name='submit' class="btn btn-primary" value='Combined List'>
          
        <button type="submit" id="login-button" class="btn btn-primary" onclick='return validateform();'>Submit (OK)</button>
  </div>
</div> 




</div>

  
<div class="tableFixHead" style='overflow-x:scroll;width:99%;margin:0.5%;padding:0px;'>
    <table  class='table table-bordered' style='padding:0px;margin-left:0px;word-wrap:break-word' id='sotable'>
      <thead>
      <tr >
           
            <th>
                <div style='width:35px;text-align:left;'>सेल्स आर्डर न.</div>
              </th>
            <th>
                <div >तारीख़</div>
                </th>
            <th >
            <div style='width: 175px;'>पार्टी नाम</div>
              </th>
              <th>
              <div style='width: 50px;'>बुकिंग</div>
                </th>  
            <th>
            <div style='width: 60px;'>  रेश्यो</div>
                </th>
            <th class='numericvalcol'>
            <div style='width:50px;' >  रेट</div>
              </th>
            <th class='numericvalcol'>
            <div style='width:50px;'>फाइनल साइज</div>
                </th>
            <th >
            <div style='width:70px;'>सेमि फाइनल साइज</div>
              </th>
            <th class='numericvalcol'>
            <div  style='width:50px;'>टोटल आर्डर(Kg)</div>
              </th>
            <th class='numericvalcol'>
            <div style='width:50px;'>टोटल डिस्पैच</div>
              </th>
            <th class='numericvalcol'>
            <div style='width:50px;'> पेंडिंग आर्डर</div>
                </th>
            <th class='numericvalcol'>
            <div style='width:50px;'>वर्क आर्डर आपेल</div>
                </th>
            <th class='numericvalcol'>
            <div style='width:50px;'>वर्क आर्डर बाकी</div>
              </th>
            <th class='numericvalcol'>
            <div style='width:50px;'>न्यू वर्क आर्डर</div>
                </th>
            <th>
            <div style='width:60px;'>नोट</div>
                </th>
            <th><div style='width:40px;text-align:center'>डिस्पैच</div></th>
            <th><div style='width:40px;text-align:center'>डिलीट</div></th>

        </tr>
        </thead>
          
        <tbody>
          <?php
          $year=date('Y');
           ?>
<!-- Searching code for fieldwise -->
          <tr>

            <td  style='padding-top:5px;padding-bottom:5px'></td>
            <td  style='padding-right:0px'>
                      <div style='width:100px;padding-right:0px'>
                      <input class="form-control input-sm" id="searchdate"
                             value="{{ request()->session()->get('searchdate') }}"

                             placeholder="Search Date" name="searchdate"
                             type="date" id="searchdate" style='line-height:15px;padding:0px;margin-right:0px;font-size:10px' />
                      </div>
            </td>
            <td align='center'>
              <input list='searchname' id="searchname1"  class="form-control input-sm" name="searchname" value="{{ $p_name }}"  style="height:70%;width:95%">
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
            </td>
            <td>
            <div style='width:60px;'>
              <input  list='searchcompo' id="searchcompo1"  class="form-control input-sm" name="searchcompo" value="{{ $compo_name }}" >
              <datalist id='searchcompo' name='searchcompo'>
                  <?php

                  foreach ($compo_data as $key => $value)
                  {
                    echo "<option value='".$compo_data[$key]->composition."' >".$compo_data[$key]->composition."</option>";
                  }

                  ?>
                </datalist>
                </div>   
            </td>
            <td></td>

            <td> 
            <div style='width:50px;'>
              <input list='searchsize' id="searchsize1" class="form-control" name="searchsize"  value="{{ $size_name }}"  style="height:70%;width:90%">
              <datalist id='searchsize' name='searchsize'>
                    <?php

                  foreach ($size_data as $key => $value)
                  {
                    echo "<option value='".$size_data[$key]->size."' >".$size_data[$key]->size."</option>";
                  }

                  ?>
                </datalist>
                </div>   

            </td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

          </tr>
    <!--searching display end -->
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
                <td style="vertical-align: middle" align="center" colspan="17">

                      <h2><font color='RED'><b>No Data Found</b></font></h2>
                    </td>
                @php
              }
          @endphp
<!-- Data Displaying start -->
          @foreach($sales_orders as $sales_order)
              <tr>
                 @php
                if($sales_order->Total_dispatched == '0')
                  {
                  @endphp


                  <td style="text-align:center" >
                      <a class="btn btn-primary"
                         href="{{url('sales_order/update/'.$sales_order->id)}}">
                        {{ $sales_order->id  }} </a>
                      </td>
                    @php
                  }

                  else
                  {
                @endphp
                <td >
                    {{ $sales_order->id  }}
                </td>
                  @php
                  }
                  @endphp


                  <td >{!! Form::label("so_date",date('d-m-Y',strtotime($sales_order->so_date)),['id'=>'focus','readonly']) !!}</td>
                  <td >{!! Form::label("$sales_order->name",$sales_order->name,['id'=>'focus','readonly']) !!}</td>
                  <td ><div style='width:50px;'><b>{!! Form::label("$sales_order->booking",$sales_order->booking,['id'=>'focus','readonly']) !!}</b></div></td>
                 
                  <td>{!! Form::label("$sales_order->composition",$sales_order->composition,['id'=>'focus','readonly']) !!}</td>
                  <td class='numericvalcol'>{!! Form::label("$sales_order->rate",$sales_order->rate,['id'=>'focus','readonly']) !!}</td>
                  <td class='numericvalcol'>{!! Form::label("$sales_order->size",$sales_order->size,['id'=>'focus','readonly']) !!}</td>
                  
                  <td>{!! Form::label("$sales_order->hardness",$sales_order->hardness,['id'=>'focus','readonly']) !!}</td>
                  <td class='numericvalcol'>{!! Form::label("$sales_order->quantity",$sales_order->quantity,['id'=>'focus','readonly']) !!}</td>
                  <td class='numericvalcol'>{!! Form::label("$sales_order->Total_dispatched",$sales_order->Total_dispatched,['id'=>'focus','readonly']) !!}</td>
                 
                  <td class='numericvalcol'>{!! Form::label("$sales_order->Pending_order",$sales_order->Pending_order,['id'=>'focus','readonly']) !!}</td>
                  <td class='numericvalcol'>{!! Form::label("$sales_order->work_order_qauntity",$sales_order->work_order_qauntity,['id'=>'focus','readonly']) !!}</td>
                  <td class='numericvalcol'>{!! Form::label("$sales_order->work_order_pending_to_dispatch",$sales_order->work_order_pending_to_dispatch,['id'=>'focus','readonly']) !!}</td>
                  <td class='numericvalcol'  ><div style='width:50px;'>
                  <input class="form-control input-sm WO" id="focus<?php echo $sales_order->id;?>" step="0.01" name="text_id[]" type="number" oninput="Change_inputstatus1(<?php echo $sales_order->id;?>);">
                 <?php // {!! Form::number("text_id[]",null,["class"=>"form-control input-sm WO".($errors->has('person_name')?" is-invalid":""),'id'=>'focus','step'=>'0.01']) !!}  ?>
                        {!! Form::hidden("hide[]",$sales_order->id,['id'=>'focus','readonly']) !!}</div></td>
                <td>{!! Form::label("$sales_order->note",$sales_order->note,['id'=>'focus','readonly']) !!}</td>
                  <td style="vertical-align: middle" align="center">
                    <input type="checkbox" class='chklistitem' name= "chklistitem[]" id="chklistitem<?php echo $sales_order->id;?>" value= "{{ $sales_order->id }} " onclick="Change_inputstatus2(<?php echo $sales_order->id;?>);" >
                  </td>
                  <td style="vertical-align: middle" align="center">
                      <input type='checkbox' class='chklistdel' name='chklistdel[]' id='chklistdel<?php echo $sales_order->id;?>'  value= "{{ $sales_order->id }} " onclick="Change_inputstatus3(<?php echo $sales_order->id;?>);">
                  </td>
<?php

    $quantity = $quantity + $sales_order->quantity;
    $Total_dispatched=$Total_dispatched + $sales_order->Total_dispatched;
    $Pending_order=$Pending_order + $sales_order->Pending_order;
    $work_order_qauntity=$work_order_qauntity + $sales_order->work_order_qauntity;
    $work_order_pending_to_dispatch=$work_order_pending_to_dispatch + $sales_order->work_order_pending_to_dispatch;
?>
</tr>
          @endforeach
          <tr style='height:30px'>
            <td align='center'><font color='red'><b>Total</b></font></td><td></td><td></td><td></td><td></td><td></td>
            <td></td><td></td><td class='numericvalcol'><b><?php echo $quantity; ?></td><td class='numericvalcol'><b><?php echo $Total_dispatched; ?></td><td class='numericvalcol'><b><?php echo $Pending_order; ?></td>
            <td class='numericvalcol'><b><?php echo $work_order_qauntity; ?></td><td class='numericvalcol'><b><?php echo $work_order_pending_to_dispatch; ?></td><td></td><td></td>
            <td></td><td></td>
          </tr>
<!-- Ending data display function -->
          </tbody>

      </table>
                      </div> 
    </form>

<!-- printing data display function -->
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

                    $quantity = $quantity + $sales_order->quantity;
                    $Total_dispatched=$Total_dispatched + $sales_order->Total_dispatched;
                    $Pending_order=$Pending_order + $sales_order->Pending_order;
                    $work_order_qauntity=$work_order_qauntity + $sales_order->work_order_qauntity;
                    $work_order_pending_to_dispatch=$work_order_pending_to_dispatch + $sales_order->work_order_pending_to_dispatch;

                ?>              </tr>
                          @endforeach
                          <tr>
                            <td>Total</td><td></td><td></td><td></td><td></td>
                            <td></td><td></td><td><?php echo $quantity; ?></td><td><?php echo $Total_dispatched; ?></td><td><?php echo $Pending_order; ?></td>
                            <td><?php echo $work_order_qauntity; ?></td><td><?php echo $work_order_pending_to_dispatch; ?></td>
                          </tr>
        </tbody>

    </table>
<!-- Ending print data display function -->

</div>

@endguest
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>

    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection

</div>


<script>

 // Anjali Omkar :09-05-2022 : SMI-135 : disable relevant dispatch checkbox and delete checkbox if work order is entered in a row
function Change_inputstatus1(soid) 
{
//alert(soid);
var vfocus       = 'focus'+ soid;
//
var vchklistitem = 'chklistitem' + soid ; 
var vchklistdel  =  'chklistdel' + soid ;

document.getElementById(vchklistitem).checked = false;
document.getElementById(vchklistdel).checked = false;

    if(document.getElementById(vfocus).value !='' &&  document.getElementById(vfocus).value > 0)
    {
      document.getElementById(vchklistitem).disabled= true;
      document.getElementById(vchklistdel).disabled = true;
      
    }
    else
    {
       
        document.getElementById(vchklistitem).disabled= false;
        document.getElementById(vchklistdel).disabled = false;
    }

}

//===============================================================================
// Anjali Omkar :09-05-2022 : SMI-135 : disable relevant work order textbox and  delete checkbox if dispatch checkbox is clicked in a row
function Change_inputstatus2(soid)
{
  //alert(soid);
  var vfocus       = 'focus'+ soid;
  //
  var vchklistitem = 'chklistitem' + soid ; 
  var vchklistdel  =  'chklistdel' + soid ;

  if(document.getElementById(vchklistitem).checked == true)
  {
    document.getElementById(vchklistdel).disabled = true;
    document.getElementById(vfocus).readOnly = true;
    document.getElementById(vfocus).value = '';
  }
  else
  {
    document.getElementById(vchklistdel).disabled = false;
    document.getElementById(vfocus).readOnly = false;
  }


}

//=================================================================================
// Anjali Omkar :09-05-2022 : SMI-135 : disable relevant work order textbox and  dispatch checkbox if  delete checkbox is clicked in a row
function Change_inputstatus3(soid)
{
  //alert(soid);
  var vfocus       = 'focus'+ soid;
  //
  var vchklistitem = 'chklistitem' + soid ; 
  var vchklistdel  =  'chklistdel' + soid ;

  if(document.getElementById(vchklistdel).checked == true)
  {
    document.getElementById(vchklistitem).disabled = true;
    document.getElementById(vfocus).readOnly = true;
    document.getElementById(vfocus).value = '';
  }
  else
  {
    document.getElementById(vchklistitem).disabled = false;
    document.getElementById(vfocus).readOnly = false;
  }


}


/*opening print window for sales order */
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
