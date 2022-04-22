@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- old proforma list -->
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

<form method="post" action="{{url('/Proforma/list')}}"  class="form-inline" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<?php
   $year=date('Y');
   ?>

<style>
  

label {
    font-weight: normal;
    font-size: 13px;
   
}


/* Style the active class, and buttons on mouse-over */
/* Responsive layout - makes a one column layout instead of a two-column layout */

@media (max-width: 500px) {
  .flex-container {
    flex-direction: column;
  }
}

 
</style>

<center><font size='5px'><b>Proforma List </b></font></center><br><br>

<div class="userflex-container">
  
  <div><?php error_reporting(0);?></div>
  <div><label for="from">From Date :&nbsp; </label><input type="date" class="form-control input-sm" name="from" id="from" value='<?php echo $from;?>'></div>
  <div><label for="from">To Date :&nbsp;</label><input type="date" class="form-control input-sm" name="to" value='<?php echo $to;?>'  value='<?php echo $to;?>'></div>
  <div>
            <label style='font-weight: normal;font-size: 13px;'> Party Name :&nbsp;</label>
            <input list="p_name" name="p_name" value="{{ $pname }}" id='p_name1' class="form-control input-sm" onfocusout="companyvalidation(this)" >
            <datalist id="p_name" name="p_name"  >
              <?php
              foreach ($sundry_data as $key => $value)
              {
                echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
              }
              ?>
            </datalist>  

  </div>

  
  <div><input type="submit" id="submit" name='submit' class="btn btn-primary" value='Display' style='margin-top:0px'></div>
  <div><input type="submit" id="submit" name="submit" class="btn btn-primary" value="Clear Selection" style='margin-top:0px'></div>


</div><br>


<div class="tableFixHead" style='padding:0px' >
  <table  class='table table-bordered'>
  <thead>

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</div></th>-->
         <th style='vertical-align:top;'><div style="width:60px">
              Proforma No
            </div></th>
         <th style='vertical-align:top;'><div style="width:100px">
              Date
            </div></th>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</div></th>-->
         <th style='vertical-align:top;'><div style="width:100px">
              Party Name
              </div></th>
       <th style='vertical-align:top;'><div style="width:100px">
                    Composition
                    </div></th>
       <th style='vertical-align:top;'><div style="width:50px">
                           Size
                          </div></th>
       <th style='vertical-align:top;'><div style="width:50px">
         Rate
        </div></th>
       <th style='vertical-align:top;'><div style="width:50px">
            Quantity<br>(In Kg.)
                        </div></th>
       <th style='vertical-align:top;'><div style="width:70px">Sub Total
      </div></th>

       <th style='vertical-align:top;'><div style="width:50px">
                  SGST
      </div></th>
         <th style='vertical-align:top;'><div style="width:50px">
                      CGST
        </div></th>
         <th style='vertical-align:top;'><div style="width:50px">
              IGST
        </div></th>
         <th style='vertical-align:top;'><div style="width:100px">
                  Total
        </div></th>

          </tr>
    </thead>
     
    <tbody>
      <?php
      if(empty($proforma_datas[0]))
      {

        echo "<tr><td colspan='12'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
      }
      ?>
      
  @foreach($proforma_datas as $final_data)

    <tr>

      <td style="vertical-align: middle" align="center">
          <a class="btn btn-primary btn-sm" title="Edit"
             href="{{url('Proforma/pdf/'.$final_data->id)}}">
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
function companyvalidation(x)
{
  var company = x.value;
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
    $('#'+ x.id).val('');
    //alert('#'+ x.id);
    $('#'+ x.id).focus();
  }
}
</script>
