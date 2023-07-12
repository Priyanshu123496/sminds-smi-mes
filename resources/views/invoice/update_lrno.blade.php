@extends('layouts.dashboard')
@section('section')
<style>label{font-weight: normal;font-size: 13px;}</style>
<form method="post" action="{{url('/invoice/update_lrno')}}" class="form-inline" name="form" enctype="multipart/form-data">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
 
<center>
 <font size='5px'><b>Update Lr No / Ewaybill No</b></font>
</center>
<br><br>

<div class="userflex-container">
<div><label for="from">From Date :&nbsp; </label><input type="date" class="form-control input-sm" name="from" id="from" value='<?php echo $from;?>'></div>

<div><label for="from">To Date :&nbsp;</label><input type="date" class="form-control input-sm" name="to" value='<?php echo $to;?>'  value='<?php echo $to;?>'></div>

      <div >  
      <a  href="{{url('/invoice/update_lrno')}}"><input style='margin-top:0px' type="button" name="submit" value="Clear Selection" id="login-button" class="btn btn-primary" ></a>
      </div>

      
      <div>
      <input style='margin-top:0px' type="submit" id="submit" name="submit" class="btn btn-primary" value="Display">  
      </div>


      
</div>      

<div class="tableFixHead"  style='width:99%;margin:0.5%;padding:0px;'>
<table id='demo' >
<thead>
<tr>
<th>Inv Date</th>    
<th>Inv No.</th>  
<th>Party Name</th>  
<th>Composition</th>  
<th>Quantity</th>
<th>Rate</th>
<th>Paid</th>
<th>Lr No.</th>
<th>Ewaybill No.</th>

</tr>
</thead>
<tbody>
 
<?php $index = 1;
foreach($Pending_lrno_inv_data as $key => $value)
 {
    $invid =  $Pending_lrno_inv_data[$key]->id;
    ?>
    <tr>
    <td><?php echo date('d-m-Y' , strtotime($Pending_lrno_inv_data[$key]->date)) ;?></td>    
    <td><?php echo $Pending_lrno_inv_data[$key]->inv_no  ;?></td>  
    <td><?php echo $Pending_lrno_inv_data[$key]->party_name ;?></td>  
    <td><?php echo $Pending_lrno_inv_data[$key]->compo ;?></td>  
    <td><?php echo $Pending_lrno_inv_data[$key]->quantity ;?></td>    
    <td><?php echo $Pending_lrno_inv_data[$key]->rate ;?></td>  
    <td style='text-align:right'><?php echo $Pending_lrno_inv_data[$key]->Frieght_paid ;?>&nbsp;&nbsp;</td>  
    <td><input type="number"   step='any' class="form-control input-sm lr" name="lr[<?php echo $invid;?>]" id="lr<?php echo $index;?>" style="width:70px" value="<?php echo $Pending_lrno_inv_data[$key]->lr ;?>" ></td>
    <td><input type="text"  class="form-control input-sm ebn" name="ebn[<?php echo $invid;?>]" id="ebn<?php echo $index;?>" style="width:120px" value="<?php echo $Pending_lrno_inv_data[$key]->ebn ;?>"></td> 
   </tr>

    <?php 
    $index++;

} ?>

</tbody>
</table>



</div>
<br><br>
<div align='center'>
      <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Update Lr No" onclick='return validate_lrebn();'>  
      </div>

</form>

@stop
<script>

//check if at least one textbox is having value greater than zero
function validate_lrebn()
{

        var chkcountern1 = 0;
        var chkcountern2 = 0
        var lrtxts  = document.getElementsByClassName("lr");
        var ebntxts = document.getElementsByClassName("ebn");
        //alert(checkboxs.length);

        for(var i=0,l=lrtxts.length;i<l;i++)
          {
                      if(lrtxts[i].value > 0)
                      {
                        chkcountern1++;

                      }
          }
        for(var i=0,l=ebntxts.length;i<l;i++)
          {
                      if(ebntxts [i].value > 0)
                      {
                        chkcountern2++;

                      }
          }  
        if(chkcountern1 <=0 && chkcountern2 <=0)
          {            
            alert("Please enter a positive numeric value in at least one textbox");
            return false;
          }
       else
          {
            let text = "Are you sure  ?";
            if (confirm(text) == true)
                {
                  return true;
                }
            else{
                  return false;
                }
          }


}
</script>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>

@endsection
