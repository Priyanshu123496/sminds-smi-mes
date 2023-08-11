@extends ('layouts.dashboard')
@section('section')


<form style='justify-content-center' method="post" name="frm" id="frm" action="{{action('stockController@index')}}" class="form-inline" enctype='multipart/form-data'>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size: 2.5rem">Stock Entry List</h1></center><br>



<div class='userflex-container'>


<div>
<a onclick="printDiv();"  class="btn btn-primary" >Print</a>
</div>

<div>
<a href="{{url('/stock/list')}}"  class="btn btn-primary">Clear Selection</a>
</div>

<div>
         <label for="searchstatus">From Date:&nbsp;</label>
         <input  id="searchdate" placeholder="From Date" name="fromdate"
         type="date" id="fromdate"    value='<?php  echo $fromdate;?>'   class="form-control input-sm " />
</div>

<div>
         <label for="searchstatus">To Date:&nbsp;</label>
         <input  id="todate" placeholder="To Date" name="todate"
         type="date"   value='<?php  echo $todate;?>'   class="form-control input-sm " />
</div>

<div>
      <label style='font-weight: normal;font-size: 13px;'>Composition :&nbsp;</label>
      <input list="compo"onfocus='this.select()' name="compo" id="compo1" value='<?php echo $compo?>'  class="form-control input-sm">
      <datalist id="compo" name="compo">
          <?php
          foreach ($compositions as $key => $value)
          {
            echo "<option value='".$compositions[$key]->compo_name."' >".$compositions[$key]->compo_name."</option>";
          }
          ?>
      </datalist>

</div>



<div>
<input type="submit" id="submit" name='submit' class="btn btn-primary display"  value='Display'>
</div>

</div>

<hr/>

<?php //print_r($transport_ledger_data);  ?>

<div class="tableFixHead" style='overflow-x:scroll;margin:0.5%;padding:0px;'>
    <table  class='table table-bordered table-condensed' style='padding:0px;margin-left:0px;word-wrap:break-word;border:1px solid #ccc;vertical-align:top;' id='potable'>
       <thead>
      <tr>
           <th style='vertical-align:top;width:45px;'>
            <div style='text-align:left;vertical-align:top'>Stock Id</div>
           </th>           
            <th style='vertical-align:top;width:45px;' >
                <div style='text-align:left;vertical-align:top'>Date</div>
            </th>
            <th style='vertical-align:top;width:105px;'>
                 <div style='text-align:left;vertical-align:top'>Composition</div>
            </th>
            <th style='vertical-align:top;width:45px;'>
                <div>Size</div>
            </th>
            <th style='vertical-align:top;width:45px;'>
                <div>Hardness</div>
            </th>
            <th style='vertical-align:top;width:45px;text-align:right'>
                <div>Weight</div>
            </th>
      </tr>     
</thead>
<tbody>
         <?php
        if($stock_data !='') 
            {
                $temptotal = 0;
                $grandtotal = 0;
               // print_r($distinct_compositions[0]);exit;
               
                foreach($distinct_compositions as $dvalue)
                    {
                        foreach($stock_data  as $key=>$value)
                            {          
                                        
                                        if($dvalue->compositions == $stock_data[$key]->compositions)                      
                                        {
                                            
                                            ?> <tr>
                                                <td>
                                                <a class="btn btn-primary"
                                                    href="{{url('stock/updatestock/'.$stock_data[$key]->id)}}">
                                                    {{ $stock_data[$key]->id   }} </a>
                                                    
                                                </td>
                                                    <td><?php echo date('d-m-Y' , strtotime($stock_data[$key]->time_e));?> </td>
                                                    <td><?php echo $stock_data[$key]->compositions ;?></td>
                                                    <td><?php echo $stock_data[$key]->size ;?></td>
                                                    <td><?php echo $stock_data[$key]->hardness ;?></td>
                                                    <td style='text-align:right' ><?php echo $stock_data[$key]->weight ;?></td>
                                                </tr>
                                                <?php
                                                $temptotal = $temptotal + $stock_data[$key]->weight;
                                        }  
                            }  
                            ?>
                            <tr>
                                <td colspan='5' style='text-align:right'>Total</td>
                                <td style='text-align:right;font-weight:bold'>
                                <?php 
                                echo number_format($temptotal,2); 
                                 
                                 $grandtotal = $grandtotal + $temptotal;
                                 $temptotal = 0;
                                 ?>
                                </td>
                            </tr>
                            <?php
                           
                    }         
                    ?>
                    <tr>
                        <td colspan='5' style='text-align:right;font-weight:bold'>Grand Total</td>
                        <td style='text-align:right;font-weight:bold'>
                        <?php 
                        echo number_format($grandtotal,2); 
                        
                         ?>
                        </td>
                    </tr>
                    <?php   
                ?>
                
               <?php
            }
        else{
                 //$compstring = strncmp($dvalue->compositions , $stock_data[$key]->compositions, 4 );
                          // if($compstring == 0)    
                ?>    
                <tr>
                    <td colspan='6' style='text-align:center;padding:5px;color:red'>No Records Found</td>
                </tr>
        <?php } ?>
</tbody>
</table>
</form>

<div id="DivIdToPrint" class="details" style="display:none">
    <table border='1' id='test'  style='width:100%' cellspacing='0' cellpadding='3'>
            <thead>
            <tr>
                <td>Date</td>
                <td>Composition</td>
                <td>Size</td>
                <td>Hardness</td>
                <td>Weight</td>
            </tr>
           </thead>
           <tbody>
           <?php if($stock_data !='')
                    {
                        foreach($stock_data as $key => $value) {
                            ?>
                            <tr>
                                <td><?php echo date('d-m-Y' , strtotime($stock_data[$key]->time_e));?> </td>
                                <td><?php echo $stock_data[$key]->compositions ;?></td>
                                <td><?php echo $stock_data[$key]->size ;?></td>
                                <td><?php echo $stock_data[$key]->hardness ;?></td>
                                <td><?php echo $stock_data[$key]->weight ;?></td>
                            </tr>
                            <?php 
                        }
                    }
                else{
                        ?>    
                        <tr>
                            <td colspan='5' style='text-align:center;padding:5px;color:red'>No Records Found</td>
                        </tr>
                <?php } ?>
           </tbody>
    </table>
</div>
@stop
<script>
 //=======================================================================================   
function compovalidation()
{
  var compo = document.getElementById('compo1').value;
  //alert(compo);
  var compoarray = <?php echo $compositions ;?>;
  //console.log(compoarray);
  var compo_flag = 0;
  for(var i=0; i < compoarray.length; i++)
  {
    if(compoarray[i].compo_name == compo)
    {
      compo_flag = 1;
      break;
    }
    else
    {
      compo_flag = 0;
    }

  }
  if(compo_flag == 0 && compo != '')
  {
    alert('Please Select Valid Composition');
    $('#compo1').val('');
    $('#compo1').focus();
  }
}

//=================================================================================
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
