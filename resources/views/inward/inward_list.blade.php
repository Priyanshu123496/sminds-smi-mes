@extends('layouts.dashboard')
@section('section')
<style>label{font-weight: normal;font-size: 13px;}</style>

  

<form method="post" action="{{url('/Inward/inwardlist')}}" class="form-inline" name="form" enctype="multipart/form-data" style='width:300px'>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<?php
   $year=date('Y');
?>
  
<center>
<font size='5px'><b>Purchase - Invoice List</b></font>
</center>

<div class="userflex-container">
      <div>  
      <a href="{{url('/Inward/inwardlist')}}"><input type="button" name="submit" value="Clear Selection" id="login-button" class="btn btn-primary" ></a>
      </div>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Display">  
      </div>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary"   value="Email">
      </div>

      

      <?php
      //if($eflag == 0)
      {
      ?>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary"  onclick="this.form.target='_blank';return true;" value="generate pdf">
      </div>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary"  value="generate XML" onclick="return validatexmlchkcount();">
      </div>


      <?php
      }
      ?>

</div>     
<br> 

<div class="userflex-container">
                <div><label for="from">From Date :&nbsp; </label><input type="date" class="form-control input-sm" name="from" id="from" value='<?php echo $from;?>'></div>

                <div><label for="from">To Date :&nbsp;</label><input type="date" class="form-control input-sm" name="to"   value='<?php echo $to;?>'></div>

                <div><label for="from">Invoice No :&nbsp;</label><input type="text" name="invno" class="form-control input-sm"  value='<?php echo $inv;?>'></div>

                <div>
                            <label > Party Name :&nbsp;</label>
                            <input list="p_name" name="p_name"  id='p_name1' value="{{$pname}}" class="form-control input-sm"  > 
                            <datalist id="p_name" name="p_name"  >
                            <?php
                               foreach ($sundry_data as $key => $value)  
                              {
                                echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
                              } 
                              ?>
                            </datalist>  

                </div>

</div>  

</div>

<?php //print_r($list_inw_data); ?>
<br><br>
<div class="tableFixHead"  style='width:99%;margin:0.5%;padding:0px;'>
      <table id='demo' >
    <thead>

    <tr>
      <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
           <th style='vertical-align:top;'><div style="width:60px">
              Invoice No.</div>
            </th>

            <th style='vertical-align:top;'><div style="width:100px">
              Date</div>
            </th>
       
            <th style='vertical-align:top;'><div style="width:100px">
              Party Name</div>
              </th>

             <th style='vertical-align:top;'><div style="width:60px">
             Purchase Order</div>
             </th>

            <th style='vertical-align:top;'><div style="width:50px">
            Party Gross Weight </div>
            </th>

            <th style='vertical-align:top;' class='numericvalcol'><div style="width:60px">
            Party Net Weight </div></th>
            
            <th style="vertical-align:top;"><div style="width:50px">Actual Gross Weight</div></th>

            <th style='vertical-align:top;'><div style="width:50px">Actual Net Weight</div></th>           
       
            <th style="vertical-align:top;"><div style="width:50px"> Total Tare</div></th>
        
            <th style="vertical-align:top;"><div style="width:60px">Total Rejection</div></th>


            <th style="vertical-align:top;"><div style="width:50px">Total Bundle</div></th>
           
           <th style="vertical-align:top" align="center">gen.XML
           <br>&nbsp;&nbsp;&nbsp;<input type="checkbox" name="allxml" id="allxml" class="chkdallxmlchks" onclick="select_allxml()">
           </th>

          </tr>
    </thead>
      
    <tbody>
            <?php if(count($list_inw_data) > 0) { 
               $i = 1;
                foreach($list_inw_data as $key => $value) {
                ?>
                        <tr>
                            <?php if($list_inw_data[$key]->status !='netwtdone') { ?>
                            <td>
                            <a class="btn btn-primary btn-sm"
                             href="{{url('/Inward/inwardupdate/'.$list_inw_data[$key]->id)}}">
                             {{ $list_inw_data[$key]->id }} </a> &nbsp;&nbsp;
                             {{ $list_inw_data[$key]->inv_no }}
                            </td>
                            <?php } 
                            else {
                            ?>
                            <td>{{ $list_inw_data[$key]->id }}  &nbsp;&nbsp; {{ $list_inw_data[$key]->inv_no }}</td>

                             <?php } ?> 
                            <td>{{ date('d-m-Y',strtotime($list_inw_data[$key]->date)) }}</td>
                            <td>{{ $list_inw_data[$key]->party_name }} </td>
                            <td>{{ $list_inw_data[$key]->purchase_order_id}}</td>

                            <td>{{ $list_inw_data[$key]->party_gross_wt }}</td>
                            <td>{{ $list_inw_data[$key]->party_net_wt }} </td>
                          
                            <td>{{ $list_inw_data[$key]->actual_gross_wt}}</td>
                            <td>{{ $list_inw_data[$key]->actual_net_wt}}</td>

                            <td>{{ $list_inw_data[$key]->total_tare}}</td>
                            <td>{{ $list_inw_data[$key]->returned_wt}}</td>
                            <td>{{ $list_inw_data[$key]->actual_no_pcs}}</td>
                            <td align="center"><input type='checkbox' name='textallxml[]' readonly id='xml' class='textallxml' value="{{$list_inw_data[$key]->id}}"></td>
                            
                          </tr>    
            <?php 
                 $i++;
                } }
            else {
            ?> 
            <tr> 
                <td colspan='12' style='vertical-align: middle' align='center' >
                <font color='red'><b><h3>DATA NOT FOUND</h3></b></font>
                </td>

            </tr>
            <?php } ?>
    </tbody>

</table>

</form>

<!--=======================================================================================================================================================================================================------>


<script>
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
                        const validVideoTypes = ['video/mp4', 'video/x-msvideo', 'video/quicktime', 'video/webm' , 'image/jpg', 'image/JPG' , 'image/jpeg' , 'image/JPEG' , 'image/png' , 'image/PNG'];
                       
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

</script>

@stop

@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>

@endsection