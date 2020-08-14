@extends ('layouts.dashboard')
@section('section')
<center>
  <!--<h3><b>Dispatch Detail</b></h3>-->
</center>
<form method="post" action="{{action('Auth\RegisterController@index')}}" class="form">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
error_reporting(0);
?>
<input type="hidden"  name="_token" value="{{ csrf_token() }}"><input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="float-right">

    <a href="#modalForm" data-toggle="modal" data-href="{{url('user/create')}}"
       class="btn btn-primary">Create New User</a>
       <input type="submit" id="submit" name='submit' class="btn btn-primary display" style="color: white" value='Display'>
       <a href="{{url('/user')}}"><input type="button" id="login-button" class="btn btn-primary" style="color: white" value="Clear Selection"></a>
</div>
<hr/>
    <table class="table table-bordered bg-light">
        <thead class="bg-dark">
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
              User Name
            </th>
            <th style="vertical-align: middle">
              Company Name
            </th>
          <th style="vertical-align: middle">
              Email Id
          </th>
          <th style="vertical-align: middle">
              Type
          </th>
          <th style="vertical-align: middle">
              Action
          </th>
        </tr>
        </thead>
        <tbody>
          <tr style="height:50px">
            <td>
              <input  onfocus="this.select();" onfocusout="tab();" list="searchname" class="form-control" name="searchname" id="price_level1" value="<?php echo $name;?>" style="width:280px;">
                <datalist id="searchname" name="searchname">
                  <?php
                  foreach ($user_data as $key => $value)
                  {
                  echo "<option value='".$user_data[$key]->name."' >".$user_data[$key]->name."</option>";
                  }
                  ?>
          </datalist>
            </td>
            <td>
              <input  onfocus="this.select();" onfocusout="tab();" list="searchcname" class="form-control" name="searchcname" id="searchcom_name1" value="<?php echo $sundry_debtor_data[$cname]->party_name;?>" style="width:280px;">
                <datalist id="searchcname" name="searchcname">
                  <?php
                  foreach ($sundry_debtor_data as $key => $value)
                  {
                    if($sundry_debtor_data[$key]->status != 'delete')
                    {
                      echo "<option value='".$sundry_debtor_data[$key]->party_name."' >".$sundry_debtor_data[$key]->party_name."</option>";
                    }
                  }
                  ?>
          </datalist>
            </td>
            <td>
              <input onfocus="this.select();" onfocusout="tab();" list="searchemail" class="form-control" name="searchemail" id="party_email1" value="<?php echo $email;?>" style="width:230px;">
                <datalist id="searchemail" name="searchemail">
                  <?php
                  foreach ($user_data as $key => $value)
                  {
                  echo "<option value='".$user_data[$key]->email."' >".$user_data[$key]->email."</option>";
                  }
                  ?>
          </datalist>
            </td>

            <td>
              <input onfocus="this.select();" onfocusout="tab();" list="searchtype" class="form-control" name="searchtype" id="usertype1" value="<?php echo $type;?>" style="width:230px;">
                <datalist id="searchtype" name="searchtype">
                  <option value='Admin' >{{Admin}}</option>
                  <option value='Reviewer' >{{Reviewer}}</option>
                  <option value='user' >{{user}}</option>
                  <option value='customer' >{{customer}}</option>
                </datalist>
            </td>
            <td>
            </td>
          </tr>
        @php
            $i=1;
        @endphp
        @php
      if(empty($users[0]))
      {
        @endphp
        <td style="vertical-align: middle" align="center" colspan="5">

              <h2><font color='RED'><b>No Data Found</b></font></h2>
            </td>
        @php
      }
  @endphp
        @foreach($users as $user)
            <tr>

                <td style="vertical-align: middle">{{ $user->name }}</td>
                <td style="vertical-align: middle">{{ $sundry_debtor_data[$user->company_name - 1]->party_name }}</td>
                <td style="vertical-align: middle">{{ $user->email }}</td>
                <td style="vertical-align: middle">{{ $user->type }}</td>
                <td style="vertical-align: middle;width:95px" align="center">
                    <a class="btn btn-primary btn-sm" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('user/update/'.$user->id)}}">
                        Edit</a>
                    @if( Auth::user()->type != 'user' )
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger btn-sm" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$user->id}}"
                       data-token="{{csrf_token()}}">
                        Delete
                    </a>
                    @endif
                </td>
                </td>
            </tr>
        @endforeach
        </tbody>
      </table>
      <nav>
          <ul class="pagination justify-content-end">
              {{$users->appends(request()->except('page'))->render()}}
          </ul>
      </nav>
</div>
</div>
@stop

@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>
@endsection
