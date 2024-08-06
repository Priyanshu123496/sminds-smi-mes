@extends ('shopfloor.Shopfloorhome')
@section('section')
<form method="post" id="annealingForm" action="{{action('AnnealingController@profile_load')}}" class="form" enctype='multipart/form-data'>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container-fluid">

    <center>
    <font size='5px'><b>तपाई प्रोफाइल लोड </b></font>
    </center>        
  <hr/>
  
  <div style='text-align:center'> 
        <div class="form-group py-5" >
            <label class="col-sm-6" style='text-align:right'>Annealing Type <font color='red'>*</font></label>

            
            <div class="col-sm-1">
            <select id="annealing_profile_master_cmb" name="annealing_profile_master_cmb" class='form-control input-sm' required style='width:100px' onchange='display_profile_data(this.value);'>
                        <option value="">Select</option>
                        <?php
                        foreach ($annealing_type as $key => $value)
                        {
                            //$temp_val = $profiles[$key]->p_value.'_'.$profiles[$key]->Sv1.'Sv1_'.$profiles[$key]->Ramp1.'Ramp1_'.$profiles[$key]->Out1.'Out1_'.$profiles[$key]->Sv2.'Sv2_'.$profiles[$key]->Soak2.'Soak2_'.$profiles[$key]->Out2.'Out2';
                            
                            echo "<option value='".$annealing_type[$key]->id."' >".$annealing_type[$key]->annealing_type."</option>";
                        }
                        ?>
                    </select>
            </div>

            
        </div>

        <div class="form-group" >
        <label class="col-sm-6" ></label>
        <div class="col-sm-1">
            <input type='submit' id='submit' name='submit'  value='Load' class='btn btn-primary' onclick='return validate_submit();' />
        </div>

        </div>


  </div>
 
  
  <div class="row py-3" id='profile_data_div' style='clear:both' >
  
    
  </div>

  <br><br>

  <div class="tableFixHead" style='overflow-x:scroll;overflow-y:scroll;width:99%;margin:0.5%;padding:0px;max-height:200px'>
    <table  class='table table-bordered' style='padding:0px;margin-left:0px;word-wrap:break-word' id='sotable'>
    <thead>
        <tr>
        <th>Time</th>
        <th>Id</th>
        <th>Annealing ID</th>
        <th>Annealing Type</th>
        <th>Profile Value</th>
        </tr>
    </thead>
    
    <tbody>
        <?php 
        if(count($annealing_profile_load_data) > 0){
        foreach($annealing_profile_load_data as $akey => $avalue ) { ?>
        <tr>
            <td>{{ $annealing_profile_load_data[$akey]->time_e }}</td>
            <td>{{ $annealing_profile_load_data[$akey]->id }}</td>
            <td>{{ $annealing_profile_load_data[$akey]->annealing_id }}</td>
            <td>{{ $annealing_profile_load_data[$akey]->annealing_type }}</td>
            <td>{{ $annealing_profile_load_data[$akey]->profile_id }}</td>
        </tr>
        <?php }
        }
        else
        {
            ?>
            <tr><td colspan='5' style='color:red'>No records found!</td></tr>
            <?php
        }
        ?>
    </tbody>
   
  </table>
  </div>

</div>
</form>
<script>
//=========================================================================================    
function display_profile_data(master_id)
{
 
  
    if (master_id=="") {
            document.getElementById("profile_data_div").innerHTML="";
            return;
          }

          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp=new XMLHttpRequest();
          } else { // code for IE6, IE5
            xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
          }
          xmlhttp.onreadystatechange=function() {
            if (this.readyState==4 && this.status==200) {
              document.getElementById("profile_data_div").innerHTML=this.responseText;
              //alert(this.responseText);
            }
          }
          xmlhttp.open("GET","get_profile_data?q="+master_id,true);
          xmlhttp.send();
  
}  
//=========================================================================================  
function validate_submit()
    {       
        var profile   =   document.getElementById('profile_cmb').value;
                 if(profile =='')
                    {
                            alert('Please select profile');       
                            document.getElementById('profile_cmb').focus();
                            return false;
                    }
                    else
                    {
                        return true;
                    }
    }
</script>
@stop  
