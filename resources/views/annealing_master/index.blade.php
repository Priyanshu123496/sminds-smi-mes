@extends ('layouts.dashboard')
@section('section')

<form method="post" action="{{action('AnnealingController@annealing_master')}}"  class="form" enctype='multipart/form-data'> 
 
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

  
  <center><h1 style="font-size: 2.5rem">Annealing Type</h1></center><br>
  
  <div class="userflex-container">
      <div>
      <a href="#modalForm" data-toggle="modal" data-href="{{url('annealing_master/annealing_master_create')}}"
             class="btn btn-primary">Create New Annealing Type</a>
      </div>
  
    
      <div>
      <input type='submit' name='submit' id='submit' class="btn btn-success" value='Display'>
      </div>
  
  
      <div>
      <a href="{{url('annealing_master')}}" class="btn btn-primary">Clear Selection</a>
      </div>
  </div> 

  <br><br>
  <div class="container-fluid table-responsive" style="padding:0;border:0px;clear:both;line-height:14px"   align="center" >
        <table class="table-condensed table-bordered table-responsive" style='border:1px solid #ddd;word-wrap:break-word;' >
        <thead>
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: top;">
                 Annealing Type
              </th>
            <th style="vertical-align: top;">
                 Profile Id       
            </th>
            <th style="vertical-align: top;">

            </th>
        </tr>
        <tr>
            <td>

            <input onfocus="this.select();" onfocusout='tab();' list='search_type' id="search_type1"  class="form-control input-sm" name="search_type"  style="height:70%;width:95%">
              <datalist id='search_type' name='search_type'>

                <?php

                  foreach ($annealing_types as $key => $value)
                  {
                    echo "<option value='".$annealing_types[$key]->annealing_type."' >".$annealing_types[$key]->annealing_type."</option>";
                  }

                  ?>
                </datalist>
            </td>
            <td>
            <input onfocus="this.select();" onfocusout='tab();' list='profile_id' id="profile_id1"  class="form-control input-sm" name="profile_id"  style="height:70%;width:95%">
              <datalist id='profile_id' name='profile_id'>

                <?php

                  foreach ($profiles as $key => $value)
                  {
                    echo "<option value='".$profiles[$key]->profile_id."' >".$profiles[$key]->profile_id."</option>";
                  }

                  ?>
                </datalist>
            </td>
            <td></td>
        </tr>   
        </thead> 
        <tbody>
        <?php 
            if(count($annealing_types) > 0)
            {
                foreach($annealing_types as $akey => $avalue)
                {?>
                    <tr>
                        <td>{{ $annealing_types[$akey]->annealing_type }}</td>
                        <td>{{ $annealing_types[$akey]->profile_id }}</td>
                        <td>
                                <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"
                                  data-href="{{url('annealing_master/annealing_master_update/'.$annealing_types[$akey]->id)}}">
                                  <i class="fa fa-pencil"></i></a>
                                <input type="hidden" name="_method" value="delete"/>
                                <a class="btn btn-danger" title="Delete" data-toggle="modal"
                                  href="#modalDelete"
                                  data-id="{{$annealing_types[$akey]->id}}"
                                  data-token="{{csrf_token()}}">
                                  <i class="fa fa-trash-o"></i>
                                </a>
                        </td>
                    </tr>
            <?php }
            }
            else
            {
              ?>
              <tr>
                <td colspan='3'  style='text-align:center;color:red'>No Records Found!</td>
              </tr>
              <?php
            }  
        ?> 
       
       

        </tbody>      
        </table>    
        </div>
  </form> 
    <nav>
         <ul class="pagination justify-content-start">         
             {{$annealing_types->appends(request()->except('page'))->render()}}
         </ul>
     </nav>
   
     @stop
     @section('js')
         <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
         <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
     @endsection
