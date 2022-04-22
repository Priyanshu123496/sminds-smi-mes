@guest

@else
@extends('layouts.dashboard')
@section('section')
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
  <!-- For display all invoice number list which are remain for generating ewaybill -->
<form method="post" action="{{action('ewaybillController@index')}}" class="form">
<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
<font size='5px'><b>Eway Bill Generation</b></font>
</center>
<br>

<div  class="userflex-container">

<div>
<input type="submit" name="submit" value="Next" id="login-button" class="btn btn-primary" >
</div>

<div>
<input type="submit" name="submit" value="Generate Json File" id="login-button" class="btn btn-primary" >  
</div>

</div>
<br>

  <table class="table table-bordered" id='demo'>

      <thead>
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle" align="center">
                Invoice Number
              </th>
          <th style="vertical-align: middle" align="center">
                Date
              </th>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle" align="center">
                Party Name
                </th>

          <th style="vertical-align: middle" align="center">
                Composition
                </th>
          <th style="vertical-align: middle" align="center">
                Size
              </th>
          <th style="vertical-align: middle" align="center">
              Quantity
                          </th>
          <th style="vertical-align: middle" align="center">
                            Final Amount


          </th>
          <th style="vertical-align: middle" align="center">
                            Transport


          </th>
          <th style="vertical-align: middle" align="center">
         <input id="checkall" class='checkall' type="checkbox" onclick="select_all()" >
       </th>

      </tr>
      </thead>
       
      <tbody>
@foreach($eway_datas as $eway_data)
    <tr>
        <td style="vertical-align: middle" align="center">{{$eway_data->inv_no}}</td>
        <td style="vertical-align: middle" align="center">{{date('d-m-Y',strtotime($eway_data->date))}}</td>
        <td style="vertical-align: middle" align="center">{{$eway_data->party_name}}</td>
        <td style="vertical-align: middle" align="center">{{$eway_data->compo}}</td>
        <td style="vertical-align: middle" align="center">{{$eway_data->size}}</td>
        <td style="vertical-align: middle" align="center">{{$eway_data->final_qty}}</td>
        <td style="vertical-align: middle" align="center">{{$eway_data->final_amount}}</td>
        <td style="vertical-align: middle" align="center">{{$eway_data->transport}}</td>
        <td style="vertical-align: middle" align="center">   <input type="checkbox" name='chklistdel[]' id='chklistdel[]' class='checkboxes' value="{{$eway_data->inv_no}}" style='width:50px; height:20px;'></td>
        <input type='hidden' name='paid' id='paid'  value="" style='width:50px; height:20px;'>
    </tr>
    @endforeach
            </tbody>

    </table>
    </div>
  </form>



@endguest
@stop
</div>
<script>
function select_all()
{
   if ($("#checkall").is(':checked')){
  $(".checkboxes").each(function (){
     $(this).prop("checked", true);
     });
   }
   else{
      $(".checkboxes").each(function (){
           $(this).prop("checked", false);
      });
    }
    // set all checked checkbox count
    $("#select_count").html($("input.checkboxes:checked").length+" Selected");
}


</script>
