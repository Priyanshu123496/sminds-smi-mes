@guest

@else
@extends ('layouts.dashboard')
@section('section')
@extends('layouts.header')
@section('content')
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
<form method="post" action="{{url('/MasterRecord')}}" name="myform">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<div class="float-left">
    &nbsp;&nbsp;&nbsp;
    <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Display'>
   <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Clear Selection">

    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
             <font size='5%'><b>Uts Master Record<b></font>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
               <a href="#modalForm" data-toggle="modal" data-href="{{url('MasterRecord/create')}}"
                  class="btn btn-primary">Add New Record</a>
      </div>
      <?php
      error_reporting(0);
?>
<br>
<br>
<center>
<font style="font-size:17px;"><b>Party Name
  								<input onfocus="this.select();" list="p_name" id='p_name1' name="p_name" onfocusout='companyvalidation()' value="{{ $name }}">
  								<datalist id="p_name" name="p_name">
  									<?php
  										foreach ($sundry as $key => $value)
  										{
  											echo "<option value='".$value."' >";
  										}
  									?>
  								</datalist>

  								Composition
  								<input onfocus="this.select();" list="compo" name="compo" id='compo1' onfocusout='compovalidation()' value="{{ $compo_name }}">
  								<datalist id="compo" name="compo">
                    <?php
                      foreach ($compo as $key => $value)
                      {
                        echo "<option value='".$value."' >";
                      }
                    ?>
  								</datalist>
  								Size
  								<input onfocus="this.select();" list="size" name="size" size='size1' onfocusout='sizevalidation()'value="{{ $sizedisplay }}">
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
                    <!--
  									<option value="1.2">
  									<option value="1.3">
  									<option value="1.38">
  									<option value="1.4">
  									<option value="1.5">
  									<option value="1.6">
  									<option value="70/1">
  									<option value="71/2">
  									<option value="72/3">
  									<option value="76/7">
  									<option value="77/8">
  									<option value="79/80">
  									<option value="80/81">
  									<option value="81/82">
  									<option value="86/87">
  									<option value="88/89">
  									<option value="90/1">
  									<option value="91/2">
  									<option value="92/3">
  									<option value="93/4">
  									<option value="94/5">
  									<option value="98/99">
  									<option value="99/100">
  									<option value="100/1">
  									<option value="101/2">
  									<option value="102/3">
  									<option value="103/4">
  									<option value="104/5">
  									<option value="105/6">
  									<option value="106/7">
  									<option value="109/100">
  									<option value="110/11">
  									<option value="111/12">
  									<option value="112/13">
  									<option value="114/15">
  									<option value="115/16">
  									<option value="116/17">
  									<option value="117/18">
  									<option value="118/19">
  									<option value="120/21">
  									<option value="122/23">
  									<option value="124/5">
  									<option value="127/8">
  									<option value="128/9">
  									<option value="129/30">
  									<option value="130/31">
  									<option value="132/33">
  									<option value="133/34">
  									<option value="134/5">
  									<option value="135/6">
  									<option value="138/9">
  									<option value="141/2">
  									<option value="144/5">
  									<option value="146/7">
  									<option value="148/9">
  									<option value="149/50">
  									<option value="150/1">
  									<option value="151/2">
  									<option value="152/3">
  									<option value="153/4">
  									<option value="154/5">
  									<option value="157/8">
  									<option value="158/9">
  									<option value="160/1">
  									<option value="162/3">
  									<option value="165/6">
  									<option value="166/7">
  									<option value="168/9">
  									<option value="169/70">
  									<option value="170/1">
  									<option value="171/2">
  									<option value="175/6">
  									<option value="177/8">
  									<option value="178/9">
  									<option value="180/1">
  									<option value="183/4">
  									<option value="185/6">
  									<option value="187/8">
  									<option value="190/1">
  									<option value="191/2">
  									<option value="192/3">
  									<option value="195/6">
  									<option value="198/9">
  									<option value="200/1">
  									<option value="201/2">
  									<option value="202/3">
  									<option value="203/4">
  									<option value="204/5">
  									<option value="205/6">
  									<option value="206/7">
  									<option value="207/8">
  									<option value="208/9">
  									<option value="212/13">
  									<option value="228/9">
  									<option value="229/30">
  									<option value="230/1">
  									<option value="231/2">
  									<option value="240/1">
  									<option value="241/2">
  									<option value="242/3">
  									<option value="250/1">
  									<option value="251/2">
  									<option value="268/9">
  									<option value="269/70">
  									<option value="270/1">
  									<option value="272/3">
  									<option value="274/5">
  									<option value="275/6">
  									<option value="276/7">
  									<option value="282/3">
  									<option value="283/4">
  									<option value="284/5">
  									<option value="305/6">
  									<option value="320/1">
  									<option value="344/5">
  									<option value="346/7">
  									<option value="347/8">
  									<option value="1 sqmm">-->
  								</datalist></b></font>
</center>
<center>
  <table  class='table table-borderd'>
    <br>
  <thead class="header">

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

            error_reporting(0);



                if(empty($mst_rcd_uts[0]))
                {

                  echo "<tr><td colspan='15'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
                }


      								foreach($mst_rcd_uts as $key=>$value)
      								{

          										  echo "<tr class='normalRow'>";
          											echo "<td>".$mst_rcd_uts[$key]->party_name."</td>";
          											echo "<td><center>".$mst_rcd_uts[$key]->composition."</center></td>";
										            echo "<td><center>".$mst_rcd_uts[$key]->size."</center></td>";
          											echo "<td><center>".$mst_rcd_uts[$key]->semi_final."</center></td>";
          											echo "<td><center>".$mst_rcd_uts[$key]->min_uts."</center></td>";
          											echo "<td><center>".$mst_rcd_uts[$key]->max_uts."</center></td>";
          											echo "<td><center>".$mst_rcd_uts[$key]->min_elog."</center></td>";
                                echo "<td><center>".$mst_rcd_uts[$key]->max_elog."</center></td>";
                                ?>
                                 <td style="vertical-align: middle" align="center">
                                      <a class="btn btn-primary btn-sm" title="Edit" href="#modalForm" data-toggle="modal"
                                         data-href="{{url('MasterRecord/update/'.$mst_rcd_uts[$key]->id)}}">
                                          Edit</a>
                                      <!--<input type="hidden" name="_method" value="delete"/>
                                      <a class="btn btn-danger btn-sm" title="Delete" data-toggle="modal"
                                         href="#modalDelete"
                                         data-id="{{$mst_rcd_uts[$key]->id}}"
                                         data-token="{{csrf_token()}}">
                                          Delete
                                      </a>-->
                                  </td>
                                  <?php
      								}//end foreach



            ?>

          </tbody>
        </table>
        </div>
    </div>
<hr/>
</div>
</form>
@endguest
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="{{ asset('assets/scripts/frontend.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/tab.js')}}"></script>
@endsection
</div>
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
