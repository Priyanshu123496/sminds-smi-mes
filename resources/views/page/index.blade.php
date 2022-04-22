  @extends('layouts.dashboard')
  @section('section')
 
  <form method="post" action="{{action('pageController@index')}}"  class="form">

  <input type="hidden"  name="_token" value="{{ csrf_token() }}">

  <center><h1 style="font-size: 2.5rem">Page List</h1></center><br>

<div class="userflex-container">
   <div>
   <a href="#modalForm" data-toggle="modal" data-href="{{url('page/create')}}"  class="btn btn-primary">Add New Page </a>
   </div>
   <div>
     <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Display'>
   </div>    
   <div>
   <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Clear Selection'>
   </div> 
    
</div>
    
      
      <div class="tableFixHead"  style="padding: 0;border:0px;clear:both;" align="center"  align="center" >
      <table class="table table-bordered table-responsive" style='border: 1px solid #ddd;' >


        <thead>
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
                    Page Name
                  </th>
            <th style="vertical-align: middle">
              <!--  <a href="javascript:ajaxLoad('{{url('page?field=package_id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
              -->  Basic
                <!--</a>
                {{request()->session()->get('field')=='package_id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            --></th>
            <th style="vertical-align: middle">
                    Advance
              </th>
            <th style="vertical-align: middle">
                    Super Advance
              </th>
            <th width="130px" style="vertical-align: middle">Action</th>
        </tr>
        </thead>
          
        <tbody>
          <tr>
            <?php
            error_reporting(0);
            ?>
            <td><input class="form-control" id="searchname" placeholder="Search" name="searchname" type="text" id="searchname" value="<?php echo $pname ; ?>"/></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>


          </tr>
        @php
            $i=1;
        @endphp

        @foreach($pages as $page_data)
            <tr>

                <td style="vertical-align: middle">{{ $page_data->page_name }}</td>
                <td style="vertical-align: middle">{{ $page_data->Basic }}</td>
                <td style="vertical-align: middle">{{ $page_data->Advance }}</td>
                <td style="vertical-align: middle">{{ $page_data->Super_Advance }}</td>
                <td style="vertical-align: middle" align="center">
                    <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('page/update/'.$page_data->id)}}">
                       <i class="fa fa-pencil"></i></a>
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$page_data->id}}"
                       data-token="{{csrf_token()}}">
                       <i class="fa fa-trash-o"></i>
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>
</div>
</form>
<nav>
        <ul class="pagination justify-content-start">
        {{$pages->appends(request()->except('page'))->render()}}
         <!--  {{$pages->links('vendor.pagination.bootstrap-4')}} -->
        </ul>
    </nav>
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
