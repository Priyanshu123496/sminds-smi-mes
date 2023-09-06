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
                <th rowspan='2'></th>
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
                   <td><?php echo date('d-m-Y' , strtotime($sv_qry[$key]->time_m)); ?></td>
                  
                  
                   <td align='left'>
                   
                    <label id='brass_pocmb_lbl<?php echo $sv_qry[$key]->ID; ?>'><?php echo $sv_qry[$key]->brass_purchase_inv_id; ?></label>
                    <select name='brass_pocmb[<?php echo $sv_qry[$key]->ID; ?>]' id='brass_pocmb<?php echo $sv_qry[$key]->ID; ?>'  class="form-control input-sm"  style='width:100%;display:none;margin:0;padding:0' >                                    
                             <option value="-1"  <?php if($sv_qry[$key]->brass_purchase_inv_id == -1) { ?> selected <?php } ?> >Old Stock</option>
                              <?php                              
                              foreach($inv_Brass as $bkey => $bvalue)
                                    {                
                                      ?>
                                      <option value='<?php echo $inv_Brass[$bkey]->INWID;?>' <?php if($sv_qry[$bkey]->brass_purchase_inv_id == $inv_Brass[$bkey]->INWID ) { ?> selected <?php } ?>  ><?php echo $inv_Brass[$bkey]->inv_no.'-'.$inv_Brass[$bkey]->party_name;?></option>
                              <?php }  
                                 
                          ?>
                        </select>  
                   </td>

                   <td align='left'>                   
                    <label id='Zn_pocmb_lbl<?php echo $sv_qry[$key]->ID; ?>'><?php echo $sv_qry[$key]->zinc_purchase_inv_id;?></label>
                        <select name='Zn_pocmb[<?php echo $sv_qry[$key]->ID; ?>]' id='Zn_pocmb<?php echo $sv_qry[$key]->ID; ?>'  class="form-control input-sm"  style='width:100%;display:none;margin:0;padding:0' >                                    
                             <option value="-1"  <?php if($sv_qry[$key]->zinc_purchase_inv_id == -1) { ?> selected <?php } ?> >Old Stock</option>
                              <?php                              
                              foreach($inv_Zinc as $zkey => $zvalue)
                                    {                
                                      ?>
                                      <option value='<?php echo $inv_Zinc[$zkey]->INWID;?>' <?php if($sv_qry[$key]->zinc_purchase_inv_id == $inv_Zinc[$zkey]->INWID ) { ?> selected <?php } ?>  ><?php echo $inv_Zinc[$zkey]->inv_no.'-'.$inv_Zinc[$zkey]->party_name;?></option>
                              <?php }  
                                 
                          ?>
                        </select>  
                   </td>

                   <td align='left'>
                        <label id='Cu_pocmb_lbl<?php echo $sv_qry[$key]->ID; ?>'><?php echo $sv_qry[$key]->copper_purchase_inv_id; ?></label>
                        <select name='Cu_pocmb[<?php echo $sv_qry[$key]->ID; ?>]' id='Cu_pocmb<?php echo $sv_qry[$key]->ID; ?>'  class="form-control input-sm"  style='width:100%;display:none;margin:0;padding:0' >                                    
                             <option value="-1"  <?php if($sv_qry[$key]->copper_purchase_inv_id == -1) { ?> selected <?php } ?> >Old Stock</option>
                              <?php                              
                              foreach($inv_Copper as $ckey => $cvalue)
                                    {                
                                      ?>
                                      <option value='<?php echo $inv_Copper[$ckey]->INWID;?>' <?php if($sv_qry[$key]->copper_purchase_inv_id == $inv_Copper[$ckey]->INWID ) { ?> selected <?php } ?>  ><?php echo $inv_Copper[$ckey]->inv_no.'-'.$inv_Copper[$ckey]->party_name;?></option>
                              <?php }  
                                 
                          ?>
                        </select>  
                   </td>

                   <td>
                       <?php echo $sv_qry[$key]->melting_batch_no; ?>
                   </td>
                   <td>
                    <?php echo $sv_qry[$key]->melting_compo ;?>
                   </td>
                   <td>
                       <label id='brass_wt_lbl<?php echo $sv_qry[$key]->ID; ?>'><?php echo $sv_qry[$key]->brass_wt; ?></label> 
                       <input type='number' class='form-control input-sm' name='brass_wt[<?php echo $sv_qry[$key]->ID; ?>]' value='<?php echo $sv_qry[$key]->brass_wt; ?>' id='brass_wt<?php echo $sv_qry[$key]->ID; ?>' style='display:none;width:70%; margin-left:0;margin-right:0' />
                       </td>    
                   <td>
                       <label id='brass_compo_lbl<?php echo $sv_qry[$key]->ID; ?>'><?php echo $sv_qry[$key]->brass_compo; ?></label>
                       <input type='number' class='form-control input-sm' name='brass_compo[<?php echo $sv_qry[$key]->ID; ?>]'  value='<?php echo $sv_qry[$key]->brass_compo; ?>' id='brass_compo<?php echo $sv_qry[$key]->ID; ?>' style='display:none;width:70%; margin-left:0;margin-right:0' />
                   </td>

                   <td>
                     
                      <label id='zinc_wt_lbl<?php echo $sv_qry[$key]->ID; ?>'><?php echo $sv_qry[$key]->zinc_wt; ?></label>
                       <input type='number' class='form-control input-sm'  name='zinc_wt[<?php echo $sv_qry[$key]->ID; ?>]' oninput='recal_total(<?php echo $sv_qry[$key]->ID; ?>);'  value='<?php echo $sv_qry[$key]->zinc_wt; ?>' id='zinc_wt<?php echo $sv_qry[$key]->ID; ?>' style='display:none;width:70%; margin-left:0;margin-right:0' />
                   </td>

                   <td>
                    
                       <label id='copper_wt_lbl<?php echo $sv_qry[$key]->ID; ?>'><?php echo $sv_qry[$key]->copper_wt; ?></label>
                       <input type='number' class='form-control input-sm' name='copper_wt[<?php echo $sv_qry[$key]->ID; ?>]' oninput='recal_total(<?php echo $sv_qry[$key]->ID; ?>);'  value='<?php echo $sv_qry[$key]->copper_wt; ?>' id='copper_wt<?php echo $sv_qry[$key]->ID; ?>' style='display:none;width:70%; margin-left:0;margin-right:0' />
                   </td>

                   <td>
                   <label id='subtotal<?php echo $sv_qry[$key]->ID; ?>'>
                   <?php echo $sv_qry[$key]->brass_wt + $sv_qry[$key]->zinc_wt + $sv_qry[$key]->copper_wt; ?>
                   </label>

                   </td>

                   <td>
                   <a class="btn btn-primary editbutton" title="Edit" onclick='edit_record(<?php echo $sv_qry[$key]->ID; ?>);' name='editbutton<?php echo $sv_qry[$key]->ID; ?>' id='editbutton<?php echo $sv_qry[$key]->ID; ?>'><i class="fa fa-pencil" ></i></a>
                   <button class="btn btn-success" type='submit' title="Save" onclick='return save_record(<?php echo $sv_qry[$key]->ID; ?>);' name='savebutton[]' value='<?php echo $sv_qry[$key]->ID; ?>' id='savebutton<?php echo $sv_qry[$key]->ID; ?>' style='display:none;' ><i class="fa fa-check"></i></button>
                   <a class="btn btn-danger" title="Cancel" name='cancelbutton<?php echo $sv_qry[$key]->ID; ?>' id='cancelbutton<?php echo $sv_qry[$key]->ID; ?>' style='display:none;' onclick='if (confirm("Are you sure ?") == true) { location.reload();  } else { return false;  }' ><i class="fa fa-close"></i></a> 
                  </td>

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
                 <td></td>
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

//=============================================================================================================  
function save_record(id)
{
  var brass_wt = 'brass_wt' + id;
var brass_wt_lbl = 'brass_wt_lbl' + id ;

var brass_compo = 'brass_compo' + id;
var brass_compo_lbl = 'brass_compo_lbl' + id;

var zinc_wt = 'zinc_wt' + id;
var zinc_wt_lbl = 'zinc_wt_lbl' + id ;

var copper_wt = 'copper_wt' + id ;
var copper_wt_lbl = 'copper_wt_lbl' + id;

var Cu_pocmb_lbl = 'Cu_pocmb_lbl' + id;
var Cu_pocmb = 'Cu_pocmb' + id;

var Zn_pocmb_lbl = 'Zn_pocmb_lbl' + id;
var Zn_pocmb = 'Zn_pocmb' + id ;

var brass_pocmb_lbl = 'brass_pocmb_lbl' + id;
var brass_pocmb =  'brass_pocmb' + id;

var savebutton   = 'savebutton' + id;
var cancelbutton = 'cancelbutton' + id;
var editbutton   = 'editbutton' + id;  

var invalid = 0;



var brass_wt_lbl_val = document.getElementById(brass_wt_lbl).innerHTML;
var brass_wt_val     = document.getElementById(brass_wt).value;

if(brass_wt_lbl_val !='' && parseFloat(brass_wt_lbl_val) > 0)
  {
    if(brass_wt_val == '' ||  parseFloat(brass_wt_val) <=0)
      {
        alert('Enter brass weight');
        document.getElementById(brass_wt).focus();
        invalid = 1;
        return false;

      }
  }



var brass_compo_lbl_val = document.getElementById(brass_compo_lbl).innerHTML;
var brass_compo_val     = document.getElementById(brass_compo).value;

if(brass_compo_lbl_val !='' && parseFloat(brass_compo_lbl_val) > 0)
  {
    if(brass_compo_val  == '' ||  parseFloat(brass_compo_val ) <=0)
      {
        alert('Enter brass composition');
        document.getElementById(brass_compo).focus();invalid = 1;
        return false;
      }
  }  


var zinc_wt_lbl_val = document.getElementById(zinc_wt_lbl).innerHTML;
var zinc_wt_val     = document.getElementById(zinc_wt).value;

if(zinc_wt_lbl_val !='' && parseFloat(zinc_wt_lbl_val) > 0)
  {
    if(zinc_wt_val == '' ||  parseFloat(zinc_wt_val) <=0)
      {
        alert('Enter zinc weight');
        document.getElementById(zinc_wt).focus();invalid = 1;
        return false;
      }
  }  

var copper_wt_lbl_val = document.getElementById(copper_wt_lbl).innerHTML;
var copper_wt_val     = document.getElementById(copper_wt).value;

if(copper_wt_lbl_val !='' && parseFloat(copper_wt_lbl_val) > 0)
  {
    if(copper_wt_val == '' ||  parseFloat(copper_wt_val) <=0)
      {
        alert('Enter copper weight');
        document.getElementById(copper_wt).focus();invalid = 1;
        return false;
      }
  }    

if(invalid == 0)
{
  form.submit();
}



}

//=============================================================================================================
function edit_record(id)
{
  var brass_wt = 'brass_wt' + id;
var brass_wt_lbl = 'brass_wt_lbl' + id ;

var brass_compo = 'brass_compo' + id;
var brass_compo_lbl = 'brass_compo_lbl' + id;

var zinc_wt = 'zinc_wt' + id;
var zinc_wt_lbl = 'zinc_wt_lbl' + id ;

var copper_wt = 'copper_wt' + id ;
var copper_wt_lbl = 'copper_wt_lbl' + id;

var Cu_pocmb_lbl = 'Cu_pocmb_lbl' + id;
var Cu_pocmb = 'Cu_pocmb' + id;

var Zn_pocmb_lbl = 'Zn_pocmb_lbl' + id;
var Zn_pocmb = 'Zn_pocmb' + id ;

var brass_pocmb_lbl = 'brass_pocmb_lbl' + id;
var brass_pocmb =  'brass_pocmb' + id;

var savebutton   = 'savebutton' + id;
var cancelbutton = 'cancelbutton' + id;
var editbutton   = 'editbutton' + id;  

document.getElementById(brass_wt).style.display     = 'inline';
document.getElementById(brass_wt_lbl).style.display = 'none';

document.getElementById(brass_compo).style.display     = 'inline';
document.getElementById(brass_compo_lbl).style.display = 'none';

document.getElementById(zinc_wt).style.display     = 'inline';
document.getElementById(zinc_wt_lbl).style.display = 'none';

document.getElementById(copper_wt).style.display     = 'inline';
document.getElementById(copper_wt_lbl).style.display = 'none';

document.getElementById(Zn_pocmb).style.display     = 'inline';
document.getElementById(Zn_pocmb_lbl).style.display = 'none';

document.getElementById(Cu_pocmb).style.display     = 'inline';
document.getElementById(Cu_pocmb_lbl).style.display = 'none';

document.getElementById(brass_pocmb).style.display     = 'inline';
document.getElementById(brass_pocmb_lbl).style.display = 'none';

document.getElementById(savebutton).style.display     = 'inline';
document.getElementById(cancelbutton).style.display   = 'inline';
document.getElementById(editbutton).style.display     = 'none';

const collection = document.getElementsByClassName("editbutton");
for (let i = 0; i < collection.length; i++) {
  collection[i].style.display = "none";
}

//alert(id);
} 
//============================================================================================================
function recal_total(id)
{
  var subtotal_lbl_id = 'subtotal' + id;
  var copper_wt = 'copper_wt' + id ;
  var zinc_wt = 'zinc_wt' + id;

  if(document.getElementById(copper_wt).value != '' && document.getElementById(zinc_wt).value != '')
  {  
  document.getElementById(subtotal_lbl_id).innerHTML = parseFloat(document.getElementById(copper_wt).value) + parseFloat(document.getElementById(zinc_wt).value);
  }
}

//=============================================================================================================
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