@extends ('layouts.dashboard')
@section('section')


<form style='justify-content-center' method="post" name="frm" id="frm" action="{{action('stockController@stock')}}" class="form-horizontal" enctype='multipart/form-data'>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><h1 style="font-size: 2.5rem">Stock Entry</h1></center><br>
<hr>

<div class="form-group row" >
    <label class="control-label col-sm-4" >composition *</label>
    <div class="col-sm-4"  >
        <input  list='searchcompo' id="searchcompo1"  class="form-control input-sm" name="searchcompo" autofocus onchange='compovalidation();' >
        <datalist id='searchcompo' name='searchcompo'>

                    <?php
                    foreach ($compositions as $key => $value)
                        {
                            echo "<option value='".$compositions[$key]->compo_name."' >".$compositions[$key]->compo_name."</option>";
                        }
                    ?>
                </datalist>
    </div>
</div>

<div class="form-group row" >
    <label class="control-label col-sm-4" >Size</label>
    <div class="col-sm-4"  >
        <input  type='number' id="size"  name='size' class="form-control" input-sm step='any'  >
    </div>
</div>

<div class="form-group row" >
    <label class="control-label col-sm-4" >Hardness</label>
    <div class="col-sm-4"  >
        <input  type='text' id="hardness"  name='hardness' class="form-control input-sm" >
    </div>
</div>


<div class="form-group row" >
    <label class="control-label col-sm-4" >Weight*</label>
    <div class="col-sm-4"  >
        <input  type='number' id="wt"  name='wt' class="form-control input-sm" min ='1' step='any'  >
    </div>
</div>

<div class="form-group row" >
    <label class="control-label col-sm-4" ></label>
    <div class="col-sm-4"  >
        <input  type='submit' name='submit' id='submit' value='Save' onclick='return validate_StockEntry();' class="btn btn-primary" >
    </div>
</div>

</form>

<script>
//================================================================================================================
function compovalidation()
{
  var compo = document.getElementById('searchcompo1').value;
  //alert(compo);
  var compoarray = <?php echo $compositions ;?>;
  //console.log(compoarray);
  var compo_flag = 0;
  for(var i=0; i < compoarray.length; i++)
  {
    if(compoarray[i].compo_name == compo)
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
    $('#searchcompo1').val('');
    $('#searchcompo1').focus();
  }
}
//==============================================================================================
function validate_StockEntry()
{
    if(document.getElementById('searchcompo1').value == '')
    {
        alert('Please enter composition');
        document.getElementById('searchcompo1').focus();
        return false;
    }
    // else if(document.getElementById('size').value == '' || document.getElementById('size').value <=0)
    // {
    //     alert('Please enter size');
    //     document.getElementById('size').focus();
    //     return false;
    // }
    // else if(document.getElementById('hardness').value == '' || document.getElementById('hardness').value <=0)
    // {
    //     alert('Please enter hardness');
    //     document.getElementById('hardness').focus();
    //     return false;
    // }
    else if(document.getElementById('wt').value == '' || document.getElementById('wt').value <=0)
    {
        alert('Please enter weight');
        document.getElementById('wt').focus();
        return false;
    }
    else
    {
        return true;
    }
}
</script>

@stop
