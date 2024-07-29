@extends ('layouts.dashboard')
@section('section')

<form method="post" action="{{action('AnnealingController@annealing_profileset_master')}}"  class="form" enctype='multipart/form-data'> 
 
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

  
  <center><h1 style="font-size: 2.5rem">Annealing Profiles</h1></center><br>

  <?php //ini_set('memory_limit', '1024M'); print_r($search_annealing_profiles_data); exit;?>
  
  <div class="userflex-container">
      <div>
      <a href="#modalForm" data-toggle="modal" data-href="{{url('annealing_profileset_master/annealing_profileset_master_create')}}"
             class="btn btn-primary">Create New Annealing Profile</a>
      </div>
  
    
      <div>
      <input type='submit' name='submit' id='submit' class="btn btn-success" value='Display'>
      </div>
  
  
      <div>
      <a href="{{url('annealing_profileset_master')}}" class="btn btn-primary">Clear Selection</a>
      </div>
  </div> 

  <br><br>
  <div class="container-fluid table-responsive" style="padding:0;border:0px;clear:both;line-height:14px"   align="center" >
        <table class="table-condensed table-bordered table-responsive" style='border:1px solid #ddd;word-wrap:break-word;' >
        <thead>
        <tr>          
            <th>profile_id</th>
                    <th>p_value</th>

                    <th>Sv1</th>
                    <th>Ramp1</th>
                    <th>Out1</th>

                    <th>Sv2</th>
                    <th>Soak2</th>
                    <th>Out2</th>

                    <th>Sv3</th>
                    <th>Ramp3</th>
                    <th>Out3</th>

                    <th>Sv4</th>
                    <th>Soak4</th>
                    <th>Out4</th>

                    <th>Sv5</th>
                    <th>Ramp5</th>
                    <th>Out5</th>

                    <th>Sv6</th>
                    <th>Soak6</th>
                    <th>Out6</th>

                    <th>Sv7</th>
                    <th>Ramp7</th>
                    <th>Out7</th>

                    <th>Sv8</th>
                    <th>Soak8</th>
                    <th>Out8</th>
                    <th></th>
        </tr>
        <tr>
            <td>
            </td>
            <td>
            <input onfocus="this.select();" onfocusout='tab();' list='profile_id' id="profile_id1"  class="form-control input-sm" name="profile_id"  style="width:100px">
              <datalist id='profile_id' name='profile_id'>

                <?php

                  foreach ($search_annealing_profiles_data as $key => $value)
                  {
                    echo "<option value='".$search_annealing_profiles_data[$key]->profile_id."' >".$search_annealing_profiles_data[$key]->profile_id."</option>";
                  }

                  ?>
                </datalist>
            </td>
            <td></td>
            <td></td>
            <td></td>

            <td></td>
            <td></td>
            <td></td>

            <td></td>
            <td></td>
            <td></td>

            <td></td>
            <td></td>
            <td></td>

            <td></td>
            <td></td>
            <td></td>

            <td></td>
            <td></td>
            <td></td>

            <td></td>
            <td></td>
            <td></td>

            <td></td>
            <td></td>
            <td></td>

            <td></td>


        </tr>   
        </thead> 
        <tbody>
        <?php 
            if(count($annealing_profiles_data) > 0)
            {
                 foreach($annealing_profiles_data AS $key => $value)   {  ?>
                     
                    <tr>
                    
                     <td>{{ $annealing_profiles_data[$key]->profile_id }}</td>
                     <td>{{ $annealing_profiles_data[$key]->p_value}}</td>

                     <td>{{ $annealing_profiles_data[$key]->Sv1 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Ramp1 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Out1 }}</td>

                     <td>{{ $annealing_profiles_data[$key]->Sv2 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Soak2 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Out2 }}</td>

                     <td>{{ $annealing_profiles_data[$key]->Sv3 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Ramp3 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Out3 }}</td>

                     <td>{{ $annealing_profiles_data[$key]->Sv4 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Soak4}}</td>
                     <td>{{ $annealing_profiles_data[$key]->Out4 }}</td>

                     <td>{{ $annealing_profiles_data[$key]->Sv5 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Ramp5 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Out5 }}</td>

                     <td>{{ $annealing_profiles_data[$key]->Sv6 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Soak6 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Out6 }}</td>

                     <td>{{ $annealing_profiles_data[$key]->Sv7 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Ramp7 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Out7 }}</td>

                     <td>{{ $annealing_profiles_data[$key]->Sv8 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Soak8 }}</td>
                     <td>{{ $annealing_profiles_data[$key]->Out8 }}</td>

                     <td>
                     <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"
                                  data-href="{{url('annealing_profileset_master/annealing_profileset_master_update/'.$annealing_profiles_data[$key]->profile_id)}}">
                                  <i class="fa fa-pencil"></i></a>
                                <input type="hidden" name="_method" value="delete"/>

                                <a class="btn btn-danger" title="Delete" data-toggle="modal"
                                  href="#modalDelete"
                                  data-id="{{$annealing_profiles_data[$key]->profile_id}}"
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
                <td colspan='26'  style='text-align:center;color:red'>No Records Found!</td>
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
             {{$annealing_profiles_data->appends(request()->except('page'))->render()}}
         </ul>
     </nav>
   
     @stop
     @section('js')
         <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
         <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
     @endsection
