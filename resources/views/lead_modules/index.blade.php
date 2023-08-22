@extends ('layouts.dashboard')
@section('section')
<style>
  
</style>
  <!-- <form method="post" action="{{action('lead_ModuleController@index')}}" class="form"> -->
  
  <?php
  //error_reporting(0);
  $date = $person = $company = $email = $product = $source = $status = $assignperson = '';
  ?>

<center><h1 style="font-size: 2.5rem">Lead Module</h1></center><br>

<div class="userflex-container">
    <div>
    <a href="#modalForm" data-toggle="modal" data-href="{{url('lead_module/create')}}"
           class="btn btn-primary">Create New Lead</a>
    </div>

    <div>
    <a href="#modalForm" data-toggle="modal" data-href="{{url('sundry_debtor/create')}}"
           class="btn btn-success">Convert Lead</a>
    </div>

    <div>
    <input type='submit' name='submit' id='submit'
                 class="btn btn-success" value='Display'></input>
    </div>


    <div>
    <input type='submit' name='submit' id='submit'
              class="btn btn-primary" value='Clear selection'/>
    </div>

    
    

</div> 
  <input type="hidden"  name="_token" value="{{ csrf_token() }}">
   <!--  <div class="float-right">
        <a href="#modalForm" data-toggle="modal" data-href="{{url('lead_module/create')}}"
           class="btn btn-primary">Create New Lead</a>
        <a href="#modalForm" data-toggle="modal" data-href="{{url('sundry_debtor/create')}}"
           class="btn btn-success">Convert Lead</a>
           <input type='submit' name='submit' id='submit'
              class="btn btn-primary" value='Clear selection'></input>
              <input type='submit' name='submit' id='submit'
                 class="btn btn-success" value='Display'></input>
    </div> -->
<br>
   
    <div class="container-fluid table-responsive" style="padding: 0;border:0px;clear:both;width:100%" align="center" >
      <table class="table table-bordered table-responsive " style='border: 1px solid #ddd;word-wrap: break-word;' >
        <thead>
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
                    Date
                </th>
            <th style="vertical-align: middle">
                    Person Name
                  </th>
            <th style="vertical-align: middle">
                  Company Name
              </th>
            <th style="vertical-align: middle">
                  Mobile Number
                </th>
            <th style="vertical-align: middle">
                    Email
                </th>
            <th style="vertical-align: middle">
                    Address
                </th>
            <th style="vertical-align: middle">
                    Product
                </th>
            <th style="vertical-align: middle">
                    Source
                </th>
            <th style="vertical-align: middle;width:50px">
                  Status
                </th>
            <th style="vertical-align: middle">
                  Assign To
                </th>

            <th width="130px" style="vertical-align: middle">Action</th>
        </tr>
        </thead>
        <tbody>
          <tr>
            <td>
<?php
$year=date('Y');
 ?>
                      <input class="form-control input-sm" id="searchdate" name="searchdate"
                             type="date" value="{{$date}}" style='line-height:15px;padding:0px;margin-right:0px;font-size:10px'/>

            </td>
            <td>
              <input list='searchpname' name='searchpname' id='search_pname' class="form-control" value='{{$person}}'>
              <datalist name='searchpname' id='searchpname'>
                @foreach($full_lead_modules as $lead_module)
                <option value='{{$lead_module->person_name}}'>{{$lead_module->person_name}}</option>
                @endforeach
              </datalist>
            </td>
            <td>
              <input list='searchcname' name='searchcname' id='search_cname' class="form-control" value='{{$company}}'>
              <datalist name='searchcname' id='searchcname'>
                @foreach($full_lead_modules as $lead_module)
                <option value='{{$lead_module->company_name}}'>{{$lead_module->company_name}}</option>
                @endforeach
              </datalist>
            </td>
            <td>


            </td>
            <td>
              <input list='searchemail' name='searchemail' id='search_email' class="form-control" value='{{$email}}'>
              <datalist name='searchemail' id='searchemail'>
                @foreach($full_lead_modules as $lead_module)
                <option value='{{$lead_module->email_id}}'>{{$lead_module->email_id}}</option>
                @endforeach
              </datalist>
            </td>
            <td>
            </td>
            <td>
              <input list='searchpro' name='searchpro' id='search_pro' class="form-control" value='{{$product}}'>
              <datalist name='searchpro' id='searchpro'>
                @foreach($full_product as $lead_module)
                @if($lead_module->product == 'no')
                <option value='{{$lead_module->otherproduct}}'>{{$lead_module->otherproduct}}</option>
                @else
                <option value='{{$lead_module->product}}'>{{$lead_module->product}}</option>
                @endif
                @endforeach
              </datalist>

            </td>
            <td>

              <input list='searchsou' name='searchsou' id='search_source' class="form-control" value='{{$source}}'>
              <datalist name='searchsou' id='searchsou'>
                @foreach($full_source as $lead_module)
                @if($lead_module->source == 'no')
                <option value='{{$lead_module->othersource}}'>{{$lead_module->othersource}}</option>
                @else
                <option value='{{$lead_module->source}}'>{{$lead_module->source}}</option>
                @endif
                @endforeach
              </datalist>

            </td>
            <td>
              <input list='searchsta' name='searchsta' id='search_status' class="form-control" value='{{$status}}'>
              <datalist name='searchsta' id='searchsta'>
                <option value='attempted to contact'>attempted to contact</option>
                <option value='contacted'>contacted</option>
                <option value='junk lead'>junk lead</option>
                <option value='lost lead'>lost lead</option>
                <option value='sample requested'>sample requested</option>
                <option value='new product'>new product</option>
                <option value='pre qualified'>pre qualified</option>
              </datalist>

                </td>
            <td>
              <input list='searchassign' name='searchassign' id='search_assign' class="form-control" value='{{$assignperson}}'>
              <datalist name='searchassign' id='searchassign'>
                <option value='Pinky'>Pinky</option>
                <option value='Komal'>Komal</option>
                <option value='Jagruti'>Jagruti</option>
                <option value='Nagashree Mam'>Nagashree Mam</option>
                <option value='Priyanshu Sir'>Priyanshu Sir</option>
                </datalist>
              </td>
            <td>
            </td>
          </tr>
        @php
            $i=1;
            //print_r($lead_modules);
        @endphp
        @if(sizeof($lead_modules) == 0)
        <tr>
          <td style="vertical-align: middle" colspan="11"><font color='red'><b><center><h3>No Data Found</h3></center></b></font>

          </td>
        </tr>
        @endif
        @foreach($lead_modules as $lead_module)
            <tr>
                <td>{{date('d-M-Y',strtotime($lead_module->Date))}}</td>
                <td>{{ $lead_module->person_name }}</td>
                <td>{{ $lead_module->company_name }}</td>
                <td>{{$lead_module->ph_no}}</td>
                <td align="center">
                    <a class="btn btn-link"  href="#modalForm" data-toggle="modal"
                       data-href="{{url('lead_module/email')}}">
                      {{ $lead_module->email_id }}</a>
                </td>
                <td>{{ $lead_module->address}}</td>
                <td>@if($lead_module->otherproduct != '') {{ $lead_module->otherproduct }} @else {{$lead_module->product}}@endif</td>
                <td> @if($lead_module->othersource != '') {{ $lead_module->othersource }} @else {{$lead_module->source}}@endif</td>
                <td>{{ $lead_module->status }}</td>
                <td>{{$lead_module->assign}}</td>

                <td align="center">
                    <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('lead_module/update/'.$lead_module->id)}}">
                       <i class="fa fa-pencil"></i></a>
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$lead_module->id}}"
                       data-token="{{csrf_token()}}">
                       <i class="fa fa-trash-o"></i>
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
     
    </table>
    </div>
  <!-- </form> -->
    <nav>
         <ul class="pagination justify-content-start">
           <!--$users->appends(request()->except('page'))->render()-->
             {{$lead_modules->appends(request()->except('page'))->render()}}
         </ul>
     </nav>
   
     @stop
     @section('js')
         <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
         <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
     @endsection
