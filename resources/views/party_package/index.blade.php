  @guest
  @else
  @extends('layouts.dashboard')
  @section('section')
  <form method="post" action="{{action('party_packageController@index')}}"  class="form">

  <input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">
--><div class="float-right">
        <a href="#modalForm" data-toggle="modal" data-href="{{url('party_package/create')}}"
           class="btn btn-primary">Add New Party Package </a>
  <!--  </div>
    <div class="float-right">

    -->  <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Display'>
<!--
    </div>
    <div class="float-left">

    -->    <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Clear Selection'>

    </div>
    <center><h1 style="font-size: 2.5rem">Party wise Package List</h1></center>
    <hr/>
<table class="table table-bordered bg-light" id='demo' style="width:100%">

        <thead class="bg-dark">
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
                    Party Name
                </th>
            <th style="vertical-align: middle">
                    package
                </th>

            <th width="130px" style="vertical-align: middle">Action</th>
        </tr>
        </thead>
          </nav>
        <tbody>
          <tr>
<?php
error_reporting(0);
 ?>
            <td><input class="form-control" id="searchname" placeholder="Search" name="searchname" type="text" id="searchname" value="<?php echo $pname ; ?>"/></td>
            <td><select id="searchpackage"  class="form-control" name="searchpackage">

                  @if($package != '')
                  <option value='{{$package}}'>{{$package}}</option>
                  <option value=''>select Package</option>
                  @else
                  <option value=''>select Package</option>
                  @endif
                  <option value='Basic'>Basic</option>
                  <option value='Advance'>Advance</option>
                  <option value='Super Advance'>Super Advance</option>
              </select></td>

          </tr>
        @php
            $i=1;
        @endphp

        @foreach($party_packages as $party_package_data)
            <tr>

                <td style="vertical-align: middle">{{ $party_package_data->party_name }}</td>
                <td style="vertical-align: middle">{{ $party_package_data->package }}</td>

                <td style="vertical-align: middle" align="center">
                    <a class="btn btn-primary btn-sm" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('party_package/update/'.$party_package_data->id)}}">
                        Edit</a>
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger btn-sm" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$party_package_data->id}}"
                       data-token="{{csrf_token()}}">
                        Delete
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

@endguest
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
</div>
