@extends ('layouts.dashboard')
@section('section')
  <!-- For display composition records -->
   
<form method="post" action="{{action('compositionController@index')}}"  class="form" enctype='multipart/form-data'> 
 
 <input type="hidden"  name="_token" value="{{ csrf_token() }}">

  <center><h1 style="font-size: 2.5rem">Composition List</h1></center><br>

  <div class="userflex-container">
    <div>
        <a href="#modalForm" data-toggle="modal" data-href="{{url('composition/create')}}"
           class="btn btn-primary">Add New Composition</a>
    </div>

    <div>
      <input type='submit' name='submit' id='submit' class="btn btn-success" value='Display'>
      </div>
  
  
      <div>
      <a href="{{url('composition')}}" class="btn btn-primary">Clear Selection</a>
      </div>
  </div>  


    <div class="container-fluid table-responsive" style="padding:0;border:0px;clear:both;line-height:14px" align="center"  align="center" >
      <table class="table-condensed table-bordered table-responsive" style='border:1px solid #ddd;word-wrap:break-word;' >
        <thead>
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: top;width:120px">
                  Composition
              </th>
            <th style="vertical-align: top;width:70px">
                  <center>Cu Range</center>
                  </th>
            <th style="vertical-align: top;width:70px">
                  <center>Zn Range</center>
                </th>
            <th style="vertical-align: top;width:70px">
                <center>Sn Range</center>
                  </th>
            <th style="vertical-align: top;width:70px">
                <center>Pb Range</center>
                  </th>
            <th style="vertical-align: top;width:70px">
                  <center>Ni Range</center>
                  </th>
            <th style="vertical-align: top;width:70px">
                  <center>Fe Range</center>
              </th>
            <th style="vertical-align: top;width:70px">
                <center>P copper<br> Range</center>
              </th>
            <th style="vertical-align: top;width:70px">
                <center>Al Range</center>
                </th>
            <th style="vertical-align: top;width:70px">
                <center>Mn Range</center>
                </th>
            <th style="vertical-align: top;width:70px">
                <center>Bi<br>Range</center>
                </th>
            <th style="vertical-align: top;width:70px">
                  <center>Si Range</center>
              </th>
            <th style="vertical-align: top;width:70px">
                  <center>As Range</center>
                </th>
            <th style="vertical-align: top;width:70px">
                <center>S Range</center>
                  </th>
            <th style="vertical-align: top;width:70px">
                <center>Density</center>
                  </th>
            <th  style="vertical-align: top;width:90px">Action</th>
        </tr>
        </thead>
        <tbody>
          <tr>
            <td>
            <input class="form-control" list="searchcompo" name="searchcompo" onchange='compovalidation();' id="searchcompo1" value='{{$sizemm}}' />
              <datalist id='searchcompo' name='searchcompo' >
              @foreach($search_compositions as $composition)
              <option value='{{$final_val->size_mm}}'>{{$composition->compo_name}}</option>           
              @endforeach
              </datalist>

                      <!-- <input class="form-control" id="searchcompo"
                             value="{{ request()->session()->get('searchcompo') }}"
                             onkeydown="if (event.keyCode == 13) ajaxLoad('{{url('composition')}}?searchcompo='+this.value)"
                             placeholder="Search" name="searchcompo"
                             type="text" id="searchcompo" onchange="ajaxLoad('{{url('composition')}}?searchcompo='+$('#searchcompo').val())"/> -->

            </td>
            <td colspan="13" style='border-right:1px solid #ddd'>
            </td>
          </tr>
        @php
            $i=1;
        @endphp
        @foreach($compositions as $composition)
            <tr>
                  <td style="vertical-align: middle">{{ $composition->compo_name }}</td>
                <td style="vertical-align: middle;width:70px">{{ $composition->cumin}}-{{$composition->cumax }}</td>
                <td style="vertical-align: middle;width:70px">{{ $composition->znmin }}-{{ $composition->znmax }}</td>
                <td style="vertical-align: middle;width:70px">{{$composition->snmin}}-{{$composition->snmax}}</td>
                <td style="vertical-align: middle;width:70px">{{$composition->pbmin}}-{{$composition->pbmax}}</td>
                <td style="vertical-align: middle;width:70px">{{ $composition->nimin }}-{{$composition->nimax}}</td>
              <td style="vertical-align: middle;width:70px">{{ $composition->femin }}-{{$composition->femax}}</td>
              <td style="vertical-align: middle;width:70px">{{ $composition->pmin }}-{{$composition->pmax}}</td>
              <td style="vertical-align: middle;width:70px">{{$composition->almin }}-{{$composition->almax}}</td>
              <td style="vertical-align: middle;width:70px">{{$composition->mnmin }}-{{$composition->mnmax}}</td>
              <td style="vertical-align: middle;width:70px">{{ $composition->bimin }}-{{$composition->bimax}}</td>
              <td style="vertical-align: middle;width:70px">{{ $composition->simin }}-{{$composition->simax}}</td>
              <td style="vertical-align: middle;width:70px">{{$composition->Arsmin }}-{{$composition->Arsmax}}</td>
              <td style="vertical-align: middle;width:70px">{{$composition->smin }}-{{$composition->smax}}</td>
              <td style="vertical-align: middle;width:70px">{{$composition->density }}</td>



                <td style="vertical-align: middle" align="center">
                    <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('composition/update/'.$composition->id)}}">
                       <i class="fa fa-pencil"></i></a>
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$composition->id}}"
                       data-token="{{csrf_token()}}">
                       <i class="fa fa-trash-o"></i>
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>  
    <nav>
      <!-- pagination code -->
        <ul class="pagination justify-content-start">
            {{$compositions->links('vendor.pagination.bootstrap-4')}}
        </ul>
    </nav>
</form>
    @section('js')
        <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
        <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

    @endsection
<script>
function compovalidation()
{
      var compo = document.getElementById('searchcompo1').value.trim();
      
      var compoarray = <?php echo json_encode($search_compositions);?>;
      
      var compo_flag = 0;

      for(var i=0; i < compoarray.length; i++)
      {
            if(compoarray[i].compo_name == compo)
            {
            compo_flag = 1;
            break;
            }
            else
            {
            compo_flag = 0;
            }
      }

        if(compo_flag == 0 && compo != '')
        {
            alert('Please Select Valid Composition');
            $('#compo1').val('');
            $('#compo1').focus();
        }
}    

</script>
@stop