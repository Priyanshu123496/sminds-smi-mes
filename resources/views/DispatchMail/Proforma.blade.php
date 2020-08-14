@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- sending proforma invoice -->
    <style>
        .loading {
            background: lightgrey;
            padding: 15px;
            position: fixed;
            border-radius: 4px;
            left: 50%;
            top: 50%;
            text-align: center;
            margin: -40px 0 0 -50px;
            z-index: 2000;
            display: none;
        }

        a, a:hover {
            color: white;
        }

        .form-group.required label:after {
            content: " *";
            color: red;
            font-weight: bold;
        }
    </style>
@endsection
@section('section')

<form method="post" action="{{url('/Proforma')}}" target="_blank" class="form" name="form" enctype="multipart/form-data">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
		<center>

              <b> Party Name :</b> <input list="company" name="company" id="company1" style='width:25%' required>
                       <datalist id="company" name="company">
       <?php
                 foreach ($sundry as $key => $value)
                 {
                   echo "<option value='".$sundry[$key]->party_name."' >".$sundry[$key]->party_name."</option>";
                 }
                 ?>
                 </datalist>
               </hr>
				  <table>
            <tr>
              <td>
                  <br><b>Place Of Supply(If Outside India):<input type='text' id='place' name="place"></b>
            </td>
            <td>
                  <br><b>&nbsp;LCS(If Outside India):<input type='text' id='lcs' name="lcs"></b>
            </td>
            <td>
                  <br><b>&nbsp;Expected Delivery Date:<input type='date' id='ddate' name="ddate" style="height:25px"></b>
            </td>
          </center>
            <fieldset>
              <center>
                <div class="row table-responsive">
              <table class="table table-bordered"  id="myTable" name='myTable'>
                <thead>
                  <tr>
              						<th style='width:20%'>Composition</th>
              						<th style='width:20%'>Size</th>
              						<th style='width:20%'>Quantity</th>
              						<th style='width:20%'>Rate</th>
              						<th style='width:5%'><input type="button" id="btnAdd" class="btn btn-success" onClick="insertRow()" value="+"></input></th>
                        </tr>
                       </thead>
                       <tbody>

                        </tbody>
              					</table>
              					<br>
              					<div class="form-group">
              					  <label class="col-md-4 control-label"></label>
              					  <div class="col-md-4">
              						<button type="submit" class="btn btn-warning" name="submit" value="view">View<span class="glyphicon glyphicon-send"></span></button>
              						<button type="submit" class="btn btn-warning" name="submit" value="send">Send<span class="glyphicon glyphicon-send"></span></button>
              					  </div>
              					</div>
              					</center>
              					</fieldset>
                </div>

              </form>
              @endguest
              @stop
              </div>

              <script>
                  var index = 1;
                  var size_array = <?php echo$size_list;?>;
                  function insertRow()
                  {

                    var compo = <?php echo$compo; ?>;
                    var x = document.getElementById("myTable").rows[index - 1].cells;
                    var row = $(x).closest('tr');
                    var company = document.getElementById('company1').value;
                    if(company == '')
                    {
                      alert('Please Select Company Name');
                      $('#company1').focus();
                    }
                    else if(row.find('.modelcode').val() == '')
                    {
                       alert('Please Select Composition');
                       $(row.find('.modelcode')).focus();
                    }
                    else if(row.find('.size').val() == '')
                    {
                       alert('Please Enter Size');
                       $(row.find('.size')).focus();
                    }
                    else if(row.find('.qty').val() == '')
                    {
                       alert('Please Enter Quantity');
                       $(row.find('.qty')).focus();
                    }
                    else if(row.find('.rate').val() == '')
                    {
                       alert('Please Enter Rate');
                       $(row.find('.rate')).focus();
                    }
                    else
                    {
                      var markup = "<tr class='success'><td><input onfocus='this.select();'  list='modelcode"+index+"' name='modelcode"+index+"' id='model_code"+index+"' style='width:80%' class='modelcode' onfocusout='compovalidation(this)' autofocus required><datalist id='modelcode"+index+"' name='modelcode"+index+"'>";

                      for(i = 0; i < compo.length; i++)
                      {
                      var item=compo[i];
                      var model_c = compo[i].compo_name;
                      markup += "<option>"+ compo[i].compo_name +"</option>";
                      }
                      markup += "</select></td><td><input onfocus='this.select();''  list='size"+index+"' class='size' name='size"+index+"' id='model_size"+index+"'  style='width:100%'  onfocusout='validsize(this)' required><datalist id='size"+index+"' name='size"+index+"'>";
                       for(i = 0; i < size_array.length; i++)
                      {
                        markup += "<option>"+ size_array[i].size_mm +"</option>";
                        markup += "<option>"+ size_array[i].size_mmw +"</option>";
                        markup += "<option>"+ size_array[i].size_th +"</option>";
                        markup += "<option>"+ size_array[i].size_thw +"</option>";
                      }
                      markup += "</select></td><td><input type='number'  name='qty"+index+"' id='qty"+index+"' step='0.001' class='qty' required/></td><td><input type='number'  name='rate"+index+"' id='rate"+index+"' step='0.001' class='rate' required/></td></tr>";
                        //document.getElementById('partydis').innerHTML = partydis;
                        $("#myTable tbody").append(markup);
                      index++;
                    }

                  }
              </script>
              <script>
              function validsize(size)
              {
                var y = size.parentNode.parentNode.rowIndex;
                var x = document.getElementById("myTable").rows[y].cells;
                var row = $(size).closest('tr');

                var size_flag = 0;
                //alert('hello');
                  for(var size_for=0; size_for < size_array.length;size_for++)
                  {
                    if(size_array[size_for].size_mm == row.find('.size').val() || size_array[size_for].size_mmw == row.find('.size').val() || size_array[size_for].size_th == row.find('.size').val() || size_array[size_for].size_thw == row.find('.size').val() )
                    {
                       size_flag = 1;
                      break;
                    }
                    else
                    {
                       size_flag = 0;
                    }
                  }
                  if(size_flag == 0 && row.find('.size').val() != '')
                  {
                    alert('please Enter Valid size');
                    row.find('.size').val('');
                    row.find('.size').focus();

                  }
              }
              </script>
              <script type='text/javascript'>
              function companyvalidation()
              {
                var company = document.getElementById('company1').value;
                //alert(company);
                var companyarray = <?php echo$sundry;?>;
                var company_flag = 0;
                for(var i=0; i < companyarray.length; i++)
                {
                  if(companyarray[i].party_name == company)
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
                  $('#company1').val('');
                  $('#company1').focus();
                }
              }
              </script>
              <script type='text/javascript'>
              function compovalidation(x)
              {
                var composition = x.value;
                //alert(company);
                var compositionarray = <?php echo$compo;?>;
                var composition_flag = 0;
                for(var i=0; i < compositionarray.length; i++)
                {
                  if(compositionarray[i].compo_name == composition)
                  {
                    composition_flag = 1;
                    break;
                  }
                  else
                  {
                    composition_flag = 0;
                  }

                }
                if(composition_flag == 0 && composition != '')
                {
                  alert('Please Select Valid composition');
                  $('#'+x.id).val('');
                  $('#'+x.id).focus();
                }
              }
              </script>
