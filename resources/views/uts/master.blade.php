
@extends ('layouts.dashboard')
@section('section')
@extends('layouts.header')
@section('content')

<style>
  /******************** flex csss **************************** */

label {
    font-weight: normal;
    font-size: 13px;

}


 </style>

<!-- display uts master record -->
<div class="modal fade" id="modalForm" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content" id="modal_content"></div>
    </div>
</div>

<div class="modal fade" id="modalDelete" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure want to delete?</p>
                <input type="hidden" id="delete_token"/>
                <input type="hidden" id="delete_id"/>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger"
                        onclick="ajaxDelete('{{url('MasterRecord/delete')}}/'+$('#delete_id').val(),$('#delete_token').val())">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
<form method="post" action="{{url('/MasterRecord')}}" name="myform" id='myform' class='form-inline'>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<center>
<font size='5%'><b>Uts Master Record<b></font>
</center>

<div class="userflex-container">

<div>
 <a href="#modalForm" data-toggle="modal" data-href="{{url('MasterRecord/create')}}"  class="btn btn-primary">Add New Record</a>
</div>


<div>
    <input type="submit" id="submit" name='submit' class="btn btn-primary display" style="color: white" value='Display' >
    </div>

    <div>
          <a href="{{url('MasterRecord')}}" class="btn btn-primary">Clear Selection</a>
    </div>

<div>
<?php
error_reporting(0);
?>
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
<br>



<div class="container-fluid table-responsive" style="padding: 0;border:0px;clear:both;" align="center"  align="center" >
      <table class="table table-bordered table-responsive" style='border:1px solid #ddd;word-wrap: break-word;' >
    <thead >


								<tr>
                           <th>Party Name</th>
                        <th>Product</th>
                        <th>Annealing Profile</th>
                        <th>Composition</th>
                        <th>Final Size</th>
                        <th>Semi Size %</th>
                        <th>Semi Final</th>
                        <th>Final Min UTS</th>
                        <th>Final Max UTS</th>
                        <th>Final Min Elog</th>
                        <th>Final Max Elog</th>
			
			<th>Semi Final Min UTS</th>
                        <th>Semi Final Max UTS</th>
                        <th>Semi Final Min Elog</th>
                        <th>Action</th>

									</tr>

								</thead>
								<tbody>
            <?php

            error_reporting(0);



                if(empty($mst_rcd_uts[0]))
                {

                  echo "<tr><td colspan='15'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
                }


      								foreach($mst_rcd_uts as $key=>$value)
      								{

          										  echo "<tr class='normalRow'>";
          											echo "<td>".$mst_rcd_uts[$key]->party_name."</td>";
                                                                                                echo "<td>".$mst_rcd_uts[$key]->product."</td>";
                                                                                                echo "<td>".$mst_rcd_uts[$key]->annealing_profile."</td>";
          											echo "<td><center>".$mst_rcd_uts[$key]->composition."</center></td>";
										            echo "<td><center>".$mst_rcd_uts[$key]->size."</center></td>";
                                                                                       echo "<td><center>".$mst_rcd_uts[$key]->semi_size_percentage."</center></td>"; 
          											echo "<td><center>".$mst_rcd_uts[$key]->semi_final."</center></td>";
          											echo "<td><center>".$mst_rcd_uts[$key]->min_uts."</center></td>";
          											echo "<td><center>".$mst_rcd_uts[$key]->max_uts."</center></td>";
          											echo "<td><center>".$mst_rcd_uts[$key]->min_elog."</center></td>";
                                 echo "<td><center>".$mst_rcd_uts[$key]->max_elog."</center></td>";
                                 echo "<td><center>".$mst_rcd_uts[$key]->semifinal_min_uts."</center></td>";
                                 echo "<td><center>".$mst_rcd_uts[$key]->semifinal_max_uts."</center></td>";
                                 echo "<td><center>".$mst_rcd_uts[$key]->semifinal_min_elog."</center></td>";
                                ?>
                                 <td style="vertical-align: middle" align="center">
                                      <a class="btn btn-primary" title="Edit" href="#modalForm" data-toggle="modal"
                                         data-href="{{url('MasterRecord/update/'.$mst_rcd_uts[$key]->id)}}">
                                         <i class="fa fa-pencil"></i></a>

                                      <input type="hidden" name="_method" value="delete" id='_method' disabled/>
                                      <a class="btn btn-danger" title="Delete" data-toggle="modal" onclick="document.getElementById("_method").disabled = false;"
                                         href="#modalDelete"
                                         data-id="{{$mst_rcd_uts[$key]->id}}"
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
    </div>

</div>

</form>


@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>
@endsection
</div>
<script type='text/javascript'>
function saveformmethod()
{
document.getElementById("myform").method = "post";

document.getElementById("_method").disabled = true;
//alert(document.getElementById("myform").method);
return true;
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
