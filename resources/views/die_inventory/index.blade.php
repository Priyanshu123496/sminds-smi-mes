  @guest

  @else
  @extends('layouts.dashboard')
  @section('section')
  <form method="post" action="{{action('dieController@index')}}"  class="form">
    <input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">
--><div class="float-right">
    <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Display">
  <!--    </div>

    <div class="float-left">
    -->
    <a href='{{url("/die")}}'><input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Clear Selection"></a>
    <!--</div>
    <div class="float-right">-->
    <a href="#modalForm" data-toggle="modal" data-href="{{url('die/create')}}"
           class="btn btn-primary">Add New Die</a>
    </div>
    <center><h1 style="font-size: 2.5rem">Die List</h1></center>

<?php
error_reporting(0);
 ?>
<table class="table table-bordered bg-light">
        <thead class="bg-dark">
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
              shape
            </th>
            <th style="vertical-align: middle">
              die_type
            </th>
            <th style="vertical-align: middle">
              Outer size
            </th>
            <th style="vertical-align: middle">
            diameter / Length(if rectangle)
            </th>
            <th style="vertical-align: middle">
              Breadth (if rectangle)
            </th>
            <th style="vertical-align: middle">
            status
            </th>
            <th width="130px" style="vertical-align: middle">Action</th>
        </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <Select id='searchshape' name='searchshape' class='form-control' placeholder='Search'>
                <option value=''>select shape</option>
                <option value='Round'>Round</option>
                <option value='Rectangle'>Rectangle</option>
                <option value='Square'>Square</option>
                <option value='Cracked'>Cracked</option>
              </select>

            </td>
            <td>
              <Select id='searchdie_type' name='searchdie_type' class='form-control' placeholder='Search'>
                <option value=''>Select Die Type</option>
                <option value='TC_draw'>TC Draw</option>
                <option value='TC_shaving'>TC Shaving</option>
                <option value='D_draw'>Daimond Draw</option>
                <option value='D_shaving'>Daimond Shaving</option>
              </select>

            </td>
            <td>
              <input class="form-control" id="searchoutersize"  placeholder="Search" name="searchoutersize" type="number" step="0.001" value='<?php echo $outersize?>'/>
            </td>
            <td>
              <input class="form-control" id="searchdiameter"  placeholder="Search" name="searchdiameter" type="number" step="0.001" value='<?php echo $diameter?>'/>
            </td>
            <td>
              <input class="form-control" id="searchbreadth"  placeholder="Search" name="searchbreadth" type="number" step="0.001" value='<?php echo $breadth?>'/>
            </td>
            <td>
              <Select id='searchstatus' name='searchstatus' class='form-control' placeholder='Search'>
                <option value=''>select status</option>
                <option value='Inhouse'>Inhouse</option>
                <option value='Rough'>Rough</option>
                <option value='Out of House'>Out of House</option>
              </select>
            </td>
          </tr>
        @php
            $i=1;

        @endphp
        <?php

      if(empty($die_inventory[0]))
      {
        ?>
        <td style='vertical-align: middle' align='center' colspan="6"><font color='red'><h3><b>NO DATA FOUND</b></h3></font></td>";
      <?php
    }
      //
        ?>
        @foreach($die_inventory as $die)
            <tr>

                <td style="vertical-align: middle">{{$die->shape }}</td>
                <td style="vertical-align: middle">{{$die->die_type }}</td>
                <td style="vertical-align: middle">{{$die->outer_size }}</td>
                <td style="vertical-align: middle">{{$die->diameter}}</td>
                <td style="vertical-align: middle">{{$die->breadth}}</td>
                <td style="vertical-align: middle">{{$die->status}}</td>
                <td style="vertical-align: middle" align="center">
                    <a class="btn btn-primary btn-sm" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('die/update/'.$die->id)}}">
                        Edit
                    </a>
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger btn-sm" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$die->id}}"
                       data-token="{{csrf_token()}}">
                        Delete
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
  </form>
    <nav>

    </nav>
@endguest
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>

@endsection
</div>
