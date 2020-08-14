@extends ('layouts.dashboard')
@section('section')
<!-- display list of sizes -->
<form method="post" action="{{action('size_listController@index')}}" class="form">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
error_reporting(0);
?>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

    <div class="float-right">
      <a href="{{url('size_list')}}"
         class="btn btn-primary">Clear Selection</a>
        <a href="#modalForm" data-toggle="modal" data-href="{{url('size_list/create')}}"
           class="btn btn-primary">Create New Size</a>
           <input class="btn btn-success" type='submit' name='submit' id='submit' value='Display'>
    </div>
    <br>
    <table class="table table-bordered bg-light">
        <thead class="bg-dark">
        <tr>
            <th style="vertical-align: middle">
                  Shape
                </th>
            <th style="vertical-align: middle">
                  Size In MM
                  </th>
            <th style="vertical-align: middle">
                Size In TH
                </th>
            <th style="vertical-align: middle">
                  Size In Guage
                </th>

            <th width="130px" style="vertical-align: middle">Action</th>
        </tr>
        </thead>
        <tbody>
          <tr>

            <td>

            <input class="form-control" list = "searchshape" name="searchshape"  id="shape" />
            <datalist id='searchshape' name='searchshape' >
            @foreach($final_shape_lists as $final_val)
            <option value='{{$final_val->shape}}'>{{$final_val->shape}}</option>
            @endforeach
            </datalist>
            </td>
            <td>
              <input class="form-control" list="searchsize_mm" name="searchsize_mm"  id="size_mm" value='{{$sizemm}}' />
              <datalist id='searchsize_mm' name='searchsize_mm' >
              @foreach($final_mm_lists as $final_val)
              <option value='{{$final_val->size_mm}}'>{{$final_val->size_mm}}</option>
              <option value='{{$final_val->size_mmw}}'>{{$final_val->size_mmw}}</option>
              @endforeach
              </datalist>
            </td>
            <td>
              <input class="form-control" list='searchsize_th' name="searchsize_th"  id="size_th"  value='{{$sizeth}}'/>
              <datalist id='searchsize_th' name='searchsize_th' >
              @foreach($final_th_lists as $final_val)
              <option value='{{$final_val->size_th}}'>{{$final_val->size_th}}</option>
                <option value='{{$final_val->size_thw}}'>{{$final_val->size_thw}}</option>
              @endforeach
              </datalist>
             </td>
          <td>

            <input class="form-control" list='searchguage' name="searchguage"  id="SWG" value="{{$sizegauge}}"/>
            <datalist id='searchguage' name='searchguage' >
            @foreach($final_guage_lists as $final_val)
            @if($final_val->SWG != 0)
            <option value='{{$final_val->SWG}}'>{{$final_val->SWG}}</option>
            @elseif($final_val->SWGw != 0)
            <option value='{{$final_val->SWGw}}'>{{$final_val->SWGw}}</option>
            @endif
            @endforeach
            </datalist>
            </td>
            <td>
            </td>
          </tr>
        @php
            $i=1;
        @endphp
        @if(empty($size_lists[0]))
        <tr>
          <td style="vertical-align: middle" colspan="5"><h2><font color='red'><b><center>No Data Found</center><b></font></h2></td>
        </tr>
        @endif
        @foreach($size_lists as $size_list)

            <tr>
                  <td style="vertical-align: middle">{{ $size_list->shape }}</td>
                  @if($size_list->shape == 'Round')
                  <td style="vertical-align: middle">{{ $size_list->size_mm }}</td>
                  @else
                  <td style="vertical-align: middle">{{ $size_list->size_mm }} X {{$size_list->size_mmw}}</td>
                  @endif
                  @if($size_list->shape == 'Round')
                  <td style="vertical-align: middle">{{ $size_list->size_th }}</td>
                  @else
                  <td style="vertical-align: middle">{{ $size_list->size_th }} X {{$size_list->size_thw}}</td>
                  @endif
                  @if($size_list->shape == 'Round')
                  <td style="vertical-align: middle">{{ $size_list->SWG }}</td>
                  @else
                  <td style="vertical-align: middle">{{ $size_list->SWG }} X {{$size_list->SWGw}}</td>
                  @endif

                  <td style="vertical-align: middle" align="center">
                    <a class="btn btn-primary btn-sm" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('size_list/update/'.$size_list->id)}}">
                        Edit</a>
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger btn-sm" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$size_list->id}}"
                       data-token="{{csrf_token()}}">
                        Delete
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <nav>
        <ul class="pagination justify-content-end">
            {{$size_lists->links('vendor.pagination.bootstrap-4')}}
        </ul>
    </nav>
  </form>
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
