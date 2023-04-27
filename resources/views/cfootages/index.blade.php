@extends('layouts.dashboard')
@section('section')
<style>


 /* styles for browsers larger than and equal to 768px; */
@media (min-width: 768px)
 {
      form {
               text-align:left;
               margin: 0 auto;
               width:610px;
               min-height:2000px;


               }
               #mytable {
               width:300px;
               }

      input[type="text"]{

         margin-top:10px;
      }

}

/* styles for browsers less than 768px; */
@media (max-width: 767px)
{
  form {
      text-align:left;
      margin: 0 auto;
      width:auto;
      min-height:2000px;


   }

      #mytable{
      width:auto;
      }

}
</style>
<form method="post" action="{{action('cctv_footagesController@index')}}" class="form-horizontal" enctype="multipart/form-data" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center>

<div class="container-fluid">
<center><h1 style="font-size:2.5rem;margin:0px;padding:0px">CCTV Footages </h1></center>
<hr>
<div class='form-group' >
        <label class="control-label col-sm-3">Inward Invoice *</label>
        
        <div class="col-sm-9" style='text-align:left'>
        <select name="invno"  id="invno"  style="display:inline;width:120px;" required class='form-control input-sm'>
        <option value="">Select</option>
        <?php
        foreach($list_inw_data as $key=>$value) {
        ?>
        <option value="<?php echo $list_inw_data[$key]->id;  ?>"><?php echo $list_inw_data[$key]->inv_no.'_'.$list_inw_data[$key]->party_name ;?></option>
        <?php
        }
        ?>
        </select>
        </div>
</div>

<div class='form-group' >
        <label class="control-label col-sm-3">Upload Video *</label>
        <div class="col-sm-9" style='text-align:left'>
        <input type="file" id="file" name="file[]" accept="video/* , image/*" style="display:inline"  multiple required>
        </div>  
</div>

<br><br>
<div class="form-group" style='text-align:left'>
        <label class="control-label col-sm-3"></label>
        <div class="col-sm-9" style='text-align:left'>
           <input type='submit'  name='submit' id='submit' value='Save' class='btn btn-primary'  style='display:inline' onclick="return validatefile();" >
           <input type='button'  name='clear' id='clear' value='Clear' class='btn btn-primary' onclick='resetform();' style='display:inline' >
        </div>  
</div>






</div>
</center>
</form>
<script type="text/javascript">
function resetform()
{
       document.getElementById('file').value = '';
}

function validatefile()
{
  const fileInput = document.getElementById('file');
    const selectedFile = fileInput.files[0];
    const fileType = selectedFile.type;
    const validVideoTypes = ['video/mp4', 'video/x-msvideo', 'video/quicktime', 'video/webm' , 'image/png' , 'image/PNG' , 'image/jpg', 'image/JPG', 'image/jpeg', 'image/JPEG'];

    if (!validVideoTypes.includes(fileType)) {
      alert('Please select a valid video file.');
      fileInput.value = ''; // Clear the file input
      return false; // Prevent form submission
    }

    return true; // Allow form submission

}

</script>


@stop
@section('js')




@endsection
