@extends('layouts.dashboard')
@section('css')
<!-- selection of bundle -->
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
@extends('layouts.header')

@section('content')
    <!-- Modal -->
    <div class="modal fade" id="modalForm" tabindex="-1" role="dialog" data-backdrop="static">
        <div class="modal-dialog" role="document">
            <div class="modal-content" id="modal_content"></div>
        </div>
    </div>
    <div class="modal fade" id="modalDelete" tabindex="-1" role="dialog" data-backdrop="static">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Confirmation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure want to delete?</p>
                    <input type="hidden" id="delete_token"/>
                    <input type="hidden" id="delete_id"/>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger"
                            onclick="ajaxDelete('{{url('lead_module/delete')}}/'+$('#delete_id').val(),$('#delete_token').val())">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('section')
<div class="modal fade" id="modalForm" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content" id="modal_content"></div>
    </div>
</div>
<form method="post" action="{{url('/invoice/inv_generate_bun')}}" class="form" onsubmit="return validateForm();" name="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">
<div class="float-left">
    <font size='5px'><b>Select Bundle</b></font>
        </div>
-->
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <button type="submit" id="login-button" class="btn btn-primary" style="color: white"  onclick='return validateCheckbox_selection();' >OK</button><br><br>
    <table class="table table-bordered" id='demo'>

      <thead>
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle">

                2) Bundle Selection<br>
                  (with Date,Transport,<br>Paid
                  amount& Vehicle No.)

              {{request()->session()->get('field')=='so_id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle" colspan="2">
          <?php
              $year=date('Y');
              $month = date('m');
              $day = date('d');
              $year = date('Y');

              $today = $year . '-' . $month . '-' . $day;
           ?>
              <center>Date
              <br><input type='date' name='date'  id="date" class="form-control input-sm"  value="<?php echo $today; ?>" style='width:150px;' required></center>

              {{request()->session()->get('field')=='id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>

          <th style="vertical-align: middle" colspan="4">

              <center>Transport<br><input list='trans' name="trans" id='transport' class="form-control input-sm">
                <datalist name="trans" id="trans"  required>
    					  @foreach($transport as $tname)
                <option value="{{ $tname->name }}">{{$tname->name}}</option>
                @endforeach
    					</datalist>
            </center>

              {{request()->session()->get('field')=='party_name'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle;text-align:left" colspan="2" >
                            
               <!--  //  Anjali Omkar : 13-05-2022 : Added new frieght charge option 'Paid_Inclusive' in validation  same as main sales order and set min to 1    -->
             
              <?php 
              $f_paid = $_SESSION['f_paid'];
              echo "Fr.Type &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Net Wt &nbsp;&nbsp;&nbsp;Rate&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Freight";  //echo $f_paid; 

              ?>
              <br>
              <!-- Anjali Omkar:-01-06-2023:freight type cmb to allow user to change freight type -->
             <select name="fr_type_cmb" id="fr_type_cmb" class='form-control input-sm' style='width:80px;padding-top:0px;display:inline'>
                  <option value="To_Pay" <?php if($f_paid == "To_Pay") { ?> selected <?php } ?> >To_Pay</option>
                  <option value="Paid" <?php if($f_paid == "Paid") { ?> selected <?php } ?>>Paid</option>
                  <option value="Paid_Inclusive" <?php if($f_paid == "Paid_Inclusive") { ?> selected <?php } ?>>Paid_Inclusive</option>
             </select>
             <input type="number" id='fr_netwt' step='any' class='form-control input-sm' readonly style='width:50px;display:inline'/>&nbsp;
             <input type="number" id='fr_rate' step='any' class='form-control input-sm' value='1.5' oninput='return validateCheckbox_selection2();' style='width:50px;display:inline'/>
             <?php
                    if($f_paid == "Paid" || $f_paid == "Paid_Inclusive") 
                    {  ?>              
                      <input type='number' name='fri_paid' id='fri_paid' class='form-control input-sm' style='width:50px;display:inline' required min='0'  oninput='return validateCheckbox_selection3();'>
                      <?php 
                    }
                    else
                    {     ?>          
                      <input type='number' name='fri_paid' id='fri_paid' class='form-control input-sm' style=' width:150px;display:inline' value='0'  oninput='return validateCheckbox_selection3();'>
                      <?php 
                    }   
             ?>
</center>     <!-- echo $f_paid; -->
              {{request()->session()->get('field')=='Size'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle" colspan="2">
                        <center>  Auto/Tempo No.

              <br><input type='text' class='form-control input-sm' name='veh_no' style='width:150px; font-size:20px;' required >
            </center>{{request()->session()->get('field')=='Composition'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>


      </tr>
      </thead>
    </table>
      <table class="table table-bordered" id='work_order'>
      <thead class="header">
        <tr>
                <th>Work Order No</th><!-- WO No. -->
                 <th>Bundle No</th>
                 <th>Final Size</th>
                 <th>Net WT</th>
                 <th>Gross WT</th>
                 <th>Max Load</th>
                 <th>Max Elogation</th>
                 <th>Break Load</th>
                 <th>Break Elogation</th>
                 <th>UTS</th>
                 <td style="vertical-align: middle" align="center">
                <input id="checkall" class='checkall' type="checkbox" style='width:70%; height:20px;' onclick="select_all()" >
              </td>
            </tr>

            <tbody>
              @php
                  $i=0;

                  $final_net=0;
                  $final_gross=0;
              @endphp
@foreach($woid as $valuew)
  @php
            $net=0;
            $gross=0;
           
@endphp
<?php $index = 0;

?>
            @foreach($uts as $value)
            @if ($valuew == $value->wo_id)
              <tr>

                <td style="vertical-align: middle" align="center">
                  <a href="#modalForm" data-toggle="modal" data-href="{{url('invoice/inv_generate_bun/update/'.$value->wo_id.'/'.$value->bundle_no)}}"
                     class="btn btn-primary btn-sm">{{ ($value->wo_id) % 1000  }}</a>

                    </td>
              <td style="vertical-align: middle" align="center">{!! Form::label("$value->bundle_no",$value->bundle_no,['id'=>'focus','readonly']) !!}</td>
              <td style="vertical-align: middle" align="center">{!! Form::label("$value->f_size",$value->f_size,['id'=>'focus','readonly']) !!}</td>
              <td style="vertical-align: middle" align="center">&nbsp;&nbsp;
              <input type='number' value='<?php echo $value->net_wt;?>' readonly id='netwt<?php echo $index ;?>' class='netwt' style='border:none;text-align:center;font-weight:bold'/>
              <!-- {!! Form::label("$value->net_wt",$value->net_wt,['id'=>'focus','readonly']) !!}</span> -->
                <div class="controls-update" style="display:none;"><font color='RED'><b>update<b></font></div></td>
              <td style="vertical-align: middle" align="center">{!! Form::label("$value->gross_weight",$value->gross_weight,['id'=>'focus','readonly']) !!}</td>
              <td style="vertical-align: middle" align="center">{!! Form::label("$value->max_load",$value->max_load,['id'=>'focus','readonly']) !!}</td>
              <td style="vertical-align: middle" align="center">{!! Form::label("$value->max_elog",$value->max_elog,['id'=>'focus','readonly']) !!}</td>
              <td style="vertical-align: middle" align="center">{!! Form::label("$value->break_load",$value->break_load,['id'=>'focus','readonly']) !!}</td>
              <td style="vertical-align: middle" align="center">{!! Form::label("$value->break_elog",$value->break_elog,['id'=>'focus','readonly']) !!}</td>
              <td style="vertical-align: middle" align="center">{!! Form::label("$value->uts",$value->uts,['id'=>'focus','readonly']) !!}</td>


              <td style="vertical-align: middle" align="center">

                   <input type="checkbox" name='chklistdel[]' id='<?php echo $index; ?>' class='checkboxes' value="{{$value->bundle_no."&".$value->wo_id}}" style="width:90px; height:20px;" onclick="add_netwt();">
                   <input type="hidden" name='wo_id' id='wo_id' class='wo_id' value="{{$value->wo_id}}" style='width:50px; height:20px;'>
                   <input type="hidden" name='bundle_no' id='bundle_no' class='bundle_no' value="{{$value->bundle_no}}" style='width:50px; height:20px;'>
              </td>
              <?php

                  $net = $net + $value->net_wt;
                  $gross = $gross + $value->gross_weight;
                  ?>
          </tr>
              @endif
             <?php $index++; ?>
              @endforeach

              <tr>
                <td style="vertical-align: middle" align="center"><b>Sub Total</b></td>
                <td></td><td></td><td style="vertical-align: middle" align="center"><b><?php  echo $net; ?></b></td><td style="vertical-align: middle" align="center"><b><?php  echo $gross; ?></b></td><td></td>
                <td></td><td></td><td></td><td></td><td></td>
              </tr>
              <?php
              $final_net = $final_net + $net;
              $final_gross = $final_gross + $gross;
              ?>
              @endforeach

              <tr>
                <td style="vertical-align: middle" align="center"><b>Final Total</b></td>
                <td></td><td></td><td style="vertical-align: middle" align="center"><b><?php  echo $final_net; ?></b></td><td style="vertical-align: middle" align="center"><b><?php  echo $final_gross; ?></b></td><td></td>
                <td></td><td></td><td></td><td></td><td></td>
              </tr>
              </tbody>
    </table>

  </form>

@stop
</div>
<!-- validation of vehicle number -->
<script>
function validateForm(x) {
    var x = document.forms["form"]["veh_no"].value;
    var reggst = /^[a-zA-Z0-9]*$/;
	if(!reggst.test(x) && x!='')
	{
        alert('વાહન નંબરમાં માત્ર મૂળાક્ષરો અને સંખ્યાઓ દાખલ કરવી પડશે');
		return false;
	}
  var y = document.forms["form"]["trans"].value;
  var freight_value = document.forms["form"]["fri_paid"].value;

  var f_paid = document.getElementById("fr_type_cmb").value ;
  var freight_value = document.getElementById("fri_paid").value ;
  //alert(f_paid); alert(freight_value);
  if(f_paid != "To_Pay" && (freight_value == '' || freight_value <=0 ))
  {
    alert('Please add  freight value');
    document.getElementById("fri_paid").value 
    return false;
  }
  var freight = document.forms["form"]["trans"].value;
    if(y == "no")
    {
      alert('Please Select Transporter Name!');
    return false;
    }
	var checked = $('#work_order').find(':checked').length;

	if (!checked)
	{
		alert('No checkboxes are checked!');
		return false;
	}
}
</script>
<!-- select all checkbox function -->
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

<script>
//function added by Anjali Omkar0:15/05/2023: 
//check if at least one checkbox is checked if del button is clicked  
function validateCheckbox_selection()
{
 
        var chkcountern1 = 0;
        var checkboxs=document.getElementsByClassName("checkboxes");
        //alert(checkboxs.length);
                  
        for(var i=0,l=checkboxs.length;i<l;i++)
          {
                      if(checkboxs[i].checked)
                      {
                        chkcountern1++; 
                        
                      }
          }
        if(chkcountern1 <=0)
          {
            alert("Please check at least one checkbox"); 
            return false;
          }
       else
          {
            let text = "Are you sure  ?";
            if (confirm(text) == true) 
                {
                  return true;
                }   
            else{
                  return false;
                }    
          } 
          

}

//Added by Anjali Omkar:01-06-2023:SMI-187:freight paid calculation
function validateCheckbox_selection2()
{
 
        var chkcountern1 = 0;
        var checkboxs=document.getElementsByClassName("checkboxes");
        //alert(checkboxs.length);
                  
        for(var i=0,l=checkboxs.length;i<l;i++)
          {
                      if(checkboxs[i].checked)
                      {
                        chkcountern1++; 
                        
                      }
          }
        if(chkcountern1 <=0)
          {
            alert("Please check at least one checkbox"); 
            document.getElementById("fr_rate").value = 1.5; 
            document.getElementById("fri_paid").value = 0; 
            return false;
          }
       else
          {
            document.getElementById("fri_paid").value = parseFloat(document.getElementById('fr_netwt').value) *  parseFloat(document.getElementById('fr_rate').value);
            return true;
          } 
          

}


//Added by Anjali Omkar:01-06-2023:SMI-187:function called onchange of freight paid amount
function validateCheckbox_selection3()
{
 
        var chkcountern1 = 0;
        var checkboxs=document.getElementsByClassName("checkboxes");
        //alert(checkboxs.length);
                  
        for(var i=0,l=checkboxs.length;i<l;i++)
          {
                      if(checkboxs[i].checked)
                      {
                        chkcountern1++; 
                        
                      }
          }
        if(chkcountern1 <=0)
          {
            alert("Please check at least one checkbox"); 
            document.getElementById("fr_rate").value = 1.5; 
            document.getElementById("fri_paid").value = 0; 
            return false;
          }
       else
          {
            //document.getElementById("fri_paid").value = parseFloat(document.getElementById('fr_netwt').value) *  parseFloat(document.getElementById('fr_rate').value);
            return true;
          } 
          

}

//Added by Anjali Omkar:01-06-2023:SMI-187:function to add/subtract onclick of checkboxes
function add_netwt()
{
  var total_netwt = 0;
  var checkboxs=document.getElementsByClassName("checkboxes");
  var chkcountern1 = 0;
        var checkboxs=document.getElementsByClassName("checkboxes");
        //alert(checkboxs.length);
                  
        for(var i=0,l=checkboxs.length;i<l;i++)
          {
                      if(checkboxs[i].checked)
                      {
                        
                        chkcountern1++;  
                        var id = checkboxs[i].id;
                        var tempid = "netwt" + id;
                        total_netwt = parseFloat(total_netwt) + parseFloat(document.getElementById(tempid).value) ;
                       
                      }
          }
          if(chkcountern1 <=0)
          {
            alert("Please check at least one checkbox");             
            document.getElementById("fri_paid").value = 0; 
            document.getElementById('fr_netwt').value = 0;
            document.getElementById("fr_rate").value = 1.5; 
            return false;
          }
       else
          {           
            document.getElementById('fr_netwt').value = parseFloat(total_netwt);            
            document.getElementById("fri_paid").value = parseFloat(document.getElementById('fr_netwt').value) *  parseFloat(document.getElementById('fr_rate').value);
            return true;
          } 

       
          //alert('total_netwt =' + total_netwt);
}
</script>

@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
