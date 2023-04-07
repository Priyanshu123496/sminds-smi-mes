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
<font size='5px'><b>Melting Index List</b></font>
</center><br>

<?php // print_r($sv_qry) ;
//echo $qry_txt;
?>

<div class="userflex-container">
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
                <th>Date</th>

                <th>Melting Batch No</th>
                <th>Melting Composition</th>
                <th>Brass Weight</th>
                <th>Brass Composition</th>
                <th>Zinc Weight</th>
                <th>Copper Weight</th>
                <th>Total Weight</th>
        </thead>
        <tbody>
        <?php
               if(count($sv_qry) > 0) {
                  $copper_total = 0 ; $zinc_total = 0; $ftotal = 0;
               foreach($sv_qry as  $key => $value) { ?>
               <tr>
                   <td><?php echo date('d-m-Y H:i:s' , strtotime($sv_qry[$key]->time_m)); ?></td>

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
                 <td colspan="5" style='text-align:left'>Total</td>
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
                        <td colspan='7' style='text-align:center'><font style='color:red'>No Records found!</font></td>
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
