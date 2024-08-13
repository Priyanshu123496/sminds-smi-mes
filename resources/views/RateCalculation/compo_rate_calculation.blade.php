@extends('layouts.dashboard')
@section('section')
<style>
</style>

<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline" autocomplete='off'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center>
<font size='5px'><b>Rate Calculation</b></font>
<hr>


<div class="userflex-container">
        <div>
        <label class="control-label" >Composition<font color='red'>*</font></label>
               <input list="compo" onfocus='this.select();' name="compo" id="compo1" required onchange='compovalidation();' class="form-control input-sm" style='width:100px'>
               <datalist id="compo" name="compo">
                <?php
                foreach ($compositions as $key => $value) {
                    echo "<option value='".$compositions[$key]->compo_name."' >".$compositions[$key]->compo_name."</option>";
                }
                ?>
            </datalist>
        </div>

              
        <div>
        <label  class="control-label" for="size" style='text-align:right'>Size<font color='red'>*</font></label>       
        <input type="text" name="size" id="size" step='any' required class="form-control input-sm" style='width:100px' >
        </div>
        
      
  
        <div>
        <label  class="control-label" for="product_form" style='text-align:right'>Product Form<font color='red'>*</font></label>
            <select name="product_form" id="product_form" required class="form-control input-sm" style='width:100px' >
                <option value="wire">Wire</option>
                <option value="strip">Strip</option> 
            </select>
        </div>


        <div>
    <input type="submit" id="submit" name='submit' class="btn btn-primary display" style="color: white" value='Display'>
    </div>

    <div>
          <a href="{{url('rate_calculation/compo_rate_calculation')}}" class="btn btn-primary">Clear Selection</a>
    </div>
  
</div>

<div id='datadiv' class='py-4'>
    <?php
        if($ratecalculation_data!='')
        {
            //print_r($ratecalculation_data);
            ?>
              <div class="container-fluid table-responsive" style="padding:0;border:0px;clear:both;line-height:14px" align="center">

               <table class="table-condensed table-bordered table-responsive" style="border:1px solid #ddd;word-wrap:break-word;">
                <tr>
                    <th>Composition</th>
                    <th>Min size</th>
                    <th>Max size</th>
                    <th>Product</th>

                    <th>Fabrication Amt.</th>
                    <th>Melting Loss Amt.</th>
                    <th>Indirect Expenses</th>
                    <th>Special Alloy<br>Premium</th>

                    <th>Quantity Alloy<br>Premium</th>
                    <th>Size Premium</th>
                    <th>Hardness Based<br>Premium</th>
                    <th>MICS</th>

                    <th>Final Total</th>
                </tr>
            <?php
            if(count($ratecalculation_data) > 0){
            foreach($ratecalculation_data as $rkey => $rvalue)
              {
              

            ?>
               <tr>
               <td><?php echo $ratecalculation_data[$rkey]->compo;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->min_size;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->max_size;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->product_form ;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->total_fabrication_amt;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->melting_loss_amt;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->indirect_expenses;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->special_alloy_premium;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->quantity_based_premium;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->size_premium;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->hardness_based_premium;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->mics;?></td>
               <td><?php echo $ratecalculation_data[$rkey]->final_total;?></td>
              </tr>

            <?php
              }
            }
            else
            {
                ?>
                <tr>
                    <td colspan='13' style='color:red;text-align:center'>No records found!</td>
                </tr>
                <?php
            }
              ?>
        </table>
            </div>
              <?php
        }
    ?>


</div>
</center>
</form>
</div>
<script>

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
   
}

//==========================================================================================

function show_data()
{
    var compo = document.getElementById('compo1').value.trim();
    var compo = document.getElementById('min_size').value.trim();
    var compo = document.getElementById('max_size').value.trim();
    var compo = document.getElementById('product_form').value.trim();
    
   
        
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
                    document.getElementById("datadiv").innerHTML= '';    
                document.getElementById("datadiv").innerHTML=this.responseText;
                //alert(this.responseText);
                }
            }
            xmlhttp.open("GET","/rate_calculation/get_compo_data?q="+compo,true);
            xmlhttp.send();
  
    
}
//==============================================================================================
</script>
@stop