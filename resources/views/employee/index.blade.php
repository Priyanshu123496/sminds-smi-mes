@extends ('layouts.dashboard')
@section('section')

<form method="post" action="{{action('EmployeeMasterController@index')}}"  class="form" style='min-height:1500px'>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5%'><b>Employee</b></font></center>

<div class="userflex-container">
     <div>
          <a onclick="printDiv();"  class="btn btn-primary" >Print</a>
    </div>

    <div>
        <a href="#modalForm" data-toggle="modal" data-href="{{url('employee/create')}}"
           class="btn btn-primary">Add New Employee</a>
    </div>
    <div>
    <input type="submit" id="submit" name='submit' class="btn btn-primary display" style="color: white" value='Display'>
    </div>

    <div>
          <a href="{{url('employee')}}" class="btn btn-primary">Clear Selection</a>
    </div>
</div> 

<div class="container-fluid table-responsive" style="padding:0;border:0px;clear:both;line-height:14px;margin-top:2%"  align="center" >
      <table class="table-condensed table-bordered table-responsive" style='border:1px solid #ddd;word-wrap:break-word;' >
        <thead>
        <tr>
           
            <th style="vertical-align: top;width:40%">
                  Employee Name 
              </th>
              <th style="vertical-align: top;width:40%">
                  Role 
              </th>
              <th style="vertical-align: top;width:20%"></th>
            
        </tr>
        </thead>    
        <tbody>
        <tr>
            <td>
            <input onfocus="this.select();" onfocusout='tab();' class="form-control" list="searchempname" name="searchempname" id="party_name1" value="<?php echo $empname;?>" style="width:190px;">
			              <datalist id="searchempname" name="searchempname">

                    <option value="<?php echo $empname?>"><?php echo $empname?></option>
                    <?php
                    foreach ($employees_search_data as $key => $value)
                        {
                        echo "<option value='".$employees_search_data[$key]->emp_name."' >".$employees_search_data[$key]->emp_name."</option>";
                        }
                    ?>
                    </datalist>
            </td>
            <td>
            <input onfocus="this.select();" onfocusout='tab();' class="form-control" list="searchemprole" name="searchemprole" id="searchemprole1" value="<?php echo $emplrole;?>" style="width:190px;">
			              <datalist id="searchemprole" name="searchemprole">

                    <option value="<?php echo $emplrole;?>"><?php echo $emplrole;?></option>
                    <?php
                    foreach ($employees_role_data as $key => $value)
                        {
                        echo "<option value='".$employees_role_data[$key]->role."' >".$employees_role_data[$key]->role."</option>";
                        }
                    ?>
                    </datalist>
            </td>
            <td></td>
        </tr> 
        @foreach($employees_data as $employee)
        <tr>
            <td style="vertical-align: middle">{{ $employee->emp_name }}</td>
            <td style="vertical-align: middle">{{ $employee->emp_role }}</td>
            <td style="vertical-align: middle" align="center">
                    <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"
                       data-href="{{url('employee/update/'.$employee->id)}}">
                       <i class="fa fa-pencil"></i></a>
                    <input type="hidden" name="_method" value="delete"/>
                    <a class="btn btn-danger" title="Delete" data-toggle="modal"
                       href="#modalDelete"
                       data-id="{{$employee->id}}"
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
     <ul class="pagination justify-content-start">
            {{$employees_data->appends(request()->except('page'))->render()}}
     </ul>
</nav>  

<div id="DivIdToPrint" class="details" style="display:none" >
    <table border='1' id='test'  style='width:100%' cellpadding='3' cellspacing='0'>
      <thead>
      <tr>
        <td>Employee Name</td>
        <td>Role</td>
      </tr>
      </thead>
      <tbody>
      @foreach($employees_search_data as $data)
            <tr>

                <td style="vertical-align: middle">{{ $data->emp_name }}</td>
                <td style="vertical-align: middle">{{ $data->emp_role }}</td>
              

            </tr>
        @endforeach
      </tbody>
    </table>
</div>        
         


</form>

<script>
function printDiv()
{

  var divToPrint=document.getElementById('DivIdToPrint');

  var newWin=window.open('','Print-Window');

  newWin.document.open();

  newWin.document.write('<html><head><title>Employees List</title></head><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');

  newWin.document.close();

  setTimeout(function(){newWin.close();},10);

}
</script>

@stop