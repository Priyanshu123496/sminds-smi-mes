@extends ('layouts.dashboard')
@section('section')
  <!-- For display composition records -->
    <div class="float-right">
        <a href="#modalForm" data-toggle="modal" data-href="{{url('composition/create')}}"
           class="btn btn-primary">Add New Composition</a>
    </div>

    <table class="table table-bordered bg-light">
        <thead class="bg-dark">
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
                  Composition
              </th>
            <th style="vertical-align: middle">
                  <center>Cu<br>Range</center>
                  </th>
            <th style="vertical-align: middle">
                  <center>Zn<br>Range</center>
                </th>
            <th style="vertical-align: middle">
                <center>Sn<br>Range</center>
                  </th>
            <th style="vertical-align: middle">
                <center>Pb<br>Range</center>
                  </th>
            <th style="vertical-align: middle">
                  <center>Ni<br>Range</center>
                  </th>
            <th style="vertical-align: middle">
                  <center>Fe<br>Range</center>
              </th>
            <th style="vertical-align: middle">
                <center>P copper<br> Range</center>
              </th>
            <th style="vertical-align: middle">
                <center>Al<br>Range</center>
                </th>
            <th style="vertical-align: middle">
                <center>Mn<br>Range</center>
                </th>
            <th style="vertical-align: middle">
                <center>Bi<br>Range</center>
                </th>
            <th style="vertical-align: middle">
                  <center>Si<br>Range</center>
              </th>
            <th style="vertical-align: middle">
                  <center>As<br>Range</center>
                </th>
            <th style="vertical-align: middle">
                <center>S<br>Range</center>
                  </th>
            <th style="vertical-align: middle">
                <center>Density</center>
                  </th>
            <th width="130px" style="vertical-align: middle">Action</th>
        </tr>
        </thead>
        <tbody>
          <tr>
            <td>

                      <input class="form-control" id="searchcompo"
                             value="{{ request()->session()->get('searchcompo') }}"
                             onkeydown="if (event.keyCode == 13) ajaxLoad('{{url('composition')}}?searchcompo='+this.value)"
                             placeholder="Search" name="searchcompo"
                             type="text" id="searchcompo" onchange="ajaxLoad('{{url('composition')}}?searchcompo='+$('#searchcompo').val())"/>

            </td>
            <td colspan="14">
            </td>
          </tr>
        @php
            $i=1;
        @endphp
        @foreach($compositions as $composition)
            <tr>
                  <td style="vertical-align: middle">{{ $composition->compo_name }}</td>
                <td style="vertical-align: middle">{{ $composition->cumin}}-{{$composition->cumax }}</td>
                <td style="vertical-align: middle">{{ $composition->znmin }}-{{ $composition->znmax }}</td>
                <td style="vertical-align: middle">{{$composition->snmin}}-{{$composition->snmax}}</td>
                <td style="vertical-align: middle">{{$composition->pbmin}}-{{$composition->pbmax}}</td>
                <td style="vertical-align: middle">{{ $composition->nimin }}-{{$composition->nimax}}</td>
              <td style="vertical-align: middle">{{ $composition->femin }}-{{$composition->femax}}</td>
              <td style="vertical-align: middle">{{ $composition->pmin }}-{{$composition->pmax}}</td>
              <td style="vertical-align: middle">{{$composition->almin }}-{{$composition->almax}}</td>
              <td style="vertical-align: middle">{{$composition->mnmin }}-{{$composition->mnmax}}</td>
              <td style="vertical-align: middle">{{ $composition->bimin }}-{{$composition->bimax}}</td>
              <td style="vertical-align: middle">{{ $composition->simin }}-{{$composition->simax}}</td>
              <td style="vertical-align: middle">{{$composition->Arsmin }}-{{$composition->Arsmax}}</td>
              <td style="vertical-align: middle">{{$composition->smin }}-{{$composition->smax}}</td>
              <td style="vertical-align: middle">{{$composition->density }}</td>



                <td style="vertical-align: middle" align="center">
                    <a class="btn btn-primary btn-sm" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('composition/update/'.$composition->id)}}">
                        Edit</a>
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger btn-sm" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$composition->id}}"
                       data-token="{{csrf_token()}}">
                        Delete
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <nav>
      <!-- pagination code -->
        <ul class="pagination justify-content-end">
            {{$compositions->links('vendor.pagination.bootstrap-4')}}
        </ul>
    </nav>
    @stop
    @section('js')
        <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
        <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

    @endsection
