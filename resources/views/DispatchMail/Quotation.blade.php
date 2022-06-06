@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- sending quotation -->
    <style>
        .loading {
            background: lightgrey;
            padding: 15px;
            position: fixed;
            border-radius: 4px;
            left: 50%;
            top: 50%;
            text-align: center;
            margin: -40px 0 0 -50px;
            z-index: 2000;
            display: none;
        }

        a, a:hover {
            color: white;
        }

        .form-group.required label:after {
            content: " *";
            color: red;
            font-weight: bold;
        }
    </style>
@endsection
@section('section')

<style>

label {
   font-weight: normal;
   font-size: 13px;
  
}
</style>

<form method="post" action="{{url('/Quotation')}}" target="_blank" class="form-inline" name="form" enctype="multipart/form-data">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container">


    <center><font size='5px'><b>Quotation</b></font><br><br>

              <label style='font-weight: normal;font-size: 13px;'> Party Name :&nbsp;</label>
                    <input input list="company" name="company" id="company1"  class="form-control input-sm" onfocusout="companyvalidation();" required >
                    <datalist id="company" name="company">
                            <?php

                                    foreach ($sundry as $key => $value)
                                    {
                                      echo "<option value='".$sundry[$key]->party_name."' >".$sundry[$key]->party_name."</option>";
                                    }

                            ?>
                  </datalist>  
   </center>




<br>

      

<div class="tableFixHead" style='padding:0px'>
<table class='table table-bordered'  id="myTable" name='myTable'>
        <thead>
                <tr>
                  <th><div style='width:120px'>Composition</div></th>
                  <th><div style='width:120px'>Size</div></th>
                  <th><div style='width:120px'>Quantity</div></th>
                  <th><div style='width:120px'>Rate</div></th>
                  <th><div style='width:120px'><input type="button" id="btnAdd" class="btn btn-success" onClick="insertRow()" value="+"></input></div></th>
                </tr>
         </thead>
         <tbody>

         </tbody>
					</table>
</div>
					<br><br>
          <center>
					<div class="form-group">
           
					  <div class="col-md-12">
						<button type="submit" class="btn btn-warning" name="submit" value="view" style='font-size:16px' onclick="return validateQuotation();" >View<span class="glyphicon glyphicon-send"></span></button>
						<button type="submit" class="btn btn-warning" name="submit" value="send" style='font-size:16px' onclick="return validateQuotation();" >Send<span class="glyphicon glyphicon-send"></span></button>
					  </div>
           
					</div>
          </center>
            </div>
				
				


</form>
@endguest
@stop
</div>

<script>
   // var index = 1;
   //Anjali Omkar : 02-06-2022 : SMI-142 : add validation function to view and send button
   function validateQuotation()
   {
    var nooftableRows = document.getElementById("myTable").rows.length;

    var company = document.getElementById('company1').value;
            if(company == '')
            {
              alert('Please Select Company Name');
              $('#company1').focus();
              return false;
            }
            else
            {
              if((nooftableRows <=1))
              {
                alert('Please add at least one row to quotation table');
                return false;
              }
              else
              {
                $flag = 0;
                for(var i= 1 ; i< nooftableRows  ; i++)
                      {
                                var x   = document.getElementById("myTable").rows[i].cells  ;
                                var row = $(x).closest('tr');
                                //1                            
                                if(row.find('.modelcode').val() == '')
                                {
                                  alert('Please Select Composition');
                                  $(row.find('.modelcode')).focus();
                                  flag = flag + 1;
                                  return false;
                                }
                                else if(row.find('.size').val() == '')
                                {
                                  alert('Please Enter Size');
                                  $(row.find('.size')).focus();
                                  flag = flag + 1;
                                  return false;
                                }
                                else if(row.find('.qty').val() == '')
                                {
                                  alert('Please Enter Quantity');
                                  $(row.find('.qty')).focus();
                                  flag = flag + 1;
                                  return false;
                                }
                                else if(row.find('.rate').val() == '')
                                {
                                  alert('Please Enter Rate');
                                  $(row.find('.rate')).focus();
                                  flag = flag + 1;
                                  return false;
                                }
                               //1
                      }

                      if(flag == 0)
                      {
                        return true;
                      }
                      else
                      {
                        return false;
                      }
              
              }
              
            }

   }
   
    var size_array = <?php echo $size_list;?>;
    function insertRow()
    {
       var flag = 1;
       var index = document.getElementById("myTable").rows.length;
      var compo = <?php echo$compo; ?>;
      var nooftableRows = document.getElementById("myTable").rows.length;
      
           
            var x = document.getElementById("myTable").rows[ nooftableRows- 1].cells;
            var row = $(x).closest('tr');
            var company = document.getElementById('company1').value;
            if(company == '')
            {
              alert('Please Select Company Name');
              $('#company1').focus();
              flag = 0;
              return false;
            }
            else if(row.find('.modelcode').val() == '')
            {
              alert('Please Select Composition');
              $(row.find('.modelcode')).focus();
              flag = 0;
              return false;
            }
            else if(row.find('.size').val() == '')
            {
              alert('Please Enter Size');
              $(row.find('.size')).focus();
              flag = 0;
              return false;
            }
            else if(row.find('.qty').val() == '')
            {
              alert('Please Enter Quantity');
              $(row.find('.qty')).focus();
              flag = 0;
              return false;
            }
            else if(row.find('.rate').val() == '')
            {
              alert('Please Enter Rate');
              $(row.find('.rate')).focus();
              flag = 0;
              return false;
            }
            else
            {
              flag = 1;
            }
      if(flag == 1)   // added by anjali omkar
      {
        //alert('in else');
            
        var markup = "<tr class='success'><td><input onfocus='this.select();'  list='modelcode"+index+"' name='modelcode"+index+"' id='model_code"+index+"'  class='form-control input-sm modelcode'   style='width:80%'  onfocusout='compovalidation(this)' autofocus required><datalist id='modelcode"+index+"' name='modelcode"+index+"'>";
        markup += "<option value=' '>Select Model Code</option>";
        for(i = 0; i < compo.length; i++)
        {
        var item=compo[i];
        var model_c = compo[i].compo_name;
        markup += "<option>"+ compo[i].compo_name +"</option>";
        }
        markup += "</datalist></td><td><input onfocus='this.select();''  list='size"+index+"'  name='size"+index+"' id='model_size"+index+"'  class='form-control input-sm size'   style='width:100%'  onfocusout='validsize(this)' required><datalist id='size"+index+"' name='size"+index+"'>";
         for(i = 0; i < size_array.length; i++)
        {
         /*  markup += "<option>"+ size_array[i].size_mm +"</option>";
          markup += "<option>"+ size_array[i].size_mmw +"</option>";
          markup += "<option>"+ size_array[i].size_th +"</option>";
          markup += "<option>"+ size_array[i].size_thw +"</option>";  */
          if(size_array[i].shape == 'Round') // code changed by anjali omkar:26/02/2022: [JIRA] (SMI-105) 
                                { 
                                                //markup += "<option>"+ size_array[i].shape +"</option>";  
                                              if(size_array[i].size_mm  !='' && size_array[i].size_mm > 0)
                                              { 
                                              markup += "<option>"+ size_array[i].size_mm +"</option>";
                                              }
                                              
                                              if(size_array[i].size_th  !='' &&  size_array[i].size_th > 0)
                                              { 
                                              markup += "<option>"+ size_array[i].size_th +"</option>";
                                              }
                                              
                                              if(size_array[i].SWG  !='' &&  size_array[i].SWG > 0)
                                              { 
                                              markup += "<option>"+ size_array[i].SWG +"</option>";
                                              }
                                              

                                }
                       if(size_array[i].shape == 'Shape')
                              {
                                  if(size_array[i].size_mm  !='' && size_array[i].size_mm > 0  && size_array[i].size_mmw !='' && size_array[i].size_mmw > 0 )
                                  { 
                                    markup += "<option>"+ size_array[i].size_mm +  " X "  + size_array[i].size_mmw + "</option>";
                                  }
                                  if(size_array[i].size_th  !='' && size_array[i].size_thw !=''  &&  size_array[i].size_th > 0 &&  size_array[i].size_thw > 0)
                                  { 
                                  markup += "<option>"+ size_array[i].size_th +  " X "  + size_array[i].size_thw + "</option>";
                                  } 
                                  if(size_array[i].SWG  !='' && size_array[i].size_SWGw !='' && size_array[i].SWG > 0 &&  size_array[i].size_SWGw > 0)
                                  { 
                                  markup += "<option>"+ size_array[i].SWG +  " X "  + size_array[i].SWGw + "</option>";
                                  }
                              
                              }
        }
        markup += "</select></td><td><input type='number'  name='qty"+index+"' id='qty"+index+"' step='0.001' class='form-control input-sm qty'  required/></td><td><input type='number'  class='form-control input-sm rate'    name='rate"+index+"' id='rate"+index+"' step='0.001'  required/></td>";
        markup += "<td><a class='btn btn-danger' title='Delete' onClick='deleteRow(this)' > x </a></td></tr>";
          //document.getElementById('partydis').innerHTML = partydis;
          $("#myTable tbody").append(markup);
        index++;
      }

      

    }

 //============================================================================================================
 //function added by Anjali Omkar :
 function deleteRow(x)
{
  var index = document.getElementById("myTable").rows.length;
        var current_row_no = x.parentNode.parentNode.rowIndex;
        var row = $(x).closest('tr');
       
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
            var nxt_tr = $(nxt_row_no).closest('tr');
            current_tr.find('.modelcode').val(nxt_tr.find('.modelcode').val());
            current_tr.find('.size').val(nxt_tr.find('.size').val());          
            current_tr.find('.qty').val(nxt_tr.find('.qty').val());
            current_tr.find('.rate').val(nxt_tr.find('.rate').val());
          }
        }
        //deleting last row
        var last_row_no = document.getElementById("myTable").rows[index - 1].cells;
        var last_tr = $(last_row_no).closest('tr');
        //alert('last:'+last_tr.find('.modelcode').val());
         last_tr.remove();
}

 //============================================================================================================    
</script>
<script>
//Anjali Omkar :12-05-2022 : SMI-142 : Changed validation function for size with thickness and width   
function validsize(size)
{
  //alert('in function validsize');
  var y = size.parentNode.parentNode.rowIndex;
  var x = document.getElementById("myTable").rows[y].cells;
  var row = $(size).closest('tr');
  var size_flag = 0;

        let text      = row.find('.size').val();
        let finaltext = text.replace(" ", "");   //   console.log(finaltext);
       
        let position1 = finaltext.search("X");
        let position2 = finaltext.search("\\*");
        
        //console.log(position1);  console.log(position2);
        
        const myArray = [];

        var selected_thickness = '';
        var selected_width     = '';

           if(position1 > 0)
            {
              myArray.push(finaltext.split("X"));
            }
           else if(position2 > 0)
            {
              myArray.push(finaltext.split("\\*"));
            }
           else
            {
              console.log('round');
            }  

           

  if(position1 > 0 || position2 > 0)  // if shape is shape
        {
         
            selected_thickness = myArray[0][0].replace(" ", ""); 
            selected_width     = myArray[0][1].replace(" ", ""); 

        // alert('in position1 > 0 || position2 > 0');
          for(var size_for=0; size_for < size_array.length;size_for++)
          {
            
           
              if((size_array[size_for].size_mm == selected_thickness) && (size_array[size_for].size_mmw == selected_width))
                  {
                   
                        //alert('data matching');
                        size_flag = 1;
                        break;
                       
                  }
               else if((size_array[size_for].size_th == selected_thickness) && (size_array[size_for].size_thw == selected_width))
                  {
                   
                        //alert('data matching');
                        size_flag = 1;
                        break;
                       
                  }
                else
               {
                 size_flag = 0;
               } 
          }
              
        } 
    else{   // if shape is round
          for(var size_for=0; size_for < size_array.length;size_for++)
            {      

                      if(size_array[size_for].size_mm == row.find('.size').val() || size_array[size_for].size_mmw == row.find('.size').val() || size_array[size_for].size_th == row.find('.size').val() || size_array[size_for].size_thw == row.find('.size').val() )
                      {
                        size_flag = 1;
                        break;
                      }
                      else
                      {
                        size_flag = 0;
                      }
                
                
            }
        }    
   
    if(size_flag == 0 && row.find('.size').val() != '')
    {
      alert('please Enter Valid size');
      row.find('.size').val('');
      //row.find('.size').focus();
    }
}
</script>
<script type='text/javascript'>
function companyvalidation()
{
  var company = document.getElementById('company1').value;
  //alert(company);
  var companyarray = <?php echo$sundry;?>;
  var company_flag = 0;
  for(var i=0; i < companyarray.length; i++)
  {
    if(companyarray[i].party_name == company)
    {
      company_flag = 1;
      break;
    }
    else
    {
      company_flag = 0;
    }

  }
  if(company_flag == 0 && company != '')
  {
    alert('Please Select Valid Party Name');
    $('#company1').val('');
    $('#company1').focus();
  }
}
</script>
<script type='text/javascript'>
function compovalidation(x)
{
  var composition = x.value;
  //alert(company);
  var compositionarray = <?php echo$compo;?>;
  var composition_flag = 0;
  for(var i=0; i < compositionarray.length; i++)
  {
    if(compositionarray[i].compo_name == composition)
    {
      composition_flag = 1;
      break;
    }
    else
    {
      composition_flag = 0;
    }

  }
  if(composition_flag == 0 && composition != '')
  {
    alert('Please Select Valid composition');
    $('#'+x.id).val('');
    $('#'+x.id).focus();
  }
}
</script>
