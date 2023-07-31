@extends('layouts.dashboard')
@section('section')
<style>
    label , .col-form-label {
         font-size:14px;
         text-align:left;
    }
   
.footer {
  position: fixed;
  left: 0;
  bottom: 0;
  
  width: 100%;
  
  text-align: center;
}

@media (max-width: 400px) { 
  .footer {
     position: static;
     left: 0;
     bottom: 0;
     
     width: 100%;
     
     text-align: center;
  } 
  }

</style>    
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<div id=”container”><br>
<center><h2>Purchase Invoice Entry</h2></center><br>
<center>	  
<form method="post" class="form" > 
<div id='inwardcontainer' class='container-fluid'  style='width:500px'>


	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

  <div class="form-group row">
    <label for="staticEmail" class="col-sm-3 col-form-label" >Party Name</label>
    <div class="col-sm-9"  >
	  <input list="p_name" name="p_name" id='p_name1' class='form-control' value="{{ $current_inw_inv[0]->party_name }}" onchange="validate_party(this);" required  autocomplete='off'>
		<datalist id="p_name" name="p_name">
				<?php
				foreach ($sundry_data as $key => $value)
				{
					echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
				}
				?>
			</datalist>
    </div>
  </div> 
    

  <div class="form-group row">
    <label for="InvNo" class="col-sm-3 col-form-label">Inv No</label>
    <div class="col-sm-9">
	  <input type='text'  class='form-control' name="inv_no"  id='inv_no1' required autocomplete='off' value="{{ $current_inw_inv[0]->inv_no }} " > 
    
    </div>
  </div>

  <div class="form-group row">
    <label for="Date" class="col-sm-3 col-form-label">Date</label>
    <div class="col-sm-9">
	<input type="date" class='form-control' name="Date"   id="Date" autocomplete="off" required value="{{ $current_inw_inv[0]->date }}">
    </div>
  </div> 

  <input name="post_party_id" id="post_party_id" type='hidden'>
  <input type="hidden" class='post_row_count' id='post_row_count' name='post_row_count' >
  <input type="hidden" name="codeg" id="codeg" value="<?php echo substr($fsun_data[0]->GST,0,2);?>"/>

  </div>
	

  <div class="container-fluid table-responsive" style="max-height:35em;padding: 0;border: 1px solid #ddd;overflow-x:auto;overflow-y:auto;clear:both;max-height:280px;" align="center" >
      <table class="table table-bordered"  id="myTable" name='myTable' style="padding:0;border: 1px solid #ddd;" cellpadding="0">
        <thead>
                <tr>
                <th>Purc.Order</th>
                      <th>Hsn Code</th>
                      <th>Item Rate</th>                     
                      <th>Net Weight</th>
                      <th>Gross Weight</th>
                      <th>No Of Pieces</th>
                      <th>Description</th>
                      <th>Subtotal</th>
                      <th><input type="button" class="btn btn-success btn-xs" id="btnAdd"  onClick="insertRow();" value="+"/></th>
                </tr>
        </thead>
        <tbody>
              <?php
              
              $count                   = count(explode('|', $current_inw_inv[0]->purchase_order_id));
              $purchase_order_id_array = explode('|',$current_inw_inv[0]->purchase_order_id);
              $po_rate_array           = explode('|',$current_inw_inv[0]->po_rate);
              $inw_inv_rate_array      = explode('|',$current_inw_inv[0]->inw_inv_rate);
              $party_net_wt_array      = explode('|',$current_inw_inv[0]->party_net_wt);
              $party_gross_wt_array    = explode('|',$current_inw_inv[0]->party_gross_wt);
              $party_no_pcs_array      = explode('|',$current_inw_inv[0]->party_no_pcs);
              $item_description_array  = explode('|',$current_inw_inv[0]->item_description);
              $sub_total_array         = explode('|',$current_inw_inv[0]->sub_total);
              $hsn_code_array          = explode('|',$current_inw_inv[0]->hsn_code); 

              for($i=0;$i<$count;$i++)
                {
                  $index = $i+1;
                  $tmp_poid = $purchase_order_id_array[$i];
                  ?>
                  <tr>
                  <td>
                        <select name='pocmb[<?php echo $index;?>]'  id='pocmb<?php echo $index;?>' class='form-control input-sm pocmb' onchange='fetch_PO_item_rate(this , <?php echo $index;?>);'>
                          <?php
                              foreach($PO_data as $key=>$value) 
                              {
                                  $html = $PO_data[$key]->id.' - '.date('d-m-Y',strtotime($PO_data[$key]->date)).' - '.$PO_data[$key]->item.' - '.$PO_data[$key]->item_qty.' - '.$PO_data[$key]->item_rate ;
                                  ?>
                                  <option value='<?php echo $PO_data[$key]->id; ?>' <?php if($tmp_poid == $PO_data[$key]->id) { ?>selected <?php } ?> ><?php echo $html;?></option>
                                  <?php
                              }
                          ?>
                        </select>
                  </td>

                  

                  <td><input type='text' class='form-control input-sm hsn_code' name='hsn_code[<?php echo $index;?>]' id='hsn_code<?php echo $index;?>' value='<?php echo $hsn_code_array[$i]; ?>' /></td>
                  <td>
                  <input type='hidden'  name='ratehidden[<?php echo $index;?>]' id='ratehidden<?php echo $index;?>'  value='<?php echo $current_inw_inv[0]->po_rate ;?> '/>
                  <input type='number' class='form-control input-sm rate' value='<?php echo $inw_inv_rate_array[$i] ;?>' name='rate[<?php echo $index;?>]' id='rate<?php echo $index;?>'   min='0'  onchange='verify_rate([<?php echo $index;?>])' /> <!-- oninput='reset_subtotal([<?php //echo $index;?>]);resetfinaltotal();' -->
                  </td> 
                  
                  <td><input type='number' class='form-control input-sm netwt' name='netwt[<?php echo $index;?>]' id='netwt<?php echo $index;?>'  onchange='reset_subtotal(<?php echo $index;?>);resetnetwt(<?php echo $index;?>,<?php echo $party_net_wt_array[$i]; ?>);'  value='<?php echo $party_net_wt_array[$i]; ?>' />
                 
                  </td> <!-- oninput='reset_subtotal([<?php //echo $index;?>]);resetfinaltotal();' -->
                  <td><input type='number' class='form-control input-sm grosswt' name='grosswt[<?php echo $index;?>]' id='grossw[<?php echo $index;?>' value='<?php echo $party_gross_wt_array[$i];  ?>' /></td>
                  <td><input type='number' class='form-control input-sm pcs' name='pcs[<?php echo $index;?>]' id='pcs<?php echo $index;?>' value='<?php echo $party_no_pcs_array[$i]; ?>' /></td>
                  <td><input type='text' class='form-control input-sm description' name='description[<?php echo $index;?>]' id='description<?php echo $index;?>' value='<?php echo $item_description_array[$i];?>' /></td>
                  
                  <td><input type='number' class='form-control input-sm subtotal' name='subtotal[<?php echo $index;?>]' id='subtotal<?php echo $index;?>' value='<?php echo $sub_total_array[$i];?>'  onchange='resetsubtotal([<?php echo $index;?>],<?php echo $sub_total_array[$i];?>);verify_subtotal([<?php echo $index;?>]);'/></td>
                  
                  <td>
                  <button type='button' class='btn btn-info' id='btndel' title='Delete' onClick='deleteRow(this)' style='padding:2px;font-size:22px;color:#fff' ><i class='fa fa-trash-o'></i></button> 
                  </td>
                  </tr>
                  <?php
                }  
              ?>

            
        </tbody>
  </table>
  </div>

  <br>
  <div align='right'>
  <b><font >Total:</font> </b><input type="number" step="any"  class="finaltotal"  name="finaltotal" id="finaltotal"  style="width:130px;display:inline" value="<?php echo $current_inw_inv[0]->final_total ;?>" onchange="return calc_final_total();"  />
  </div>

  <br><br>
  <center>
      <div class="footer" style='text-align:center'>

      <div class="userflex-container" style='font-size:14px;width:100%;margin-left:10%' align='left'>      

      <div><b><font >Description1:</font> </b>
      <input type="text" step='any' autocomplete='off'  class='form-control input-sm' class="Description1" name="Description1" id="Description1"  style="width:130px;display:inline" onchange='validateValue1();' value='<?php if($current_inw_inv[0]->description1 !='NA') echo $current_inw_inv[0]->description1 ;?>'/>
      </div>

      <div><b><font >Value1:</font> </b>
      <input type="number" step='any' autocomplete='off'  onkeypress='return isNumber(event)'  class='form-control input-sm' class="Value1" name="Value1" id="Value1"  style="width:130px;display:inline" value='<?php echo $current_inw_inv[0]->value1 ;?>'  oninput='validateValue1();document.getElementById("ValueAddedFinalTotal").value = 0;'  onchange='validateValue1();'/>
      </div>

      <div><b><font >Description2:</font> </b>
      <input type="text" step='any' autocomplete='off' class='form-control input-sm' class="Description2" name="Description2" id="Description2"  style="width:130px;display:inline"  onkeyup='validateValue1();validateValue2();'  value='<?php if($current_inw_inv[0]->description1 !='NA') echo $current_inw_inv[0]->description2 ;?>'/>
      </div>

      <div>
      <font><b>Value2:</font> </b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <input type="number" step='any'  autocomplete='off' onkeypress='return isNumber(event)'  class='form-control input-sm' class="Value2" name="Value2" id="Value2"  style="width:130px;display:inline" value='<?php echo (float)$current_inw_inv[0]->value2 ;?>' oninput='validateValue1();validateValue2();document.getElementById("ValueAddedFinalTotal").value = 0;'/>
      </div>

      <hr>
      <div>
          <b><font >Final Total:</font> </b>&nbsp;
          <input type="number" step='any' onkeypress='return isNumber(event)'  class='form-control input-sm' class="Value2" name="ValueAddedFinalTotal" id="ValueAddedFinalTotal"  style="width:130px;display:inline" value='<?php echo $current_inw_inv[0]->value_added_final_total ;?>'  onchange='return ValueAdded_final();'  />
      </div>

      </div>



      <br><br>

      
          <div  class="userflex-container" style="margin-left:10%" > 

              <div style='font-size:14px;' >
              <b><font >CGST:</font> </b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" step='any' class='form-control input-sm' class="CGST" name="CGST" id="CGST"  style="width:130px;display:inline" onchange="verify_CGST();" value="<?php echo $current_inw_inv[0]->CGSTamt;?>" <?php if($current_inw_inv[0]->CGSTamt <=0) { ?> readOnly <?php } ?> />
              </div>

              <div style='font-size:14px;'>
              <b><font >SGST:</font> </b>&nbsp;&nbsp;&nbsp;<input type="text" step='any' class='form-control input-sm' class="SGST" name="SGST" id="SGST"  style="width:130px;display:inline"  onchange="verify_SGST();"  value="<?php echo $current_inw_inv[0]->SGSTamt;?>" <?php if($current_inw_inv[0]->SGSTamt <=0) { ?> readOnly <?php } ?>/>
              </div>

              <div style='font-size:14px;'>
              <b><font >IGST:</font> </b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" step='any' class='form-control input-sm' class="IGST" name="IGST" id="IGST"  style="width:130px;display:inline"  onchange="verify_IGST();" value="<?php echo $current_inw_inv[0]->IGSTamt;?>"  <?php if($current_inw_inv[0]->IGSTamt <=0) { ?> readOnly <?php } ?>  />
              </div>      

              <div style='font-size:14px;'>
              <b><font >Round Off:</font> </b><input type="number" step='any'  onkeydown="document.getElementById('grandtotal').value = 0;"  class='form-control input-sm' class="ROUNDOFF" name="ROUNDOFF" id="ROUNDOFF"  style="width:130px;display:inline" value="<?php echo $current_inw_inv[0]->round_off;?>" onchange="verify_IGST();"  />
              </div>

              <div  style='font-size:14px;'>
              <b><font >Grand Total:</font> </b><input type="text" step='any' class='form-control input-sm' class="finaltotal" name="grandtotal" id="grandtotal"  style="width:130px;display:inline"  onchange="verify_grandtotal();"  value="<?php echo $current_inw_inv[0]->final_amount;?>"/>
              </div>
                  
              <div>
              <a href="{{ url ('/Inward/inwardlist') }}"><input type='button' id='submit' name='submit' value='Back'  class='btn btn-primary' style='font-size:16px'></a>
                                            
              <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Save" onclick="return validateinward();">
              </div>                        
                                     
          </div>        
     
      </div>  
      </center>    

      </form>

</center>

</div>



  

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>

<script>
   var  invalid = 0;
///============================================================================================== 
function validateValue1()
{
  document.getElementById('CGST').value = 0;
              document.getElementById('SGST').value = 0;
              document.getElementById('IGST').value = 0;
              document.getElementById('grandtotal').value = 0;
              document.getElementById("ValueAddedFinalTotal").value = 0;
              
  if(document.getElementById('Description1').value == '' &&  document.getElementById('Value1').value > 0 )
    {
      alert('Enter description1');
      document.getElementById('Description1').focus();
      return;
    }
    else if(document.getElementById('Description1').value != '' &&  (document.getElementById('Value1').value <= 0 || document.getElementById('Value1').value =='') )
    {      
      alert('Enter value1');
      document.getElementById('Value1').focus();
      return;
    }  
}

///=============================================================================================
function validateValue2()
{
              document.getElementById('CGST').value = 0;
              document.getElementById('SGST').value = 0;
              document.getElementById('IGST').value = 0;
              document.getElementById('grandtotal').value = 0;
              document.getElementById("ValueAddedFinalTotal").value = 0;

  if(document.getElementById('Description1').value == '' &&  document.getElementById('Value1').value > 0 )
    {
      document.getElementById('Description2').value = '';
      alert('Enter description1');
      document.getElementById('Description1').focus();
      return;
    }
  else if(document.getElementById('Description1').value != '' &&  (document.getElementById('Value1').value <= 0 || document.getElementById('Value1').value =='') )
    {
      document.getElementById('Description2').value = '';
      alert('Enter value1');
      document.getElementById('Value1').focus();
      return;
    }  
  else if(document.getElementById('Description2').value == ''  &&  document.getElementById('Value2').value > 0)
    {
      alert('Enter description2');
      document.getElementById('Description2').focus();
      return;
    }
  else
   {
    return true;
   }  
}
///==============================================================================================
function validateinward()
 {
  //alert('n');
  var pname        = document.getElementById('p_name1').value;
  var inv_no       = document.getElementById('inv_no1').value;
  var Date         = document.getElementById('Date').value;
  var vfinaltotal  = document.getElementById('finaltotal').value;
  var vCGST        = document.getElementById('CGST').value;
  var vSGST        = document.getElementById('SGST').value;
  var vIGST        = document.getElementById('IGST').value;
  var vgrandtotal  = document.getElementById('grandtotal').value;
  var codeg        =  document.getElementById("codeg").value;   //alert(vfinaltotal);
  
  var vValueAddedFinalTotal = document.getElementById('ValueAddedFinalTotal').value;
  var vROUNDOFF   =  document.getElementById("ROUNDOFF").value;

  var description1            =  document.getElementById('Description1').value;
  var description2            =  document.getElementById('Description2').value;
  var value1                  =  document.getElementById("Value1").value;
  var value2                  =  document.getElementById("Value2").value;

  if(vValueAddedFinalTotal == '')
  {
    vValueAddedFinalTotal = 0;
  }

  if(value1 == '')
      {
        value1 = 0;
      }
  if(value2 == '')
      {
        value2 = 0;
      }
  if(vROUNDOFF == '')
      {
        vROUNDOFF = 0;
      }

  if(vValueAddedFinalTotal == '')
  {
    vValueAddedFinalTotal = 0;
  }


  var index = document.getElementById("myTable").rows.length;
  document.getElementById("post_row_count").value = index;

  var x =  document.getElementById('p_name1');

  var sundry_data_array = <?php echo $sundry_data ;?>;

  console.log(sundry_data_array);

  var counter = 0;

  for(var j=0; j < sundry_data_array.length; j++)
  {

      if(sundry_data_array[j].party_name == x.value.trim())
      {
        $('#post_party_id').val(sundry_data_array[j].id);
        counter++;
      }  
  }

  if(counter == 0)
  {
    alert('Please select valid Party name.');     
    document.getElementById('post_party_id').value = '';
    document.getElementById('p_name1').value = '';    
    document.getElementById('p_name1').focus();
    return false;
  }
  else
  {
    var xparty_id =  document.getElementById('post_party_id').value ;
  }    

  if(p_name1 == '')
  {
    alert('Please enter Party name');
    document.getElementById('p_name1').focus();
    return false;
  }
  else if(inv_no =='')
  {
    alert('Please enter inoice number');
    document.getElementById('inv_no1').focus();
    return false;
  }
  else if(Date =='')
  {
    alert('Please enter date');
    document.getElementById('Date').focus();
    return false;
  }
  else if(index <=1)
  {
    alert('Please enter at least one child record');
    return false;
  }
  else if(index > 1)
  {
    //man else starts here
    //alert('index > 1');
    for(var i= 1 ; i< index ; i++)
                            {//2
                            var x = document.getElementById("myTable").rows[i].cells  ;
                            var row = $(x).closest('tr');

                            var vpocmb    = row.find('.pocmb').val(); 
                            var vhsn_code = row.find('.hsn_code').val();
                            var vrate     = row.find('.rate').val(); 
                            var vnetwt    = row.find('.netwt').val();
                            var vgrosswt  = row.find('.grosswt').val();
                            var vpcs      = row.find('.pcs').val(); 
                            var vsubtotal = row.find('.subtotal').val();

                            var calcsubtotal  = vrate * vnetwt;                           

                            if(vpocmb == '')
                              {
                                alert('Please select purchase order'); 
                                return false;
                              }
                              else if(vhsn_code == '' || vhsn_code<= 0)  
                              {
                                alert('Please enter hsn code');
                               
                                invalid = 1;
                                return false;
                              }    
                            else if(vrate == '' || vrate<= 0)  
                              {
                                alert('Please enter rate');     
                                return false;
                              }
                           else if(vnetwt == '' || parseFloat(vnetwt) <=0)  
                              {
                                alert('Please enter net weight');   
                                return false;
                              }
                              else if(vgrosswt == '' || parseFloat(vgrosswt) <= 0)  
                              {
                                alert('Please enter gross weight');   
                                return false;
                              }
                              else if(parseFloat(vgrosswt) > 0 && parseFloat(vnetwt) > 0 && parseFloat(vgrosswt) < parseFloat(vnetwt)) 
                              {
                                alert("Gross weight must be same or greater than Net weight");
                                return false;
                              }
                              else if(vpcs == '' || parseFloat(vpcs) <= 0)  
                              {
                                alert('Please enter no of pcs');
                                return false;
                              } 
                              else if(vsubtotal == '' || parseFloat(vsubtotal) <= 0)  
                              {
                                alert('Please enter subtotal');      
                                return false;
                              }  
                              
                              
                              
                            }//2       
    //man else ends here
  }
  
  if(vfinaltotal == '' || parseFloat(vfinaltotal)<= 0 )
  {
    alert('Please enter valid total');
    document.getElementById('finaltotal').focus();
    return false;
  }  
  
  if(vfinaltotal !='' && parseFloat(vfinaltotal) >  0)
  {    
          var user_finaltotal = parseFloat(document.getElementById("finaltotal").value);
          var y = document.getElementById("myTable").rows.length;
          var sum = 0; 
          for(var i = 1; i < y; i++)
          {
                var elementid = "subtotal" + i;
                sum += parseFloat(document.getElementById(elementid).value);
          }
          
          if((Math.abs(sum - user_finaltotal) > 1 ) && (user_finaltotal > 0))
          {
            let text = "The entered finaltotal "+ user_finaltotal  +" is not matching the actual sum of subtotals which is " + sum + " . Are you sure you want to continue ?";
            
            if (confirm(text) == true) { 
                document.getElementById('p_name1').focus();        
                return true;
              }
            else
              {
                document.getElementById("finaltotal").value = 0;   
                return false;  
              }  
          }    
  }

  if(description1 == '' &&  parseFloat(value1) >  0 ) 
    {      
      //alert('in1' + value1);
      alert('Enter both description1 and value1');
      invalidflag = 1;
      return false;
    }
  if(description1 != '' &&  parseFloat(value1)<= 0 ) 
      {
        //alert('in2' + value1);
        alert('Enter both description1 and value1');
        invalidflag = 1;
        return false;
      }      
  if(description2 == '' &&  parseFloat(value2) > 0 ) 
      {      
        alert('Enter both description1 and value1');
        invalidflag = 1;
        return false;
      }
  if(description2 != '' &&  parseFloat(value2) <= 0 ) 
      {
        alert('Enter both description1 and value1');
        invalidflag = 1;
        return false;
      }     

  
  if(vValueAddedFinalTotal == '' || parseFloat( vValueAddedFinalTotal)<= 0 )
  {
    alert('Please enter valid value added total');
    document.getElementById('ValueAddedFinalTotal').focus();
    return false;
  }  


  if(vValueAddedFinalTotal !='' && parseFloat(vValueAddedFinalTotal) >  0)
  {
  //
  
  var user_finaltotal         = document.getElementById("finaltotal").value;
  var description1            =  document.getElementById('Description1').value;
  var description2            =  document.getElementById('Description2').value;
  var user_entered_finaltotal =  parseFloat(document.getElementById("ValueAddedFinalTotal").value); // parseFloat(document.getElementById("finaltotal").value) + parseFloat(value1) + parseFloat(value2);
  var value1                  =  document.getElementById("Value1").value;
  var value2                  =  document.getElementById("Value2").value;

  var invalidflag = 0;

  if(user_finaltotal == '')
    {
      user_finaltotal = 0;
    }

  if(value1 == '')
  {
    value1 = 0;
  }
  if(value2 == '')
  {
    value2 = 0;
  }

  

if(description1 == '' &&  parseFloat(value1) > 0 ) 
    {      
      alert('Enter both description1 and value1');
      invalidflag = 1;
      return false;
    }
else if(description1 != '' &&  parseFloat(value1)<= 0 ) 
    {
      alert('Enter both description1 and value1');
      invalidflag = 1;
      return;
    }      
else if(description2 == '' &&  parseFloat(value2) > 0 ) 
    {      
      alert('Enter both description1 and value1');
      invalidflag = 1;
      return;
    }
else if(description2 != '' &&  parseFloat(value2) <= 0 ) 
    {
      alert('Enter both description1 and value1');
      invalidflag = 1;
      return;
    }          
else if(parseFloat(user_finaltotal) <= 0)
    {
      alert('enter final subtotal');
      invalidflag = 1;
      return;
    }
 else
    {
      var value1  =  document.getElementById("Value1").value;
      var value2  =  document.getElementById("Value2").value;

      if(value1 == '')
      {
        value1 = 0;
      }
      if(value2 == '')
      {
        value2 = 0;
      }

  var ValueAdded_final_total =  parseFloat(document.getElementById("finaltotal").value) + parseFloat(value1) + parseFloat(value2);

  var entered_ValueAdded_final_total = parseFloat(document.getElementById("ValueAddedFinalTotal").value);

  if(Math.abs(entered_ValueAdded_final_total - ValueAdded_final_total) > 1)
      {
        let text = "The entered value aaded finaltotal "+ entered_ValueAdded_final_total  +" is not matching the actual sum of subtotals which is " + ValueAdded_final_total + " . Are you sure you want to continue ?";

              if (confirm(text) == true) {
                  document.getElementById('p_name1').focus();
                  return true;
                }
              else
                {
                  document.getElementById("ValueAddedFinalTotal").value = 0;
                  return true;
                }
      }



    }
  

  //
}


  if((vCGST == '' ||  vCGST <=0 ) &&  codeg == '24' )
   {
     alert('Please enter CGST amount');
     return false;
   }

   if((vSGST == '' ||  vSGST <=0 ) &&  codeg == '24' )
   {
     alert('Please enter SGST amount');
     return false;
   }
   

   if((vIGST == '' ||  vIGST <=0 ) &&  codeg != '24' )
   {
     alert('Please enter IGST amount');
     return false;
   }   

   if(vgrandtotal == '' || vgrandtotal <=0)
   {
    alert('Please enter grand total amount');
    return false;
   } 
   else
   {
    //////
    if(vgrandtotal > 0 &&  ((codeg == '24'  && tempSGST > 0 &&  tempCGST >0)  ||  (codeg != '24'  && tempIGST >0) )  )
      {
              var vcalculated_grandtotal = 0;
              var vValueAddedFinalTotal  = parseFloat(document.getElementById("ValueAddedFinalTotal").value) ;
          
              if(codeg == '24')
              {
                vcalculated_grandtotal = parseFloat(vfinaltotal) + parseFloat(tempSGST) + parseFloat(tempCGST)+ parseFloat(vROUNDOFF);
              }
              if(codeg != '24')
              {
                vcalculated_grandtotal = parseFloat(vfinaltotal) + parseFloat(tempIGST) + parseFloat(vROUNDOFF);
              }

            if((Math.abs(vgrandtotal - vcalculated_grandtotal) > 1 ))
            {
              let text = "Grand total entered "+vgrandtotal+" is not matching with calculated grandtotal amount "+vcalculated_grandtotal +" (sum of finaltotal and gst amounts) , do you want to continue ?";
                        
                          if(confirm(text) == true) {                       
                            return true;
                            }
                          else
                            {
                              document.getElementById("grandtotal").value = '0';            
                              return false;           
                            }  
            }
            else
            {
              return;
            }
    
       }

    //////
   }
   
  
 
 } 

//========================================================================================================================

function ValueAdded_final()
{
  var user_finaltotal         = document.getElementById("finaltotal").value;
  var description1            =  document.getElementById('Description1').value;
  var description2            =  document.getElementById('Description2').value;
  var user_entered_finaltotal =  parseFloat(document.getElementById("ValueAddedFinalTotal").value); // parseFloat(document.getElementById("finaltotal").value) + parseFloat(value1) + parseFloat(value2);
  var value1                  =  document.getElementById("Value1").value;
  var value2                  =  document.getElementById("Value2").value;

  var invalidflag = 0;

  if(user_finaltotal == '')
    {
      user_finaltotal = 0;
    }

  if(value1 == '')
  {
    value1 = 0;
  }
  if(value2 == '')
  {
    value2 = 0;
  }

  

if(description1 == '' &&  value1 > 0 ) 
    {      
      alert('Enter both description1 and value1');
      invalidflag = 1;
      return;
    }
else if(description1 != '' &&  value1<= 0 ) 
    {
      alert('Enter both description1 and value1');
      invalidflag = 1;
      return;
    }      
else if(description2 == '' &&  value2 > 0 ) 
    {      
      alert('Enter both description1 and value1');
      invalidflag = 1;
      return;
    }
else if(description2 != '' &&  value2 <= 0 ) 
    {
      alert('Enter both description1 and value1');
      invalidflag = 1;
      return;
    }          
else if(parseFloat(user_finaltotal) <= 0)
    {
      alert('enter final subtotal');
      invalidflag = 1;
      return;
    }
 else
    {
      var value1  =  document.getElementById("Value1").value;
      var value2  =  document.getElementById("Value2").value;

      if(value1 == '')
      {
        value1 = 0;
      }
      if(value2 == '')
      {
        value2 = 0;
      }

  var ValueAdded_final_total =  parseFloat(document.getElementById("finaltotal").value) + parseFloat(value1) + parseFloat(value2);

  var entered_ValueAdded_final_total = parseFloat(document.getElementById("ValueAddedFinalTotal").value);

  if(Math.abs(entered_ValueAdded_final_total - ValueAdded_final_total) > 1)
      {
        let text = "The entered value aaded finaltotal "+ entered_ValueAdded_final_total  +" is not matching the actual sum of subtotals which is " + ValueAdded_final_total + " . Are you sure you want to continue ?";

              if (confirm(text) == true) {
                  document.getElementById('p_name1').focus();
                  return true;
                }
              else
                {
                  document.getElementById("ValueAddedFinalTotal").value = 0;
                  return true;
                }
      }



    }
 
}
//===================================================================================================================================
function calc_subtotal(index)
 {
  //alert(index);
  var temp   = checkblanksubtotals(); 

//alert(temp);
if(temp != false)
{
  
          document.getElementById("ValueAddedFinalTotal").value = 0;
          var temp_user_finaltotal =document.getElementById("finaltotal").value;

          var user_finaltotal = parseFloat(document.getElementById("finaltotal").value);


          var y = document.getElementById("myTable").rows.length;

          var sum = 0;

          if(temp_user_finaltotal == '')
          {
            alert('Please enter final total');
            return;
          }


          for(var i = 1; i < y; i++)
          {
                var elementid = "subtotal" + i;
                sum += parseFloat(document.getElementById(elementid).value);
          }



          if((Math.abs(sum -user_finaltotal) > 1 ) && user_finaltotal > 0)
          {
            let text = "The entered finaltotal "+ user_finaltotal  +" is not matching the actual sum of subtotals which is " + sum + " . Are you sure you want to continue ?";

            if (confirm(text) == true) {
                document.getElementById('p_name1').focus();
                return true;
              }
            else
              {
                document.getElementById("finaltotal").value = 0;
                return true;
              }

          }
       

}
else
{
  document.getElementById("finaltotal").value = 0;
  return false;
}
} 
//===============================================================================================================
function verify_subtotal(index)
{
  //alert('from function');
  var elementid1 = 'rate' + index;
  var elementid2 = 'netwt' + index;
  var subtotalid = 'subtotal' + index;

  var userentered_subtotal = document.getElementById(subtotalid).value ;

  if(document.getElementById(subtotalid).value <= 0)
  {
     alert('Please enter valid subtotal')
     return;
  }

  var temp = document.getElementById(elementid1).value  *  document.getElementById(elementid2).value;

  if((document.getElementById(subtotalid).value !='') && (document.getElementById(subtotalid).value > 0) &&  (Math.abs(temp - document.getElementById(subtotalid ).value) > 1 ))
     {
      let text = "Subtotal entered "+userentered_subtotal+" is not matching the as per rate and net weight entered "+temp+". Are you sure ? ";
     
     if (confirm(text) == true) { 
         document.getElementById('p_name1').focus();  
         document.getElementById('finaltotal').value = 0;       
         invalid = 0;
       }
     else
       {
        document.getElementById('p_name1').focus(); 
        document.getElementById(subtotalid).value = 0;
        invalid = 0  ;
       }  
            
    }   
}

function checkblanksubtotals()
{
  //====================================================================================

  var pname        = document.getElementById('p_name1').value;
  var inv_no       = document.getElementById('inv_no1').value;
  var Date         = document.getElementById('Date').value;
 
  var index = document.getElementById("myTable").rows.length;
  document.getElementById("post_row_count").value = index;

  var x =  document.getElementById('p_name1');

  var sundry_data_array = <?php echo $sundry_data ;?>;

  console.log(sundry_data_array);

  var counter = 0; var invalid = 0;

  for(var j=0; j < sundry_data_array.length; j++)
  {
      if(sundry_data_array[j].party_name == x.value.trim())
      {
        $('#post_party_id').val(sundry_data_array[j].id);
        counter++;
      }  
  }
  if(counter == 0)
  {
    alert('Please select valid Party name.');     
    document.getElementById('post_party_id').value = '';
    document.getElementById('p_name1').value = '';    
    document.getElementById('p_name1').focus();
    return false;
  }
  else
  {
    var xparty_id =  document.getElementById('post_party_id').value ;
  }    

  if(p_name1 == '')
  {
    invalid = 1 ;
    alert('Please enter Party name');
    document.getElementById('p_name1').focus();
    return false;
  }
  else if(inv_no =='')
  {
    invalid = 1 ;
    alert('Please enter inoice number');
    document.getElementById('inv_no1').focus();
    return false;
  }
  else if(Date =='')
  {
    invalid = 1 ;
    alert('Please enter date');
    document.getElementById('Date').focus();
    return false;
  }
  else if(index <=1)
  {
    invalid = 1 ;
    alert('Please enter at least one child record');
    return false;
  }
  else if(index > 1)
  {
    //man else starts here
    for(var i= 1 ; i< index ; i++)
                            {//2
                            var x = document.getElementById("myTable").rows[i].cells  ;
                            var row = $(x).closest('tr');

                            var vpocmb    = row.find('.pocmb').val(); 
                            var vhsn_code = row.find('.hsn_code').val();
                            var vrate     = row.find('.rate').val(); 
                            var vnetwt    = row.find('.netwt').val();
                            var vgrosswt  = row.find('.grosswt').val();
                            var vpcs      = row.find('.pcs').val(); 
                            var vsubtotal = row.find('.subtotal').val();

                            var calcsubtotal  = vrate * vnetwt;
                            //if()

                            if(vpocmb == '')
                              {
                                invalid = 1 ;
                                alert('Please select purchase order'); 
                                return false;
                              }
                              else if(vhsn_code == '' || vhsn_code<= 0)  
                              {
                                invalid = 1 ;
                                alert('Please enter hsn code');                               
                                invalid = 1;
                                return false;
                              }    
                            else if(vrate == '' || vrate<= 0)  
                              {
                                invalid = 1 ;
                                alert('Please enter rate');     
                                return false;
                              }
                           else if(vnetwt == '' || parseFloat(vnetwt) <=0)  
                              {
                                invalid = 1 ;
                                alert('Please enter net weight');   
                                return false;
                              }
                              else if(vgrosswt == '' || parseFloat(vgrosswt) <= 0)  
                              {
                                invalid = 1 ;
                                alert('Please enter gross weight');   
                                return false;
                              }
                              else if(parseFloat(vgrosswt) > 0 && parseFloat(vnetwt) > 0 && parseFloat(vgrosswt) < parseFloat(vnetwt)) 
                              {
                                invalid = 1 ;
                                alert("Gross weight must be same or greater than Net weight");
                                return false;
                              }
                              else if(vpcs == '' || parseFloat(vpcs) <= 0)  
                              {
                                invalid = 1 ;
                                alert('Please enter no of pcs');
                                return false;
                              } 
                              else if(vsubtotal == '' || parseFloat(vsubtotal) <= 0)  
                              {
                                invalid = 1 ;
                                alert('Please enter subtotal');      
                                return false;
                              }  

                              if(invalid == 1)
                              {
                                document.getElementById("finaltotal").value = 0;
                                return false;
                              }

                              
                              
                              
                            }//2       
    //man else ends here
  }
  
  


}

//===============================================================================================================
function calc_final_total()
{
  var temp = checkblanksubtotals();

  //alert(temp);
  if(temp != false)
  {
            var temp_user_finaltotal =document.getElementById("finaltotal").value;

            var user_finaltotal = parseFloat(document.getElementById("finaltotal").value);


            var y = document.getElementById("myTable").rows.length;

            var sum = 0; 

            if(temp_user_finaltotal == '')
            {
              alert('Please enter final total');
              return;
            }


            for(var i = 1; i < y; i++)
            {
                  var elementid = "subtotal" + i;
                  sum += parseFloat(document.getElementById(elementid).value);
            }

            
            
            if((Math.abs(sum -user_finaltotal) > 1 ) && user_finaltotal > 0)
            {
              let text = "The entered finaltotal "+ user_finaltotal  +" is not matching the actual sum of subtotals which is " + sum + " . Are you sure you want to continue ?";
              
              if (confirm(text) == true) { 
                  document.getElementById('p_name1').focus();        
                  return true;
                }
              else
                {
                  document.getElementById("finaltotal").value = 0;   
                  return true;  
                }  

            } 

  }
  else
  {
    document.getElementById("finaltotal").value = 0;   
    return false; 
  }
  
     
}
//=============================================================================================  
function fetch_PO_item_rate(sel , index)
{
 var select_innerhtml = (sel.options[sel.selectedIndex].text);

 const myArray = select_innerhtml.split(" - ");

 var rate = myArray[4];

 var elementid = 'rate' + index;
 var hiddenelementid =  'ratehidden' + index;

 //document.getElementById(elementid).value = myArray[4];
 document.getElementById(hiddenelementid).value = myArray[4];

}
//===============================================================================================================
function verify_rate(index)
{
  var elementid = 'rate' + index;
  var hiddenelementid =  'ratehidden' + index;

  var newrate = document.getElementById(elementid).value;
  var oldrate = document.getElementById(hiddenelementid).value;

  if(newrate != '' && newrate > 0)
  {
    var newrate = parseFloat(document.getElementById(elementid).value);
    var oldrate = parseFloat(document.getElementById(hiddenelementid).value);

    if(newrate != oldrate)
      {
        let text = "The entered rate " + newrate  + " is not matching the purchase order rate " + oldrate + " Are you sure you want to continue ?"; 
          if (confirm(text) == true)
            {                   
                reset_subtotal(index);
                resetfinaltotal();                      
                return true;
            }
          else
            {
              document.getElementById(elementid).value = oldrate ;
              document.getElementById("finaltotal").value = 0;   
              return true;  
            }  
     
      }
  }
  else
  {
    alert(newrate);
    alert(oldrate);
    alert("Please enter valid rate");
    return false;
  }
  
}
//============================================================================================== 

function insertRow()
{ 
  
  var x =  document.getElementById('p_name1');

  var sundry_data_array = <?php echo $sundry_data ;?>;

  console.log(sundry_data_array);

  var counter = 0;

  for(var j=0; j < sundry_data_array.length; j++)
  {

      if(sundry_data_array[j].party_name == x.value.trim())
      {
        $('#post_party_id').val(sundry_data_array[j].id);
        counter++;
      }  
  }

  if(counter == 0)
   {
     alert('Please select valid Party name.');     
     document.getElementById('post_party_id').value = '';
     document.getElementById('p_name1').value = '';    
     document.getElementById('p_name1').focus();
     return false;
   }
  else
   {
     var xparty_id =  document.getElementById('post_party_id').value ;
   }  


  var pname   = document.getElementById('p_name1').value;
  var inv_no  = document.getElementById('inv_no1').value;
  var Date    = document.getElementById('Date').value;

  if(p_name1 == '')
  {
    alert('Please enter Party name');
    document.getElementById('p_name1').focus();
    return false;
  }
  else if(inv_no =='')
  {
    alert('Please enter inoice number');
    document.getElementById('inv_no1').focus();
    return false;
  }
  else if(Date =='')
  {
    alert('Please enter date');
    document.getElementById('Date').focus();
    return false;
  }
  else
  {
    let text = "Are you sure ? This will reset all gst values , final total and grandtotal."

    if(confirm(text) == true) 
       {
              document.getElementById('finaltotal').value = 0;
              document.getElementById('CGST').value = 0;
              document.getElementById('SGST').value = 0;
              document.getElementById('IGST').value = 0;
              document.getElementById('grandtotal').value = 0;
              document.getElementById("ValueAddedFinalTotal").value = 0;
              
          //========================================================================================
          var fetched_responsetext = '';
          var xparty_id =  document.getElementById('post_party_id').value ;
          var index = document.getElementById("myTable").rows.length;
   

          if (window.XMLHttpRequest) {
              // code for IE7+, Firefox, Chrome, Opera, Safari
              xmlhttp=new XMLHttpRequest();
              } else { // code for IE6, IE5
              xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
              }
              xmlhttp.onreadystatechange=function() {
              if (this.readyState==4 && this.status==200) {
              // console.log(this.responseText);
                
              if(this.responseText != '0')
                    {
                      //alert('in');
                      //alert(this.responseText);
                      var temp       = this.responseText;
                      var tempobject = JSON.parse(temp);
                      //alert(index);
                      if(index > 1)
                        {//1
                          for(var i= 1 ; i< index ; i++)
                            {//2
                            var x = document.getElementById("myTable").rows[i].cells  ;
                            var row = $(x).closest('tr');

                            var vpocmb    = row.find('.pocmb').val(); 
                            var vhsn_code = row.find('.hsn_code').val();
                            var vrate     = row.find('.rate').val(); 
                            var vnetwt    = row.find('.netwt').val();
                            var vgrosswt  = row.find('.grosswt').val();
                            var vpcs      = row.find('.pcs').val(); 
                            var vsubtotal = row.find('.subtotal').val();

                            var calcsubtotal  = parseFloat(vrate) * parseFloat(vnetwt);

                           // alert(parseFloat(vnetwt)); alert(parseFloat(vgrosswt));
                            //if()

                            if(vpocmb == '')
                              {
                                alert('Please select purchase order');
                                row.find('.pocmb').focus();
                                invalid = 1;
                                return false;
                              }
                            else if(vhsn_code == '' || vhsn_code<= 0)  
                              {
                                alert('Please enter hsn code');                               
                                invalid = 1;
                                return false;
                              }  
                            else if(vrate == '' || vrate<= 0)  
                              {
                                alert('Please enter rate');
                             
                                invalid = 1;
                                return false;
                              }
                              else if(vnetwt == '' || parseFloat(vnetwt) <=0)  
                              {
                                alert('Please enter net weight');
                               
                                invalid = 1;
                                return false;
                              }
                              else if(vgrosswt == '' || parseFloat(vgrosswt) <= 0)  
                              {
                                alert('Please enter gross weight');                              
                                invalid = 1;
                                return false;
                              }
                              else if(parseFloat(vgrosswt) > 0 && parseFloat(vnetwt) > 0 && (parseFloat(vgrosswt) < parseFloat(vnetwt))) 
                              {
                                alert("Gross weight must be same or greater than Net weight");
                                invalid = 1;
                                return false;
                              }
                              else if(vpcs == '' || vpcs <= 0)  
                              {
                                alert('Please enter no of pcs');                               
                                invalid = 1;
                                return false;
                              } 
                              else if(vsubtotal == '' || vsubtotal <= 0)  
                              {
                                alert('Please enter subtotal');                               
                                invalid = 1;
                                return false;
                              } 
                              else
                              {
                                 invalid = 0;
                              } 
                              
                              
                            }//2  
                        }//1 
                       // alert(invalid);
                       //============================================================================ 
                      if(invalid == 0) //  if no of rows are greater than 1
                          {
                            var indexval = index;

                            var markup = "<tr class='success'><td><select name='pocmb["+index+"]'  id='pocmb"+index+"' class='form-control input-sm pocmb' onchange='fetch_PO_item_rate(this , "+indexval+");' >"
                              markup +="<option value=''>Select</option>"
                             /*  for(i = 0; i < itemsarray.length; i++)
                              {               
                                var composition_c =  itemsarray[i].composition;
                                markup += "<option value='"+ itemsarray[i].composition+"'>"+ itemsarray[i].composition +"</option>";
                              } */
                              for(var i = 0 ; i < tempobject.length ; i++)
                                 {
                                      var vdate      = convertDate(tempobject[i].date);
                                     // alert(vdate);
                                      var vinnerHTML = tempobject[i].id + ' - ' + vdate + ' - ' +  tempobject[i].item + ' - ' +  tempobject[i].item_qty + ' - ' + tempobject[i].item_rate;
                                      var vvalue     = tempobject[i].id;
                                      markup += "<option value='"+ vvalue+"'>"+ vinnerHTML +"</option>";
                                } 
                                var finaltotalid = "finaltotal";
                              markup +="</select><input type='hidden' id='ratehidden"+index+"' name='ratehidden["+index+"]' value=''/></td>";
                              markup +="<td><input type='text' class='form-control input-sm hsn_code' name='hsn_code["+index+"]' id='hsn_code"+index+"'/></td>";
                              markup +="<td><input type='number'  step='any' class='form-control input-sm rate'  name='rate["+index+"]' id='rate"+index+"'  min='0'  onchange='verify_rate("+indexval+");' /></td>"; //oninput='reset_subtotal("+indexval+");resetfinaltotal();'
                              markup +="<td><input type='number'  step='any' class='form-control input-sm netwt'  name='netwt["+index+"]' id='netwt"+index+"'  min='0' onfocus='copyoldnetwt(this.value, "+indexval+");' onchange='reset_subtotal("+indexval+");resetnetwt("+indexval+",-1);' /> <input type='hidden' class='form-control input-sm netwthidden' name='netwthidden["+index+"]' id='netwthidden"+index+"'   /></td>"; 
                              markup +="<td><input type='number'  step='any' class='form-control input-sm grosswt' name='grosswt["+index+"]' id='grosswt"+index+"' /></td>";
                              markup +="<td><input type='number'  step='any' class='form-control input-sm pcs'  name='pcs["+index+"]' id='pcs"+index+"' /></td>";
                                                          
                              markup +="<td><input type='text' class='form-control input-sm description'  name='description["+index+"]' id='description"+index+"' /></td>";
                              markup +="<td><input type='number'  step='any' class='form-control input-sm subtotal' name='subtotal["+index+"]' id='subtotal"+index+"' onfocus='copyoldsubtotal(this.value, "+indexval+");'  onchange='verify_subtotal("+indexval+");' onchange='resetsubtotal("+indexval+",-1);verify_subtotal("+indexval+");' />"; //onblur='verify_subtotal("+indexval+");'
                              markup +="<input type='hidden' class='form-control input-sm subtotalhidden' name='subtotalhidden["+index+"]' id='subtotalhidden"+index+"' value ='0' /></td>";
                              
                              markup += "<td><button type='button' class='btn btn-info' id='btndel' title='Delete' onClick='deleteRow(this)' style='padding:2px;font-size:22px;color:#fff' ><i class='fa fa-trash-o'></i></button></td>";
                              markup +="</tr>";
                              $("#myTable tbody").append(markup);
                          }  
                        
                    }
                     
                
              }
              }
              xmlhttp.open("GET","/Inward/GetPartyPurchaseOrders?q="+xparty_id,true);
              xmlhttp.send();

          //========================================================================================
        }
  }
}

function copyoldnetwt(oldnetwt , index)
{
//alert(oldnetwt);
var id = "netwthidden" + index ;
document.getElementById(id).value = oldnetwt;
}

function copyoldsubtotal(oldsubtotal , index)
{
//alert(oldnetwt);
var id = "subtotalhidden" + index ;
document.getElementById(id).value = oldsubtotal;
}
//============================================================================================
function reset_subtotal(index)
{
   var subtotalid = 'subtotal' + index ;
   document.getElementById(subtotalid).value = 0;
}
//===========================================================================================
function resetsubtotal(index , subtotal)
{
  let text = "Are you sure ? This will reset all gst values , final total and grandtotal."

  var subtotalidhidden = 'subtotalhidden' + index;

  var subtotalid = "subtotal" + index ;

          if (confirm(text) == true) 
            { 
              document.getElementById('finaltotal').value = 0;
              document.getElementById('CGST').value = 0;
              document.getElementById('SGST').value = 0;
              document.getElementById('IGST').value = 0;
              document.getElementById('grandtotal').value = 0;     
              document.getElementById("ValueAddedFinalTotal").value = 0;  
              return true;
            }
          else
            {   
              if(parseFloat(subtotal) != -1)
              {
                document.getElementById(subtotalid).value = subtotal;   
              }
              else
              {
                document.getElementById(subtotalid).value = document.getElementById(subtotalidhidden).value
              }
                     
              return false;  
            }  

}

function resetnetwt(index , oldnetwt)
{
  let text = "Are you sure ? This will reset all gst values , final total and grandtotal."

  var netwtid = "netwt" + index ;

  

if (confirm(text) == true) 
            { 
              document.getElementById('finaltotal').value = 0;
              document.getElementById('CGST').value = 0;
              document.getElementById('SGST').value = 0;
              document.getElementById('IGST').value = 0;
              document.getElementById('grandtotal').value = 0;       
              document.getElementById("ValueAddedFinalTotal").value = 0;
              return true;
            }
          else
            {   
              if(parseFloat(oldnetwt) != -1)
              {
                document.getElementById(netwtid).value = oldnetwt; 
              }
              else
              {
                var netwtidhidden = "netwthidden" + index;
                document.getElementById(netwtid).value = document.getElementById(netwtidhidden).value
              }
                        
              return false;  
            }  


}

//===========================================================================================
function resetfinaltotal()
{
 // alert('inrest');
  let text = "Are you sure ? This will reset all gst values , final total and grandtotal."

  if (confirm(text) == true) 
              { 
                document.getElementById('finaltotal').value = 0;
                document.getElementById('CGST').value = 0;
                document.getElementById('SGST').value = 0;
                document.getElementById('IGST').value = 0;
                document.getElementById('grandtotal').value = 0;       
                document.getElementById("ValueAddedFinalTotal").value = 0;
                return true;
              }
            else
              {               
                return false;  
              }  

  
}
//============================================================================================

function deleteRow(x)
{
  let text = "Are you sure ? This will reset all gst values , final total and grandtotal."

   if (confirm(text) == true) 
       {
        var index          = document.getElementById("myTable").rows.length;
        var current_row_no = x.parentNode.parentNode.rowIndex;
        var row            = $(x).closest('tr');       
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
                var nxt_tr     = $(nxt_row_no).closest('tr');

                current_tr.find('.pocmb').val(nxt_tr.find('.pocmb').val()); 
                current_tr.find('.pocmbhidden').val(nxt_tr.find('.pocmbhidden').val());
                current_tr.find('.rate').val(nxt_tr.find('.rate').val());
                current_tr.find('.netwt').val(nxt_tr.find('.netwt').val());
                current_tr.find('.grosswt').val(nxt_tr.find('.grosswt').val());
                current_tr.find('.pcs').val(nxt_tr.find('.pcs').val()); 
               
                current_tr.find('.description').val(nxt_tr.find('.description').val());
                current_tr.find('.subtotal').val(nxt_tr.find('.subtotal').val());
                
            }
        }
        //deleting last row

        var last_row_no = document.getElementById("myTable").rows[index - 1].cells;
        var last_tr = $(last_row_no).closest('tr');
        last_tr.remove();  

        document.getElementById('finaltotal').value = 0;
              document.getElementById('CGST').value = 0;
              document.getElementById('SGST').value = 0;
              document.getElementById('IGST').value = 0;
              document.getElementById('grandtotal').value = 0;
              document.getElementById("ValueAddedFinalTotal").value = 0;
        
      }
    else
    {
      return false;
    }

}

//=============================================================================================
 
function convertDate(inputFormat) {
  function pad(s) { return (s < 10) ? '0' + s : s; }
  var d = new Date(inputFormat)
  return [pad(d.getDate()), pad(d.getMonth()+1), d.getFullYear()].join('/')
}



//=============================================================================================
function verify_CGST()
{
  
  var tempCGST                =  parseFloat(document.getElementById("CGST").value);
  var value1                  =  document.getElementById("Value1").value;
  var value2                  =  document.getElementById("Value2").value;
  var description1            =  document.getElementById('Description1').value;
  var description2            =  document.getElementById('Description2').value;

  

  if(value1 == '')
  {
    value1 = 0;
  }
  if(value2 == '')
  {
    value2 = 0;
  }

  var user_entered_finaltotal =  parseFloat(document.getElementById("ValueAddedFinalTotal").value); // parseFloat(document.getElementById("finaltotal").value) + parseFloat(value1) + parseFloat(value2);


if(description1 == '' &&  value1 > 0 ) 
    {
      alert('in');
      alert('Enter both description1 and value1');
      return;
    }
else if(description1 == '' &&  value1 > 0 ) 
    {
      alert('Enter both description1 and value1');
      return;
    }   
else if(user_entered_finaltotal =='' || user_entered_finaltotal <=0)
    {
      alert("Please enter value added final total");
      return;
    }
else if(tempCGST == '' || tempCGST <=0)
    {
      alert("Please enter CGST amount");  
      return;
    }
else(user_entered_finaltotal > 0 && tempCGST > 0)
    {
          var codeg   =  document.getElementById("codeg").value; 

          if(codeg == '24')
          {
            var rate_g = "9%";
            var tax1 = (9 * user_entered_finaltotal) / 100;
            var tax1 = Math.round(tax1);
            //alert(tax1);
            if((Math.abs(tax1 - tempCGST ) > 1) && (tempCGST !='' && tempCGST > 0))
            {
              let text = " CGST amount entered "+tempCGST+" is not matching with calculated CGST amount "+tax1 +" (9% user entered final total) , do you want to continue ?";
                if(confirm(text) == true) {
                  return true;
                  }
                else
                  {
                    document.getElementById("CGST").value = '0';
                    return;
                  }
            }

          }
   }
 

}
//=======================================================================================================

function verify_SGST()
{
  
  var tempSGST1                =  document.getElementById("SGST").value;
  var user_entered_finaltotal1 =  document.getElementById("finaltotal").value;

  var value1                  =  document.getElementById("Value1").value;
  var value2                  =  document.getElementById("Value2").value;
  if(value1 == '')
  {
    value1 = 0;
  }
  if(value2 == '')
  {
    value2 = 0;
  }

  var user_entered_finaltotal1 =   parseFloat(document.getElementById("ValueAddedFinalTotal").value);   // parseFloat(document.getElementById("finaltotal").value) + parseFloat(value1) + parseFloat(value2);



  if(user_entered_finaltotal1 > 0 && tempSGST1 > 0)
  {
    var codeg                   =  document.getElementById("codeg").value; //substr($sundry_data_array[j],0,2);
    var tempSGST                =  parseFloat(document.getElementById("SGST").value);
    var user_entered_finaltotal =  parseFloat(document.getElementById("ValueAddedFinalTotal").value);



        if(codeg == '24')
        {
              var rate_g = "9%";
              var tax1 = (9 * user_entered_finaltotal) / 100;
              var tax1 = Math.round(tax1);
             // alert(tax1);
              if((Math.abs(tax1 - tempSGST ) > 1) && (tempSGST !='' && tempSGST > 0))
              {
                  let text = " SGST amount entered "+tempSGST+" is not matching with calculated SGST amount "+tax1 +" (9% user entered final total) , do you want to continue ?";

                  if(confirm(text) == true) {
                    return true;
                    }
                  else
                    {
                      document.getElementById("SGST").value = '0';
                     // document.getElementById("mfrm").focus();
                      return;
                    }
              }

        }
  }
  else if(user_entered_finaltotal1 =='' || user_entered_finaltotal1 <=0)
    {
      alert("Please enter value added final total");
      return;
    }
  else
  {
    alert("Please enter SGST amount");
   // document.getElementById("mfrm").focus();
    return;
  }
  


}
//==================================================================================================
function verify_IGST()
{
  
  var tempIGST                =  document.getElementById("IGST").value;
  var user_entered_finaltotal =  document.getElementById("finaltotal").value;

  var value1                  =  document.getElementById("Value1").value;
  var value2                  =  document.getElementById("Value2").value;
  if(value1 == '')
  {
    value1 = 0;
  }
  if(value2 == '')
  {
    value2 = 0;
  }

  var user_entered_finaltotal =  parseFloat(document.getElementById("ValueAddedFinalTotal").value);  //parseFloat(document.getElementById("finaltotal").value) + parseFloat(value1) + parseFloat(value2);



  if(user_entered_finaltotal > 0  &&  tempIGST > 0)
  {
    var codeg   =  document.getElementById("codeg").value; //substr($sundry_data_array[j],0,2);

       // alert(codeg);

        if(codeg != '24')
        {
              var rate_g = "18%";
              var tax1 = (18 * user_entered_finaltotal) / 100;
              var tax1 = Math.round(tax1);

              if((Math.abs(tax1 - tempIGST ) > 1) && (tempIGST !='' && tempIGST > 0))
              {
                  let text = " IGST amount entered "+tempIGST+" is not matching with calculated IGST amount "+tax1 +" (18% user entered final total) , do you want to continue ?";

                  if(confirm(text) == true) {
                    return true;
                    }
                  else
                    {
                      document.getElementById("IGST").value = '0';
                     // document.getElementById("mfrm").focus();
                      return false;
                    }
              }

        }
  }
  else if(user_entered_finaltotal =='' || user_entered_finaltotal <=0)
    {
      alert("Please enter value added final total");
      document.getElementById("IGST").value = '0';
      return;
    }
  else
  {
    alert("Please enter IGST amount");
    return;
  }


}

//=======================================================================================================

function verify_grandtotal()
{
  var vfinaltotal = document.getElementById("ValueAddedFinalTotal").value;
 var vgrandtotal = document.getElementById("grandtotal").value;
 var codeg       =  document.getElementById("codeg").value;
 var tempIGST    =  document.getElementById("IGST").value;
 var tempSGST    =  document.getElementById("SGST").value;
 var tempCGST    =  document.getElementById("CGST").value;
 var value1      =  document.getElementById("Value1").value;
 var value2      =  document.getElementById("Value2").value;
 var vROUNDOFF   =  document.getElementById("ROUNDOFF").value;

      if(value1 == '')
      {
        value1 = 0;
      }
      if(value2 == '')
      {
        value2 = 0;
      }
      if(vROUNDOFF == '')
      {
        vROUNDOFF = 0;
      }



 if(vgrandtotal > 0 &&  ((codeg == '24'  && tempSGST > 0 &&  tempCGST >0)  ||  (codeg != '24'  && tempIGST >0) )  )
 {
        var vcalculated_grandtotal = 0;

        if(codeg == '24')
        {
          vcalculated_grandtotal = parseFloat(vfinaltotal) + parseFloat(tempSGST) + parseFloat(tempCGST) +  parseFloat(vROUNDOFF);
        }
        if(codeg != '24')
        {
          vcalculated_grandtotal = parseFloat(vfinaltotal) + parseFloat(tempIGST) +  parseFloat(vROUNDOFF);
        }

        if((Math.abs(vgrandtotal - vcalculated_grandtotal) > 1 ))
        {
          let text = "Grand total entered "+vgrandtotal+" is not matching with calculated grandtotal amount "+vcalculated_grandtotal +" (sum of finaltotal and gst amounts) , do you want to continue ?";

                      if(confirm(text) == true) {
                        return true;
                        }
                      else
                        {
                          document.getElementById("grandtotal").value = '0';
                          return false;
                        }
        }
        else
        {
          return;
        }
 }
 else if(codeg == 24  && (tempCGST == '' ||  tempCGST <=0))
 {
   alert("Please enter CGST amount");
   document.getElementById("grandtotal").value = 0;
   return false;
 }
 else if(codeg == 24  && (tempSGST == '' || tempSGST<=0 ))
 {
   alert("Please enter SGST amount");
   document.getElementById("grandtotal").value = 0;
   return false;
 }

 else if(codeg != 24  && (tempIGST == '' || tempIGST<=0))
 {
  alert("Please enter IGST amount");
  document.getElementById("grandtotal").value = 0;
   return false;
 }
 else if(vgrandtotal == '' || vgrandtotal <=0)
 {
  alert("Please enter grandtotal amount");
   return false;
 }

 

}


//=======================================================================================================



//=======================================================================================================


function validate_party(x)
{
  var index = document.getElementById("myTable").rows.length;
  var sundry_data_array = <?php echo $sundry_data ;?>;
  console.log(sundry_data_array);
  var counter = 0;
  for(var j=0; j < sundry_data_array.length; j++)
  {

      if(sundry_data_array[j].party_name == x.value.trim())
      {
        $('#post_party_id').val(sundry_data_array[j].id);

        var str = sundry_data_array[j].GST;

        //alert(str);

        var codeg   =  str.substring(0, 2); //substr($sundry_data_array[j],0,2);
        
        //alert(codeg);
        document.getElementById("codeg").value = codeg;      

        if(codeg == 24)
                    {
                      document.getElementById("SGST").readOnly = false;
                      document.getElementById("CGST").readOnly = false;
                      document.getElementById("IGST").readOnly = true; 
                      document.getElementById("IGST").addEventListener("click", function(event)
                      {
                         event.preventDefault();
                      });
                      document.getElementById("IGST").value = 0;                   
                    }
        else
        {
                      document.getElementById("SGST").readOnly = true;
                      document.getElementById("CGST").readOnly = true;
                      document.getElementById("SGST").addEventListener("click", function(event)
                      {
                         event.preventDefault();
                      });
                      document.getElementById("CGST").addEventListener("click", function(event)
                      {
                         event.preventDefault();
                      });
                      document.getElementById("IGST").readOnly = false;  
                      document.getElementById("SGST").value = 0;   
                      document.getElementById("CGST").value = 0;                      
        }      
        
        counter++;
      }  
  }
  if(index > 1)
  {
     let text = "Are you sure this will reset all purchase order dropdowns and rates";
        if (confirm(text) == true) {
            fetch_POnumber(document.getElementById("p_name1"));
            document.getElementById("SGST").value = 0;
            document.getElementById("CGST").value = 0;
            document.getElementById("IGST").value = 0;
            document.getElementById("finaltotal").value = 0;
            return true;
          }
        else
          {
            return false;           
          }  
  }
  else
  {
      if(counter == 0)
      {
        alert('Please select valid Party name.');     
        document.getElementById('post_party_id').value = '';
        document.getElementById('p_name1').value = '';    
        return false;
      }
      else
      {
        var xparty_id =  document.getElementById('post_party_id').value ;
      }
  }
  
}

//======================================================================================================

function fetch_POnumber(x)
{
  var nooftablerows = document.getElementById("myTable").rows.length;
  var sundry_data_array = <?php echo $sundry_data ;?>;
  console.log(sundry_data_array);
  var counter = 0;
  for(var j=0; j < sundry_data_array.length; j++)
  {

      if(sundry_data_array[j].party_name == x.value.trim())
      {
        $('#post_party_id').val(sundry_data_array[j].id);
        counter++;
      }  
  }

  if(counter == 0)
   {
     alert('Please select valid Party name.');     
     document.getElementById('post_party_id').value = '';
     document.getElementById('p_name1').value = '';    
     return false;
   }
  else
   {
     var xparty_id =  document.getElementById('post_party_id').value ;

    if (window.XMLHttpRequest) {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp=new XMLHttpRequest();
        } else { // code for IE6, IE5
        xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange=function() {
        if (this.readyState==4 && this.status==200) {
         // console.log(this.responseText);
          
         if(this.responseText != '0')
              {
                  var temp       = this.responseText;
                  var tempobject = JSON.parse(temp);               

                  var tempcounter = 0;

                  const collection = document.getElementsByClassName("pocmb");

                  const ratecollection = document.getElementsByClassName("rate");

                  //alert(ratecollection.length);

                  /* for(var r=1 ; r <= nooftablerows ; r++)
                  {
                    var elementid= 'rate' + r;
                    document.getElementById(elementid).value = '0';
                  } */

                  var noofdrpdowns = collection.length;

                  //alert(noofdrpdowns);

                  for(i = 0; i < noofdrpdowns ; i++)
                     {
                          var x = collection[i];
                          //alert(i);
                          while(x.length != 0) // remove old 
                            {
                              x.remove(x.length-1);
                            }

                            var tempoption       = document.createElement('option');
                            tempoption.innerHTML = 'Select';
                            tempoption.value     = '';
                            x.appendChild(tempoption);

                             for(var m = 0 ; m < tempobject.length ; m++)
                              {
                                      var vdate  = convertDate(tempobject[m].date);
                                      var option = document.createElement('option');
                                      option.innerHTML = tempobject[m].id + ' - ' + vdate + ' - ' +  tempobject[m].item + ' - ' +  tempobject[m].item_qty + ' - ' + tempobject[m].item_rate;
                                      option.value = tempobject[m].id;                  
                                      x.appendChild(option);
                              }  

                     }

                        for(var r=1 ; r <= nooftablerows ; r++)
                        {
                          var elementid= 'rate' + r; 
                          var hiddeneleid = 'ratehidden' + r;
                          document.getElementById(elementid).value = '0';
                          document.getElementById(hiddeneleid).value = '0';
                        } 
                 
              }
        else {
                alert('No purchase orders records found for this party !');
             }          
          
        }
        }
        xmlhttp.open("GET","Inward/GetPartyPurchaseOrders?q="+xparty_id,true);
        xmlhttp.send();
   }


}
//======================================================================================================
</script>

@endsection
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection