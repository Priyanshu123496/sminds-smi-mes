@extends ('layouts.dashboard')
@section('section')

<form method='post' name='myform' id='myform' action="{{action('uts_testController@index')}}" class="form">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<div class="userflex-container">
    <div>

    <a href="#modalForm" data-toggle="modal" data-href="{{url('MasterRecord/create')}}"
       class="btn btn-primary">Add New Record </a>
    </div>   
    <div>
       <input type="submit" id="submit" name='submit' class="btn btn-primary display" style="color: white" value='Display' onclick='saveformmethod();'>
    </div>      
    <div>   
       <a href="{{url('/MasterRecord')}}"><input type="button" id="login-button" class="btn btn-primary"  value="Clear Selection"></a>
     </div> 
</div>


<div class="userflex-container">

<div>
                    <label style='font-weight: normal;font-size: 13px;'>&nbsp; Party Name :&nbsp;</label>
                    <input list="p_name" name="p_name" id='p_name1' value="{{ $name }}"  onfocusout='companyvalidation();' class="form-control input-sm">
                    <datalist id="p_name" name="p_name"  >
                      <?php
                        foreach ($sundry as $key => $value)
                        {
                          echo "<option value='".$value."' >";
                        }
                      ?>
                    </datalist>  

</div>


<div>
      <label style='font-weight: normal;font-size: 13px;'>Composition :&nbsp;</label>
      <input onfocus="this.select();" list="compo" name="compo" id='compo1' onfocusout='compovalidation()' value="{{ $compo_name }}" class="form-control input-sm">
      <datalist id="compo" name="compo">
                    <?php
                      foreach ($compo as $key => $value)
                      {
                        echo "<option value='".$value."' >";
                      }
                    ?>
  		</datalist>

  </div>

  <div>
  <label style='font-weight: normal;font-size: 13px;'>Size :&nbsp;</label>
  <input list="size" onfocus="this.select();" list="size" name="size" size='size1' onfocusout='sizevalidation()'value="{{ $sizedisplay }}" class="form-control input-sm">
  <datalist id="size" name="size">
                    <?php
                      foreach ($sizelist as $key => $value)
                      {
                        $sizemm = htmlspecialchars($sizelist[$key]->size_mm);
                        $sizeth = htmlspecialchars($sizelist[$key]->size_th);
                        echo "<option value='".$sizemm."' >";
                        echo "<option value='".$sizeth."' >";
                        
                      }
                    ?>

                    	</datalist>
  </div>

</div>



<br>

<hr/>
<div class="container-fluid table-responsive" style="padding: 0;border:0px;overflow-x:scroll;clear:both;" align="center" >
      <table class="table table-bordered table-responsive" style='border: 1px solid #ddd;' >
        <thead>
        <tr>
                        <th>Party Name</th>
                        <th>Composition</th>
                        <th>Size</th>
                        <th>Semi Final</th>
                        <th>Min UTS</th>
                        <th>Max UTS</th>
                        <th>Min Elog</th>
                        <th>Max Elog</th>
                        <th>Action</th>

				</tr>
        </thead>
        <tbody>
            <?php

//            error_reporting(0);



                if(empty($mst_rcd_uts[0]))
                {

                  echo "<tr><td colspan='15'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
                }


      								foreach($mst_rcd_uts as $mst)
      								{

          										  echo "<tr class='normalRow'>";
          											echo "<td>".$mst->party_name."</td>";
          											echo "<td><center>".$mst->composition."</center></td>";
										            echo "<td><center>".$mst->size."</center></td>";
          											echo "<td><center>".$mst->semi_final."</center></td>";
          											echo "<td><center>".$mst->min_uts."</center></td>";
          											echo "<td><center>".$mst->max_uts."</center></td>";
          											echo "<td><center>".$mst->min_elog."</center></td>";
                                echo "<td><center>".$mst->max_elog."</center></td>";
                                ?>
                                 <td style="vertical-align: middle" align="center">
                                      <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"  onclick="saveformmethod();"
                                         data-href="{{url('MasterRecord/update/'.$mst->id)}}">
                                         <i class="fa fa-pencil"></i></a>
                                         
                                       
                                      <a class="btn btn-danger" title="Delete" data-toggle="modal" 
                                         href="#modalDelete"
                                         data-id="{{$mst->id}}"
                                         data-token="{{csrf_token()}}">
                                         <i class="fa fa-trash-o"></i>
                                      </a>

                                      
                                  </td>
                                  <?php
      								}//end foreach



            ?>

          </tbody>
       
      </table>
    </div>
      <nav>
          <ul class="pagination justify-content-end">
          {{$mst_rcd_uts->appends(request()->except('page'))->render()}}
          </ul>
      </nav>
      </form>
</div>
</div>
@stop

@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>
@endsection
<script type='text/javascript'>
function saveformmethod()
{
document.getElementById("myform").method = "post";

document.getElementById("_method").disabled =true;
alert(document.getElementById("myform").method);
return false;
}
//===================================================================================
function companyvalidation()
{
  var company = document.getElementById('p_name1').value;
  //alert(company);
  var companyarray = <?php echo$sundry;?>;
  var company_flag = 0;
  for(var i=0; i < companyarray.length; i++)
  {
    if(companyarray[i] == company)
    {
      company_flag = 1;
      break;
    }
    else
    {
      company_flag = 0;
    }

  }
  if(company_flag == 0 && company != '')
  {
    alert('Please Select Valid Party Name');
    $('#p_name1').val('');
    $('#p_name1').focus();
  }
}
</script>
<script type='text/javascript'>
function compovalidation()
{
  var compo = document.getElementById('compo1').value;
  //alert(company);
  var compoarray = <?php echo$compo;?>;
  var compo_flag = 0;
  for(var i=0; i < compoarray.length; i++)
  {
    if(compoarray[i] == compo)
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
<script type='text/javascript'>
function companyvalidation()
{
  var company = document.getElementById('p_name1').value;
  //alert(company);
  var companyarray = <?php echo$sundry;?>;
  var company_flag = 0;
  for(var i=0; i < companyarray.length; i++)
  {
    if(companyarray[i] == company)
    {
      company_flag = 1;
      break;
    }
    else
    {
      company_flag = 0;
    }

  }
  if(company_flag == 0 && company != '')
  {
    alert('Please Select Valid Party Name');
    $('#p_name1').val('');
    $('#p_name1').focus();
  }
}
</script>
