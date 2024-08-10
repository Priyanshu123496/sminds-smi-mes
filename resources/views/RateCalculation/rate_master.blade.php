@extends('layouts.dashboard')
@section('section')
<style>
   
</style>
<form method='post' action="{{action('RateCalculationController@rate_master')}}" class="form-horizontal"  enctype="multipart/form-data" style='min-height:1500px'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size:2.5rem;margin:0px;padding:0px">Rate Master </h1></center>
<hr>

<div class="row">
        <label class="control-label col-sm-1" >Composition<font color='red'>*</font> </label>
        <div class="col-sm-1">
        <input list="compo" onfocus='this.select();' name="compo" id="compo1" required onchange='compovalidation();' class="form-control input-sm">
            <datalist id="compo" name="compo">
                <?php
                foreach ($compositions as $key => $value) {
                    echo "<option value='".$compositions[$key]->compo_name."' >".$compositions[$key]->compo_name."</option>";
                }
                ?>
            </datalist>
        </div>

        <label class="control-label col-sm-1" >Basic Amt.<font color='red'>*</font> </label>
        <div class="col-sm-1">
        <input type="text" name="basic_amount" id="basic_amount" readOnly class="form-control input-sm" required min='1' >
        </div>
        
        <label  class="control-label col-sm-1" for="min_size" >Min Size<font color='red'>*</font></label>
        <div class="col-sm-1">
        <input type="text" name="min_size" id="min_size" step='any' required class="form-control input-sm" >
        </div>
        
        <label  class="control-label col-sm-1" for="max_size" >Max Size<font color='red'>*</font></label>
            <div class="col-sm-1">
            <input type="text" name="max_size" id="max_size" step='any' required class="form-control input-sm" >
        </div>
  
        <label  class="control-label col-sm-1" for="product_form" >Product Form<font color='red'>*</font></label>
        <div class="col-sm-1">
        <select name="product_form" id="product_form" required class="form-control input-sm" >
            <option value="wire">Wire</option>
            <option value="strip">Strip</option> 
        </select>
        </div>
</div>

    

<div class="row" style='margin-top:3%'>
    <label class="control-label col-sm-2" >Melting & Casting Process Fabrication <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="melting_casting_fabrication"  readOnly <?php if($fabrication_data){ ?> value="{{ $fabrication_data[0]->melting_casting_fabrication }}" <?php } ?> name="melting_casting_fabrication" class='form-control input-sm'  required>
    </div>

    <label class="control-label col-sm-2" >Melting & Casting Process Weightage <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='1' id="melting_casting_fabrication_weightage" min='1' name="melting_casting_fabrication_weightage" class='form-control input-sm'  required oninput="calculate_fab_amount('melting_casting_fabrication' ,'melting_casting_fabrication_weightage', 'melting_casting_fabrication_amt');">
    </div>


    <label class="control-label col-sm-2" >Melting & Casting Fabrication Amt.  <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="melting_casting_fabrication_amt" readOnly min='1' name="melting_casting_fabrication_amt" class='form-control input-sm'  required>
    </div>

</div>


<div class="row py-2">
    <label class="control-label col-sm-2" >Annealing Fabrication <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="annealing_fabrication" readOnly <?php if($fabrication_data){ ?> value="{{ $fabrication_data[0]->annealing_fabrication }}" <?php } ?> name="annealing_fabrication" class='form-control input-sm'  required>
    </div>

    <label class="control-label col-sm-2" >Annealing Weightage <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='1' id="annealing_weightage" min='1' name="annealing_weightage" class='form-control input-sm' oninput="calculate_fab_amount('annealing_fabrication' ,'annealing_weightage', 'annealing_fabrication_amt');" required>
    </div>

    <label class="control-label col-sm-2" >Annealing Fabrication Amt.  <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="annealing_fabrication_amt" readOnly min='1' name="annealing_fabrication_amt" class='form-control input-sm'  required>
    </div>

</div>

<div class="row py-2">
    <label class="control-label col-sm-2" >Draw Fabrication <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="draw_fabrication" readOnly <?php if($fabrication_data){ ?> value="{{ $fabrication_data[0]->draw_fabrication }}" <?php } ?> name="draw_fabrication" class='form-control input-sm'  required>
    </div>

    <label class="control-label col-sm-2" >Draw Weightage <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='1' id="draw_weightage" min='1' name="draw_weightage" class='form-control input-sm' oninput="calculate_fab_amount('draw_fabrication' ,'draw_weightage', 'draw_fabrication_amt');"  required>
    </div>

    <label class="control-label col-sm-2" >Draw Fabrication Amt.  <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="draw_fabrication_amt" readOnly min='1' name="draw_fabrication_amt" class='form-control input-sm'  required>
    </div>

</div>


<div class="row py-2">
    <label class="control-label col-sm-2" >Rolling Fabrication Rate <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="rolling_fabrication" readOnly <?php if($fabrication_data){ ?> value="{{ $fabrication_data[0]->rolling_fabrication }}" <?php } ?> name="rolling_fabrication" class='form-control input-sm'  required>
    </div>

    <label class="control-label col-sm-2" >Rolling Weightage <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='1' id="rolling_weightage" min='1' name="rolling_weightage" class='form-control input-sm' oninput="calculate_fab_amount('rolling_fabrication' ,'rolling_weightage', 'rolling_fabrication_amt');"  required>
    </div>

    <label class="control-label col-sm-2" >Rolling Fabrication Amt.  <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="rolling_fabrication_amt" readOnly min='1' name="rolling_fabrication_amt" class='form-control input-sm'  required>
    </div>

</div>


<div class="row py-2">
<label class="control-label col-sm-2" >Total Fabrication Amt.  <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="total_fabrication_amt" readOnly min='1' name="total_fabrication_amt" class='form-control input-sm'  required>
    </div>
</div>




<div class="row py-2">
    <label class="control-label col-sm-2" >Melting Loss % <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="melting_loss_per"  name="melting_loss_per" class='form-control input-sm' oninput='calculate_mloss();' required>
    </div>


    <label class="control-label col-sm-2" >Melting Loss Amt <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="melting_loss_amt"  name="melting_loss_amt" class='form-control input-sm' readOnly required>
    </div>

    <label class="control-label col-sm-2" >MICS Indirect exp <font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="indirect_expenses"  name="indirect_expenses" class='form-control input-sm' required oninput='calculate_subtotal();'>
    </div>

</div>

<div class="row py-2">
    <label class="control-label col-sm-2" >SubTotal<font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="subtotal"  name="subtotal" class='form-control input-sm' readOnly required>
    </div>

</div>

<div class="row py-3" style='margin-top:3%'>
    <label class="control-label col-sm-2" >Special Alloy Premium<font color='red'></font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="special_alloy_premium"  name="special_alloy_premium" class='form-control input-sm'  oninput='calculate_finaltotal();'>
    </div>

    <label class="control-label col-sm-2" >Quantity Based Premium<font color='red'></font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="quantity_based_premium"  name="quantity_based_premium" class='form-control input-sm'  oninput='calculate_finaltotal();'>
    </div>

    <label class="control-label col-sm-2" >Size Premium<font color='red'></font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="size_premium"  name="size_premium" class='form-control input-sm'  oninput='calculate_finaltotal();'>
    </div>
</div>    

<div class="row py-2">
    <label class="control-label col-sm-2" >Hardness Based Premium<font color='red'></font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="hardness_based_premium"  name="hardness_based_premium" class='form-control input-sm'  oninput='calculate_finaltotal();'>
    </div>

    <label class="control-label col-sm-2" >MICs<font color='red'></font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="mics"  name="mics" class='form-control input-sm'  oninput='calculate_finaltotal();'>
    </div>

</div>



<div class="row py-2">
    <label class="control-label col-sm-2" >Final Total<font color='red'>*</font> </label>
    <div class="col-sm-1">
    <input type="number" step='any' id="final_total"  name="final_total" class='form-control input-sm' readOnly required>
    </div>

</div>

<div class="form-group">   
        <label  class="control-label col-sm-6" ></label>
        <button class='btn btn-primary' type='submit' name='submit' id='submit'>Save</button>
</div>





</form>
<script>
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
document.getElementById('final_total').value = finalTotal;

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
document.getElementById('subtotal').value = subtotal;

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
            document.getElementById('melting_loss_amt').value  = temp;
           
        }
   
        calculate_subtotal();
        calculate_finaltotal();
}   
//============================================================================================================================= 
function calculate_fab_amount(id1,id2,id3)
{
document.getElementById(id3).value                   = parseFloat(document.getElementById(id2).value) * parseFloat(document.getElementById(id1).value);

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

document.getElementById('total_fabrication_amt').value = totalAmount;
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
                    }
                    
                    
                }
            }
            xmlhttp.open("GET","/rate_calculation/get_baic_rate?q="+compo,true);
            xmlhttp.send();
  
    }
}

</script>
@stop