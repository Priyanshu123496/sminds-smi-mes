@extends('layouts.dashboard')
@section('section')
<form method="post" action="{{action('cctv_footagesController@display_footages')}}" class="form-horizontal" enctype="multipart/form-data" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size:2.5rem;margin:0px;padding:0px">Purchase - CCTV Footages List</h1></center>
<hr>
<div class="userflex-container">
 
      <div>
          <label for="from">From Date:</label>
          <input type="date" class="form-control input-sm" name="from" id="from" value='<?php echo $from;?>' onchange='getInvNos();' >&nbsp;&nbsp;
      </div>
  
      <div>
          <label for="from">To Date:</label>
          <input type="date" class="form-control input-sm" name="to" id="to" value='<?php echo $to;?>'  onchange='getInvNos();' >&nbsp; &nbsp;
      </div>

      <div>
            <label for="batchnocmb">Inward Invoice No :</label>
            <select name="inv_cmb" id="inv_cmb"  class="form-control input-sm" >
                <option value=''>Select</option>                
            </select>
      </div>

      <div>  
      <a href="{{url('/cctv_footages/display_footages')}}"><input type="button" name="submit" value="Clear Selection" id="login-button" class="btn btn-primary" ></a>
      </div>

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Display">  
      </div>

</div>   
<br><br>
<?php 
if($invoice_data)
if($invoice_data[0]->footage_path != '')
{
    //print_r($invoice_data[0]->footage_path); echo '<br>';

    $oldfiles = glob('..\..\..\Upload\cfootage');

    foreach($oldfiles as $ofile){ // iterate files
        if(is_file($ofile)) {
          unlink($ofile); // delete file
        }
      }


    $footage_path_final  =  substr($invoice_data[0]->footage_path , 0, strlen($invoice_data[0]->footage_path)-1);  
    
    $split_path_arr  = explode("|", $footage_path_final);
    $no_of_imgvdos  = count($split_path_arr); 

    $public_path = public_path(); 
    $k = 1;
    
    $created_at     = $invoice_data[0]->created_at ;
    $fetched_inv_no = $invoice_data[0]->inv_no;
    //Calculate financial year
    $format = 'y';
    $date   = date_create(date($created_at));
    
    if (date_format($date,"m") >= 4) {
        $fin_year = (date_format($date,$format)).(date_format($date,$format)+1);
    } else {
        $fin_year = (date_format($date,$format)-1).date_format($date,$format);
    }

    for($i = 0 ; $i < $no_of_imgvdos ; $i++)
    {
        
        $temp_path      =  $split_path_arr[$i];
        $temp_path_arr  =  explode("/", $temp_path);
        $tmp_cntr       =  count($temp_path_arr);
        $file        =  $temp_path_arr[$tmp_cntr-1];
       
       
        $filepath    = $public_path.'\Upload\cfootage'.'\\'.$file; 

        //move_uploaded_file($temp_path, $filepath);

        $temp_path = 'D:/cfootages/purchase/'.$fin_year.'/'.$fetched_inv_no.'/'.$temp_path;
      
        copy($temp_path, $filepath);

        $finalpath = '..\..\..\Upload\cfootage\\'.$file;

        $tmp = explode('.', $file);
        $file_extension = end($tmp);

        if( $file_extension =="mp4") {
        
    ?>
       <video width="320" height="240" controls>
            
        <source src="<?php echo $finalpath ; ?>" type="video/mp4">   
       
        </video>  

    <?php
        }
        else
        { ?>
            <br><br>
            
            <image width="320" height="240" src="<?php echo $finalpath ; ?>"  style='display:inline'/>
            <h5><?php echo $file;?></h5>
           
            
          <?php  
        }
        $k++;
    }
}
else
{
    ?><h3>No videos/images uploaded ! </h3><?php
}
?>

</form>
<script>
 function getInvNos()
 {
    var vfromdate = document.getElementById('from').value;
    var vtodate   = document.getElementById('to').value; //fromtime totime
    
    if (vfromdate == "" && vtodate == '')
        {
        return;
        }
    if (window.XMLHttpRequest) 
        {    
            xmlhttp=new XMLHttpRequest();
        } 
    else {
            xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
        }
    if(vfromdate !='' || vtodate !='')
        { //
            xmlhttp.onreadystatechange=function() {
              if (this.readyState == 4 && this.status == 200) 
                {
                       // alert(this.responseText);
                       if(this.responseText)
                       {
                        var temp       = this.responseText;
                        var tempobject = JSON.parse(temp);
                        var x = document.getElementById('inv_cmb');

                        while(x.length != 0) // remove old
                        {
                        x.remove(x.length-1);
                        }

                        var tempoption       = document.createElement('option');
                        tempoption.innerHTML = 'Select';
                        tempoption.value     = '';
                        x.appendChild(tempoption);

                        for(var ancounter = 0 ; ancounter < tempobject.length ; ancounter++)
                        { 
                            var MELTING_ID  =  tempobject[ancounter].MELTING_ID ; //convertDate(po_data[ancounter].date);
                                            var option = document.createElement('option');
                                                option.innerHTML = tempobject[ancounter].inv_no +'_'+ tempobject[ancounter].party_name ;
                                                option.value = tempobject[ancounter].id ;

                                              
                           // alert(option);     
                                               
                                               
                                                
                                                
                            x.appendChild(option);
                        } 
                       }  
                       else
                       {
                        alert('No records found!');
                       }                    

                }
               
              
       

            }
        
        }
        xmlhttp.open("GET","/cctv_footages/getInvNos/?vfromdate=" + vfromdate + "&vtodate=" + vtodate ,true);
		xmlhttp.send();

}    
</script>

@stop
@section('js')
@endsection

