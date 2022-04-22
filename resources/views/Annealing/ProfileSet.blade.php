<!-- File Ccreated by Anjali Omkar:18/12/2021:Jira task SMIERP/SMI-29 -->
@extends('layouts.header')
@section('css')

  <!-- For Draw Entry -->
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


@section('content')
<style>
 #anntable tbody > tr > td  {
  padding:5px;
} 



</style>

<link rel="stylesheet" href="/css/styles.css" />
<link href="/css/bootstrap.min.css" rel="stylesheet">
<script src="/js/bootstrap.bundle.min.js"></script>


<form method="post" action="{{action('AnnealingController@annprofileset')}}" class="form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container-fluid">
        <div class="float-left" align='center'>
            <font size='5px'><b>Annealing Profiles</b></font>
        </div>
  <hr/>
        

        <?php //echo $profileIDs width:50%;height:20%;font-size:20; ;?>
        <div  class='table-responsive' style='width:100%;overflow:auto;border:1px solid #ddd'>
        <table class='table-bordered table-condensed' style='width:100%;line-height:7px;border:1px solid #ddd' cellpadding='0' cellspacing='0' style='text-align:right;overflow:auto;padding:0px;margin:0px'>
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

                </tr>
            </thead>
            <tbody> 
                     <?php foreach($annealing_profile_data AS $key => $value)   {  ?>
                     
                     <tr>
                     
                      <td>{{ $annealing_profile_data[$key]->profile_id }}</td>
                      <td>{{ $annealing_profile_data[$key]->p_value}}</td>

                      <td>{{ $annealing_profile_data[$key]->Sv1 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Ramp1 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Out1 }}</td>

                      <td>{{ $annealing_profile_data[$key]->Sv2 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Soak2 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Out2 }}</td>

                      <td>{{ $annealing_profile_data[$key]->Sv3 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Ramp3 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Out3 }}</td>

                      <td>{{ $annealing_profile_data[$key]->Sv4 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Soak4}}</td>
                      <td>{{ $annealing_profile_data[$key]->Out4 }}</td>

                      <td>{{ $annealing_profile_data[$key]->Sv5 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Ramp5 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Out5 }}</td>

                      <td>{{ $annealing_profile_data[$key]->Sv6 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Soak6 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Out6 }}</td>

                      <td>{{ $annealing_profile_data[$key]->Sv7 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Ramp7 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Out7 }}</td>

                      <td>{{ $annealing_profile_data[$key]->Sv8 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Soak8 }}</td>
                      <td>{{ $annealing_profile_data[$key]->Out8 }}</td>
                  </tr> 

                  <?php } ?>
            </tbody>   
        </table>      
        </div>
       

        <br> 
        <center>
        <div style='width:200px;clear:both' class="form-group row">
            <label class='col-form-label col-md-4' style='font-size:14px;'>Profile : </label>
            <div class="col-md-4">
              <select class="form-control" name="s_profile" onchange="showUser(this);" >
                <option value=''>Select</option>
                @foreach($profileIDs as $proid)
                <option value="{{ $proid }}">{{ $proid }}</option>
                @endforeach
              </select>
            </div>
        </div>
        
        <div id="txtHint" style="clear:both;"></div>

        </center>

      

</div> 
</form> 

<script>
function showUser(str) {
  //alert(str.value);
  if (str.value=="" && str.value=="no") {
    document.getElementById("txtHint").innerHTML="";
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
      document.getElementById("txtHint").innerHTML=this.responseText;
      //alert(this.responseText);
    }
  }
  // xmlhttp.open("GET","Annealing/data?q="+str.value,true);

  xmlhttp.open("GET","Pdata?q="+str.value,true);
  xmlhttp.send(); 
}
</script>

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>

