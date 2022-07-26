<!-- Anjali Omkar : 23-06-2022 : SMI-149 :Update purchase order -->

@extends ('layouts.dashboard')
@section('section')

<form method="post" name='inwardfrm' id='inwardfrm'  class="form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">



<center><font size='5%'><b>Edit Purchase Order  &nbsp;&nbsp;</b></font></center><br>
<?php

//echo $p_name[$po_data[0]->party_id-1]->party_name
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
                            <input onfocus="this.select();" class="form-control input-sm" type="date" class="date" name="date" id="date" value="{{ $po_data[0]->date }}" >
                            
                        </div>


<table class="table table-responsive table-bordered" id="myTable" style='margin-top:3%'>
<thead>
        <tr>
       
               <th>Item</th>
               <th>Quantity</th>
               <th>Rate</th>
               <th>Description</th>
              
        </tr>
</thead>

<tbody>
    <?php
         
         /*  $count          = count(explode('|', $po_data[0]->item));
          $item_array     = explode('|',$po_data[0]->item);
          $item_qty_array = explode('|',$po_data[0]->item_qty);
          $item_rate_array = explode('|',$po_data[0]->item_rate);
          $item_description_array = explode('|',$po_data[0]->item_description); */
         
          $count = 1;
          $item_array     = $po_data[0]->item;
          $item_qty_array = $po_data[0]->item_qty;
          $item_rate_array = $po_data[0]->item_rate;
          $item_description_array = $po_data[0]->item_description;



          for($i=0;$i<$count;$i++)
            {
              $index = $i+1;
          ?>
          <tr class="success">
          
            
              
              
              
          <td>
          <?php $item_tmp = $po_data[0]->item;
                  //  $model_id_tmp = $model_code[$modelcode_array[$i]]->id;
          ?>
            <select name='item[<?php echo $index;?>]'  id='item[<?php echo $index;?>]' class='form-control input-sm item' >
               <option value='Copper' <?php if($item_tmp == 'Copper') { ?> selected <?php } ?> >Copper</option>
               <option value='Zinc' <?php if($item_tmp == 'Zinc') { ?> selected <?php } ?> >Zinc</option>
               <option value='Brass' <?php if($item_tmp == 'Brass') { ?> selected <?php } ?> >Brass</option>
               <option value='Brass wire' <?php if($item_tmp == 'Brass wire') { ?> selected <?php } ?> >Brass wire</option>
               <option value='Tin' <?php if($item_tmp == 'Tin') { ?> selected <?php } ?> >Tin</option>
            </select>


           
          </td>

          
          <td><input  type="number" onfocus="this.select();"  class="form-control input-sm qty" step='any'  name="qty[<?php echo $index;?>]" id="qty[<?php echo $index;?>]"   value="<?php echo $po_data[0]->item_qty; ?>"/></td>

          <td><input  type="number" onfocus="this.select();"  class="form-control input-sm rate" step='any'  name="rate[<?php echo $index;?>]" id="rate[<?php echo $index;?>]"   value="<?php echo $po_data[0]->item_rate; ?>"/></td>
         
          
          
          <td><input  autocomplete="off" type="text" onfocus="this.select();" class="form-control input-sm description" name="description[<?php echo $index;?>]"  id="description[<?php echo $index;?>]" value="<?php echo $po_data[0]->item_description; ?>"/></td>
          
          
          
            </tr>
            <?php
       
          }
          ?>
         


    
</tbody>

</table>
<br></br>         
<a><input type='button' id='submit' name='submit' value='Back'  class='btn btn-primary' style='font-size:14px' onclick="location.href ='/Inward/purchase_orders_list'"   ></a>
<input type='submit' id='submit'  name='submit' value='Save' onclick="return consolidate();"  class='btn btn-success' style='font-size:14px' >  

  
<input type="hidden" class='post_row_count' id='post_row_count' name='post_row_count' value=''>
<input type="hidden" class='post_billing' name='post_billing' id='post_billing' value="{{$po_data[0]->party_id}}">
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