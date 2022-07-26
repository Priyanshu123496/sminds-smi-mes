<!-- Anjali Omkar : 23-06-2022 : SMI-149 : Update purchase order -->

@extends ('layouts.dashboard')
@section('section')

<form method="post" name='inwardfrm' id='inwardfrm'  class="form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">



<center><font size='5%'><b>Edit Main Purchase Order  &nbsp;&nbsp;</b></font></center><br>
<?php

//echo $p_name[$mpo_data[0]->party_id-1]->party_name
?>
           
<center>
                        <div class="form-group ">
                            <label>Party :</label>
                            <input onfocus="this.select();" autocomplete="off"  onchange="discount(this);" list="billing" class="form-control input-sm billing" name="billing" id="billing1" value="{{$fetched_pname}}"  onfocusout="validateparty(this);" autofocus>
                                    <datalist id="billing" name="billing">
                                    <?php
                                        foreach ($dpp_name as $key => $value)
                                        {
                                            
                                            $htmlbp_name = htmlspecialchars($dpp_name[$key]->party_name);
                                            echo "<option value='{$dpp_name[$key]->id}' >$htmlbp_name</option>";
                                           
                                        }
                                        ?>
                                    </datalist>
                        </div>

 
            

                        <div class="form-group mx-5">
                            <label>Date:</label>
                            <input onfocus="this.select();" class="form-control input-sm" type="date" class="date" name="date" id="date" value="{{ $mpo_data[0]->date }}" >
                            
                        </div>

<?php //print_r($item_data);?>
<table class="table table-responsive table-bordered" id="myTable" style='margin-top:3%'>
<thead>
        <tr>
        <th style='width:120px'><input type="button"class="form-control btn btn-success btn-xs" id="btnAdd"  onClick="insertRow()" value="+"/></th>
               <th>Item</th>
               <th>Quantity</th>
               <th>Rate</th>
               <th>Description</th>
              
        </tr>
</thead>

<tbody>
    <?php
         
          $count          = count(explode('|', $mpo_data[0]->item));
          $item_array     = explode('|',$mpo_data[0]->item);
          $item_qty_array = explode('|',$mpo_data[0]->item_qty);
          $item_rate_array = explode('|',$mpo_data[0]->item_rate);
          $item_description_array = explode('|',$mpo_data[0]->item_description);

          for($i=0;$i<$count;$i++)
            {
              $index = $i+1;
          ?>
          <tr class="success">
          
              <?php
          if($index > 1)
          {
           ?>
          <td style='display:inline block'>
          
              
          <button type='button' class='btn btn-warning' onClick='DuplicateRow(this)' style='padding-left:2px;padding-right:2px;font-size:19px;color:#fff' title='Duplicate row' ><i class='fa fa-copy'></i></button> &nbsp;&nbsp;
              
          <button type='button' class='btn btn-info' id='btndel' title='Delete' onClick='deleteRow(this)' style='padding:2px;font-size:22px;color:#fff' ><i class='fa fa-trash-o'></i></button> 
          </td>
              
          <?php
           }
           else 
            {
           ?>
          <td>

          
          <button type='button' class='btn btn-warning' onClick='DuplicateRow(this)'style='padding-left:2px;padding-right:2px;font-size:19px;color:#fff'  title='Duplicate' ><i class='fa fa-copy'></i></button>
              
          
          </td>
           <?php
           }
           ?>             
              
              
          <td>
          <?php $item_tmp = $item_array[$i];
                  //  $model_id_tmp = $model_code[$modelcode_array[$i]]->id;
          ?>
           

            <select name='item[<?php echo $index;?>]'  id='item[<?php echo $index;?>]' class='form-control input-sm item' >
            <?php
                foreach($item_data as $key => $value)
                {
                    ?>
                     <option <?php if($item_tmp == $item_data[$key]->composition) { ?>selected <?php } ?>><?php echo $item_data[$key]->composition;?></option>
                    <?php
                }
             ?>
            </select>

          </td>

          
          <td><input  type="number" onfocus="this.select();"  class="form-control input-sm qty" step='any'  name="qty[<?php echo $index;?>]" id="qty[<?php echo $index;?>]"   value="<?php echo $item_qty_array[$i]; ?>"/></td>

          <td><input  type="number" onfocus="this.select();"  class="form-control input-sm rate" step='any'  name="rate[<?php echo $index;?>]" id="rate[<?php echo $index;?>]"   value="<?php echo  $item_rate_array[$i]; ?>"/></td>
         
          
          
          <td><input  autocomplete="off" type="text" onfocus="this.select();" class="form-control input-sm description" name="description[<?php echo $index;?>]"  id="description[<?php echo $index;?>]" value="<?php echo $item_description_array[$i]; ?>"/></td>
          
          
          
            </tr>
            <?php
       
          }
          ?>
         


    
</tbody>

</table>
<br></br>         
<a><input type='button' id='submit' name='submit' value='Back'  class='btn btn-primary' style='font-size:14px' onclick="location.href ='/Inward/main_purchase_orders_list'"   ></a>
<input type='submit' id='submit'  name='submit' value='Save' onclick="return consolidate();"  class='btn btn-success' style='font-size:14px' >  
<input type='submit' id='submit'  name='submit' value='Reviewed' onclick="return consolidate();"  class='btn btn-success' style='font-size:14px' >
  
<input type="hidden" class='post_row_count' id='post_row_count' name='post_row_count' value=''>
<input type="hidden" class='post_billing' name='post_billing' id='post_billing' value="{{$mpo_data[0]->party_id}}">
</center>

<script>
function consolidate()
{
    flag_sub = 0;
       var index = document.getElementById("myTable").rows.length;
       
       var vpartyname = document.getElementById('billing1').value;
       var vdate      = document.getElementById('date').value;

       var partyarray=<?php echo $p_name;?>;
             
       var x   = document.getElementById("myTable").rows[index - 1].cells;
       var row = $(x).closest('tr');
       $(".post_row_count").val(index);
      
       var party_flag = 0;
     
       var invalid = 0;

       for (var i = 0; i < partyarray.length; i++)
       {
         if(partyarray[i].party_name.trim() == vpartyname.trim())
         {
            party_flag = 1;
           break;
         }
         else
         {
          party_flag = 0;
         }
       }

       if(vpartyname == '' ||  party_flag == 0)
         {
             invalid = 1;
             alert('Please select valid Partyname');
             document.getElementById('billing1').focus();
             return false;

         }
       if(vdate =='')
         { 
            invalid = 1;
             alert('Please select date');
             document.getElementById('date').focus();
             return false;
         }  

         if(index > 1) //  if no of rows are greater than 1
            {
                //item qty rate description
                    for(var i= 1 ; i< index ; i++)
                    {
                            var x = document.getElementById("myTable").rows[i].cells  ;
                            var row = $(x).closest('tr');

                            var vitem_value = row.find('.item').val();
                            var vqty_value  = row.find('.qty').val();
                            var vrate_value = row.find('.rate').val();
                            var vdesc       = row.find('.description').val();
                            

                            if(vitem_value == '')
                            {
                                invalid = 1;
                                alert('Please select item');
                                row.find('.item').focus();
                                return false;
                            }
                           if(vqty_value == '' || vqty_value <= 0) 
                            {
                                invalid = 1;
                                alert('Please enter quantity');
                                row.find('.qty').focus();
                                return false;
                            }
                            if(vrate_value == '' || vrate_value <=0)
                            {
                                invalid = 1;
                                alert('Please enter quantity');
                                row.find('.rate').focus();
                                return false;
                            }  
                            if(vdesc == '')
                            {
                                invalid = 1;
                                alert('Please enter description');
                                row.find('.description').focus();
                                return false;
                            }  
                    
                    

                    }
            }
            else
            {
                alert('Please enter at least one row');
                return false;
            }

            if(invalid == 0)
              {
                var index = document.getElementById("myTable").rows.length;       
                $(".post_row_count").val(index);
                return true;          

              }  
}   

function DuplicateRow(x)
    {
        var row = $(x).closest('tr');  
        var index = document.getElementById("myTable").rows.length; // find number of rows in table     
        var from_list_flag = 0;    

        flag_sub = 0;
       var index = document.getElementById("myTable").rows.length;
       var vpartyname = document.getElementById('billing1').value;
       var vdate      = document.getElementById('date').value;

       var partyarray =<?php echo $p_name;?>;
       var itemsarray = <?php echo $item_data;?>;
             
      // var x   = document.getElementById("myTable").rows[index - 1].cells;
      // var row = $(x).closest('tr');
       $(".post_row_count").val(index);
      
       var party_flag = 0;
     
       var invalid = 0;

       for (var i = 0; i < partyarray.length; i++)
       {
         if(partyarray[i].party_name.trim() == vpartyname.trim())
         {
            party_flag = 1;
           break;
         }
         else
         {
          party_flag = 0;
         }
       }

       if(vpartyname == '' ||  party_flag == 0)
         {
             invalid = 1;
             alert('Please select valid Partyname');
             document.getElementById('billing1').focus();
             return false;

         }
       if(vdate =='')
         { 
            invalid = 1;
             alert('Please select date');
             document.getElementById('date').focus();
             return false;
         }  

         if(index > 1) //  if no of rows are greater than 1
            {
                //item qty rate description
                    for(var i= 1 ; i< index ; i++)
                    {
                            var x = document.getElementById("myTable").rows[i].cells  ;
                            var srow = $(x).closest('tr');

                            var vitem_value = srow.find('.item').val();
                            var vqty_value  = srow.find('.qty').val();
                            var vrate_value = srow.find('.rate').val();
                            var vdesc       = srow.find('.description').val();
                            

                            if(vitem_value == '')
                            {
                                invalid = 1;
                                alert('Please select item');
                                row.find('.item').focus();
                                return false;
                            }
                           if(vqty_value == '' || vqty_value <= 0) 
                            {
                                invalid = 1;
                                alert('Please enter quantity');
                                row.find('.qty').focus();
                                return false;
                            }
                            if(vrate_value == '' || vrate_value <=0)
                            {
                                invalid = 1;
                                alert('Please enter quantity');
                                row.find('.rate').focus();
                                return false;
                            }  
                            if(vdesc == '')
                            {
                                invalid = 1;
                                alert('Please enter description');
                                row.find('.description').focus();
                                return false;
                            }  
                    
                    

                    }
            }

            if(invalid == 0)
            {
                insertRow();
                
                var selected_item_value = row.find('.item').val();
                var selected_qty_value  = row.find('.qty').val();
                var selected_rate_value = row.find('.rate').val();
                var selected_desc       = row.find('.description').val();

                var nooftableRows = document.getElementById("myTable").rows.length; 
                
                z  = document.getElementById("myTable").rows[nooftableRows-1].cells;  //row number starts from 0 
                
                      
                var newrow  = $(z).closest('tr'); 

                newrow.find('.item').val(selected_item_value);
                newrow.find('.qty').val(selected_qty_value);
                newrow.find('.rate').val(selected_rate_value);
                newrow.find('.description').val(selected_desc);

            }

    }    
function insertRow()
    {
       flag_sub = 0;
       var index = document.getElementById("myTable").rows.length;
       var vpartyname = document.getElementById('billing1').value;
       var vdate      = document.getElementById('date').value;
       var itemsarray = <?php echo $item_data;?>;

       var partyarray=<?php echo $p_name;?>;
             
       var x   = document.getElementById("myTable").rows[index - 1].cells;
       var row = $(x).closest('tr');
       $(".post_row_count").val(index);
      
       var party_flag = 0;
     
       var invalid = 0;

       for (var i = 0; i < partyarray.length; i++)
       {
         if(partyarray[i].party_name.trim() == vpartyname.trim())
         {
            party_flag = 1;
           break;
         }
         else
         {
          party_flag = 0;
         }
       }

       if(vpartyname == '' ||  party_flag == 0)
         {
             invalid = 1;
             alert('Please select valid Partyname');
             document.getElementById('billing1').focus();
             return false;

         }
       if(vdate =='')
         { 
            invalid = 1;
             alert('Please select date');
             document.getElementById('date').focus();
             return false;
         }  

         if(index > 1) //  if no of rows are greater than 1
            {
                //item qty rate description
                    for(var i= 1 ; i< index ; i++)
                    {
                            var x = document.getElementById("myTable").rows[i].cells  ;
                            var row = $(x).closest('tr');

                            var vitem_value = row.find('.item').val();
                            var vqty_value  = row.find('.qty').val();
                            var vrate_value = row.find('.rate').val();
                            var vdesc       = row.find('.description').val();
                            

                            if(vitem_value == '')
                            {
                                invalid = 1;
                                alert('Please select item');
                                row.find('.item').focus();
                                return false;
                            }
                           if(vqty_value == '' || vqty_value <= 0) 
                            {
                                invalid = 1;
                                alert('Please enter quantity');
                                row.find('.qty').focus();
                                return false;
                            }
                            if(vrate_value == '' || vrate_value <=0)
                            {
                                invalid = 1;
                                alert('Please enter rate');
                                row.find('.rate').focus();
                                return false;
                            }  
                            if(vdesc == '')
                            {
                                invalid = 1;
                                alert('Please enter description');
                                row.find('.description').focus();
                                return false;
                            }  
                    
                    

                    }
            }
           

         if(invalid == 0)
         {
            var markup = "<tr class='success'>";

            if(index > 1)
                 {
                   markup += "<td style='display:inline block'>";

                  

                   markup += "<button type='button' class='btn btn-warning' onClick='DuplicateRow(this)'  style='padding-left:2px;padding-right:2px;font-size:19px;color:#fff' title='Duplicate row' ><i class='fa fa-copy'></i></button> &nbsp;&nbsp;&nbsp;";
                     
                   markup += "<button type='button' class='btn btn-info' id='btndel' title='Delete' onClick='deleteRow(this)' style='padding:2px;font-size:22px;color:#fff' ><i class='fa fa-trash-o'></i></button>";    
                     
                        
                     
                   markup += "</td>";
                 } 
              else
                 {
                   markup += "<td>";

                  
                   
                   markup+= "<button type='button' class='btn btn-warning' onClick='DuplicateRow(this)'  style='padding-left:2px;padding-right:2px;font-size:19px;color:#fff' title='Duplicate row' ><i class='fa fa-copy'></i></button>"; 
                     
                     
                     
                   markup += "</td>";
                     
                 }
                 markup += "<td><select name='item["+index+"]'  id='item"+index+"' class='form-control input-sm item' >"
            markup +="<option value=''>Select</option>"
            for(i = 0; i < itemsarray.length; i++)
             {               
               var composition_c =  itemsarray[i].composition;
               markup += "<option value='"+ itemsarray[i].composition+"'>"+ itemsarray[i].composition +"</option>";
             }
            markup +="</select></td>"   
          //  markup += "<td><select name='item["+index+"]'  id='item"+index+"' class='form-control input-sm item' ><option value=''>Select</option><option value='Copper'>Copper</option><option value='Zinc'>Zinc</option><option value='Brass'>Brass</option><option value='Brass wire'>Brass wire</option><option value='Tin'>Tin</option></select></td>";
            markup +="<td><input type='text' class='form-control input-sm qty' name='qty["+index+"]' id='qty"+index+"' /></td>";
            markup +="<td><input type='text' class='form-control input-sm rate'  name='rate["+index+"]' id='rate"+index+"' /></td>";
            markup +="<td><input type='text' class='form-control input-sm description'  name='description["+index+"]' id='description"+index+"' /></td>";
           
            markup +="</tr>";
            $("#myTable tbody").append(markup);
           
         }
     
    }

function discount(part_dis)
{
        var y = document.getElementById("myTable").rows.length;
        var partyarray = <?php echo $p_name;?>;
       
        for(var j=0; j < partyarray.length; j++)
        {
            if(partyarray[j].id == part_dis.value)
            {

            $('.billing').val(partyarray[j].party_name);
            $('.billing1').val(partyarray[j].party_name);
            $('.post_billing').val(partyarray[j].id);

                
            }
        }
   
}   

 //================================================================================================================
 
 function deleteRow(x)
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

                current_tr.find('.item').val(nxt_tr.find('.item').val());
                current_tr.find('.qty').val(nxt_tr.find('.qty').val());
                current_tr.find('.rate').val(nxt_tr.find('.rate').val());
                current_tr.find('.description').val(nxt_tr.find('.description').val());
                
            }
        }
        //deleting last row

        var last_row_no = document.getElementById("myTable").rows[index - 1].cells;
        var last_tr = $(last_row_no).closest('tr');
        last_tr.remove();      

}
 


 //================================================================================================================

function validateparty(x)
{

  var pname = x.value;
 
  var partyarray=<?php echo $p_name;?>;

    for (var i = 0; i < partyarray.length; i++)
    {
        if(partyarray[i].party_name.trim() == pname.trim())
        {
            party_flag = 1;
            break;
        }
        else
        {
        party_flag = 0;
        }

        }
        $('.party_flag').val(party_flag);
        
        if(party_flag == 0 && pname != '')
        {

            alert('Please Select Valid BillingTo Partyname');
            $('#'+ x.id).val('');
            $('#'+ x.id).focus();
          
        }
    }
</script>    

</form>
@endsection