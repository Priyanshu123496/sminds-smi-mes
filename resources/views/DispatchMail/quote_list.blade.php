@guest

@else
@extends('layouts.dashboard')
@section('section')
<!-- old Quotation list -->
<form method="post" action="{{url('/Quotation/list')}}"  class="form" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="float-left">
    <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Display'>
    <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Clear Selection">
<!--
  </div>
<div class="float-left">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
-->&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

<font size='5px'><b>List Of Quotation</b></font>
  <!--      </div>



  <div class="float-right">
  -->
<?php
error_reporting(0);

?>
  </div>
  <br>
  <br>
  <?php
   $year=date('Y');
   ?>
<center>
  <h5>From : <input type="date" name="from" style="font-size:20px;height:5%;"  value='<?php echo $from;?>'>
    				To : <input type="date" name="to" style="font-size:20px;height:5%;"  value='<?php echo $to;?>'>&nbsp;
          Party Name :   <input list="p_name" name="p_name" id='p_name1' value="{{ $pname }}" style="width:300px;height:5%;" onfocusout='companyvalidation();'>
            <datalist id="p_name" name="p_name">
              <?php
              foreach ($sundry_data as $key => $value)
              {
                echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
              }
              ?>
            </datalist>
          </h5>

<hr/>
</center>

<table class="table table-bordered" id='demo'>

    <thead class="bg-dark">

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Quotation No
            </th>
        <th style="vertical-align: middle">
              Date
            </th>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Party Name
              </th>
      <th style="vertical-align: middle">
                    Composition
                    </th>
      <th style="vertical-align: middle">
                           Size
                          </th>
      <th style="vertical-align: middle">
         Rate
        </th>
      <th style="vertical-align: middle">
            Quantity<br>(In Kg.)
                        </th>
      <th style="vertical-align: middle">Sub Total
      </th>

      <th style="vertical-align: middle">
                  SGST
      </th>
        <th style="vertical-align: middle">
                      CGST
        </th>
        <th style="vertical-align: middle">
              IGST
        </th>
        <th style="vertical-align: middle">
                  Total
        </th>


          </tr>
    </thead>
      </nav>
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
