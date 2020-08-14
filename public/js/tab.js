function tab()
{
  $('.display').focus();
}
$(document).on("click", ".qty1", function()
{
  var file = document.getElementById('fileToUpload').value;
  if(file == '')
  {
      alert('Please Select The File');
      return false;
  }
});
