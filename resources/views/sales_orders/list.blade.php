@guest

@else
@extends ('layouts.dashboard')
@section('section')
@extends('layouts.header')
@section('content')
<div class="modal fade" id="modalForm" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content" id="modal_content"></div>
    </div>
</div>
@endsection
<form method="post" action="{{action('SalesController@index')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<font size='5%'><b>Combined Sales order</b></font><br><br>

<div class="userflex-container">
    <div><a onclick="printDiv();" class="btn btn-primary" >Print</a> </div>
    

    <?php
    if(!empty($c_array[0]))
    {
      ?>  
          
          <div><input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Back'></div>
          <div><button type="submit" id="submit" name="submit" class="btn btn-primary" >Submit</button></div>
       
        
        <?php
    }
    ?>


</div>
</div>

<div class="tableFixHead" style='width:96%;margin:2%;padding:0px;'>
    <table class='table table-bordered' style='padding-left:0px;margin-left:0px' id="myTable">
      <thead>

      <tr>

<?php
error_reporting(0);


      echo "<th ><div style='width:60px;text-align:left;'>सेल्स आर्डर न.</div></th>";
      echo "<th ><div style='width:70px;'>तारीख़</div></th>";
      echo "<th ><div style='width: 175px;'>पार्टी नाम</div></th>";
      echo "<th ><div style='width:75px;'>बुकिंग</div></th>";
      echo "<th ><div style='width:50px;'>रेश्यो</div></th>";
      echo "<th class='numericvalcol'><div style='width:60px;' >रेट</div></th>";
      echo "<th class='numericvalcol'><div>फाइनल साइज</div></th>";
      echo "<th class='numericvalcol'><div>सेमि फाइनल साइज</div></th>";
      echo "<th class='numericvalcol'><div>टोटल आर्डर(Kg)</div></th>";
      echo "<th class='numericvalcol'><div>टोटल डिस्पैच</div></th>";
      echo "<th class='numericvalcol'><div>पेंडिंग आर्डर</div></th>";
      echo "<th class='numericvalcol'><div>वर्क आर्डर आपेल</div></th>";
      echo "<th class='numericvalcol'><div> वर्क आर्डर बाकी</div></th>";
      echo "<th class='numericvalcol'><div>न्यू वर्क आर्डर</div></th>";
      echo "<th ><div>नोट</div></th>";
      echo "<th><div>डिस्पैच</div></th>";
      echo "<th><div>डिलीट</div></th>";

      echo "</tr>";
      echo "</thead>";

    $final_t = 0;
    if(empty($c_array[0]))
    {
      ?>
      <tr>
        <td style="vertical-align: middle" align="center" colspan="16"><font color='RED'><h2><b>No Data Found</b></h2></font></td>
        <tr>
    <?php

    }

    //$final_quantity=0;
    //$final_Total_dispatched=0;
  //  $final_Pending_order=0;
  //  $final_work_order_qauntity=0;
  //  $final_work_order_pending_to_dispatch=0;
  $final_quantity=0;
  $final_Total_dispatched=0;
  $final_Pending_order=0;
  $final_work_order_qauntity=0;
  $final_work_order_pending_to_dispatch=0;
    foreach($compo1 AS $ckey => $cvalue)
    {
      $t=0;
      $s_count = 0;
      $compo_quantity = 0;
      $compo_Total_dispatched=0;
      $compo_Pending_order=0;
      $compo_work_order_qauntity=0;
      $compo_work_order_pending_to_dispatch=0;

      foreach($size1 AS $skey => $svalue)
      {
        $d=0;
        $count=0;
        $quantity = 0;
        $Total_dispatched=0;
        $Pending_order=0;
        $work_order_qauntity=0;
        $work_order_pending_to_dispatch=0;

        foreach($c_array AS $akey => $avalue)
        {

              if($c_array[$akey]->size == $svalue && $c_array[$akey]->composition == $cvalue)
              {
                if($c_array[$akey]->quantity != 0)
                {
                      echo "<tr class='normalRow'>";
                      if($c_array[$akey]->Total_dispatched==0)
                      {
                        ?>

                        <td style="vertical-align: middle" align="center">
                            <a class="btn btn-primary"
                               href="{{url('sales_order/update/'.$c_array[$akey]->id)}}">
                              {{ $c_array[$akey]->id   }} </a>
                            </td>
                      <?php
                    }
                      else
                      {
                            echo "<td><font color='RED'><b>".$c_array[$akey]->id ."</b></font></td>";
                      }

                        echo "<td><font color='RED'><b>".date('d-m-Y',strtotime($c_array[$akey]->so_date))."</b></font></td>";
                        echo "<td><font color='RED'><b>".$c_array[$akey]->name."</b></font></td>";
                        echo "<td><font color='RED'><b>".$c_array[$akey]->booking."</b></font></td>";
                        echo "<td  class='numericvalcol'><font color='RED'><b>".$c_array[$akey]->composition."</b></font></td>";
                        echo "<td  class='numericvalcol'><font color='RED'><b>".$c_array[$akey]->rate."</b></font></td>";
                        echo "<td  class='numericvalcol'><font color='RED'><b>".$c_array[$akey]->size."</b></font></td>";
                        echo "<td  class='numericvalcol'><font color='RED'><b>".$c_array[$akey]->hardness."</b></font></td>";
                        echo "<td  class='numericvalcol'><font color='RED'><b>".$c_array[$akey]->quantity."</b></font></td>";
                        echo "<td  class='numericvalcol'><font color='RED'><b>".$c_array[$akey]->Total_dispatched."</b></font></td>";
                        echo "<td  class='numericvalcol'><font color='RED'><b>".$c_array[$akey]->Pending_order."</b></font></td>";
                        echo "<td  class='numericvalcol'><font color='RED'><b>".$c_array[$akey]->work_order_qauntity."</b></font></td>";
                        echo "<td  class='numericvalcol'><font color='RED'><b>".$c_array[$akey]->work_order_pending_to_dispatch."</b></font></td>";
                        ?>
                        <td>{!! Form::number("text_id[]",null,["class"=>"form-control input-sm".($errors->has('name')?" is-invalid":""),'id'=>'focus',]) !!}
                              {!! Form::hidden("hide[]",$c_array[$akey]->id,['id'=>'focus','readonly']) !!}</td>
                              <td style="vertical-align: middle" align="center">{!! Form::label($c_array[$akey]->note,$sc_array[$akey]->note,['id'=>'focus','readonly']) !!}</td>
                                <td style="vertical-align: middle" align="center">
                                  <input type="checkbox"  name= "chklistitem[]" id="chklistitem"  value= "{{
                                    $c_array[$akey]->id }} "  >
                                </td>
                                <td style="vertical-align: middle" align="center">
                                    <input type='checkbox' name='chklistdel[]' id='chklistdel[]'  value= "{{
                                      $c_array[$akey]->id }} " >
                                </td>
                            <?php
                            //$d = $d + $cwo_array[$akey]->Quantity;
                            $quantity = $quantity + $c_array[$akey]->quantity;
                            $Total_dispatched=$Total_dispatched + $c_array[$akey]->Total_dispatched;
                            $Pending_order=$Pending_order + $c_array[$akey]->Pending_order;
                            $work_order_qauntity=$work_order_qauntity + $c_array[$akey]->work_order_qauntity;
                            $work_order_pending_to_dispatch=$work_order_pending_to_dispatch + $c_array[$akey]->work_order_pending_to_dispatch;

                              $count++;
                      }
              }
        }
        if($quantity!=0 && $count>0)
        {
              echo "<tr>";
              echo "<td colspan='8'align='center'><font color='Green'><b>Total ($cvalue)($svalue)</b></font></td>";
              echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$quantity."</b></u></font></td>";
              echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$Total_dispatched."</b></u></font></td>";
              echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$Pending_order."</b></u></font></td>";
              echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$work_order_qauntity."</b></u></font></td>";
              echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$work_order_pending_to_dispatch."</b></u></font></td>";
              echo "<td colspan='4'></td>";
       }
        $compo_quantity = $compo_quantity + $quantity;
        $compo_Total_dispatched=$compo_Total_dispatched + $Total_dispatched;
        $compo_Pending_order=$compo_Pending_order + $Pending_order;
        $compo_work_order_qauntity=$compo_work_order_qauntity + $work_order_qauntity;
        $compo_work_order_pending_to_dispatch=$compo_work_order_pending_to_dispatch + $work_order_pending_to_dispatch;
        echo"</tr>";
      }

      echo "<tr>";
      echo "<td colspan='8'align='center'><font color='Green'><b>Total ($cvalue)</b></font></td>";
      echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$compo_quantity."</b></u></font></td>";
      echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$compo_Total_dispatched."</b></u></font></td>";
      echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$compo_Pending_order."</b></u></font></td>";
      echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$compo_work_order_qauntity."</b></u></font></td>";
      echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$compo_work_order_pending_to_dispatch."</b></u></font></td>";
      echo "<td colspan='4'></td>";
      echo"</tr>";

      $final_quantity=$final_quantity + $compo_quantity ;
      $final_Total_dispatched=$final_Total_dispatched + $compo_Total_dispatched;
      $final_Pending_order=$final_Pending_order + $compo_Pending_order;
      $final_work_order_qauntity=$final_work_order_qauntity + $compo_work_order_qauntity;
      $final_work_order_pending_to_dispatch=  $final_work_order_pending_to_dispatch + $compo_work_order_pending_to_dispatch;
    }
    echo "<tr>";
    echo "<td colspan='8'align='center'><font color='Green'><b>Total</b></font></td>";
    echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$final_quantity."</b></u></font></td>";
    echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$final_Total_dispatched."</b></u></font></td>";
    echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$final_Pending_order."</b></u></font></td>";
    echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$final_work_order_qauntity."</b></u></font></td>";
    echo "<td  class='numericvalcol'><font color='Blue'><u><b>".$final_work_order_pending_to_dispatch."</b></u></font></td>";
    echo "<td></td>";
    echo "<td></td>";
    echo "<td></td>";
    echo "<td></td>";
    echo"</tr>";
    echo "</table>";
 ?>
 <div id='DivIdToPrint' style="display:none">
<?php
   echo "  <table border='1' style='width:100%'>

         <thead class='bg-dark'>";

       $htmml1 = "";
       echo "<tr>";
         echo "<th >सेल्स आर्डर न.</th>";
         echo "<th >तारीख़</th>";
         echo "<th >पार्टी नाम</th>";
         echo "<th >बुकिंग</th>";
         echo "<th >रेश्यो</th>";
         echo "<th >रेट</th>";
         echo "<th >फाइनल साइज</th>";
         echo "<th >सेमि फाइनल साइज</th>";
         echo "<th >टोटल आर्डर(Kg)</th>";
         echo "<th >टोटल डिस्पैच</th>";
         echo "<th >पेंडिंग आर्डर</th>";
         echo "<th >वर्क आर्डर आपेल</th>";
         echo "<th >वर्क आर्डर बाकी</th>";
         echo "<th>नोट</th>";
         echo "</tr>";
         echo "</thead>";

       $final_t = 0;
       if(empty($c_array[0]))
       {
         ?>
         <tr>
           <td style="vertical-align: middle" align="center" colspan="12"><font color='RED'><h2><b>No Data Found</b></h2></font></td>
           <tr>
       <?php

       }

       $final_quantity=0;
       $final_Total_dispatched=0;
       $final_Pending_order=0;
       $final_work_order_qauntity=0;
       $final_work_order_pending_to_dispatch=0;
         foreach($compo1 AS $ckey => $cvalue)
         {
           $t=0;
           $s_count = 0;
           $compo_quantity = 0;
           $compo_Total_dispatched=0;
           $compo_Pending_order=0;
           $compo_work_order_qauntity=0;
           $compo_work_order_pending_to_dispatch=0;

           foreach($size1 AS $skey => $svalue)
           {
           $d=0;
           $count=0;
           $quantity = 0;
           $Total_dispatched=0;
           $Pending_order=0;
           $work_order_qauntity=0;
           $work_order_pending_to_dispatch=0;

           foreach($c_array AS $akey => $avalue)
           {

                 if($c_array[$akey]->size == $svalue && $c_array[$akey]->composition == $cvalue)
                 {
                   if($c_array[$akey]->quantity != 0)
                   {
                     echo "<tr class='normalRow'>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->id."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->so_date."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->name."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->booking."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->composition."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->rate."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->size."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->hardness."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->quantity."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->Total_dispatched."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->Pending_order."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->work_order_qauntity."</b></font></td>";
                       echo "<td><font color='RED'><b>".$c_array[$akey]->work_order_pending_to_dispatch."</b></font></td>";
                       ?>
                          <td style="vertical-align: middle" align="center">{!! Form::label($c_array[$akey]->note,$sc_array[$akey]->note,['id'=>'focus','readonly']) !!}</td>

             <?php
             $quantity = $quantity + $c_array[$akey]->quantity;
             $Total_dispatched=$Total_dispatched + $c_array[$akey]->Total_dispatched;
             $Pending_order=$Pending_order + $c_array[$akey]->Pending_order;
             $work_order_qauntity=$work_order_qauntity + $c_array[$akey]->work_order_qauntity;
             $work_order_pending_to_dispatch=$work_order_pending_to_dispatch + $c_array[$akey]->work_order_pending_to_dispatch;

               $count++;


                   }
                 }


           }
           $compo_quantity = $compo_quantity + $quantity;
           $compo_Total_dispatched=$compo_Total_dispatched + $Total_dispatched;
           $compo_Pending_order=$compo_Pending_order + $Pending_order;
           $compo_work_order_qauntity=$compo_work_order_qauntity + $work_order_qauntity;
           $compo_work_order_pending_to_dispatch=$compo_work_order_pending_to_dispatch + $work_order_pending_to_dispatch;


         }
         echo "<tr>";
         echo "<td colspan='8'align='center'><font color='Green'><b>Total ($cvalue)</b></font></td>";
         echo "<td><font color='Blue'><u><b>".$compo_quantity."</b></u></font></td>";
         echo "<td><font color='Blue'><u><b>".$compo_Total_dispatched."</b></u></font></td>";
         echo "<td><font color='Blue'><u><b>".$compo_Pending_order."</b></u></font></td>";
         echo "<td><font color='Blue'><u><b>".$compo_work_order_qauntity."</b></u></font></td>";
         echo "<td><font color='Blue'><u><b>".$compo_work_order_pending_to_dispatch."</b></u></font></td>";
         echo "<td></td>";

         echo"</tr>";


         $final_quantity=$final_quantity + $compo_quantity ;
         $final_Total_dispatched=$final_Total_dispatched + $compo_Total_dispatched;
         $final_Pending_order=$final_Pending_order + $compo_Pending_order;
         $final_work_order_qauntity=$final_work_order_qauntity + $compo_work_order_qauntity;
         $final_work_order_pending_to_dispatch=  $final_work_order_pending_to_dispatch + $compo_work_order_pending_to_dispatch;
       }
       echo "<tr>";
       echo "<td colspan='8'align='center'><font color='Green'><b>Total</b></font></td>";
       echo "<td><font color='Blue'><u><b>".$final_quantity."</b></u></font></td>";
       echo "<td><font color='Blue'><u><b>".$final_Total_dispatched."</b></u></font></td>";
       echo "<td><font color='Blue'><u><b>".$final_Pending_order."</b></u></font></td>";
       echo "<td><font color='Blue'><u><b>".$final_work_order_qauntity."</b></u></font></td>";
       echo "<td><font color='Blue'><u><b>".$final_work_order_pending_to_dispatch."</b></u></font></td>";
       echo "<td></td>";

       echo"</tr>";
       echo "</table>";?>
</div>

@endguest
@stop
</div>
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
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
