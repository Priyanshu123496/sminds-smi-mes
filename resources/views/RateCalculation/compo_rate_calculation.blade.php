@extends('layouts.dashboard')
@section('section')
<style>
</style>

<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline" autocomplete='off'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center>
<font size='5px'><b>Rate Calculation</b></font>
<hr>


<div class="userflex-container">
        <div>
        <label class="control-label" >Composition<font color='red'>*</font></label>
               <input list="compo" onfocus='this.select();' name="compo" id="compo1" value='<?php echo $compo;?>' required onchange='compovalidation();' class="form-control input-sm" style='width:100px'>
               <datalist id="compo" name="compo">
                <?php
                foreach ($compositions as $key => $value) {
                    echo "<option value='".$compositions[$key]->compo_name."' >".$compositions[$key]->compo_name."</option>";
                }
                ?>
            </datalist>
        </div>

              
        <div>
        <label  class="control-label" for="size" style='text-align:right'>Size<font color='red'>*</font></label>       
        <input type="text" name="size" id="size" step='any' value='<?php echo $size;?>' required class="form-control input-sm" style='width:100px' >
        </div>
        
      
  
        <div>
        <label  class="control-label" for="product_form" style='text-align:right'>Product Form<font color='red'>*</font></label>
            <select name="product_form" id="product_form" required class="form-control input-sm" style='width:100px' >
                <option value="wire" <?php if($product_form == 'wire') { ?> selected <?php } ?>>Wire</option>
                <option value="strip" <?php if($product_form == 'strip') { ?> selected <?php } ?>>Strip</option> 
            </select>
        </div>


        <div>
    <input type="submit" id="submit" name='submit' class="btn btn-primary display" style="color: white" value='Display'>
    </div>

    <div>
          <a href="{{url('rate_calculation/compo_rate_calculation')}}" class="btn btn-primary">Clear Selection</a>
    </div>
  
</div>

<div id='datadiv' class='py-4'>
    <?php
        if($ratecalculation_data!='')
        {
            //print_r($ratecalculation_data);
            $cu_per      = $compo_master_data[0]->cu;
            $cu_required = $compo_master_data[0]->cu_required;
            $zn_per      = $compo_master_data[0]->zn_per;
            $zn_required = $compo_master_data[0]->zn_required;
            $sn_per      = $compo_master_data[0]->sn_per;
            $sn_required = $compo_master_data[0]->sn_required;
            $pb_per      = $compo_master_data[0]->pb_per;
            $pb_required = $compo_master_data[0]->pb_required;
            $ni_per      = $compo_master_data[0]->ni_per;
            $ni_required = $compo_master_data[0]->ni_required;
            $fe_per      = $compo_master_data[0]->fe_per;
            $fe_required = $compo_master_data[0]->fe_required;
            $p_per       = $compo_master_data[0]->p_per;
            $p_required  = $compo_master_data[0]->p_required;
            $al_per      = $compo_master_data[0]->al_per;
            $al_required = $compo_master_data[0]->al_required;
            $mn_per      = $compo_master_data[0]->mn_per;
            $mn_required = $compo_master_data[0]->mn_required;
            $bi_per      = $compo_master_data[0]->bi_per;
            $bi_required = $compo_master_data[0]->bi_required;
            $si_per      = $compo_master_data[0]->si_per;
            $si_required = $compo_master_data[0]->si_required;
            $Ars_per     = $compo_master_data[0]->Ars_per;
            $Ars_required = $compo_master_data[0]->Ars_required;
            $s_per       = $compo_master_data[0]->s_per;
            $s_required  = $compo_master_data[0]->s_required;

            $elements = [
                'Copper' => ['per' => $cu_per, 'required' => $cu_required, 'rate' => $compo_rate_data[0]->cu_rate],
                'Zinc' => ['per' => $zn_per, 'required' => $zn_required, 'rate' => $compo_rate_data[0]->zn_rate],
                'Tin' => ['per' => $sn_per, 'required' => $sn_required, 'rate' => $compo_rate_data[0]->sn_rate],
                'Lead' => ['per' => $pb_per, 'required' => $pb_required, 'rate' => $compo_rate_data[0]->pb_rate],
                'Nickel' => ['per' => $ni_per, 'required' => $ni_required, 'rate' => $compo_rate_data[0]->ni_rate],
                'Iron' => ['per' => $fe_per, 'required' => $fe_required, 'rate' => $compo_rate_data[0]->fe_rate],
                'Phosphorus' => ['per' => $p_per, 'required' => $p_required, 'rate' => $compo_rate_data[0]->p_rate],
                'Aluminum' => ['per' => $al_per, 'required' => $al_required, 'rate' => $compo_rate_data[0]->al_rate],
                'Manganese' => ['per' => $mn_per, 'required' => $mn_required, 'rate' => $compo_rate_data[0]->mn_rate],
                'Bismuth' => ['per' => $bi_per, 'required' => $bi_required, 'rate' => $compo_rate_data[0]->bi_rate],
                'Silicon' => ['per' => $si_per, 'required' => $si_required, 'rate' => $compo_rate_data[0]->si_rate],
                'Arsenic' => ['per' => $Ars_per, 'required' => $Ars_required, 'rate' => $compo_rate_data[0]->Ars_rate],
                'Sulfur' => ['per' => $s_per, 'required' => $s_required, 'rate' => $compo_rate_data[0]->s_rate],
            ];
            $BASIC_AMOUNT = 0;
            $counter = 0;
            foreach ($elements as $element => $data) {
                if ($data['required'] > 0)
                 {
                    $counter++;
                 }
            }
            if($counter > 0)
                {
                    foreach ($elements as $element => $data) {
                        if ($data['required'] > 0) {
                          
                            $calculation = ((float)$data['per'] / 100) * (float)$data['rate']  ;
                           
                            $BASIC_AMOUNT += $calculation;
                        
                        }
                    }
                    echo '<tr><td colspan="3" style="text-align:right;font-weight:bold">Total</td><td style="text-align:left;font-weight:bold">'.$BASIC_AMOUNT.'</td></tr>';
                }
            ?>
              <div class="container-fluid table-responsive" style="padding:0;border:0px;clear:both;line-height:14px" align="center">

               <table class="table-condensed table-bordered table-responsive" style="border:1px solid #ddd;word-wrap:break-word;">
                <tr>
                    <th>Composition</th>
                    <th>Size</th>                    
                    <th>Product</th>
                    <th>Final Total</th>
                </tr>
            <?php
            if(count($ratecalculation_data) > 0)
            {
                    foreach($ratecalculation_data as $rkey => $rvalue)
                    {              

                        $melting_loss_per = $ratecalculation_data[$rkey]->melting_loss_per;

                        if($melting_loss_per > 0)
                        {
                            $melting_loss_amt = round((($melting_loss_per/100) * $BASIC_AMOUNT) , 2 );
                        }
                        else
                        {
                            $melting_loss_amt = 0;
                        }

                        $vtotal_fabrication_amt = $ratecalculation_data[$rkey]->total_fabrication_amt;
                        $vindirect_expenses     = $ratecalculation_data[$rkey]->indirect_expenses;

                        $subtotal = $BASIC_AMOUNT + $vtotal_fabrication_amt + $melting_loss_amt + $vindirect_expenses;
                    

                        $vspecial_alloy_premium  =  $ratecalculation_data[$rkey]->special_alloy_premium;
                        $vquantity_based_premium =  $ratecalculation_data[$rkey]->quantity_based_premium;
                        $vsize_premium           =  $ratecalculation_data[$rkey]->special_alloy_premium;
                        $vhardness_based_premium =  $ratecalculation_data[$rkey]->special_alloy_premium;
                        $vmics                   =  $ratecalculation_data[$rkey]->mics;

                        $finalTotal = $subtotal + $vspecial_alloy_premium + $vquantity_based_premium + $vsize_premium + $vhardness_based_premium + $vmics;

                        $finalTotal = round($finalTotal ,2)
                    ?>
                    <tr>
                    <td><?php echo $ratecalculation_data[$rkey]->compo;?></td>
                    <td><?php echo $size;?></td>
                    
                    <td><?php echo $ratecalculation_data[$rkey]->product_form ;?></td>
                    
                    <td><?php echo $finalTotal;?></td>
                    </tr>

                    <?php
                    }
            }
            else
            {
                    ?>
                    <tr>
                        <td colspan='4' style='color:red;text-align:center'>No records found!</td>
                    </tr>
                    <?php
            }
              ?>
        </table>
            </div>
              <?php
        }
    ?>


</div>
</center>
</form>
</div>
<script>

//==========================================================================================

function compovalidation()
{
  var compo = document.getElementById('compo1').value.trim();
  
  var compoarray = <?php echo json_encode($compositions);?>;
  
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
        $('#compo1').val('');
        $('#compo1').focus();
    }
   
}

//==========================================================================================

function show_data()
{
    var compo = document.getElementById('compo1').value.trim();
    var compo = document.getElementById('min_size').value.trim();
    var compo = document.getElementById('max_size').value.trim();
    var compo = document.getElementById('product_form').value.trim();
    
   
        
            if (window.XMLHttpRequest)
            {
                // code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp=new XMLHttpRequest();
            } 
            else 
            { // code for IE6, IE5
                xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
            }
            xmlhttp.onreadystatechange=function() {
                if (this.readyState==4 && this.status==200) {
                    document.getElementById("datadiv").innerHTML= '';    
                document.getElementById("datadiv").innerHTML=this.responseText;
                //alert(this.responseText);
                }
            }
            xmlhttp.open("GET","/rate_calculation/get_compo_data?q="+compo,true);
            xmlhttp.send();
  
    
}
//==============================================================================================
</script>
@stop