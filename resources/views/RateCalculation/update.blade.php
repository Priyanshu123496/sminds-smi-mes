{!! Form::open(['id'=>'frm' , 'class'=>'form-inline']) !!}

<div class="modal-header">
    <h5 class="modal-title">Edit Rate Master</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body" >
<font color='red'><b>* Mandatory Fields</b></font>

  <!--------------------------------------------------------------------------------------------------------------------------------------------------->

  <div class="userflex-container">
        <div>
        <label class="control-label" >Composition<font color='red'>*</font></label>
               <input list="compo" onfocus='this.select();' name="compo" id="compo1" required value='<?php echo $rate_master_data[0]->compo; ?>'  onchange='compovalidation();' class="form-control input-sm" style='width:100px'>
               <datalist id="compo" name="compo">
                <?php
                foreach ($compositions as $key => $value) {
                    echo "<option value='".$compositions[$key]->compo_name."' >".$compositions[$key]->compo_name."</option>";
                }
                ?>
            </datalist>
        </div>

        <div>
        <label class="control-label" >Basic Amt.<font color='red'>*</font> </label>       
        <input type="text" name="basic_amount" id="basic_amount" value='<?php echo $rate_master_data[0]->basic_amount; ?>' readOnly class="form-control input-sm" style='width:100px;' required >
        </div>
        
        <div>
        <label  class="control-label" for="min_size" style='text-align:right'>Min Size<font color='red'>*</font></label>       
        <input type="text" name="min_size" id="min_size" step='any'  value='<?php echo $rate_master_data[0]->min_size; ?>'  required class="form-control input-sm" style='width:100px' >
        </div>
        
        <div>
        <label  class="control-label" for="max_size" style='text-align:right'>Max Size<font color='red'>*</font></label>
        <input type="text" name="max_size" id="max_size" step='any' value='<?php echo $rate_master_data[0]->max_size; ?>'  required class="form-control input-sm" style='width:100px' >
        </div>
  
        <div>
        <label  class="control-label" for="product_form" style='text-align:right'>Product Form<font color='red'>*</font></label>
            <select name="product_form" id="product_form" required class="form-control input-sm" style='width:100px' >
                <option value="wire" <?php if($rate_master_data[0]->product_form == 'wire') { ?>selected<?php } ?> >Wire</option>
                <option value="strip" <?php if($rate_master_data[0]->product_form == 'strip') { ?>selected<?php } ?> >Strip</option> 
            </select>
        </div>
</div>
<!--------------------------------------------------------------------------------------------------------------------------------------------------->
<div style='width:48%;margin-top:3%;float:left' >
<table  class="table-responsive" border='1' style='vertical-align:top'>
    <thead>
        <tr>
            <td style='paddding:4%;vertical-align:top;width:30%;border-right:1px solid #000;border-bottom:1px solid #000;font-weight:bold'>Fabrication Type</td>
            <td style='vertical-align:top;width:25%;border-right:1px solid #000;border-bottom:1px solid #000;font-weight:bold;text-align:right'>Rate (INR)&nbsp;</td>
            <td style='vertical-align:top;width:20%;border-right:1px solid #000;border-bottom:1px solid #000;font-weight:bold;text-align:right'>Weightage&nbsp;</td>
            <td style='vertical-align:top;width:25%;border-bottom:1px solid #000;font-weight:bold;text-align:right'>Fabrication Amt&nbsp;</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            
            <td style='width:30%;border-right:1px solid #000;border-bottom:1px solid #000;'>Melting & Casting</td>
            <td style='width:25%;border-right:1px solid #000;border-bottom:1px solid #000;text-align:right'>
            <?php echo $fabrication_data[0]->melting_casting_fabrication ; ?>&nbsp;   
            <input type="hidden"  id="melting_casting_fabrication"  readOnly  value="{{ $rate_master_data[0]->melting_casting_fabrication }}"  name="melting_casting_fabrication" class='form-control input-sm'  >
            </td>
            <td style='width:20%;border-right:1px solid #000;border-bottom:1px solid #000;font-weight:bold;text-align:right'>
            <input type="number" step='1' id="melting_casting_fabrication_weightage" value='<?php echo $rate_master_data[0]->melting_casting_fabrication_weightage; ?>'  style='margin:2%;width:80%' name="melting_casting_fabrication_weightage" class='form-control input-sm'   oninput="calculate_fab_amount('melting_casting_fabrication' ,'melting_casting_fabrication_weightage', 'melting_casting_fabrication_amt');">
            </td>
            <td style='width:25%;border-bottom:1px solid #000;font-weight:bold;text-align:right'>
            <input type="number" step='any' style='margin:2%;width:80%'  id="melting_casting_fabrication_amt" value='<?php echo $rate_master_data[0]->melting_casting_fabrication_amt; ?>' readOnly name="melting_casting_fabrication_amt" class='form-control input-sm'  >
            </td>
        </tr> 


        <tr>   
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;'>Annealing</td>
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;text-align:right'>
            <?php echo $fabrication_data[0]->annealing_fabrication ;?>&nbsp;   
            <input type="hidden" step='any' id="annealing_fabrication" readOnly  value="{{ $rate_master_data[0]->annealing_fabrication }}"  name="annealing_fabrication" class='form-control input-sm'  >
            </td>
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;text-align:right'>
            <input type="number" step='1' style='margin:2%;width:80%'  id="annealing_weightage" value='<?php echo $rate_master_data[0]->annealing_weightage; ?>' name="annealing_weightage" class='form-control input-sm' oninput="calculate_fab_amount('annealing_fabrication' ,'annealing_weightage', 'annealing_fabrication_amt');" >
            </td>
            <td style='border-bottom:1px solid #000;font-weight:bold;text-align:right'>
            <input type="number" step='any' style='margin:2%;width:80%' id="annealing_fabrication_amt" value='<?php echo $rate_master_data[0]->annealing_fabrication_amt; ?>' readOnly name="annealing_fabrication_amt" class='form-control input-sm'  >
            </td>
        </tr>


        <tr>    
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;'>Draw</td>
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;text-align:right'>
            <input type="hidden" step='any' id="draw_fabrication" readOnly  value="{{ $rate_master_data[0]->draw_fabrication }}"  name="draw_fabrication" class='form-control input-sm'  >
                <?php echo $fabrication_data[0]->draw_fabrication; ?>&nbsp;
              
            </td>
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;text-align:right'>
            <input type="number" step='1' style='margin:2%;width:80%' id="draw_weightage" name="draw_weightage" value="<?php echo $rate_master_data[0]->draw_fabrication;?>" class='form-control input-sm' oninput="calculate_fab_amount('draw_fabrication' ,'draw_weightage', 'draw_fabrication_amt');"  >
            </td>

            <td style='border-bottom:1px solid #000;font-weight:bold;text-align:right'>
            <input type="number" step='any' style='margin:2%;width:80%'  id="draw_fabrication_amt" value="<?php echo $rate_master_data[0]->draw_fabrication;?>" readOnly name="draw_fabrication_amt" class='form-control input-sm'  >
            </td>
        </tr>   
        
        
        <tr>
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;'>Rolling</td>
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;text-align:right'>
                <?php echo $fabrication_data[0]->rolling_fabrication; ?>&nbsp;
            <input type="hidden" step='any' id="rolling_fabrication" readOnly  value="{{ $rate_master_data[0]->rolling_fabrication }}" ame="rolling_fabrication" class='form-control input-sm'  >
            </td>
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;text-align:right'>
            <input type="number" step='1' oninput='return validateFloatInput(this);'style='margin:2%;width:80%' id="rolling_weightage" name="rolling_weightage" value='<?php echo $rate_master_data[0]->rolling_weightage ;?>' class='form-control input-sm' oninput="calculate_fab_amount('rolling_fabrication' ,'rolling_weightage', 'rolling_fabrication_amt');"  >
            </td>
            <td style='border-bottom:1px solid #000;font-weight:bold;text-align:right'>
            <input type="number" step='any' style='margin:2%;width:80%'  id="rolling_fabrication_amt" readOnly value='<?php echo $rate_master_data[0]->rolling_fabrication_amt ;?>' name="rolling_fabrication_amt" class='form-control input-sm'  >
            </td>
        </tr>
       
        
    </tbody>
    <tfoot>
        <tr> 
            <td colspan='3' style='border-right:1px solid #000;border-bottom:1px solid #000;text-align:right;font-weight:bold'>Total&nbsp;</td>
            <td style='text-align:right'>
            <input type="number" step='any' id="total_fabrication_amt" style='margin:2%;width:80%;font-weight:bold' readOnly value='<?php echo $rate_master_data[0]->total_fabrication_amt ;?>' name="total_fabrication_amt" class='form-control input-sm'  >
            </td>
        </tr>
    </tfoot>
</table><br><br>
</div>
<!--------------------------------------------------------------------------------------------------------------------------------------------------->
<div style='width:45%;margin-top:3%;float:right;vertical-align:top;' >
<table  class="table-responsive" border='1' style='vertical-align:top'>
    <thead>
        <tr>
            <td style='width:26%;paddding:4%;vertical-align:top;border-right:1px solid #000;border-bottom:1px solid #000;font-weight:bold'>Melting Loss%</td>
            <td style='width:37%;vertical-align:top;border-right:1px solid #000;border-bottom:1px solid #000;font-weight:bold;text-align:right'>Melting Loss Amt.</td>
            <td style='width:37%;vertical-align:topborder-right:1px solid #000;border-bottom:1px solid #000;font-weight:bold;text-align:right'>MICS Indirect exp</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;text-align:right'>
                <input type="number" oninput='return validateFloatInput(this);' step='any' id="melting_loss_per" style='margin:2%;width:80%;'  name="melting_loss_per" value='<?php echo $rate_master_data[0]->melting_loss_per ;?>' class='form-control input-sm' oninput='calculate_mloss();' >
            </td>
            <td style='border-right:1px solid #000;border-bottom:1px solid #000;text-align:right'>
            <input type="number" step='any' id="melting_loss_amt" style='margin:2%;width:80%;' name="melting_loss_amt" value='<?php echo $rate_master_data[0]->melting_loss_amt ;?>' class='form-control input-sm' readOnly >
            </td>
            <td style='border-bottom:1px solid #000;text-align:right'>
            <input type="number" oninput='return validateFloatInput(this);' step='any' id="indirect_expenses"  style='margin:2%;width:80%;'name="indirect_expenses" value='<?php echo $rate_master_data[0]->indirect_expenses ;?>' class='form-control input-sm'  oninput='calculate_subtotal();'>
            </td>
        </tr>
       
        
    </tbody>    
</table>

</div>

<div style='text-align:center;clear:both'>
   <span style='font-weight:bold'> Subtotal: </span> <input type="number" step='any' id="subtotal"  name="subtotal" value='<?php echo $rate_master_data[0]->subtotal ;?>' class='form-control input-sm' readOnly required>
   <hr />
</div>
<!--------------------------------------------------------------------------------------------------------------------------------------------------->
<div class="userflex-container">
        <div>
        <label class="control-label" >Special Alloy<br>Premium<font color='red'></font></label>
        <input type="number" oninput='return validateFloatInput(this);' step='any' id="special_alloy_premium"  name="special_alloy_premium" class='form-control input-sm'  value='<?php echo $rate_master_data[0]->special_alloy_premium ;?>' style='width:100px'  oninput='calculate_finaltotal();'>      
        </div>

        <div>
        <label class="control-label" >Quantity Based<br>Premium<font color='red'></font></label>
        <input type="number" oninput='return validateFloatInput(this);' step='any' id="quantity_based_premium"  name="quantity_based_premium" class='form-control input-sm'  value='<?php echo $rate_master_data[0]->quantity_based_premium ;?>' style='width:100px'  oninput='calculate_finaltotal();'>
        </div>

        <div>
        <label class="control-label" >Size Premium<font color='red'></font></label>
        <input type="number" oninput='return validateFloatInput(this);' step='any' id="size_premium"  name="size_premium" value='<?php echo $rate_master_data[0]->size_premium ;?>'  class='form-control input-sm'  style='width:100px'  oninput='calculate_finaltotal();'>
        </div>

        <div>
        <label class="control-label" >Hardness Based<br>Premium<font color='red'></font></label>
        <input type="number" oninput='return validateFloatInput(this);' step='any' id="hardness_based_premium"  value='<?php echo $rate_master_data[0]->hardness_based_premium ;?>' name="hardness_based_premium" class='form-control input-sm'  style='width:100px'  oninput='calculate_finaltotal();'>
        </div>

        <div>
        <label class="control-label" >MICs<font color='red'></font></label>
        <input type="number" oninput='return validateFloatInput(this);' step='any' id="mics"  name="mics"  value='<?php echo $rate_master_data[0]->mics ;?>' class='form-control input-sm'  style='width:100px'  oninput='calculate_finaltotal();'>
        </div>



</div>

<div style='text-align:center;clear:both' class='py-5'>
<span style='font-weight:bold'> Final Total<font color='red'>*</font>: </span> </label>   
    <input type="number" step='any' id="final_total"  name="final_total" value='<?php echo $rate_master_data[0]->final_total ;?>' class='form-control input-sm' readOnly required> 
</div>

<!--------------------------------------------------------------------------------------------------------------------------------------------------->

</div>



<!--------------------------------------------------------------------------------------------------------------------------------------------------->


<div class="modal-footer" style='justify-content:center;width:100%;clear:both' ><!--  -->
  {!! Form::submit("Save",["class"=>"btn btn-primary" , 'style'=>'padding-left:15px;padding-right:15px' , 'onclick'=>'return validate_form();'])!!}
  <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>



</form>
<script>
//===============================================================================================================
function validateFloatInput(inputElement) { 
    
    var inputValue = inputElement.value;
  
    // Remove leading zeros and non-numeric characters
    var cleanedValue = inputValue ;
  
    // Limit decimal places to two
    var decimalIndex = cleanedValue.indexOf('.');
   // alert(decimalIndex);
    if (decimalIndex == -1)
     {
      return;        
     } 
     else
     {  
        var integerPart = cleanedValue.substring(0, decimalIndex);
        var decimalPart = cleanedValue.substring(decimalIndex + 1);
  
        // Ensure no more than two digits after the decimal point
        decimalPart = decimalPart.substring(0, 2);
        cleanedValue = integerPart + (decimalPart.length > 0 ? '.' + decimalPart : '');
    }
  
    // Update the input value
    inputElement.value = cleanedValue;
  
  }    
//================================================================================================================    
function calculate_finaltotal()
{
var vsubtotal              = document.getElementById('subtotal').value;
var vspecial_alloy_premium = document.getElementById('special_alloy_premium').value; 
var vquantity_based_premium = document.getElementById('quantity_based_premium').value; 

var vsize_premium = document.getElementById('size_premium').value; 
var vhardness_based_premium = document.getElementById('hardness_based_premium').value; 
var vmics = document.getElementById('mics').value; 

// Convert values to numbers, treating blank values as 0
vsubtotal = vsubtotal === '' ? 0 : parseFloat(vsubtotal);
vspecial_alloy_premium = vspecial_alloy_premium === '' ? 0 : parseFloat(vspecial_alloy_premium);
vquantity_based_premium = vquantity_based_premium === '' ? 0 : parseFloat(vquantity_based_premium);
vsize_premium = vsize_premium === '' ? 0 : parseFloat(vsize_premium);
vhardness_based_premium = vhardness_based_premium === '' ? 0 : parseFloat(vhardness_based_premium);
vmics = vmics === '' ? 0 : parseFloat(vmics);

// Calculate the final total
var finalTotal = vsubtotal + vspecial_alloy_premium + vquantity_based_premium + vsize_premium + vhardness_based_premium + vmics;

// Optionally set this value to an input field or display it somewhere
document.getElementById('final_total').value = finalTotal.toFixed(2);  

}   

function calculate_subtotal()
{
    
    var vbasic_amount = document.getElementById('basic_amount').value;
var vtotal_fabrication_amt = document.getElementById('total_fabrication_amt').value;
var vmelting_loss_amt = document.getElementById('melting_loss_amt').value;
var vindirect_expenses = document.getElementById('indirect_expenses').value;

// Convert values to numbers, setting blank values to 0
vbasic_amount = vbasic_amount === '' ? 0 : parseFloat(vbasic_amount);
vtotal_fabrication_amt = vtotal_fabrication_amt === '' ? 0 : parseFloat(vtotal_fabrication_amt);
vmelting_loss_amt = vmelting_loss_amt === '' ? 0 : parseFloat(vmelting_loss_amt);
vindirect_expenses = vindirect_expenses === '' ? 0 : parseFloat(vindirect_expenses);

// Calculate the subtotal
var subtotal = vbasic_amount + vtotal_fabrication_amt + vmelting_loss_amt + vindirect_expenses;

// Set the value of the subtotal field
document.getElementById('subtotal').value = subtotal.toFixed(2);  

calculate_finaltotal();
}    

//============================================================================================================================    
function calculate_mloss()
{
    // melting_loss_per
    // melting_loss_amt
    // basic_amount
    var vbasic_amount      = document.getElementById('basic_amount').value ;
    var vmelting_loss_per  = document.getElementById('melting_loss_per').value ;

    if(vmelting_loss_per !='' && vmelting_loss_per > 0  && vbasic_amount !='' && vbasic_amount > 0)
        {
            var temp = (vmelting_loss_per/100) * vbasic_amount;
            document.getElementById('melting_loss_amt').value  =temp.toFixed(2);  
           
        }
   
        calculate_subtotal();
        calculate_finaltotal();
}   
//============================================================================================================================= 
function calculate_fab_amount(id1,id2,id3)
{
    var xtemp = parseFloat(document.getElementById(id2).value) * parseFloat(document.getElementById(id1).value);
    document.getElementById(id3).value                   = xtemp.toFixed(2); 
 
var vrolling_fabrication_amt   = document.getElementById('rolling_fabrication_amt').value ;
var vdraw_fabrication_amt      = document.getElementById('draw_fabrication_amt').value ;
var vannealing_fabrication_amt = document.getElementById('annealing_fabrication_amt').value ;
var vmelting_casting_fabrication_amt = document.getElementById('melting_casting_fabrication_amt').value ;


// Convert values to numbers and handle empty strings
vrolling_fabrication_amt = vrolling_fabrication_amt === '' ? 0 : parseFloat(vrolling_fabrication_amt);
vdraw_fabrication_amt = vdraw_fabrication_amt === '' ? 0 : parseFloat(vdraw_fabrication_amt);
vannealing_fabrication_amt = vannealing_fabrication_amt === '' ? 0 : parseFloat(vannealing_fabrication_amt);
vmelting_casting_fabrication_amt = vmelting_casting_fabrication_amt === '' ? 0 : parseFloat(vmelting_casting_fabrication_amt);

// Calculate the sum
var totalAmount = vrolling_fabrication_amt + vdraw_fabrication_amt + vannealing_fabrication_amt + vmelting_casting_fabrication_amt;

document.getElementById('total_fabrication_amt').value = totalAmount.toFixed(2);
calculate_subtotal();
calculate_finaltotal();

}   
//========================================================================================== 
function compovalidation()
{
  var compo = document.getElementById('compo1').value.trim();
  
  var compoarray = <?php echo json_encode($compositions);?>;
  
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
    else
    {
        
            if (window.XMLHttpRequest)
            {
                // code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp=new XMLHttpRequest();
            } 
            else 
            { // code for IE6, IE5
                xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
            }
            xmlhttp.onreadystatechange=function() {
                if (this.readyState==4 && this.status==200) {
                    //alert(this.responseText);
                    if(parseFloat(this.responseText) <=0)
                    {
                        alert('Required Elements not defined for this composition.');
                        document.getElementById("compo1").value= '';  
                        document.getElementById("basic_amount").value= '';  
                    }
                    else
                    {
                        document.getElementById("basic_amount").value= '';    
                        document.getElementById("basic_amount").value= parseFloat(this.responseText);
                        calculate_mloss();
                        calculate_subtotal();
                        calculate_finaltotal();
                    }
                    
                    
                }
            }
            xmlhttp.open("GET","/rate_calculation/get_baic_rate?q="+compo,true);
            xmlhttp.send();
  
    }
}

</script>