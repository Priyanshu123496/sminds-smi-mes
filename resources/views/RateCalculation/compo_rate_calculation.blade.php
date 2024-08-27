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
        
        <?php  
        error_reporting(0);
        if($compo !='')
            { 
                ?>
                
                <div>
                      <label class="control-label" >Freight<font color='red'>*</font></label>
                      <select name="freight" id="freight" class='form-control input-sm' >                     
                        <option value="To_Pay">To_Pay</option>
                        <option value="Paid">Paid</option>
                        <option value="Paid_Inclusive">Paid_Inclusive</option>
                      </select>
                </div>

                <div>
                <label class="control-label" >Payment Days<font color='red'>*</font></label>
                <input type='number' step="1" name='payment_days' id='payment_days' min='0' value='0' required  class='form-control input-sm' />
                </div>

                <div>
                <label class="control-label" >Note</label>
                <input type='text'  name='note' id='note'  class='form-control input-sm'/>
                </div>

              
               

                <?php
            }
            else
            {
                ?>
                <div>
                <input type="submit" id="submit" name='submit' class="btn btn-primary display" style="color: white" value='Display' onclick='return validate_form();' >
                </div>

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
            <th>Composition <font color='red'>*</font></th>
            <th>Size <font color='red'>*</font></th>
            <th>Quantity <font color='red'>*</font></th>
            <th>Product Form <font color='red'>*</font></th>
            <th>Hardness <font color='red'>*</font></th>
            <th> 
                <?php if($compo =='') { ?>
                <button class='btn btn-success' onclick='insertRow();'> + </button> 
                <?php
                } else {?>
                Rate <font color='red'>*</font>
                <?php } ?>
            </th>
        </tr>
    </thead>
    <tbody>
    <?php  
    
        error_reporting(0);

        //print_r($rate_master_id_arr);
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
                            
                            <input type='number'  class='form-control input-sm' name='amount_arr[<?php echo $index;?>]' value='<?php echo $amount_arr[$ckey-1] ; ?>' />
                            <?php if($amount_arr[$ckey-1] <=0) { ?><font color='red'>Rate Not found</font> <?php } ?><br>
                            <input type='hidden' name='rate_master_id[<?php echo $index;?>]'  value='<?php echo $rate_master_id_arr[$ckey-1] ; ?>' />
                            <input type='hidden' name='raw_material_rate_id[<?php echo $index;?>]'  value='<?php echo $raw_material_rate_id_arr[$ckey-1] ; ?>' />
                            <input type='hidden' name='diff_rate_id[<?php echo $index;?>]'  value='<?php echo $diff_rate_id_arr[$ckey-1] ; ?>' />
                        </td>
                    </tr>
                    <?php
                    $index++;
                }

                ?>
                

                <?php
        }
        ?>
    </tbody>
</table>
<br><br>


<div  class="userflex-container" style='justify-content:center;align-items:center' >
    <?php 
          if($compo !='' )
            {   
            ?>
                <div  class="userflex-container" style='justify-content:center;align-items:center' >
                        <div>
                        <input type='submit' name='submit' id='submit' value='Save' class='btn btn-primary' />
                        </div>
                        
                        <div>
                        <a href="{{url('rate_calculation/compo_rate_calculation')}}" class="btn btn-primary">Cancel</a>
                        </div>


                </div>

         <?php 
            }
           ?>
</div>


          
        
    


</div>
</center>
</form>
</div>
<script>

//==========================================================================================
function validate_form()
{
    var party = document.getElementById('party_name1').value.trim();

    var index = document.getElementById("myTable").rows.length;

    if(party == '')
        {
            alert('Please select party');
            return false;
        }
    else if(index <=1)
        {
            alert('Please enter at least one row in table');
            return false;
        }    
    else
        {
            return true;
        }    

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
        var sizes = <?php echo json_encode($size_list);?>;
     
        
        if(party_name == '')
            {
                alert('Please Select party Name');
                $('#party_name1').focus();
                flag = 0;
                return false;
            }
        else{

                var markup = "<tr class='success'>";
               
                // markup += "<td><select name='compo_cmb["+index+"]' id ='compo_cmb"+index+"'  required class='form_control input-sm compo_name'><option value=''>Select</option>";
                //                                for(i = 0; i < compositions.length; i++)
                //                                 {
                //                                     var vcompo_name = compositions[i].compo_name ; 
                //                                     markup += "<option value= '"+vcompo_name +"'>"+ vcompo_name +"</option>";
                //                                 }
                // markup += "</select></td>";

                // markup += "<td><select name='size["+index+"]' id ='size"+index+"'  required class='form_control input-sm size'><option value=''>Select</option>";
                //                                for(i = 0; i < sizes.length; i++)
                //                                 {
                //                                     var vsize = sizes[i].size_mm ; 
                //                                     markup += "<option value= '"+vsize +"'>"+ vsize +"</option>";
                //                                 }
                // markup += "</select></td>";

                markup += "<td><input type='text' name='compo_cmb["+index+"]' id='compo_cmb"+index+"' onchange='validateSelection(this)'  required class='form_control input-sm compo_name' list='compoList"+index+"'>";
                            markup += "<datalist id='compoList"+index+"'>";
                            for (i = 0; i < compositions.length; i++) {
                                var vcompo_name = compositions[i].compo_name; 
                                markup += "<option value='"+vcompo_name+"'>"+vcompo_name+"</option>";
                            }
                            markup += "</datalist></td>";


                markup += "<td><input type='text' name='size["+index+"]' id='size"+index+"' required  onchange='validateSelection2(this)' class='form_control input-sm size' list='sizeList"+index+"'>";
                markup += "<datalist id='sizeList"+index+"'>";
                for (i = 0; i < sizes.length; i++) {
                    var vsize = sizes[i].size_mm; 
                    markup += "<option value='"+vsize+"'>"+vsize+"</option>";
                }
                markup += "</datalist></td>";

                
                // markup += "<td>";
                // markup += '<input type="number" name="size['+index+']"   id="size'+index+'" required  step="any" value="<?php ?>" required class="size form-control input-sm" style="width:100px" >';
                // markup += "</td>";

                markup += "<td>";
                markup += '<input type="number" name="quantity['+index+']"   id="quantity'+index+'"   step="any"   value="<?php ?>" required class="quantity form-control input-sm" style="width:100px" >';
                markup += "</td>";

                markup += "<td>";
                markup += '<select name="product_form['+index+']" id="product_form'+index+'" required class="product_form form-control input-sm" style="width:100px">';
                markup += "<option value='wire'>wire</option>";
                markup += "<option value='strip'>strip</option>"; 
                markup +='</select>';
                markup += "</td>";

                markup += "<td>";
                markup += '<select name="hardness['+index+']" id="hardness'+index+'" required class="hardness form-control input-sm" style="width:100px">';
                markup += "<option value='SOFT'>SOFT</option>";
                markup += "<option value='QH'>QH</option>";
                markup += "<option value='HH'>HH</option>";
                markup += "<option value='HARD'>HARD</option>";
                markup += "<option value='EXTRA_HARD'>EXTRA_HARD</option>";
                markup += "<option value='SPRING_HARD'>SPRING_HARD</option>"; 
                markup +='</select>';
                markup += "</td>";

                markup += "<td>";
                markup += "<button type='button' class='btn btn-info' id='btndel' title='Delete' onClick='deleteRow(this)' style='padding:2px;font-size:22px;color:#fff' ><i class='fa fa-trash-o'></i></button>&nbsp;&nbsp;";
                markup += "<button type='button' class='btn btn-warning' onclick='copyRow(this)' style='padding:2px; font-size:22px; color:#fff'><i class='fa fa-copy'></i></button>";
                markup += "</td>";
               
                markup += "</tr>";

                $("#myTable tbody").append(markup);
                index++;

                
            }    
    }
 //===============================================================================================================
 
 function deleteRow(x)
{
   let text = "Are you sure ? "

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

                current_tr.find('.compo_name').val(nxt_tr.find('.compo_name').val());
                current_tr.find('.size').val(nxt_tr.find('.size').val());
                current_tr.find('.rate').val(nxt_tr.find('.rate').val());
                current_tr.find('.quantity').val(nxt_tr.find('.quantity').val());              
                current_tr.find('.product_form').val(nxt_tr.find('.product_form').val());
                current_tr.find('.hardness').val(nxt_tr.find('.hardness').val());   

            }
        }
        //deleting last row

        var last_row_no = document.getElementById("myTable").rows[index - 1].cells;
        var last_tr = $(last_row_no).closest('tr');
        last_tr.remove();

       
    }
    else
    {
      return false;
    }
}
//=======================================================================================
function copyRow(button) {
    // Get the row to be copied
    var row = button.closest("tr");

    // Clone the row
    var clone = row.cloneNode(true);

    // Get the current number of rows
    var table = document.getElementById("myTable");
    var rowIndex = table.rows.length;

    // Update the name attributes for the cloned row
    var inputs = clone.querySelectorAll('input, select');
    inputs.forEach(function(input) {
        // Get the original name attribute
        var nameAttr = input.getAttribute('name');
        if (nameAttr) {
            // Increment the index in the name attribute
            var newNameAttr = nameAttr.replace(/\[\d+\]/, '[' + (rowIndex) + ']');
            input.setAttribute('name', newNameAttr);
            // Increment the id similarly if it exists
            if (input.id) {
                var newId = input.id.replace(/\d+$/, rowIndex);
                input.setAttribute('id', newId);
            }
        }
    });

    // Retain the select element values from the original row
    var selectElements = clone.querySelectorAll('select');
    selectElements.forEach(function(select, index) {
        // Get the corresponding select element in the original row
        var originalSelect = row.querySelectorAll('select')[index];
        // Set the selected value in the cloned select element
        select.value = originalSelect.value;
    });

    // Append the cloned row to the table
    table.querySelector("tbody").appendChild(clone);
}


//=======================================================================================
function validateSelection(input) {
    var compositions = <?php echo json_encode($compositions); ?>;
            var selectedValue = input.value;
            var isValid = compositions.some(function(record) {
                return record.compo_name === selectedValue;
            });
            

            if (!isValid) {
                alert('Invalid selection. Please choose an existing record.');
                return false;
            } else {
                return true;
            }
        }

//=======================================================================================
function validateSelection2(input) {
    var sizes = <?php echo json_encode($size_list); ?>;
            var selectedValue = input.value;
            var isValid = sizes.some(function(record) {
                return record.size_mm === selectedValue;
            });
            

            if (!isValid) {
                alert('Invalid selection. Please choose an existing record.');
                input.value = ''; // Optionally clear the input field
            } else {
                return true;
            }
        }
</script>

@stop