<!-- updating net weight and gross weight from bundle selection page -->
<form method="post" action="{{url('/invoice/inv_generate_bun/update/'.$data[0]->wo_id.'/'.$data[0]->bundle_no)}}" class="form"  name="form">
  <input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="modal-header">
    <h5 class="modal-title">Edit Weight</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
<table>
  <tr>
    <td>    Wo No : </td>
    <td>  <input type='text' name='wo_no' class='form-concol-form-label col-md-3x' id='wo_no' value='{{ $data[0]->wo_id }}' readonly>
    </td>
  <tr>
<td>      bundle No : </td>
<td>  <input type='text' name='bun_no' id='bun_no' value='{{ $data[0]->bundle_no }}' readonly>
</td>
</tr>
<tr>
  <td>    Neight Weight: </td>
  <td>  <input type='number' step='any' name='nwt' id='nwt' value='<?php echo (float)$data[0]->net_wt;?>' onchange='chk_netwt_grosswt_diff();'></td>
</tr>
<tr>
  <td>      Gross Weight : </td>
  <td>  <input type='number' step='any' name='gwt' id='gwt' value='<?php echo (float)$data[0]->gross_weight;?>' onchange='chk_netwt_grosswt_diff();'>
  </td>
</tr>
</div>
</table>
<div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
  <input type='submit' name='submit' id='submit' value='save' class="btn btn-primary" onclick='return chk_netwt_grosswt_diff();'>
</div>
</form>


<script>
function chk_netwt_grosswt_diff()
{
  var nwt = document.getElementById('nwt').value ;
  var gwt = document.getElementById('gwt').value ;

  var sum = parseFloat(nwt) + parseFloat(0.200);

  if(parseFloat(gwt) > sum)
    {
      alert('Difference between gross weight and net weight is more than 200 gms');
      return false;
    }
  else if(parseFloat(gwt) < parseFloat(nwt))
    {
      alert('Gross can not be less than net weight');
      return false;
    }  
  else
    {
      return true;
    }   

}
</script>
