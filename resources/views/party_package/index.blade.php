  @guest
  @else
  @extends('layouts.dashboard')
  @section('section')
  <form method="post" action="{{action('party_packageController@index')}}"  class="form">

  <input type="hidden"  name="_token" value="{{ csrf_token() }}">

  <center>
  <font><h1 style="font-size: 2.5rem">Party wise Package List</h1></font><br>
</center>

   <div class="userflex-container">
        <div><a href="#modalForm" data-toggle="modal" data-href="{{url('party_package/create')}}"
           class="btn btn-primary">Add New Party Package </a></div>

         <div><input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Display'></div>  
         <div> <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Clear Selection'></div>
   </div>


   
    <hr/>
    <div class="container-fluid table-responsive" style="padding: 0;border:0px;overflow-x:scroll;clear:both;" align="center" >
      <table class="table table-bordered table-responsive" style='border: 1px solid #ddd;' >

        <thead>
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
                    Party Name
                </th>
            <th style="vertical-align: middle">
                    package
                </th>

            <th  style="vertical-align: middle">Action</th>
        </tr>
        </thead>
         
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
              <td></td>   
          </tr>
        @php
            $i=1;
        @endphp

        @foreach($party_packages as $party_package_data)
            <tr>

                <td style="vertical-align: middle">{{ $party_package_data->party_name }}</td>
                <td style="vertical-align: middle">{{ $party_package_data->package }}</td>

                <td style="vertical-align: middle" align="center">
                    <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('party_package/update/'.$party_package_data->id)}}">
                       <i class="fa fa-pencil"></i></a>
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$party_package_data->id}}"
                       data-token="{{csrf_token()}}">
                       <i class="fa fa-trash-o"></i>
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>
</div>

@endguest
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
</div>
