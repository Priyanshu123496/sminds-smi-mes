@extends ('layouts.dashboard')
@section('section')
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.8.0/jszip.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.8.0/xlsx.js"></script>

<form method="post" name="frm" id="frm" action="{{action('paymentController@payment_trs')}}" class="form-horizontal" enctype='multipart/form-data'>
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size: 2.5rem">Payment Overdue</h1></center><br>
<hr>


@if (\Session::has('success'))
    <div class="alert alert-danger">
        <ul>
            <li>{!! \Session::get('success') !!}</li>
        </ul>
    </div>
    
@endif

<!-- <div class="form-group">
        <label class="control-label col-sm-2">Party *</label>   
        <div class="col-sm-4">
        <select name='partycmb' id='partycmb' class='form-control input-sm' >
        <option value="">Select</option>
        <option value="138">ORACLE INTERNATIONAL</option>
        <?php         
       /*  foreach($sundry_data as $key =>$value)
            {
                
                    <option value="<?php echo $sundry_data[$key]->id;?>" <?php if($posted_party_id == $sundry_data[$key]->id) { ?>selected <?php } ?> ><?php echo $sundry_data[$key]->party_name;?></option>
               
            } */
        ?>
        </select>
        </div>    
   
</div> -->


<div class="form-group row">
    <label class="control-label col-sm-2" >Party Name *</label>
    <div class="col-sm-4"  >
    <input name="partycmb" id="partycmb" type='hidden'>   
	  <input list="p_name" name="p_name" id='p_name1' class='form-control' value="{{ $pname }}" onchange="validate_party(this);" required  autocomplete='off'>
		<datalist id="p_name" name="p_name">
   
				<?php
				foreach ($sundry_data as $key => $value)
				{
					echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
				}
				?>
			</datalist>
    </div>
  </div>
<!------------------------------------------------------------------------------------------------------------>

<div class="form-group">
    <label class="control-label col-sm-2">Upload File *</label>   
    <div class="col-sm-4">
    <input type='file' name='file' id='file'  > 
    </div>  
</div>

<!------------------------------------------------------------------------------------------------------------>

<div class="form-group">
        <label class="control-label col-sm-2"></label>   
        <div class="col-sm-4">
       <input type="submit" name="submit" id="submit" value="View Pending Bills"  onclick='return validatePaymentrs();' class='btn btn-primary' style='margin-top:2%'  formtarget="_blank"  />
       <input type="submit" name="submit" id="submit" value="View Last Uploaded Pending Bills"  onclick='return validatePaymentrs2("View");'   class='btn btn-primary' style='margin-top:2%'  formtarget="_blank"  />
       <input type="submit" name="submit" id="submit" value="Send Mail" class='btn btn-primary' onclick='return validatePaymentrs2("Mail");' style='margin-top:2%'   /> <!--  -->
        </div>    
   
</div>

<!------------------------------------------------------------------------------------------------------------>

<div id='invoice_div'>
<?php 
//print_r($date_arr);
//exit;
if($flag > 0)
{
  
?>

<table class='table table-bordered table-condensed table-hover'   >
<thead>
    <tr>
        <th style='width:50px'>Bill.No</th>
        <th style='width:150px'>Amount To be Paid(INR)</th>
        <th style='width:100px'>Final Payment Date</th>
    </tr>
</thead>
<tbody>
<?php
foreach($pending_bill_no as $k=>$v)
                        {
                              foreach( $sale_amt_arr as $billno => $billamt)
                              {
                                      foreach($date_arr as $dkey => $dvalue)
                                      {
                                            if($v == $billno && $v == $dkey)
                                            {      
                                              
                                              $date1   = date_create($dvalue);
                                              $date2   = date_create(date('Y-m-d'));
                                              $diff    = date_diff($date1,$date2);
                                              $delay   = $diff->format("%R%a days");
                                              $span    = $diff->format("%R%a");
                                              $intspan = (int)$span;

                                              if($intspan <= 5)
                                              $color = 'background:yellow';
                                              else if($intspan >= 6 && $intspan < 10)
                                              $color = 'background:orange';
                                              else if($intspan >= 10)
                                              $color = 'background:red';
                                              else
                                              $color = 'background:green'; 
                                                ?>
                                                <tr>
                                                  <td style="<?php echo $color; ?>"><?php echo $v ; ?></td>
                                                  <td><?php echo number_format( $billamt, 2); ?></td>
                                                  <td>
                                                    <?php
                                                      
                                                          echo date('d-m-Y' , strtotime($dvalue)) ;
                                                          echo '   (delayed by '.abs($delay).' days)';  
                                                          
                                                    ?>
                                                  </td>
                                                </tr>
                                                <?php
                                            }
                                      
                                      }
                            }
                        
                        }?>
                    </tbody></table>
<?php } ?>                    
</div>



</form>
@stop
<script>
 
//=======================================================================================
function validatePaymentrs()
{
    var partyid = document.getElementById('partycmb').value ;
    var fname   = document.getElementById('file').value;
    //alert(fname);
    //var fname = "the file name here.ext";
    var re = /(\.xls|\.xlsx)$/i;
    if(partyid == '')
    {
        alert('Please select Party');
        return false;
    }
    else if (!re.exec(fname)) 
    {

      alert("Please upload excel file only!");
      return false;
    }   
    else
    {
      window.location.reload();
      return true;
    }

}


function validatePaymentrs2(btnname)
{
    alert(btnname);
    var partyid = document.getElementById('partycmb').value ;
   
    if(partyid == '')
    {
        alert('Please select Party');
        return false;
    }    
    else
    {
        if(btnname == 'Mail')
        {
            if (confirm("Are you sure ?") == true)
              {
                return true;
              }
              else 
              {
                return false;
              }
        }
      else
        {
          return true;
        }  
       
    }

}

function validate_party(x)
{
    
    var sundry_data_array = <?php echo $sundry_data ;?>;
    console.log(sundry_data_array);
    var counter = 0;
    for(var j=0; j < sundry_data_array.length; j++)
    {
        if(sundry_data_array[j].party_name == x.value.trim())
          {
            document.getElementById('partycmb').value = sundry_data_array[j].id;
            counter = 1;
            break;
          }  
      }

      if(counter == 0)
        {
          alert('Please select valid Party name.');
          document.getElementById('partycmb').value = '';
          document.getElementById('p_name1').value = '';
          return false;
        }
        else
        {
          var xparty_id =  document.getElementById('partycmb').value ;
        }

}        
</script>



<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>

  

function fileReader(oEvent) {

  var partyid = document.getElementById('partycmb').value ;
       
        if(partyid !='')
        {

          var e = document.getElementById("partycmb");         
          var party_name = e.options[e.selectedIndex].text;

              var oFile = oEvent.target.files[0];
              var sFilename = oFile.name;

              var reader = new FileReader();
              var result = {};

              reader.onload = function (e) {
                  var data = e.target.result;
                  data = new Uint8Array(data);
                  var workbook = XLSX.read(data, {type: 'array'});
                  //console.log('hi this is workboook');
                  //console.log(workbook);
                  var result = {};
                  
                  
                  workbook.SheetNames.forEach(function (sheetName) {
                     
                      var roa = XLSX.utils.sheet_to_json(workbook.Sheets[sheetName], {header: 1});
                      //alert('hi' + sheetName);
                      if(sheetName != party_name)
                      {
                        alert('Please enter excel file with same party name');
                        document.getElementById('file').value = '';
                        return false;
                      }
                      
                      if (roa.length) result[sheetName] = roa;
                    
                  });
                  // see the result, caution: it works after reader event is done.
                  console.log(result);
              };
             reader.readAsArrayBuffer(oFile);
        }
        else
        {
          alert('Please select Party');
          return false;
        }
       
}
       
    </script>



<!-- <script>
var ExcelToJSON = function() {

  this.parseExcel = function(file) {
    var reader = new FileReader();

    reader.onload = function(e) {
      var data = e.target.result;
      var workbook = XLSX.read(data, {
        type: 'binary'
      });

      workbook.SheetNames.forEach(function(sheetName) {
        // Here is your object
        var XL_row_object = XLSX.utils.sheet_to_row_object_array(workbook.Sheets[sheetName]);
        var json_object = JSON.stringify(XL_row_object);
        console.log(json_object);

      })

    };

    reader.onerror = function(ex) {
      console.log(ex);
    };

    reader.readAsBinaryString(file);
  };
};



</script> -->
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>

@endsection