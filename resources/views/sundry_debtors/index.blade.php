@extends ('layouts.dashboard')
<!-- display list of all sundry debtors -->
<style>

table.scroll {
    width: 100%; /* 140px * 5 column + 16px scrollbar width */
    border-spacing: 0;
    table-layout: relative;
}

table.scroll tbody,
table.scroll thead tr { display: block; }

table.scroll tbody {
    height: 400px;
    overflow-y: scroll;

}

table.scroll tbody td,
table.scroll thead th {
    width: 1000px;
    border-right: 1px solid black;
    word-wrap:break-word;
}


table.scroll thead th:last-child {
    width: 156px; /* 140px + 16px scrollbar width */
}

thead tr th {
    height: 30px;
    line-height: 30px;
    /*text-align: left;*/
}
@media only screen and (min-width: 600px) {
  table.scroll {
      width: 100%; /* 140px * 5 column + 16px scrollbar width */
      border-spacing: 0;
      table-layout: relative;
  }

  table.scroll tbody,
  table.scroll thead tr { display: block; }

  table.scroll tbody {
      height: 400px;
      overflow-y: scroll;
      overflow-x: scroll;
  }
  table.scroll tbody td,
  table.scroll thead th {
      width: 100px;
      border-right: 1px solid black;
      word-wrap:break-word;
  }
}



tbody td:last-child, thead th:last-child {
    border-right: none !important;
}
</style>
@section('section')
<form method="post" action="{{action('Sundry_DebtorController@index')}}" class="form">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
error_reporting(0);
?>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="float-right" style="position:relative">
    <a onclick="printDiv();"
       class="btn btn-primary" style="color: white;">Print</a>
       <a href="{{url('sundry_debtor')}}"
          class="btn btn-primary">Clear Selection</a>
        <a href="#modalForm" data-toggle="modal" data-href="{{url('sundry_debtor/create')}}"
           class="btn btn-primary">Create New Party</a>
           <input type="submit" id="submit" name='submit' class="btn btn-primary display" style="color: white" value='Display'>
          <!--<a href="#modalForm" data-toggle="modal" data-href="{{url('sundry_debtor/import')}}"
           class="btn btn-primary">Import From Excel</a>
-->          </div>

    <hr/>


      <table class="table table-bordered">
          <thead>
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle;width:1160px;">
                  Party Name
              </th>

            <th style="vertical-align: middle;width:1600px">
                    Email Id
              </th>
            <th style="vertical-align: middle;width:730px">
                  Mobile
                </th>
          <th style="vertical-align: middle;width:620px">
                    GST Number
                </th>
            <th style="vertical-align: middle;width:470px">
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
                    <a class="btn btn-primary btn-sm" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('sundry_debtor/update/'.$sundry_debtor->id)}}">
                        Edit</a>
                    @if( Auth::user()->type != 'user' )
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger btn-sm" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$sundry_debtor->id}}"
                       data-token="{{csrf_token()}}">
                        Delete
                    </a>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>
    <nav>
        <ul class="pagination justify-content-end">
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
