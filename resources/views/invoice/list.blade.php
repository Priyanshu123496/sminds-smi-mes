@extends('layouts.dashboard')
@section('section')
<style>label{font-weight: normal;font-size: 13px;}</style>
<form method="post" action="{{url('/invoice/list')}}" class="form-inline" name="form" enctype="multipart/form-data">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<?php
   $year=date('Y');
  ?>

 <?php //print_r($SUBTOTALArr);  //echo '<br>';  $WO_count = count($WOSArr);?>
 <?php // print_r($SIZEArr); //echo '<br>';?> 
 <?php //echo  $invoice_data;?>  
 <?php 

 //echo $SUBTOTALArr[0];
//echo $WO_count = count($CO_count); echo '<br>';
//echo $WOSArr[0]; echo '<br>';
//echo $WOSArr[1]; echo '<br>';
//for($i = 0 ; $i <= $WO_count ; $i++)
 {
  // echo $cvalue = $COMPOArr[$i] ; echo '<br>';
   //echo  $sub   =  $SUBTOTALArr[$i];   echo '<br>';
 } 
//echo '$eway_datas'.$eway_datas;
?>

  
<center>
 <font size='5px'><b>Sales -Invoice List</b></font>
</center>

<div class="userflex-container">
      <div>  
      <a href="{{url('/invoice/list')}}"><input type="button" name="submit" value="Clear Selection" id="login-button" class="btn btn-primary" ></a>
      </div>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Display">  
      </div>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary"   value="Email">
      </div>

      <?php
      if($eflag == 0)
      {
      ?>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary"   value="generate pdf" formtarget='_blank' onclick="return validatepdfchkcount();">
      </div>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary"   value="generate transporter list"   onclick="return validatetrschkcount();" formtarget='_blank'>
      </div>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary"  value="generate XML" onclick="return validatexmlchkcount();" formtarget='_blank'>
      </div>


      <?php
      }
      ?>
</div>     
<br> 

<?php
 if($eflag == 0)
  {
      ?>
          <div class="userflex-container">
                <div><label for="from">From Date :&nbsp; </label><input type="date" class="form-control input-sm" name="from" id="from" value='<?php echo $from;?>'></div>

                <div><label for="from">To Date :&nbsp;</label><input type="date" class="form-control input-sm" name="to" value='<?php echo $to;?>'  value='<?php echo $to;?>'></div>

                <div><label for="from">Invoice No :&nbsp;</label><input type="number" name="invno" class="form-control input-sm"  value='<?php echo $batch;?>'></div>

                <div>
                            <label > Party Name :&nbsp;</label>
                            <input list="p_name" name="p_name" value="{{ $pname }}" id='p_name1' class="form-control input-sm"  >
                            <datalist id="p_name" name="p_name"  >
                            <?php
                              foreach ($sundry_data as $key => $value)
                              {
                                echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
                              }
                              ?>
                            </datalist>  

                  </div>

          </div>  
<?php
}
?>


</div>

  
<br>
    

      <div class="tableFixHead"  style='width:99%;margin:0.5%;padding:0px;'>
      <table id='demo' >
    <thead>

    <tr>
      <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style='vertical-align:top;'><div style="width:60px">
              Invoice No.</div>
            </th>
            <th style='vertical-align:top;'><div style="width:100px">
              Date</div>
            </th>
       
            <th style='vertical-align:top;'><div style="width:100px">
              Party Name</div>
              </th>
             <th style='vertical-align:top;'><div style="width:100px">
                    Composition</div>
                    </th>
            <th style='vertical-align:top;'><div style="width:50px">
                          Final Size</div>
                          </th>

            <th style='vertical-align:top;' class='numericvalcol'><div style="width:60px">
                  Quantity<br>(In Kg.)</div></th>


            <th style='vertical-align:top;'><div style="width:50px">Rate</div></th>

            <th style="vertical-align:top;"><div style="width:70px">LR No.</div></th>
       
            <th style="vertical-align:top;"><div style="width:70px"> Transport</div></th>
        
            <th style="vertical-align:top;"><div style="width:50px">Bundle</div></th>


            <th style="vertical-align:top;"><div style="width:50px">Mail_Status</div></th>


            <th style="vertical-align:top">
                all
                <br><input type="checkbox" name="all" id="all" onclick="select_all()">
             </th>
            <th style="vertical-align:top">
                     inv<br><input type="checkbox" name="allinv" id="allinv" class="chkdallinv" onclick="select_allinv()">
            </th>
           <th style="vertical-align:top">
                tc<br><input type="checkbox" name="alltc" id="alltc" class="chkdalltc" onclick="select_alltc()">
           </th>
           <th style="vertical-align:top" align="center">
                 pack_list<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="allpack" id="allpack" class="chkdallpack" onclick="select_allpack()">
           </th>
           <th style="vertical-align:top" align="center">
                envp<br>&nbsp;&nbsp;&nbsp;<input type="checkbox" name="allenve" id="allenve" class="chkdallenve" onclick="select_allenve()">
           </th>
           <th style="vertical-align:top" align="center">
                   transporter_list<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="alltrans" id="alltrans" class="chkdalltrans" onclick="select_alltrans()">
           </th>
           <th style="vertical-align:top" align="center">gen.XML
           <br>&nbsp;&nbsp;&nbsp;<input type="checkbox" name="allxml" id="allxml" class="chkdallxmlchks" onclick="select_allxml()">
           </th>
          </tr>
    </thead>
      
    <tbody>
      
<?php
if($eflag == 0)
{
  ?>
  @php
  //print_r($eway_datas);
  @endphp
  <?php
  if(sizeof($eway_datas) == 0)
  {
    echo "<tr>
      <td style='vertical-align: middle' align='center' colspan='18'>
        <font color='red'><b><h3>DATA NOT FOUND</h3></b>
        </font>
      </td>
    </tr>";
  }

  ?>
  <?php $calcfinalquantity = 0;  ?>
  @foreach($eway_datas as $final_data)



    <tr>
      <td align="center">
          <a class="btn btn-primary btn-sm"
             href="{{url('invoice/list/update/'.$final_data->inv_no)}}">
            {{ $final_data->inv_no  }} </a>
          </td>
        <td  align="center">{{date('d-m-Y',strtotime($final_data->date))}}</td>
        <td  align="center">{{$final_data->party_name}}</td>
        <td  align="center">{{$final_data->compo}}</td>
        <td  align="center">{{$final_data->size}}</td>
        <td   align="right">{{$final_data->final_qty}}</td>
        <td  align="center">{{$final_data->rate}}</td>
        <td  align="center">{{$final_data->lr}}</td>
        <td >{{$final_data->transport}}</td>
        <td  align="center">{{$final_data->total_bundle}}</td>
        <td  align="center">{{$final_data->post_status}}</td>
        <td><input type='checkbox' name='textall[]'readonly id="{{$final_data->inv_no}}"  class='textall' value="{{$final_data->inv_no}}" onclick="select_alltext(this)" ></td>
        <td><input type='checkbox' name='textallinv[]' readonly id="{{$final_data->inv_no}}"   class='textallinv'   value="{{$final_data->inv_no}}"  ></td>
        <td><input type='checkbox' name='textalltc[]' readonly id="{{$final_data->inv_no}}"  class='textalltc'    value="{{$final_data->inv_no}}"  ></td>
        <td align="center"><input type='checkbox' name='textallpack[]' readonly id="{{$final_data->inv_no}}" class='textallpack' value="{{$final_data->inv_no}}"  ></td>
        <td align="center"><input type='checkbox' name='textallenve[]' readonly id="{{$final_data->inv_no}}" class='textallenve' value="{{$final_data->inv_no}}"  ></td>
        <td align="center"><input type='checkbox' name='textalltrans[]' readonly id='trans' class='textalltrans' value="{{$final_data->inv_no}}"></td>
        <td align="center"><input type='checkbox' name='textallxml[]' readonly id='xml' class='textallxml' value="{{$final_data->inv_no}}"></td>
        </tr>

      <?php  $calcfinalquantity = $calcfinalquantity + $final_data->final_qty; ?>

    @endforeach
    
       <!--Anjali Omkar : 24-06-2022 : SMI-151 : Invoice list in reports - display the total weight qty of the displayed rows - total was already present. resolved css issue  -->
        <tr><td style='font-weight:bold;'>Total</td>
             <td colspan='4' ></td>
            <td style='text-align:right'>{{ $calcfinalquantity }}</td>
            <td colspan='12'></td>
        </tr>
<?php
}
else
{
?>
@if(empty($eway_datas))
<tr>
  <td style="vertical-align: middle" align="center" colspan="17">
    <font color='red'><b><h3>DATA NOT FOUND</h3></b>
    </font>
  </td>
</tr>

@endif


@foreach($eway_datas as $eway_data)
@foreach($eway_data as $final_data)

  <tr>
    <td style="vertical-align: middle" align="center">
        <a class="btn btn-primary btn-sm"
           href="{{url('invoice/list/update/'.$final_data->inv_no)}}">
          {{ $final_data->inv_no  }} </a>
        </td>
      <td style="vertical-align: middle" align="center">{{date('d-m-Y',strtotime($final_data->date))}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->party_name}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->compo}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->size}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->final_qty}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->rate}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->lr}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->transport}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->total_bundle}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->post_status}}</td>
      <td><input type='checkbox' name='textall[]'readonly id='textall[]'   class='textall' value="{{$final_data->inv_no}}" onclick="select_alltext(this)" ></td>
      <td><input type='checkbox' name='textallinv[]' readonly id='textallinv[]'   class='textallinv'   value="{{$final_data->inv_no}}"  ></td>
      <td><input type='checkbox' name='textalltc[]' readonly id='textalltc[]'  class='textalltc'    value="{{$final_data->inv_no}}"  ></td>
      <td><input type='checkbox' name='textallpack[]' readonly id='textallpack[]' class='textallpack' value="{{$final_data->inv_no}}"  ></td>
      <td><input type='checkbox' name='textalltrans[]' readonly id='textalltrans[]' class='textalltrans' value="{{$final_data->inv_no}}"></td>
      <td><input type='checkbox' name='textallenve[]' readonly id='textallenve[]' class='textallenve' value="{{$final_data->inv_no}}"  ></td>
      <td><input type='checkbox' name='textallxml[]' readonly id='textallxml[]' class='textallxml' value="{{$final_data->inv_no}}"></td>
    </tr>

  @endforeach
  @endforeach
<?php
}
?>
  </tbody>

  </table>
</div>

</form>

@stop

@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>

@endsection

<script>
function validatetrschkcount() 
{
  var count = 0;
   var noofcheckboxes = document.querySelectorAll(".textallxml");
   for(var i = 0; i < noofcheckboxes.length; i++) {
           if(noofcheckboxes[i].checked == true)
            {
              count++;
            }
        }
   //alert(count);   
  if(noofcheckboxes.length > 0)  
  {
      if(count <=  0)
      {
        alert('Please  select at least one invoice.');
        return false;
      }
      if(count > 5)
      {
        alert('Please select 5 (Max no of) invoices only');
        return false;
      }
  }
  else
  {
    alert('Please display invoices and select at least one invoice.');
    return false;
  }

}
//====================================================================================
function validatepdfchkcount()
{
  var count1 = 0;
  var count2 = 0;
  var count3 = 0;
  var count4 = 0;
   var noofcheckboxes1 = document.querySelectorAll(".textallinv"); //textalltc textallpack textallenve
   var noofcheckboxes2 = document.querySelectorAll(".textalltc"); 
   var noofcheckboxes3 = document.querySelectorAll(".textallpack");
   var noofcheckboxes4 = document.querySelectorAll(".textallenve");
   var selected = 0

   for(var i = 0; i < noofcheckboxes1.length; i++) {
           if(noofcheckboxes1[i].checked == true)
            {
              count1++;
              
            }
        }
  for(var j = 0; j < noofcheckboxes2.length; j++) {
           if(noofcheckboxes2[j].checked == true)
            {
              count2++;
            }
        }    
  for(var k = 0; k < noofcheckboxes3.length; k++) {
           if(noofcheckboxes3[k].checked == true)
            {
              count3++;
            }
        }      
  for(var m = 0; m < noofcheckboxes4.length; m++) {
           if(noofcheckboxes4[m].checked == true)
            {
              count4++;
            }
        }                    
  //alert(count1);   
  //alert(count2);   

  if(count1 <=0 && count2 <=0 && count3 <=0 && count4 <=0)
  {
    alert("Please select at least one checkbox to generate pdf");
    return false;
  }
  else if(count1 > 0)
  {
    if(count1 > 5)
      {
        alert('Please select 5 (Max no of) invoices only');
        return false;
      }
      
  }
  else if(count2 > 0)
  {
    if(count2 > 5)
      {
        alert('Please select 5 (Max no of) test certificate checkboxes only');
        return false;
      }      
  }
  else if(count3 > 0)
  {
    if(count3 > 5)
      {
        alert('Please select 5 (Max no of) packing list checkboxes only');
        return false;
      }      
  }
  else if(count3 > 0)
  {
    if(count3 > 5)
      {
        alert('Please select 5 (Max no of) envelope checkboxes only');
        return false;
      }      
  }
 else
 {
  return true;
 }

}
//====================================================================================

 //code(function) added by Anjali Omkar:31/01/2021: 
function validatexmlchkcount()
{     
   var count = 0;
   var noofcheckboxes = document.querySelectorAll(".textallxml");
   for(var i = 0; i < noofcheckboxes.length; i++) {
           if(noofcheckboxes[i].checked == true)
            {
              count++;
            }
        }
   //alert(count);   
  if(noofcheckboxes.length > 0)  
  {
      if(count <=  0)
      {
        alert('Please  select at least one invoice.');
        return false;
      }
      if(count > 5)
      {
        alert('Please select 5 (Max no of) invoices only');
        return false;
      }
  }
  else
  {
    alert('Please display invoices and select at least one invoice.');
    return false;
  }


}
//===========================================================================================
function select_all()
{
  var allinv=document.getElementById('allinv').checked;
  var alltc=document.getElementById('alltc').checked;
  var allpack=document.getElementById('allpack').checked;
  var allenve=document.getElementById('allenve').checked;
  var allxml = document.getElementById('allxml').checked

  if(allxml)
 {
  $(".textallxml").each(function (){
       $(this).prop("checked", false);
  });
 }
 else
 {
  $(".textallxml").each(function (){
       $(this).prop("checked", true);
  });
 }


  if(allinv)
 {
  $(".textallinv").each(function (){
       $(this).prop("checked", false);
  });
 }
 else
 {
  $(".textallinv").each(function (){
       $(this).prop("checked", true);
  });
 }

  if(alltc)
      {
        $(".textalltc").each(function (){
             $(this).prop("checked", false);
        });
      }
      else
      {
        $(".textalltc").each(function (){
             $(this).prop("checked", true);
        });
      }
      if(allpack)
      {
      $(".textallpack").each(function (){
           $(this).prop("checked", false);
      });
      }
      else
      {
      $(".textallpack").each(function (){
           $(this).prop("checked", true);
      });
      }
      if(allenve)
      {
      $(".textallenve").each(function (){
           $(this).prop("checked", false);
      });
      }
      else
      {
      $(".textallenve").each(function (){
           $(this).prop("checked", true);
      });
      }
   if ($("#all").is(':checked')) //chkdallxmlchks
   {   
        $(".chkdallxmlchks").each(function ()
        {
           $(this).prop("checked", true);

        });

        $(".chkdallinv").each(function ()
        {
           $(this).prop("checked", true);

        });

        $(".chkdalltc").each(function ()
        {
            $(this).prop("checked", true);
        });
        $(".chkdallpack").each(function ()
        {
             $(this).prop("checked", true);
        });
         $(".chkdallenve").each(function (){
              $(this).prop("checked", true);
         });

         $(".textall").each(function ()
         {
                   $(this).prop("checked", true);
         });
   }
   else
   {
    $(".chkdallxmlchks").each(function ()
        {
           $(this).prop("checked", false);

        });

      $(".chkdalltc").each(function (){
           $(this).prop("checked", false);
      });
      $(".chkdallpack").each(function (){
           $(this).prop("checked", false);
      });
      $(".chkdallenve").each(function (){
         $(this).prop("checked", false);
         });
     $(".chkdallinv").each(function (){
          $(this).prop("checked", false);
     });
     $(".textall").each(function ()
     {
               $(this).prop("checked", false);
     });
    }

    // set all checked checkbox count
    $("#select_count").html($("input.chkdallxmlchks:checked").length+" Selected");
    $("#select_count").html($("input.chkdallinv:checked").length+" Selected");
    $("#select_count").html($("input.chkdalltc:checked").length+" Selected");
    $("#select_count").html($("input.chkdallpack:checked").length+" Selected");
    $("#select_count").html($("input.chkdallenve:checked").length+" Selected");
}
</script>

<script>

function select_allxml()
{
  if ($("#allxml").is(':checked'))
  {
      $(".textallxml").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textallxml").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textallxml:checked").length+" Selected");
}

function select_allinv()
{
  if ($("#allinv").is(':checked'))
  {
      $(".textallinv").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textallinv").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textallinv:checked").length+" Selected");
}
</script>
<script>

function select_alltc()
{
  if ($("#alltc").is(':checked'))
  {
      $(".textalltc").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textalltc").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textalltc:checked").length+" Selected");
}
</script>
<script>

function select_allpack()
{
  if ($("#allpack").is(':checked'))
  {
      $(".textallpack").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textallpack").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textallpack:checked").length+" Selected");
}
</script>

<script>

function select_alltrans()
{
  if ($("#alltrans").is(':checked'))
  {
      $(".textalltrans").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textalltrans").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textalltrans:checked").length+" Selected");
}
</script>

<script>

function select_allenve()
{
  if ($("#allenve").is(':checked'))
  {
      $(".textallenve").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textallenve").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textallenve:checked").length+" Selected");
}
</script>
<script>

function select_alltext(x)
{
    var inv_no  = x.value;
    if(x.checked == false)
    {
      $('input:checkbox[id="' + inv_no + '"]').prop('checked',false);
    }
    else
    {
      $('input:checkbox[id="' + inv_no + '"]').prop('checked',true);
    }

}
</script>
