<!-- Anjali Omkar : 23-06-2022 : SMI-149 : List Main purchase order -->
@extends ('layouts.dashboard')
@section('section')
<style>
   .file {
  position: relative;
  height: 30px;
  width: 100px;
}

.file > input[type="file"] {
  position: absoulte;
  opacity: 0;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0
}

.file > label {
  position: absolute;
  top: 0;
  right: 0;
  left: 0;
  bottom: 0;
  background-color: #666;
  color: #fff;
  border-radius: 5px;
  line-height: 30px;
  text-align: center;
  cursor: pointer
}
</style>

<form method="post" enctype="multipart/form-data" action="{{action('InwardController@purchase_orders_list')}}"  class="form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5%'><b>Purchase Order List  &nbsp;&nbsp;</b></font></center><br>



<div class="userflex-container">
      <div>
      <a onclick="printDiv();"
         class="btn btn-primary" >Print</a>
      </div>
 
      
      <div>
      <a href="{{url('Inward/purchase_orders_list')}}" class="btn btn-primary" >Clear Selection</a>
      </div>

      <div>
         <label for="searchstatus">From Date:&nbsp;</label>
         <input  id="searchdate" placeholder="From Date" name="fromdate"
         type="date" id="fromdate"    value='<?php  echo $fromdate;?>'   class="form-control input-sm " />
      </div>

      <div>
         <label for="searchstatus">To Date:&nbsp;</label>
         <input  id="todate" placeholder="To Date" name="todate"
         type="date"   value='<?php  echo $todate;?>'   class="form-control input-sm " />
      </div>

      <div>
      <label for="searchstatus">Status:&nbsp;</label>
        <select onfocus="this.select();" class="form-control input-sm" id="searchstatus" name="searchstatus"  style="font-weight:normal;line-height:16px;width:80px"  >
                
                
               <option value='pending'  <?php if($status == 'pending') { ?>selected <?php } ?>>pending</option>
               <option value='reviewed' <?php if($status == 'reviewed') { ?>selected <?php } ?>>reviewed</option>
               <!-- <option value='exported' <?php //if($status == 'exported') { ?>selected <?php //} ?>>exported</option> -->
               <option value='all' <?php if($status == 'all') { ?>selected <?php } ?>>all</option>
         </select>
       </div> 

      <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Display'>
      </div>
      
      <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Delete' onclick="return validate_del();">
      </div>

     <!--  <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Upload Video' onclick='return validate_files();'>
      </div> -->
      
      <div>
      <button type="submit" id="login-button" class="btn btn-primary" onclick='return validateform();'>Submit (OK)</button>
      </div>

      <input type='hidden' name='post_partyid' id='post_partyid' > 
      
     
  </div>


<?php //print_r($main_purchase_orders);
 //print_r($sundry_list);
?>


<div class="tableFixHead" style='overflow-x:scroll;margin:0.5%;padding:0px;'>
    <table  class='table table-bordered table-condensed' style='padding:0px;margin-left:0px;word-wrap:break-word;border:1px solid #ccc;vertical-align:top;' id='potable'>
       <thead>
      <tr>
           
             <th style='vertical-align:top;width:45px;' >
                <div style='text-align:left;vertical-align:top'> प.आ.न.</div>
              </th>

             <th style='vertical-align:top;width:85px;' >
                <div style="vertical-align:top">तारीख़</div>
            </th>
            
             <th style='vertical-align:top;width: 175px;'  >
            <div style='vertical-align:top'>पार्टी नाम</div>
            </th>
              
             <th style='vertical-align:top;width:45px;' >
            <div style='vertical-align:top'>आयटम</div>
            </th>  

            <th style='vertical-align:top;width:45px;'  class='numericvalcol'>
            <div style='vertical-align:top;' >  रेट</div>
            </th>

            <th style='vertical-align:top;width:45px;'  class='numericvalcol'>
            <div style='vertical-align:top' > टोटल आर्डर(Kg) क्वांटिटी </div>
            </th>

            <th style='vertical-align:top;width:45px;'  class='numericvalcol'>
            <div style='vertical-align:top' > टोटल रिसिव्हड क्वांटिटी </div> 
            </th>

            <th style='vertical-align:top;width:45px;'  class='numericvalcol'>
            <div style='vertical-align:top' > पेंडिंग आर्डर क्वांटिटी </div> 
            </th>

           <!--  <th style='vertical-align:top;width:45px;' >
            <div style='vertical-align:top;width:90px' > विडियो </div> 
            </th> -->

 
             <th style='vertical-align:top;width:45px;'  style='vertical-align:top'><div style='width:40px;text-align:center'>डिलीट</div></th>

        </tr>
        </thead>

        <tbody>

                  <tr>
                  <td></td><td></td>
                  <td>
                  <input onfocus="this.select();" class="form-control input-sm billing" onchange="change_partyname(this)" list="searchname" name="searchname" id="party_name1" value='<?php echo $fetched_pname; ?>'    placeholder="search" style='width:100%; font-weight:normal'>
                     <datalist id="searchname" name="searchname" > 
                     <?php

                           foreach ($sundry_list as $key => $value)
                              {                  
                              echo "<option value='".$sundry_list[$key]->id."' >".$sundry_list[$key]->party_name."</option>";
                              }
                           

              ?>
              </datalist>
                  </td>
                  <td></td><td></td><td></td><td></td><td></td><td></td>
                  </tr>

                  <?php 
                  $i = 1;
                  foreach($purchase_orders as $mp_order)  {?>
                  <tr>
                      
                       @php
                        if($mp_order->inw_inv_id <= 0)
                        {
                        @endphp  
                        <th style="vertical-align:top ;" ><div style='width:60px; word-wrap: break-word'><a class="btn btn-primary" title="Edit" href="{{url('Inward/purchase_orders_update/'.$mp_order->poid)}}">
                              {{ $mp_order->poid  }} </div></a>&nbsp;&nbsp;&nbsp;&nbsp;</th>

                              @php
                        }

                           else
                           {
                        @endphp
                              <th style="vertical-align:top ;"><div style='width: 40px; word-wrap: break-word;'>{!! Form::label("id",$mp_order->poid,["class"=>"form-control btn-sm",'id'=>'focus','readonly', "style"=>"font-size:14px"]) !!}</div></th>
                           @php
                           }
                  @endphp
                       
                       
                      
                       <td>{{ date('d-m-Y',strtotime($mp_order->date)) }} </td>
                       <td>{{ $mp_order->party_name }} </td>
                       <td>{{ $mp_order->item}}</td>
                       <td class='numericvalcol'>{{ $mp_order->item_rate}}</td>
                       <td class='numericvalcol'>{{ $mp_order->item_qty }}</td>
                      
                       <td class='numericvalcol'>{{ $mp_order->Received_qty }}</td>
                       <td class='numericvalcol'>{{ $mp_order->Pending_qty }} </td>

                        <!-- <td> <div style='width:90px;' class="file"> 
                        <?php //if($mp_order->footage_path == '') {?>  
                        <label for="file-input">Pick a file</label>
                        <?php //}
                        //else //{ ?>      
                        <label for="file-input">Change file</label>  
                        <?php //} ?>           
                        <input type='file' name='file[<?php //echo $mp_order->poid;?>]' id='file<?php //echo $i;?>' class='videofile' accept="video/*" />
                       
                     </div>
                        </td>      -->               
                      
                       
                       <td>
                       <?php if($mp_order->status == 'pending') { ?>
                        <input type='checkbox' name='chklistdel[]' id='chklistdel' class="chklistdel"  value= "{{$mp_order->id }} "    >
                        <?php } ?>
                       </td>

                  </tr>
                  <?php 
               $i++;
               } ?>
       </tbody>   

</table>    

<div id="DivIdToPrint" class="details" style="display:none">
    <table border='1' id='test'  style='width:100%'>
      <thead class="bg-dark" style="color: white">
      <tr>
          <th style="vertical-align: middle">प.आ.न.</th>
          <th style="vertical-align: middle">तारीख़</th>
          <th style="vertical-align: middle">पार्टी नाम</th>
          <th style="vertical-align: middle">आयटम</th>
          <th style="vertical-align: middle">रेट</th>
          <th style="vertical-align: middle">टोटल आर्डर(Kg) क्वांटिटी</th>
          <th style="vertical-align: middle">टोटल रिसिव्हड(Kg) क्वांटिटी</th>         
          <th style="vertical-align: middle">पेंडिंग आर्डर क्वांटिटी</th>
         
          
     </tr>
    </thead> 
    <tbody>
             <?php
             
             foreach($purchase_orders as $mp_order)  { ?>
              <tr>
                  <td>{{ $mp_order->poid  }}</td>
                  <td>{{ date('d-m-Y',strtotime($mp_order->date)) }} </td>
                  <td>{{ $mp_order->party_name }} </td>
                  <td>{{ $mp_order->item}}</td>
                  <td style='text-align:right'>{{ $mp_order->item_rate}}</td>
                  <td style='text-align:right'>{{ $mp_order->item_qty }}</td>
                  <td style='text-align:right'>{{ $mp_order->Received_qty }}</td>
                  <td style='text-align:right'>{{ $mp_order->Pending_qty }} </td>  
                  
              </tr>
             
             <?php 
              
            } ?>
   </tbody>  
    </table>
</div>       


<script>
//===============================================================================================   
function validate_files()
{
   var videofiles =document.getElementsByClassName("videofile");
   var noofvideofiles = videofiles.length;
   //alert(noofvideofiles);
   if(noofvideofiles > 0)
   {
      let text = "Are you sure you want to upload ?";
      fileType  = '';
      if (confirm(text) == true) 
            { 
               var counter = 0;
               var invalid_filetype_counter = 0;

               for(var i=0; i< noofvideofiles; i++)
                  {
                     if(videofiles[i].value == '')
                      {
                        counter++;
                       // alert(counter);
                      }
                      else
                      {
                        const validVideoTypes = ['video/mp4', 'video/x-msvideo', 'video/quicktime', 'video/webm'];
                       
                        const selectedFile = videofiles[i].files[0];
                        const fileType = selectedFile.type;
                        if (!validVideoTypes.includes(fileType))
                         {
                           invalid_filetype_counter++;
                         }
                      }
                  }
                  if(counter ==  noofvideofiles)
                     {
                        alert('Please upload at least one file ');
                        return false;
                     }
                  else if(invalid_filetype_counter > 0)
                     {
                        alert('Please select only video files');
                        return false;
                     }   
                  else
                     {
                        return true;
                     }   
                    
            }   
   }
}  
//===============================================================================================
function validate_del()
{
   var chkcountern1 = 0;
        var checkboxs=document.getElementsByClassName("chklistdel");
        //alert(checkboxs.length);

        var noofcheckboxes = checkboxs.length;

       // alert(noofcheckboxes);

        if(noofcheckboxes > 0)
        {

            
            let text = "Are you sure you want to delete ?";
            if (confirm(text) == true) 
            {     
                        for(var i=0, i=checkboxs.length;i<l;i++)
                           {
                                             if(checkboxs[i].checked)
                                             {
                                                chkcountern1++; 
                                                
                                             }
                           }
                        if(chkcountern1 <=0)
                        {
                                    alert("Please check at least one checkbox at to delete a purchase order"); 
                                    return false;
                        }
            } 
            else
            {
               return false;
            }
         }
         else
         {
            alert('No records found to delete');
            return false;
         }   
}
//======================================================================================
function validateform()
 {
  noofrows = document.getElementById("potable").rows.length;

  if(noofrows  > 2) //  if no of rows are greater than 2
       {
        
         for(var i= 2 ; i< noofrows  ; i++)
         {
         
          var x = document.getElementById("potable").rows[i].cells  ; // alert('x '+ x);  
          var row = $(x).closest('tr'); //alert('row '+ row);

          var selected_item_value = row.find('.PO').val(); //alert('selected_item_value '+ selected_item_value);

          if (selected_item_value !='' && selected_item_value <= 0)
              {
                //alert('in4');
                alert('Please enter valid purchase order quantity');
                
                row.find('.PO').focus();
                row.find('.PO').val('');
                return false;
              }        


         }
       }      
 }    


function change_partyname(x)
{
   //alert(x.value);  
  var partyarray = <?php echo $sundry_list;?>;

  console.log(partyarray);
       
        for(var j=0; j < partyarray.length; j++)
        {
        // alert(partyarray[j].id);
            if(partyarray[j].id ==x.value)
            {
            // alert(partyarray[j].id);
            $('#party_name1').val(partyarray[j].party_name);
            $('.billing1').val(partyarray[j].party_name);
            $('#post_partyid').val(partyarray[j].id);

                
            }
        }

}
</script>   

</form>


@endsection

<script>
function printDiv()
{

  var divToPrint=document.getElementById('DivIdToPrint');

  var newWin=window.open('','Print-Window');

  newWin.document.open();

  newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

  newWin.document.close();

  setTimeout(function(){newWin.close();},10);

}   
</script>