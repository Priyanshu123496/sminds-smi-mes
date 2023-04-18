@extends('shopfloor.shopfloorhome')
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
<form method="post" action="{{action('cctv_footagesController@index')}}" class="form form-horizontal" enctype="multipart/form-data" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center>

<div class="container-fluid">
<center><h1 style="font-size:2.5rem;margin:0px;padding:0px">CCTV Footages </h1></center>
<hr>

<div class='form-group' >
        <label style="display:inline">Upload Video *</label>&nbsp;&nbsp;&nbsp;&nbsp;
        <input type="file" id="file" name="file1" accept="video/*" style="display:inline" required>
</div>

<br><br>
<div class="form-group" >

           <input type='submit'  name='submit' id='submit' value='Save' class='btn btn-primary'  style='display:inline' onclick="return validatefile();" >
           <input type='button'  name='clear' id='clear' value='Clear' class='btn btn-primary' onclick='resetform();' style='display:inline' >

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
    const validVideoTypes = ['video/mp4', 'video/x-msvideo', 'video/quicktime', 'video/webm'];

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
