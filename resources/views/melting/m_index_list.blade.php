@extends('layouts.dashboard')

@section('section')
<style>
    label {
    font-weight: normal;
    font-size: 13px;
}
th{
    width:50px;
}

</style>


<form method="post" action="{{action('meltingController@melting_m_index_list')}}" class="form form-inline">
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<center>
<font size='5px'><b>Continuous Melting Weight</b></font>
</center><br>

<?php // print_r($sv_qry) ;
//echo $qry_txt;
?>

<div class="userflex-container">
      <div>
            <a onclick="printDiv();"  class="btn btn-primary" >Print</a>
      </div>

        <div>
            <label for="from">From Date:</label>
            <input type="date" class="form-control input-sm" name="from" id="from"  value='{{ $fromdate }}' >
        </div>

        <div>
            <label for="from">To Date:</label>
            <input type="date" class="form-control input-sm" name="to" id='to'  value='{{ $todate }}' >
        </div>



        <div>
            <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Display'  style='margin-top:0px'  onclick="return validate_mindex_Report();">
        </div>


        <div>
            <a href="{{url('/melting/melting_m_index_list')}}" style='margin-top:0px' class="btn btn-primary clear" >Clear Selection</a>
        </div>

</div>
<hr>
<div class="tableFixHead" style='padding:0px;margin:0px;'>
<table>

        <thead>
                <tr>   
                <th rowspan='2'>Date</th>
                <th colspan='3'>Purchase Invoice Number</th>
                <th rowspan='2'>Melting Batch No</th>
                <th rowspan='2' >Melting Composition</th>
                <th rowspan='2'>Brass Weight</th>
                <th rowspan='2'>Brass <br> Composition</th>
                <th rowspan='2'>Zinc <br>Weight</th>
                <th rowspan='2'>Copper Weight</th>
                
                <th rowspan='2'>Total Weight</th>
                </tr>

                <tr>                  
                  <th>P.Inv Brass</th>
                  <th>P.Inv Zinc</th>
                  <th>P.Inv Copper</th>     
                </tr>
        </thead>
        <tbody>
        <?php
               if(count($sv_qry) > 0) {
                  $copper_total = 0 ; $zinc_total = 0; $ftotal = 0;
               foreach($sv_qry as  $key => $value) { ?>
               <tr>
                   <td><?php echo date('d-m-Y H:i:s' , strtotime($sv_qry[$key]->time_m)); ?></td>
                  
                  
                   <td><?php echo $sv_qry[$key]->brass_purchase_inv_id; ?></td>
                   <td><?php echo $sv_qry[$key]->zinc_purchase_inv_id;?> </td>
                   <td><?php echo $sv_qry[$key]->copper_purchase_inv_id; ?></td>

                   
                   <td><?php echo $sv_qry[$key]->melting_batch_no; ?></td>
                   <td><?php echo $sv_qry[$key]->melting_compo ;?></td>
                   <td><?php echo $sv_qry[$key]->brass_wt; ?></td>
                   <td><?php echo $sv_qry[$key]->brass_compo; ?></td>

                   <td><?php echo $sv_qry[$key]->zinc_wt; ?></td>
                   <td><?php echo $sv_qry[$key]->copper_wt; ?></td>
                   <td><?php echo $sv_qry[$key]->brass_wt + $sv_qry[$key]->zinc_wt + $sv_qry[$key]->copper_wt; ?></td>

               </tr>

               <?php
                $zinc_total   = $zinc_total + $sv_qry[$key]->zinc_wt ;
                $copper_total = $copper_total + $sv_qry[$key]->copper_wt;
                $ftotal       = $ftotal +  $sv_qry[$key]->brass_wt + $sv_qry[$key]->zinc_wt + $sv_qry[$key]->copper_wt;

               }
               ?>
               <tr>
                 <td colspan="8" style='text-align:left'>Total</td>
                 <td><?php echo $zinc_total ; ?></td>
                 <td><?php echo $copper_total ;?></td>
                 <td><?php echo $ftotal ; ?></td>
               </tr>
               <?php
               }
               else
               {
                   ?>
                    <tr>
                        <td colspan='11' style='text-align:center'><font style='color:red'>No Records found!</font></td>
                    </tr>
                   <?php
               }

               ?>

        </tbody>
</table>
</div>

<div id="DivIdToPrint" class="details" style="display:none">
<center>
<font size='3px'><b>Continuous Melting Weight List</b></font>
</center><br>
    
    <table border='1' id='test'  style='width:100%'>
      <thead class="bg-dark" style="color: white">
      <tr>   
                <th rowspan='2'>Date</th>
                <th colspan='3'>Purchase Invoice Number</th>
                <th rowspan='2'>Melting Batch No</th>
                <th rowspan='2' >Melting Composition</th>
                <th rowspan='2'>Brass Weight</th>
                <th rowspan='2'>Brass <br> Composition</th>
                <th rowspan='2'>Zinc Weight</th>
                <th rowspan='2'>Copper Weight</th>
                
                <th rowspan='2'>Total Weight</th>
                </tr>

                <tr>                  
                  <th>P.Inv Brass</th>
                  <th>P.Inv Zinc</th>
                  <th>P.Inv Copper</th>     
                </tr>

      </thead>

      <tbody>
        <?php
               if(count($sv_qry) > 0) {
                  $copper_total = 0 ; $zinc_total = 0; $ftotal = 0;
               foreach($sv_qry as  $key => $value) { ?>
               <tr>
                   <td><?php echo date('d-m-Y H:i:s' , strtotime($sv_qry[$key]->time_m)); ?></td>
                  
                  
                   <td><?php echo $sv_qry[$key]->brass_purchase_inv_id; ?></td>
                   <td><?php echo $sv_qry[$key]->zinc_purchase_inv_id;?> </td>
                   <td><?php echo $sv_qry[$key]->copper_purchase_inv_id; ?></td>

                   
                   <td><?php echo $sv_qry[$key]->melting_batch_no; ?></td>
                   <td><?php echo $sv_qry[$key]->melting_compo ;?></td>
                   <td><?php echo $sv_qry[$key]->brass_wt; ?></td>
                   <td><?php echo $sv_qry[$key]->brass_compo; ?></td>

                   <td><?php echo $sv_qry[$key]->zinc_wt; ?></td>
                   <td><?php echo $sv_qry[$key]->copper_wt; ?></td>
                   <td><?php echo $sv_qry[$key]->brass_wt + $sv_qry[$key]->zinc_wt + $sv_qry[$key]->copper_wt; ?></td>

               </tr>

               <?php
                $zinc_total   = $zinc_total + $sv_qry[$key]->zinc_wt ;
                $copper_total = $copper_total + $sv_qry[$key]->copper_wt;
                $ftotal       = $ftotal +  $sv_qry[$key]->brass_wt + $sv_qry[$key]->zinc_wt + $sv_qry[$key]->copper_wt;

               }
               ?>
               <tr>
                 <td colspan="8" style='text-align:left'>Total</td>
                 <td><?php echo $zinc_total ; ?></td>
                 <td><?php echo $copper_total ;?></td>
                 <td><?php echo $ftotal ; ?></td>
               </tr>
               <?php
               }
               else
               {
                   ?>
                    <tr>
                        <td colspan='11' style='text-align:center'><font style='color:red'>No Records found!</font></td>
                    </tr>
                   <?php
               }

               ?>

        </tbody>
    </table>
</div>

<script>
function validate_mindex_Report()
{
    var vfromdate       = document.getElementById('from').value;//alert(vfromdate);
    var vtodate         = document.getElementById('to').value;//alert(vtodate);


    if((vfromdate == '' &&  vtodate != '') || (vfromdate !='' &&  vtodate == ''))
      {
        alert('Please select both from date and to date');
        return false;
      }
    else
      {
        var d1 = new Date(document.getElementById('from').value);  //alert(d1);
        var d2 = new Date(document.getElementById('to').value);  //alert(d2);

        var tempfromdate    =  d1.getDate();     //alert(d1.getDate());
        var tempfrommonth   =  d1.getMonth();    //alert(d1.getMonth());
        var tempfromyear    =  d1.getFullYear(); //alert(d1.getFullYear());


        var temptodate     = d2.getDate();       //alert(d2.getDate());
        var temptomonth    = d2.getMonth();      //alert(d2.getMonth());
        var temptoyear     = d2.getFullYear();   //alert(d2.getFullYear());

        if((tempfromyear >  temptoyear)   ||   ((tempfromyear  ==  temptoyear) &&  (tempfrommonth > temptomonth))  || ((tempfromyear  ==  temptoyear ) &&  (tempfrommonth == temptomonth) &&  (tempfromdate > temptodate)))
                  {
                    alert('From date must be less than or equal to To date');
                    document.getElementById("from").focus();
                    return false;
                  }
                else
                  {
                    return true;
                  }

      }
}
</script>


@endsection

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