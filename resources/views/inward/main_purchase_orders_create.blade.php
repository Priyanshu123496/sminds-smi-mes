<!-- Anjali Omkar : 23-06-2022 : SMI-149 : Generate new purchase order -->

@extends ('layouts.dashboard')
@section('section')

<form method="post" name='inwardfrm' id='inwardfrm' action="{{action('InwardController@main_purchase_orders_create')}}"  class="form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">



<center><font size='5%'><b>New Purchase Order  &nbsp;&nbsp;</b></font></center><br>

           
<center>
                        <div class="form-group ">
                            <label>Party :</label>
                            <input onfocus="this.select();" class="form-control input-sm" list="billing" class="billing" name="billing" id="billing1"   onfocusout='validateparty(this)' autofocus>
                            <datalist id="billing" name="billing">
                            <?php
                                    foreach ($p_name as $key => $value)
                                    {
                                        $party = htmlspecialchars($p_name[$key]->party_name);
                                        echo "<option value='".$party."' > $party </option>";
                                    }
                                    ?>
                           
                            </datalist>
                        </div>

 
            

                        <div class="form-group mx-5">
                            <label>Date:</label>
                            <input onfocus="this.select();" class="form-control input-sm" type="date" class="date" name="date" id="date"  >
                            
                        </div>

<?php echo $concat_item ; ?>
<table class="table table-responsive table-bordered" id="myTable" style='margin-top:3%'>
<thead>
        <tr>
               <th>Item</th>
               <th>Quantity</th>
               <th>Rate</th>
               <th>Description</th>
               <th><input type="button"class="form-control btn btn-success btn-xs" id="btnAdd"  onClick="insertRow()" value="+"></input></td>
        </tr>
</thead>

<tbody>
</tbody>

</table>
<br></br>         
<a href="#"><input type='button' id='submit' name='submit' value='Back'  class='btn btn-primary' style='font-size:14px' ></a>
<input type='submit' id='submit'  name='submit' value='Save' onclick="return consolidate();"  class='btn btn-success' style='font-size:14px' >  
<input type='submit' id='submit'  name='submit' value='Reviewed' onclick="return consolidate();"  class='btn btn-success' style='font-size:14px' >
  
<input type="hidden" class='post_row_count' id='post_row_count' name='post_row_count' value=''>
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
function insertRow()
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
           

         if(invalid == 0)
         {
            var markup = "<tr class='success'><td><select name='item["+index+"]'  id='item"+index+"' class='form-control input-sm item' ><option value=''>Select</option><option value='Copper'>Copper</option><option value='Zinc'>Zinc</option><option value='Brass'>Brass</option><option value='Brass wire'>Brass wire</option><option value='Tin'>Tin</option></select></td>";
            markup +="<td><input type='text' class='form-control input-sm qty' name='qty["+index+"]' id='qty"+index+"' /></td>";
            markup +="<td><input type='text' class='form-control input-sm rate'  name='rate["+index+"]' id='rate"+index+"' /></td>";
            markup +="<td><input type='text' class='form-control input-sm description'  name='description["+index+"]' id='description"+index+"' /></td>";
            
            markup +="</tr>";
            $("#myTable tbody").append(markup);
           
         }
     
    }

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