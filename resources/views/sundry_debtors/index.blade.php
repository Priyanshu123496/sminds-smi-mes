@extends ('layouts.dashboard')
<!-- display list of all sundry debtors -->

@section('section')
<form method="post" action="{{action('Sundry_DebtorController@index')}}" class="form">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
error_reporting(0);
?>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size: 2.5rem">Contact</h1></center><br>

<div class="userflex-container">
    <div>
          <a onclick="printDiv();"  class="btn btn-primary" >Print</a>
    </div>

   

    <div>
    <a href="#modalForm" data-toggle="modal" data-href="{{url('sundry_debtor/create')}}"
           class="btn btn-primary">Create New Party</a>
    </div>

    <div>
    <input type="submit" id="submit" name='submit' class="btn btn-primary display" style="color: white" value='Display'>
    </div>

    <div>
          <a href="{{url('sundry_debtor')}}" class="btn btn-primary">Clear Selection</a>
    </div>
    
</div>  

    <hr/>


    <div class="container-fluid table-responsive" style="padding: 0;border:0px;overflow-x:scroll;clear:both;" align="center" >
      <table class="table table-bordered table-responsive" style='border:1px solid #ddd;' >
        <thead>
          
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle;width:120px;">
                  Party Name
              </th>

            <th style="vertical-align: middle;width:150px">
                    Email Id
              </th>
            <th style="vertical-align: middle;width:120px">
                  Mobile
                </th>
          <th style="vertical-align: middle;width:120px">
                    GST Number
                </th>
            <th style="vertical-align: middle;width:120px">
                  Action
              </th>

          </nav>
        </thead>
        <tbody>
          <tr style="height:50px">
            <td>
              <input onfocus="this.select();" onfocusout='tab();' class="form-control" list="searchpname" name="searchpname" id="party_name1" value="<?php echo $pname?>" style="width:190px;">
			              <datalist id="searchpname" name="searchpname">

                    <option value="<?php echo $pname?>"><?php echo $pname?></option>
                    <?php
                    foreach ($sundry_debtor_data as $key => $value)
                    {
                      echo "<option value='".$sundry_debtor_data[$key]->party_name."' >".$sundry_debtor_data[$key]->party_name."</option>";
                    }
                    ?>
                    </datalist>
            </td>
            <td>
              <input onfocus="this.select();" onfocusout='tab();' list="searchemail" class="form-control" name="searchemail" id="party_email1" value="<?php echo $email?>" style="width:250px;;">
                    <datalist id="searchemail" name="searchemail">

                      <option value="<?php echo $email?>"><?php echo $email?></option>
                      <?php
                      foreach ($sundry_debtor_data as $key => $value)
                      {
                      echo "<option value='".$sundry_debtor_data[$key]->email_id."' >".$sundry_debtor_data[$key]->email_id."</option>";
                      }
                      ?>
                      </datalist>
            </td>
            <td>
              <input onfocus="this.select();" onfocusout='tab();' list="searchmobile" class="form-control" name="searchmobile" id="party_mobile1" value="<?php echo $mobile?>" style="width:130px;;">
              <datalist id="searchmobile" name="searchmobile">

                    <option value="<?php echo $mobile?>"><?php echo $mobile?></option>
                    <?php
                    foreach ($sundry_debtor_data as $key => $value)
                    {
                    echo "<option value='".$sundry_debtor_data[$key]->Mobile."' >".$sundry_debtor_data[$key]->Mobile."</option>";
                    }
                    ?>
                    </datalist>
                  </td>

            <td>
                  <input onfocus="this.select();" onfocusout='tab();' list="searchgst" class="form-control" name="searchgst" id="party_gst1" value="<?php echo $gst?>" style="width:130px;;">
                  <datalist id="searchgst" name="searchgst">

                  <option value="<?php echo $gst?>"><?php echo $gst?></option>
                  <?php
                  foreach ($sundry_debtor_data as $key => $value)
                  {
                  echo "<option value='".$sundry_debtor_data[$key]->GST."' >".$sundry_debtor_data[$key]->GST."</option>";
                  }
                  ?>
                  </datalist>
            </td>
            <td>
            </td>
          </tr>
            @php
          if(empty($sundry_debtors[0]))
          {
            @endphp
            <td style="vertical-align: middle" align="center" colspan="6">

                  <h2><font color='RED'><b>No Data Found</b></font></h2>
                </td>
            @php
          }
      @endphp
        @foreach($sundry_debtors as $sundry_debtor)
            <tr>

                <td style="vertical-align: middle;width:225px">{{ $sundry_debtor->party_name }}</td>
                <td style="vertical-align: middle;width:295px">{{ $sundry_debtor->email_id }}</td>
                <td style="vertical-align: middle;width:163px">{{$sundry_debtor->Mobile}}</td>
                  <td style="vertical-align: middle;width:160px">{{$sundry_debtor->GST}}</td>

                <td style="vertical-align: middle;width:95px" align="center">
                    <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('sundry_debtor/update/'.$sundry_debtor->id)}}">
                       <i class="fa fa-pencil"></i>
                      </a>
                    @if( Auth::user()->type != 'user' )
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$sundry_debtor->id}}"
                       data-token="{{csrf_token()}}">
                       <i class="fa fa-trash-o"></i>
                    </a>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>
    </div>
    <nav>
        <ul class="pagination justify-content-start">
          <!--$users->appends(request()->except('page'))->render()-->
            {{$sundry_debtors->appends(request()->except('page'))->render()}}
        </ul>
    </nav>
    <div id="DivIdToPrint" class="details" style="display:none">
    <table border='1' id='test'  style='width:100%'>
      <thead class="bg-dark" style="color: white">
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sundry_debtor?field=party_name&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  Party Name
              </a>
              {{request()->session()->get('field')=='party_name'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sundry_debtor?field=email_id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  Email Id
              </a>
              {{request()->session()->get('field')=='email_id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sundry_debtor?field=Mobile&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                Mobile
              </a>
              {{request()->session()->get('field')=='Mobile'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
          <th style="vertical-align: middle">
              <a href="javascript:ajaxLoad('{{url('sundry_debtor?field=GST&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  GST Number
              </a>
              {{request()->session()->get('field')=='GST'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
          </th>
      </tr>
      </thead>
      <tbody>
        @foreach($sundry_debtorss as $sundry_debtor)
            <tr>

                <td style="vertical-align: middle">{{ $sundry_debtor->party_name }}</td>
                <td style="vertical-align: middle">{{ $sundry_debtor->email_id }}</td>
                <td style="vertical-align: middle">{{$sundry_debtor->Mobile}}</td>
                <td style="vertical-align: middle">{{$sundry_debtor->GST}}</td>

            </tr>
        @endforeach
      </tbody>
    </table>
    </div>

@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>

@endsection
<script>
function printDiv()
{

  var divToPrint=document.getElementById('DivIdToPrint');

  var newWin=window.open('','Print-Window');

  newWin.document.open();

  newWin.document.write('<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

  newWin.document.close();

  setTimeout(function(){newWin.close();},10);

}
</script>
