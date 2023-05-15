@guest

@else
@extends('layouts.dashboard')
@section('css')
  <!-- displying all work orders which net weight done -->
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
  /******************** flex csss **************************** */

 .flex-container {
  display: flex;
  flex-direction: row;
}

.flex-container > div {
		margin:5px;
    margin-top:0px
		text-align: center;
	  }

    table{
      font-size:14px;
    }

.flex-container > div a {
    border: none;
    outline: none;
    padding: 5px 8px;  
    cursor: pointer;
    font-size: 13px;
}


.flex-container > div .btn {
    border: none;
    outline: none;
    padding: 5px 8px;
    margin-top:0;
    cursor: pointer;
    font-size: 14px;
}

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


<form method="post" action="{{action('invoiceController@submit')}}" class="form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="flex-container">

      <div  class="userflex-item-left">
    
      </div>
      
      <div  class="userflex-item-right">
      <button type="submit" id="login-button" class="btn btn-primary" onclick='return validateCheckbox_selection();' >OK</button>
      </div>

     

</div>

<center>

      <b><label style='font-weight:bold'>Invoice No. :&nbsp;</label><input type="number" class='form-control'  name="inv_no" autocomplete="off" required value='{{$inv[0] + 1}}' style='width:150px'></b>
     
</center>

<br>

<div class="tableFixHead"  style='padding:0px'>
  <table  id='demo'  class="table table-bordered table-responsive" style='border:1px solid #ddd;' >

      <thead >

      <tr>
         
          <th>वर्क आर्डर न.(Work order No.)</th>
          <th> पार्टी नाम( Party name)</th>
          <th>रेश्यो(Ratio)</th>
          <th>आकार(Size)</th>
          <th>क्वांटिटी(Kg)</th>
          <th>Checkbox       

          </th>

      </tr>
      </thead>
        
      <tbody>
      @php
      if(empty($work_orders[0]))
              {
                @endphp
                <td style="vertical-align:middle" align="center" colspan="6">

                      <h2><font color='RED'><b>No Data Found</b></font></h2>
                    </td>
                @php
              }
          @endphp

        @php
          $paid_status = 0;
        @endphp

      @foreach($work_orders as $work_order)
        <tr>
        <td style="vertical-align: middle" align="center">{!! Form::label("so_id",($work_order->id) % 1000,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("id",$work_order->party_name,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("party_name",$work_order->Composition,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("booking",$work_order->Size,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center">{!! Form::label("Composition",$work_order->Quantity,['id'=>'focus','readonly']) !!}</td>
        <td style="vertical-align: middle" align="center"><input type='checkbox' name='chklistdel[]' id='chklistdel[]' class='chklistdel'  value="{{ $work_order->id }}" style='width:50%; height:20px;'></td>
        <input type='hidden' name='paid[]' id='paid[]'  value="{{ $work_order->paid }}" style='width:50%; height:20px;'>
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
//function added by Anjali Omkar0:15/05/2023: 
//check if at least one checkbox is checked if del button is clicked  
function validateCheckbox_selection()
{
 
  
  
        var chkcountern1 = 0;
        var checkboxs=document.getElementsByClassName("chklistdel");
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
</script>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
