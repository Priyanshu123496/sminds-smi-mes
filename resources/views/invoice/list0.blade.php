@guest
@else
@extends('layouts.dashboard')
@section('css')
  <!-- For listing date wiseor partywise invoices -->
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

<form method="post" action="{{url('/invoice/list')}}" class="form" name="form" enctype="multipart/form-data">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">-->
  <div class="float-left">

      <a href="{{url('/invoice/list')}}"><input type="button" name="submit" value="Clear Selection" id="login-button" class="btn btn-primary" style="color: white"></a>
<!--
  </div>
<div class="float-left">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <font size='5px'><b>List Of Invoices</b></font>
        </div>

<div class="float-right">

    &nbsp;&nbsp;&nbsp;-->
    <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Display">
<!--
</div>
<div class="float-right">
    &nbsp;&nbsp;&nbsp;--><input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white"  value="Email">

<!--</div>-->
<?php
//echo $eflag;
if($eflag == 0)
{
  ?>
<!--  <div class="float-right">
-->  <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" onclick="this.form.target='_blank';return true;" value="generate pdf">
<input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" onclick="this.form.target='_blank';return true;" value="generate transporter list">

  </div>
  <?php
   $year=date('Y');
  ?>
  <div class="float-right">
  <h5>From : <input type="date" name="from" style="font-size:20px;height:5%;" value='<?php echo $from;?>'>
    				To : <input type="date" name="to" style="font-size:20px;height:5%;"   value='<?php echo $to;?>'>&nbsp;
          Invoice No <input type="number" name="invno" style="font-size:20px;height:5%;width:10%"  value='<?php echo $batch;?>'>
          Party Name :   <input list="p_name" name="p_name" id='pname' value="{{ $pname }}"style="width:250px;height:5%;">
            <datalist id="p_name" name="p_name">
              <?php
              foreach ($sundry_data as $key => $value)
              {
                echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
              }
              ?>
            </datalist>
<?php
}
?>
</div>
<br>
<table class="table table-bordered" id='demo'>

    <thead class="bg-dark">

    <tr>
      <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Invoice No.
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
                          Final Size
                          </th>

      <th style="vertical-align: middle">
            Quantity<br>(In Kg.)
                        </th>
      <th style="vertical-align: middle">Rate
      </th>

      <th style="vertical-align: middle">
                  LR No.
      </th>
        <th style="vertical-align: middle">
                      Transport
        </th>
        <th style="vertical-align: middle">
              Bundle
        </th>
        <th style="vertical-align: middle">
                    Mail_Status
        </th>
        <th style="vertical-align: middle">
                all
                <br><input type="checkbox" name="all" id="all" onclick="select_all()">
              </th>
        <th style="vertical-align: middle">
        inv<br><input type="checkbox" name="allinv" id="allinv" class="chkdallinv" onclick="select_allinv()">
      </th>
      <th style="vertical-align: middle">
      tc<br><input type="checkbox" name="alltc" id="alltc" class="chkdalltc" onclick="select_alltc()">
    </th>
<th style="vertical-align: middle">
    pack_list<br>&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="allpack" id="allpack" class="chkdallpack" onclick="select_allpack()">
  </th>
<th style="vertical-align: middle">
  envp<br>&nbsp;&nbsp;&nbsp;<input type="checkbox" name="allenve" id="allenve" class="chkdallenve" onclick="select_allenve()">
        </th>
<th style="vertical-align: middle">
  transporter_list<br>&nbsp;&nbsp;&nbsp;<input type="checkbox" name="alltrans" id="alltrans" class="chkdalltrans" onclick="select_alltrans()">
        </th>
          </tr>
    </thead>
      </nav>
    <tbody>
<?php
if($eflag == 0)
{
  ?>
  @php
  //print_r($eway_datas);
  @endphp
  <?php
  if(sizeof($eway_datas) == 0)
  {
    echo "<tr>
      <td style='vertical-align: middle' align='center' colspan='16'>
        <font color='red'><b><h3>DATA NOT FOUND</h3></b>
        </font>
      </td>
    </tr>";
  }

  ?>

  @foreach($eway_datas as $final_data)

    <tr>
      <td style="vertical-align: middle" align="center">
          <a class="btn btn-primary btn-sm"
             href="{{url('invoice/list/update/'.$final_data->inv_no)}}">
            {{ $final_data->inv_no  }} </a>
          </td>
        <td style="vertical-align: middle" align="center">{{date('d-m-Y',strtotime($final_data->date))}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->party_name}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->compo}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->size}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->final_qty}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->rate}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->lr}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->transport}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->total_bundle}}</td>
        <td style="vertical-align: middle" align="center">{{$final_data->post_status}}</td>
        <td><input type='checkbox' name='textall[]'readonly id="{{$final_data->inv_no}}"  class='textall' value="{{$final_data->inv_no}}" onclick="select_alltext(this)" ></td>
        <td><input type='checkbox' name='textallinv[]' readonly id="{{$final_data->inv_no}}"   class='textallinv'   value="{{$final_data->inv_no}}"  ></td>
        <td><input type='checkbox' name='textalltc[]' readonly id="{{$final_data->inv_no}}"  class='textalltc'    value="{{$final_data->inv_no}}"  ></td>
        <td><input type='checkbox' name='textallpack[]' readonly id="{{$final_data->inv_no}}" class='textallpack' value="{{$final_data->inv_no}}"  ></td>
        <td><input type='checkbox' name='textallenve[]' readonly id="{{$final_data->inv_no}}" class='textallenve' value="{{$final_data->inv_no}}"  ></td>
        <td><input type='checkbox' name='textalltrans[]' readonly id=trans class='textalltrans' value="{{$final_data->inv_no}}"></td>
    	  </tr>

    @endforeach
<?php
}
else
{
?>
@if(empty($eway_datas))
<tr>
  <td style="vertical-align: middle" align="center" colspan="16">
    <font color='red'><b><h3>DATA NOT FOUND</h3></b>
    </font>
  </td>
</tr>
@endif
@foreach($eway_datas as $eway_data)
@foreach($eway_data as $final_data)

  <tr>
    <td style="vertical-align: middle" align="center">
        <a class="btn btn-primary btn-sm"
           href="{{url('invoice/list/update/'.$final_data->inv_no)}}">
          {{ $final_data->inv_no  }} </a>
        </td>
      <td style="vertical-align: middle" align="center">{{date('d-m-Y',strtotime($final_data->date))}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->party_name}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->compo}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->size}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->final_qty}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->rate}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->lr}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->transport}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->total_bundle}}</td>
      <td style="vertical-align: middle" align="center">{{$final_data->post_status}}</td>
      <td><input type='checkbox' name='textall[]'readonly id='textall[]'   class='textall' value="{{$final_data->inv_no}}" onclick="select_alltext(this)" ></td>
      <td><input type='checkbox' name='textallinv[]' readonly id='textallinv[]'   class='textallinv'   value="{{$final_data->inv_no}}"  ></td>
      <td><input type='checkbox' name='textalltc[]' readonly id='textalltc[]'  class='textalltc'    value="{{$final_data->inv_no}}"  ></td>
      <td><input type='checkbox' name='textallpack[]' readonly id='textallpack[]' class='textallpack' value="{{$final_data->inv_no}}"  ></td>
      <td><input type='checkbox' name='textalltrans[]' readonly id='textalltrans[]' class='textalltrans' value="{{$final_data->inv_no}}"></td>
      <td><input type='checkbox' name='textallenve[]' readonly id='textallenve[]' class='textallenve' value="{{$final_data->inv_no}}"  ></td>
  	  </tr>

  @endforeach
  @endforeach
<?php
}
?>
  </tbody>

  </table>

</form>
@endguest
@stop
</div>
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>

@endsection
</div>
<script>
function select_all()
{
  var allinv=document.getElementById('allinv').checked;
  var alltc=document.getElementById('alltc').checked;
  var allpack=document.getElementById('allpack').checked;
  var allenve=document.getElementById('allenve').checked;


  if(allinv)
 {
  $(".textallinv").each(function (){
       $(this).prop("checked", false);
  });
 }
 else
 {
  $(".textallinv").each(function (){
       $(this).prop("checked", true);
  });
 }

  if(alltc)
      {
        $(".textalltc").each(function (){
             $(this).prop("checked", false);
        });
      }
      else
      {
        $(".textalltc").each(function (){
             $(this).prop("checked", true);
        });
      }
      if(allpack)
      {
      $(".textallpack").each(function (){
           $(this).prop("checked", false);
      });
      }
      else
      {
      $(".textallpack").each(function (){
           $(this).prop("checked", true);
      });
      }
      if(allenve)
      {
      $(".textallenve").each(function (){
           $(this).prop("checked", false);
      });
      }
      else
      {
      $(".textallenve").each(function (){
           $(this).prop("checked", true);
      });
      }
   if ($("#all").is(':checked'))
   {

        $(".chkdallinv").each(function ()
        {
           $(this).prop("checked", true);

        });

        $(".chkdalltc").each(function ()
        {
            $(this).prop("checked", true);
        });
        $(".chkdallpack").each(function ()
        {
             $(this).prop("checked", true);
        });
         $(".chkdallenve").each(function (){
              $(this).prop("checked", true);
         });

         $(".textall").each(function ()
         {
                   $(this).prop("checked", true);
         });
   }
   else
   {
      $(".chkdalltc").each(function (){
           $(this).prop("checked", false);
      });
      $(".chkdallpack").each(function (){
           $(this).prop("checked", false);
      });
      $(".chkdallenve").each(function (){
         $(this).prop("checked", false);
         });
     $(".chkdallinv").each(function (){
          $(this).prop("checked", false);
     });
     $(".textall").each(function ()
     {
               $(this).prop("checked", false);
     });
    }

    // set all checked checkbox count

    $("#select_count").html($("input.chkdallinv:checked").length+" Selected");
    $("#select_count").html($("input.chkdalltc:checked").length+" Selected");
    $("#select_count").html($("input.chkdallpack:checked").length+" Selected");
    $("#select_count").html($("input.chkdallenve:checked").length+" Selected");
}
</script>

<script>

function select_allinv()
{
  if ($("#allinv").is(':checked'))
  {
      $(".textallinv").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textallinv").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textallinv:checked").length+" Selected");
}
</script>
<script>

function select_alltc()
{
  if ($("#alltc").is(':checked'))
  {
      $(".textalltc").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textalltc").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textalltc:checked").length+" Selected");
}
</script>
<script>

function select_allpack()
{
  if ($("#allpack").is(':checked'))
  {
      $(".textallpack").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textallpack").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textallpack:checked").length+" Selected");
}
</script>

<script>

function select_alltrans()
{
  if ($("#alltrans").is(':checked'))
  {
      $(".textalltrans").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textalltrans").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textalltrans:checked").length+" Selected");
}
</script>

<script>

function select_allenve()
{
  if ($("#allenve").is(':checked'))
  {
      $(".textallenve").each(function (){
           $(this).prop("checked", true);
      });
  }
  else
 {
     $(".textallenve").each(function (){
          $(this).prop("checked", false);
     });
  }

    $("#select_count").html($("input.textallenve:checked").length+" Selected");
}
</script>
<script>

function select_alltext(x)
{
    var inv_no  = x.value;
    if(x.checked == false)
    {
      $('input:checkbox[id="' + inv_no + '"]').prop('checked',false);
    }
    else
    {
      $('input:checkbox[id="' + inv_no + '"]').prop('checked',true);
    }


}
</script>
