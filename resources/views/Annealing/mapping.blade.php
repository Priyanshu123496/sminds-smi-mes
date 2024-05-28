<!--File created by anjali omkar:annealing mapping:Jira task SMI-29 -->
@extends ('layouts.dashboard')
@section('section')
<script>
$(document).ready(function(){

  $('#mytablediv').hide();
 
});

//===================================================================================================
function consolidate()
{
 // alert('hi');
 // alert(document.getElementById('compocmb').value);
  
  if(document.getElementById('compocmb').value != '')
      {
        if(document.getElementById('min_sizetxt').value != ''  &&   document.getElementById('min_sizetxt').value > 0 )
           {
              if(document.getElementById('max_sizetxt').value != '' &&   document.getElementById('min_sizetxt').value > 0 )
                 {
                  if(document.getElementById('scmb').value != '')
                       {
                     
                          if(document.getElementById('profilecmb').value != '')
                               {
                                 var id = document.getElementById('hmappingid').value;
                                  var xhttp = new XMLHttpRequest();
                                        var url = 'mapping';
                                        xhttp.open('POST', url);
                                        xhttp.setRequestHeader('X-CSRF-TOKEN',   $('meta[name="csrf-token"]').attr('content'));
                                        xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                                        xhttp.onreadystatechange = function() {//Call a function when the state changes.
                                        if(xhttp.readyState == 4 && xhttp.status == 200)
                                        {
                                          alert(xhttp.responseText);
                                        }
                                        }
                                        xhttp.send();    

                                
                            }
                          else
                            {
                              alert('Please select profile');
                              document.getElementById('profilecmb').focus();
                              return false;
                            }  
                    }   
                    else
                    {
                      alert('Please select hardness');
                      document.getElementById('scmb').focus();
                      return false;
                    }
                 }
              else
                 {
                  alert('Please enter maxsize');
                  document.getElementById('max_sizetxt').focus();
                  return false;   
                 }   
           }
        else
           {
            alert('Please enter minsize');
                  document.getElementById('min_sizetxt').focus();
                  return false; 
           }   
      }
   else
      {
        alert('Please select composition');
        document.getElementById('compocmb').focus();
        return false; 
      }   

  
}
//===================================================================================================

function showtable()
{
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
 
  xmlhttp.open("GET","NMappingdata",true);
  xmlhttp.send(); 
}

//================================================================================================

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

  xmlhttp.open("GET","EMappingdata?q="+str.value,true);
  xmlhttp.send(); 
}

</script>
<style>
 
 .tableFixHead {
        overflow-y:auto;
        overflow-x:auto;
        max-height:35em;
        border:1px solid #ddd;
      }

      .tableFixHead thead th {
        position: sticky;
        top: 0;
      }
      table {
        border-collapse: collapse;
        width: 100%;
      }

      td > div > label {
        font-weight:normal;
        font-size:13px;
      }
      th ,
      td {
        padding: 8px;
        font-size:13px;
        
       
      }
      th {
        background: #fff;
      }
      .tableFixHead,
      .tableFixHead td {
        box-shadow: inset 1px -1px #ddd; 
        
       
      }
      .tableFixHead th {
         box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;
      }

      .tableFixHead thead th:nth-child(1){
        position:sticky;
        left:0;
        z-index:2000;
        background:#fff;  
    }



 .tableFixHead tbody td:nth-child(1){
  position:sticky;
  left:0;
  z-index:1000;
  background:#fff;
  
  
 }


table.print {
    table-layout: fixed;
}
table.print td,table.print th
{
    border: 1px solid black;
    word-wrap:break-word;
    width: 90px;
    height: 1.4em;
    white-space: nowrap;
}

/******************** flex csss **************************** */


</style>

<form method="post" name="ifrm" id="ifrm"  class="form form-inline" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="tableFixHead table-condensed" style='padding:0px;'>
    <table style='padding:0px;line-height:7px; '>
      <thead>
             <th>ID</th>
             <th>Composition</th>
             <th>Min_Size</th>
             <th>Max_size</th>
             <th>Hardness</th>
             <th>Profile Id</th>
      </thead>
      <tbody>
             
             @foreach($annealing_mapping_data as $mapping_data)
             
                     <tr>
                     <td style='width:7%'>{{ $mapping_data->id }}</td>
                     <td style='width:23%'>{{$mapping_data->composition}}</td>
                     <td style='width:20%'>{{$mapping_data->min_size}}</td>
                     <td style='width:20%'>{{$mapping_data->max_size}}</td>
                     <td style='width:20%'>{{$mapping_data->hardness}}</td>
	             <td style='width:10%'>{{$mapping_data->profile_id }} </td>
                     </tr>
                
            @endforeach    
      </tbody>
</table>   
</div>  

<br>

<center>
<select class="form-control" name="mappingcmb" onchange="showUser(this);" >
                <option value=''>Select</option>
                @foreach($mappingIDs as $mappingid)
                <option value="{{ $mappingid }}">{{ $mappingid }}</option>
                @endforeach
</select>  &nbsp;
<input type='button'  class="btn btn-primary" value='Add New' style='font-size:16px' onclick='showtable();'/>
</center><br>

<div id="txtHint" style="clear:both;"></div>

  
</form>

@stop
@section('js')

@endsection

