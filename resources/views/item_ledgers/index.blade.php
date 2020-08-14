@extends ('layouts.dashboard')
@section('section')
<!-- listing item ledgers list -->
    <div class="float-right">
        <a href="#modalForm" data-toggle="modal" data-href="{{url('item_ledger/create')}}"
           class="btn btn-primary">Create New Item</a>
    </div>
    <table class="table table-bordered bg-light">
        <thead class="bg-dark">
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
                Product_Id
                  </th>
            <th style="vertical-align: middle">
                  Composition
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

                      <input class="form-control" id="searchpro"
                             value="{{ request()->session()->get('searchpro') }}"
                             onkeydown="if (event.keyCode == 13) ajaxLoad('{{url('item_ledger')}}?searchpro='+this.value)"
                             placeholder="Search" name="searchpro"
                             type="text" id="searchpro" onchange="ajaxLoad('{{url('item_ledger')}}?searchpro='+$('#searchpro').val())"/>

            </td>
            <td>

                      <input class="form-control" id="searchcomposition"
                             value="{{ request()->session()->get('searchcomposition') }}"
                             onkeydown="if (event.keyCode == 13) ajaxLoad('{{url('item_ledger')}}?searchcomposition='+this.value)"
                             placeholder="Search" name="searchcomposition"
                             type="text" id="searchcomposition" onchange="ajaxLoad('{{url('item_ledger')}}?searchcomposition='+$('#searchcomposition').val())"/>

            </td>
            <td>

                      <input class="form-control" id="searchsize_mm"
                             value="{{ request()->session()->get('searchsize_mm') }}"
                             onkeydown="if (event.keyCode == 13) ajaxLoad('{{url('item_ledger')}}?searchsize_mm='+this.value)"
                             placeholder="Search" name="searchsize_mm"
                             type="text" id="searchsize_mm" onchange="ajaxLoad('{{url('item_ledger')}}?searchsize_mm='+$('#searchsize_mm').val())"/>

            </td>
            <td>

                      <input class="form-control" id="searchsize_th"
                             value="{{ request()->session()->get('searchsize_th') }}"
                             onkeydown="if (event.keyCode == 13) ajaxLoad('{{url('item_ledger')}}?searchsize_th='+this.value)"
                             placeholder="Search" name="searchsize_th"
                             type="text" id="searchsize_th" onchange="ajaxLoad('{{url('item_ledger')}}?searchsize_th='+$('#searchsize_th').val())"/>

            </td>
            <td>

                      <input class="form-control" id="searchguage"
                             value="{{ request()->session()->get('searchguage') }}"
                             onkeydown="if (event.keyCode == 13) ajaxLoad('{{url('item_ledger')}}?searchguage='+this.value)"
                             placeholder="Search" name="searchguage"
                             type="text" id="searchguage" onchange="ajaxLoad('{{url('item_ledger')}}?searchguage='+$('#searchguage').val())"/>

            </td>
            <td></td>

          </tr>
        @php
            $i=1;
        @endphp
        @foreach($item_ledgers as $item_ledger)
            <tr>
                  <td style="vertical-align: middle">{{ $item_ledger->pro_id }}</td>
                <td style="vertical-align: middle">{{ $item_ledger->composition }}</td>
                <td style="vertical-align: middle">{{ $item_ledger->size_mm }}</td>
                <td style="vertical-align: middle">{{$item_ledger->size_th}}</td>
                <td style="vertical-align: middle">{{$item_ledger->SWG}}</td>




                <td style="vertical-align: middle" align="center">
                    <a class="btn btn-primary btn-sm" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('item_ledger/update/'.$item_ledger->id)}}">
                        Edit</a>
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger btn-sm" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$item_ledger->id}}"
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
            {{$item_ledgers->links('vendor.pagination.bootstrap-4')}}
        </ul>
    </nav>
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
