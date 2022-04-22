@guest

@else
@extends('layouts.dashboard')
<style>
  /******************** flex csss **************************** */
label {
    font-weight: normal;
    font-size: 13px;
   
}
 
</style>
@section('section')
<!-- old Quotation list -->



<form method="post" action="{{url('/Quotation/list')}}"  class="form-inline" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5px'><b>List Of Quotation</b></font></center><br><br>

<?php
   $year=date('Y');
   ?>

<div class="userflex-container">
         
          <div><label for="from">From Date :&nbsp; </label><input type="date" class="form-control input-sm" name="from" id="from" value='<?php echo $from;?>'  ></div>

          <div><label for="from">To Date :&nbsp;</label><input type="date" class="form-control input-sm" name="to" value='<?php echo $to;?>'  value='<?php echo $to;?>'></div>
  
          <div>
                    <label style='font-weight: normal;font-size: 13px;'> Party Name :&nbsp;</label>
                    <input list="p_name" name="p_name" id='p_name1' value="{{ $pname }}"  onfocusout='companyvalidation();' class="form-control input-sm">
                    <datalist id="p_name" name="p_name"  >
                      <?php
                      foreach ($sundry_data as $key => $value)
                      {
                        echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
                      }
                      ?>
                    </datalist>  

          </div>

          <div>
          <input type="submit" id="submit" name='submit' class="btn btn-primary" style="margin-top:0px" value='Display'>
          </div>

          <div>
          <input type="submit" id="submit" name="submit" class="btn btn-primary" style="margin-top:0px" value="Clear Selection">  
          </div>


  <div>
  <?php
error_reporting(0);
?>
  </div>

</div>
<style>
  thead tr th {
    height: 30px;
    line-height: 20px;
    vertical-align:top;
    /*text-align: left;*/
}
</style>



  <br>
  


<div class="container-fluid table-responsive" style="padding: 0;border:0px;overflow-x:scroll;clear:both;"  >
      <table class="table table-bordered table-responsive" style='border:1px solid #ddd;' >
        <thead>
    <tr>
        
        <th style='vertical-align:top;'>
              Quotation No
            </th>
        <th style='vertical-align:top;'>
              Date
            </th>
       
        <th style='vertical-align:top;'>
              Party Name
              </th>
      <th style='vertical-align:top;'>
                    Composition
                    </th>
      <th style='vertical-align:top;'>
                           Size
                          </th>
      <th style='vertical-align:top;'>
         Rate
        </th>
      <th style='vertical-align:top;'>
            Quantity<br>(In Kg.)
                        </th>
      <th style='vertical-align:top;'>Sub Total
      </th>

      <th style='vertical-align:top;'>
                  SGST
      </th>
        <th style='vertical-align:top;'>
                      CGST
        </th>
        <th style='vertical-align:top;'>
              IGST
        </th>
        <th style='vertical-align:top;'>
                  Total
        </th>


          </tr>
    </thead>
      
    <tbody>
      <?php
      if(empty($quote_datas[0]))
      {

        echo "<tr><td colspan='12'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
      }
      ?>
  @foreach($quote_datas as $final_data)

    <tr>

      <td style="vertical-align: middle" align="center">
          <a class="btn btn-primary btn-sm" title="Edit"
             href="{{url('Quotation/pdf/'.$final_data->id)}}">
            {{ $final_data->id  }} </a>
          </td>
        <td style="vertical-align: middle" align="center">{{date('d-m-Y',strtotime($final_data->time))}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->party_name}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->Composition}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->Size}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->Rate}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->quantity}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->subtotal}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->SGST}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->CGST}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->IGST}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->total}}</td>
      </tr>

    @endforeach

  </tbody>

  </table>

</form>
@endguest
@stop
</div>
<script type='text/javascript'>
function companyvalidation()
{
  var company = document.getElementById('p_name1').value;
  //alert(company);
  var companyarray = <?php echo$sundry_data;?>;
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
    $('#p_name1').val('');
    $('#p_name1').focus();
  }
}
</script>
