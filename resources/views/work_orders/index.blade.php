@extends ('layouts.dashboard')
@section('section')
@guest
@else
<!-- list of pending work order -->
<form method="post" action="{{action('work_orderController@index')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5%'><b>Work Order &nbsp;&nbsp;</b></font></center>

<div class="userflex-container">
<div class="userflex-item-left" >
   <a onclick="printDiv();" class="btn btn-primary" >Print</a>&nbsp;

  <a onclick="printDivqc();" class="btn btn-danger" >QC</a>&nbsp;

  <?php
  if(!empty($work_orders[0]))
      {
  ?>
  <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Back'>&nbsp;
   <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Combined List'></button>&nbsp;
  <?php
  }
 ?>

 <a onclick="printDivsf();"  class="btn btn-success" >અંદર આપેલ વર્ક ઓર્ડર</a>&nbsp;

</div>
 
 <?php
 if(!empty($work_orders[0]))
  {
  ?>
<div class="userflex-item-right" >
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value=' Submit ( OK )'>
     
</div>
 <?php
  }
 ?>

</div>

</div>


<div class="tableFixHead" style='overflow-x:auto;border-right:1px solid #ddd;width:99%;margin:0.5%;padding:0px'>
  <table class='table table-bordered' id='demo'>

      <thead>
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th ><div style="width:60px">सेल्स आर्डर न.</div></th>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th ><div style="width:60px">वर्क आर्डर न.</div></th>

          <th ><div style="width:120px">पार्टी नाम</div></th>

          <th ><div style="width:90px">बुकिंग</div></th>

          <th><div style="width:90px"> रेश्यो</div></th>
            
          <th class='numericvalcol'><div style="width:90px">  रेट</div></th>
             
          <th class='numericvalcol'><div style="width:90px"> फाइनल साइज</div></th>
          
          <th class='numericvalcol'><div style="width:90px"> सेमि फाइनल साइज</div></th>
           
          <th class='numericvalcol'><div style="width:90px"> क्वांटिटी(Kg)</div></th>
             
            
          <th><div style="width:90px">  डिस्पैच(Kgs)</div></th>

          <th><div style="width:90px">  डिस्पैच</div></th>
                          
          
          <th><div style="width:60px">डिलीट</div></th>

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
        <td>{!! Form::label("party_name",$work_order->party_name,['id'=>'focus','readonly']) !!}</td>
        <td>{!! Form::label("booking",$work_order->booking,['id'=>'focus','readonly']) !!}</td>
        <td>{!! Form::label("Composition",$work_order->Composition,['id'=>'focus','readonly']) !!}</td>
        <td class='numericvalcol'>{!! Form::label("rate",$work_order->rate,['id'=>'focus','readonly']) !!}</td>
        <td class='numericvalcol'>{!! Form::label("Size",$work_order->Size,['id'=>'focus','readonly']) !!}</td>
        <td class='numericvalcol'>{!! Form::label("semi_final",$work_order->semi_final,['id'=>'focus','readonly']) !!}</td>
        <td class='numericvalcol'>{!! Form::label("$work_order->Quantity",$work_order->Quantity,['id'=>'focus','readonly']) !!}</td>
        <td>{!! Form::number("text_id[]",$work_order->wo_dispatched,["class"=>"form-control input-sm".($errors->has('person_name')?" is-invalid":""),'id'=>'focus','readonly','style'=>'width:70px']) !!}
          {!! Form::hidden("hide[]",$work_order->id,['id'=>'focus','readonly']) !!}
        </td>
<input type="hidden" id="flag" name="flag" style="width:60%" value='0'>
        <td style="vertical-align: middle" align="center">
          <input type="checkbox"  name= "chklistitem[]" id="chklistitem<?php echo $work_order->id;?>" onclick="change_inputstatus1(<?php echo $work_order->id;?>);"  value= "{{
$work_order->id }} "  >
        </td>
        <td style="vertical-align: middle" align="center">
            <input type='checkbox' name='chklistdel[]' id='chklistdel<?php echo $work_order->id;?>' onclick="change_inputstatus2(<?php echo $work_order->id;?>);" value="{{$work_order->id }} " >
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
          <td style="vertical-align: middle" align="center"><b>Total</b></td><td style="vertical-align: middle" align="center"><?php echo $i;?></td><td></td><td></td><td></td><td></td>
          <td></td><td></td><td class='numericvalcol'><b><?php echo $quantity; ?></b></td><td></td><td></td>
          <td></td>
        </tr>
        
        </tbody>

    </table>
            </div>
  </form>

<div id="DivIdToPrint" class="details" style="display:none">
<table style='width:100%;border-right:1px solid #000;border-top: 1px solid #000;border-bottom: 1px solid #000;' id='test' cellpadding='5' cellspacing='0'>


      <thead class="bg-dark" style="color: white">
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle;border: 1px solid #000;border-top: 1px solid #000;width:7%">
              <a href="javascript:ajaxLoad('{{url('work_order?field=so_id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  सेल्स आर्डर न.
              </a>
              {{request()->session()->get('field')=='so_id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle;border: 1px solid #000;border-top: 1px solid #000;width:7%">
              <a href="javascript:ajaxLoad('{{url('work_order?field=id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                वर्क आर्डर न.
              </a>
              {{request()->session()->get('field')=='id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

          <th style="vertical-align: middle;border: 1px solid #000;border-top: 1px solid #000;width:16%">
              <a href="javascript:ajaxLoad('{{url('work_order?field=party_name&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                पार्टी नाम
              </a>
              {{request()->session()->get('field')=='party_name'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle;border: 1px solid #000;border-top: 1px solid #000;width:5%">
              <a href="javascript:ajaxLoad('{{url('work_order?field=booking&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                बुकिंग
              </a>
              {{request()->session()->get('field')=='booking'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle;border: 1px solid #000;border-top: 1px solid #000;width:5%">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Composition&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                रेश्यो
              </a>
              {{request()->session()->get('field')=='Composition'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle;border: 1px solid #000;border-top: 1px solid #000;width:5%">
              <a href="javascript:ajaxLoad('{{url('work_order?field=rate&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              रेट
              </a>
              {{request()->session()->get('field')=='rate'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle;border: 1px solid #000;border-top: 1px solid #000;width:5%">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Size&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                फाइ.साइज
              </a>
              {{request()->session()->get('field')=='Size'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle;border: 1px solid #000;border-top: 1px solid #000;width:5%">
              <a href="javascript:ajaxLoad('{{url('work_order?field=semi_final&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                सेमि फाइ.साइज
              </a>
              {{request()->session()->get('field')=='semi_final'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle;border: 1px solid #000;border-top: 1px solid #000;width:10%">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Quantity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                क्वांटिटी(Kg)
              </a>
              {{request()->session()->get('field')=='Quantity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle;border: 1px solid #000;border-top: 1px solid #000;width:10%">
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
        <td style="vertical-align: middle;border-bottom: 1px solid #000;border-left: 1px solid #000" align="center">{!! Form::label("so_id",$work_order->so_id,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle;border-bottom: 1px solid #000;border-left: 1px solid #000" align="center">{!! Form::label("id",($work_order->id) % 1000,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle;border-bottom: 1px solid #000;border-left: 1px solid #000" align="left">{!! Form::label("party_name",$work_order->party_name,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle;border-bottom: 1px solid #000;border-left: 1px solid #000" align="center">{!! Form::label("booking",$work_order->booking,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle;border-bottom: 1px solid #000;border-left: 1px solid #000" align="center">{!! Form::label("Composition",$work_order->Composition,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle;border-bottom: 1px solid #000;border-left: 1px solid #000" align="center">{!! Form::label("rate",$work_order->rate,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle;border-bottom: 1px solid #000;border-left: 1px solid #000" align="center">{!! Form::label("Size",$work_order->Size,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle;border-bottom: 1px solid #000;border-left: 1px solid #000" align="center">{!! Form::label("semi_final",$work_order->semi_final,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle;border-bottom: 1px solid #000;border-left: 1px solid #000" align="right">{!! Form::label("$work_order->Quantity",$work_order->Quantity,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle;border-bottom: 1px solid #000;border-left: 1px solid #000" align="center">{!! Form::label("$work_order->note",$work_order->note,['id'=>'focus','readonly']) !!}</td>
        <?php

            $quantity = $quantity + $work_order->Quantity;
            ?>
            </tr>
        @endforeach
        <tr>
          <td style="vertical-align: middle;border-left: 1px solid #000;" align="center">Total</td><td></td><td></td><td></td><td></td><td></td>
          <td></td><td></td><td style="vertical-align: middle;border-left: 1px solid #000;" align="right"><?php echo $quantity; ?></td><td></td>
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
                WO ID
              </a>
              {{request()->session()->get('field')=='id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=party_name&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              Composition
              </a>
              {{request()->session()->get('field')=='party_name'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=booking&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              Final Size
              </a>
              {{request()->session()->get('field')=='booking'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

          <th>Min Load</th>
          <th>Max Load</th>

          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Composition&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              Semi Final Size
              </a>
              {{request()->session()->get('field')=='Composition'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th>Min Load</th>
          <th>Max Load</th>

          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=rate&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              Quantity (Kg)
              </a>
              {{request()->session()->get('field')=='rate'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
         
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=semi_final&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              Note&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              </a>
              {{request()->session()->get('field')=='semi_final'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('work_order?field=Size&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              Priority &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              </a>
              {{request()->session()->get('field')=='Size'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

      </tr>
      </thead>
        </nav>
      <tbody>

        @php
            $i=1;
            $quantity=0;
        @endphp

      <?php foreach($work_orders as $work_order) {
          
          $final_diameter   = (float)$work_order->Size;
          $final_radius     = $final_diameter /2 ;
          $final_min_uts    = (float)$work_order->min_uts;
          $final_max_uts    = (float)$work_order->max_uts;
          $final_area       = 3.14 *  $final_radius *  $final_radius;
          $final_min_load   = round(($final_area * $final_min_uts) ,2) ;
          $final_max_load   = round(($final_area * $final_max_uts) ,2) ;


          $semifinal_diameter    = (float)$work_order->semi_final;
          $semifinal_radius      = $semifinal_diameter /2 ;
          $semifinal_min_uts     = (float)$work_order->semifinal_min_uts;
          $semifinal_max_uts     = (float)$work_order->semifinal_max_uts;
          $semifinal_area        = 3.14 *  $semifinal_radius *  $semifinal_radius;
          $semifinal_min_load    = round(($semifinal_area * $semifinal_min_uts ) ,2) ;
          $semifinal_max_load    = round(($semifinal_area * $semifinal_max_uts) , 2) ;


       
        ?>  
      <!-- @foreach($work_orders as $work_order) -->
        <tr>

        <td style="vertical-align: middle" align="center">{!! Form::label("id",($work_order->id) % 1000,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Composition",$work_order->Composition,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Size",$work_order->Size,['id'=>'focus','readonly']) !!}</td>
        <td>{{ $final_min_load }}</td>
        <td>{{ $final_max_load }}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("semi_final",$work_order->semi_final,['id'=>'focus','readonly']) !!}</td>
         <td>{{ $semifinal_min_load }}</td>
         <td>{{  $semifinal_max_load}}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("$work_order->Quantity",$work_order->Quantity,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center"></td>
        <td style="vertical-align: middle" align="center"></td>
        <?php

            $quantity = $quantity + $work_order->Quantity;
            ?>
            </tr>
        <!-- @endforeach -->

        <?php } ?>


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
  // Anjali Omkar :09-05-2022 : SMI-135 : disable relevant   delete checkbox  if dispatch checkbox is clicked in a row
function change_inputstatus1(woid)
{
  var vchklistitem = 'chklistitem' + woid ; 
  var vchklistdel  =  'chklistdel' + woid ;

  if(document.getElementById( vchklistitem).checked == true)
  {
    document.getElementById(vchklistdel).disabled = true;
   
  }
  else
  {
    document.getElementById(vchklistdel).disabled = false;
   
  }
}

// Anjali Omkar :09-05-2022 : SMI-135 : disable relevant  dispatch checkbox if delete checkbox is clicked in a row
function change_inputstatus2(woid)
{
  var vchklistitem = 'chklistitem' + woid ; 
  var vchklistdel  =  'chklistdel' + woid ;

  if(document.getElementById(vchklistdel).checked == true)
  {
    document.getElementById(vchklistitem).disabled = true;
   
  }
  else
  {
    document.getElementById(vchklistitem).disabled = false;
   
  }
}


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
