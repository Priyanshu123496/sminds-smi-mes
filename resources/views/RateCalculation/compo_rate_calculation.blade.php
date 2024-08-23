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


<div class="userflex-container" >
        <div>
                <label class="control-label" >Party Name<font color='red'>*</font></label>
                <input onfocus="this.select();"  class="form-control" list="party_name" name="party_name" id="party_name1" value="<?php echo $party_name?>" style="width:190px;">
                <datalist id="party_name" name="party_name">
                   
                    <?php
                          foreach ($sundry_debtors as $key => $value)
                            {
                            echo "<option value='".$sundry_debtors[$key]->party_name."' >".$sundry_debtors[$key]->party_name."</option>";
                            }
                            ?>
                            </datalist>
        </div>
        
        <?php  //print_r($product_form);exit;
        if($compo !='')
            { 
                ?>
                <div>
                <a href="{{url('rate_calculation/compo_rate_calculation')}}" class="btn btn-primary">Clear Selection</a>
                </div>

                <?php
            }
                ?>
       
        
  
</div>
<br><br>


<table class='table-bordered table-condensed' id='myTable'>
    <thead>
        <tr>
            <th>Composition</th>
            <th>Size</th>
            <th>Quantity</th>
            <th>Product Form</th>
            <th>Hardness</th>
            <th> 
                <?php if($compo =='') { ?>
                <button class='btn btn-success' onclick='insertRow();'> + </button> 
                <?php
                } else {?>
                Rate
                <?php } ?>
            </th>
        </tr>
    </thead>
    <tbody>
    <?php  //print_r($amount_arr);
        if($compo !='')
        {
            $index = 1;
            foreach($compo as $ckey => $cvalue)
                {
                   
                    ?>
                    <tr>
                        <td><input type='text'  readOnly class='form-control input-sm' name='compo_cmb[<?php echo $index;?>]' value='<?php echo $compo[$ckey] ; ?>' /></td>
                        <td><input type='number' readOnly class='form-control input-sm' name='size[<?php echo $index;?>]' value='<?php echo $size[$ckey] ;  ?>' /></td>
                        <td><input type='number' readOnly class='form-control input-sm' name='quantity[<?php echo $index;?>]' value='<?php echo $quantity[$ckey] ; ?>' /></td>
                        <td><input type='text' readOnly class='form-control input-sm' name='product_form[<?php echo $index;?>]' value='<?php echo $product_form[$ckey] ; ?>' /></td>
                        <td><input text='number' readOnly class='form-control input-sm' name='hardness[<?php echo $index;?>]' value='<?php echo $hardness[$ckey] ; ?>' /></td>
                        <td>
                            
                            <input type='number' readOnly class='form-control input-sm' name='amount_arr[<?php echo $index;?>]' value='<?php echo $amount_arr[$ckey-1] ; ?>' />
                        </td>
                    </tr>
                    <?php
                    $index++;
                }
        }
        ?>
    </tbody>
</table>
<br><br>


<div  class="userflex-container" style='justify-content:center;align-items:center' >
    <?php if($compo =='') { ?>
    <div>
    <input type="submit" id="submit" name='submit' class="btn btn-primary display" style="color: white" value='Display'>
    </div>
   

    <div>
    <a href="{{url('rate_calculation/compo_rate_calculation')}}" class="btn btn-primary">Clear Selection</a>
    </div>
    <?php   } ?>
</div>


            <br><br>
            <?php if($compo !='') {
                 ?>
                 <input type='hidden' name='rate_master_id' id='rate_master_id' value='<?php echo $ratecalculation_data[0]->id;?>' />
                 <input type='hidden' name='diff_master_id' id='diff_master_id' value='<?php echo $compo_rate_diff_data[0]->id;?>' />
            
                 <div class="userflex-container">
                <div>
                      <label class="control-label" >Freight<font color='red'>*</font></label>
                      <select name="freight" id="freight" class='form-control input-sm'>                     
                        <option value="To_Pay">To_Pay</option>
                        <option value="Paid">Paid</option>
                        <option value="Paid_Inclusive">Paid_Inclusive</option>
                      </select>
                </div>

                <div>
                <label class="control-label" >Payment Days<font color='red'>*</font></label>
                <input type='number' step="1" name='payment_days' id='payment_days' min='1'   class='form-control input-sm' />
                </div>

                <div>
                <label class="control-label" >Note<font color='red'>*</font></label>
                <input type='text'  name='note' id='note'  class='form-control input-sm'/>
                </div>

                <div>
                <input type='submit' name='submit' id='submit' value='Save' class='btn btn-primary' />
                </div>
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
function insertRow()
    {
        var flag = 1;
        var index = document.getElementById("myTable").rows.length;

        var nooftableRows = document.getElementById("myTable").rows.length;

        var x = document.getElementById("myTable").rows[index - 1].cells;
        var row = $(x).closest('tr');

        var party_name = document.getElementById('party_name1').value;

        var compositions = <?php echo json_encode($compositions); ?>;
     
        
        if(party_name == '')
            {
                alert('Please Select party Name');
                $('#party_name1').focus();
                flag = 0;
                return false;
            }
        else{

                var markup = "<tr class='success'>";
                markup += "<td><select name='compo_cmb["+index+"]' id ='compo_cmb"+index+"'  class='form_control input-sm compo_name'><option value=''>Select</option>";
                                               for(i = 0; i < compositions.length; i++)
                                                {
                                                    var vcompo_name = compositions[i].compo_name ; 
                                                    markup += "<option value= '"+vcompo_name +"'>"+ vcompo_name +"</option>";
                                                }
                markup += "</select></td>";
                
                markup += "<td>";
                markup += '<input type="number" name="size['+index+']"   id="size'+index+'"   step="any" value="<?php ?>" required class="form-control input-sm" style="width:100px" >';
                markup += "</td>";

                markup += "<td>";
                markup += '<input type="number" name="quantity['+index+']"   id="quantity'+index+'"   step="any"   value="<?php ?>" required class="form-control input-sm" style="width:100px" >';
                markup += "</td>";

                markup += "<td>";
                markup += '<select name="product_form['+index+']" id="product_form'+index+'" required class="form-control input-sm" style="width:100px">';
                markup += "<option value='wire'>wire</option>";
                markup += "<option value='strip'>strip</option>"; 
                markup +='</select>';
                markup += "</td>";

                markup += "<td>";
                markup += '<select name="hardness['+index+']" id="hardness'+index+'" required class="form-control input-sm" style="width:100px">';
                markup += "<option value='SOFT'>SOFT</option>";
                markup += "<option value='QH'>QH</option>";
                markup += "<option value='HH'>HH</option>";
                markup += "<option value='HARD'>HARD</option>";
                markup += "<option value='EXTRA_HARD'>EXTRA_HARD</option>";
                markup += "<option value='SPRING_HARD'>SPRING_HARD</option>"; 
                markup +='</select>';
                markup += "</td>";
                $("#myTable tbody").append(markup);
                index++;

                
            }    
    }
</script>
@stop