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
                <label class="control-label" >Party Name<font color='red'>*</font></label>
                <input onfocus="this.select();"  class="form-control" list="party_name" name="party_name" id="party_name1" value="<?php echo $party_name?>" style="width:190px;">
                <datalist id="party_name" name="party_name">
                   
                    <?php
                          foreach ($sundry_debtors as $key => $value)
                            {
                            echo "<option value='".$sundry_debtors[$key]->party_name."' >".$sundry_debtors[$key]->party_name."</option>";
                            }
                            ?>
                            </datalist>
                        </div>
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
        <label  class="control-label" for="quantity" style='text-align:right'>Quantity<font color='red'>*</font></label>       
        <input type="text" name="quantity" id="quantity" step='any' value='<?php echo $quantity;?>' required class="form-control input-sm" style='width:100px' >
        </div>
        
      
  
        <div>
        <label  class="control-label" for="product_form" style='text-align:right'>Product Form<font color='red'>*</font></label>
            <select name="product_form" id="product_form" required class="form-control input-sm" style='width:100px' >
                <option value="wire" <?php if($product_form == 'wire') { ?> selected <?php } ?>>Wire</option>
                <option value="strip" <?php if($product_form == 'strip') { ?> selected <?php } ?>>Strip</option> 
            </select>
        </div>

        <div>
        <label  class="control-label" for="hardness" style='text-align:right'>Hardness<font color='red'>*</font></label> 
        <select name="hardness" id="hardness" required class="form-control input-sm" style='width:55px' >
                <option value="SOFT"  <?php if($hardness == 'SOFT') { ?>selected <?php } ?>  >SOFT</option>
                <option value="QH" <?php if($hardness == 'QH') { ?>selected <?php } ?>>QH</option> 
                <option value="HH" <?php if($hardness == 'HH') { ?>selected <?php } ?>>HH</option> 
                <option value="HARD" <?php if($hardness == 'HARD') { ?>selected <?php } ?>>HARD</option> 
                <option value="EXTRA_HARD" <?php if($hardness == 'EXTRA_HARD') { ?>selected <?php } ?>>EXTRA_HARD</option> 
                <option value="SPRING_HARD" <?php if($hardness == 'SPRING_HARD') { ?>selected <?php } ?>>SPRING_HARD</option> 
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
            //print_r($compo_rate_diff_data);exit;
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

            

            $cu_rate = $compo_rate_data[0]->cu_rate ?? 0;
            $cu_diff = $compo_rate_diff_data[0]->cu_rate_diff ?? 0;
            
            $zn_rate = $compo_rate_data[0]->zn_rate ?? 0;
            $zn_diff = $compo_rate_diff_data[0]->zn_rate_diff ?? 0;
            
            $sn_rate = $compo_rate_data[0]->sn_rate ?? 0;
            $sn_diff = $compo_rate_diff_data[0]->sn_rate_diff ?? 0;
            
            $pb_rate = $compo_rate_data[0]->pb_rate ?? 0;
            $pb_diff = $compo_rate_diff_data[0]->pb_rate_diff ?? 0;
            
            $ni_rate = $compo_rate_data[0]->ni_rate ?? 0;
            $ni_diff = $compo_rate_diff_data[0]->ni_rate_diff ?? 0;
            
            $fe_rate = $compo_rate_data[0]->fe_rate ?? 0;
            $fe_diff = $compo_rate_diff_data[0]->fe_rate_diff ?? 0;
            
            $p_rate = $compo_rate_data[0]->p_rate ?? 0;
            $p_diff = $compo_rate_diff_data[0]->p_rate_diff ?? 0;
            
            $al_rate = $compo_rate_data[0]->al_rate ?? 0;
            $al_diff = $compo_rate_diff_data[0]->al_rate_diff ?? 0;
            
            $mn_rate = $compo_rate_data[0]->mn_rate ?? 0;
            $mn_diff = $compo_rate_diff_data[0]->mn_rate_diff ?? 0;
            
            $bi_rate = $compo_rate_data[0]->bi_rate ?? 0;
            $bi_diff = $compo_rate_diff_data[0]->bi_rate_diff ?? 0;
            
            $si_rate = $compo_rate_data[0]->si_rate ?? 0;
            $si_diff = $compo_rate_diff_data[0]->si_rate_diff ?? 0;
            
            $Ars_rate = $compo_rate_data[0]->Ars_rate ?? 0;
            $Ars_diff = $compo_rate_diff_data[0]->Ars_rate_diff ?? 0;
            
            $s_rate = $compo_rate_data[0]->s_rate ?? 0;
            $s_diff = $compo_rate_diff_data[0]->s_rate_diff ?? 0;
            
            $elements = [
                'Copper' => ['per' => $cu_per, 'required' => $cu_required, 'rate' => $cu_rate , 'diff' => $cu_diff],
                'Zinc' => ['per' => $zn_per, 'required' => $zn_required, 'rate' => $zn_rate , 'diff' => $zn_diff],
                'Tin' => ['per' => $sn_per, 'required' => $sn_required, 'rate' => $sn_rate , 'diff' => $sn_diff],
                'Lead' => ['per' => $pb_per, 'required' => $pb_required, 'rate' => $pb_rate , 'diff' => $pb_diff],
                'Nickel' => ['per' => $ni_per, 'required' => $ni_required, 'rate' => $ni_rate , 'diff' => $ni_diff],
                'Iron' => ['per' => $fe_per, 'required' => $fe_required, 'rate' => $fe_rate , 'diff' => $fe_diff],
                'Phosphorus' => ['per' => $p_per, 'required' => $p_required, 'rate' => $p_rate , 'diff' => $p_diff],
                'Aluminum' => ['per' => $al_per, 'required' => $al_required, 'rate' => $al_rate , 'diff' => $al_diff],
                'Manganese' => ['per' => $mn_per, 'required' => $mn_required, 'rate' => $mn_rate , 'diff' => $mn_diff],
                'Bismuth' => ['per' => $bi_per, 'required' => $bi_required, 'rate' => $bi_rate , 'diff' => $bi_diff],
                'Silicon' => ['per' => $si_per, 'required' => $si_required, 'rate' => $si_rate , 'diff' => $si_diff],
                'Arsenic' => ['per' => $Ars_per, 'required' => $Ars_required, 'rate' => $Ars_rate , 'diff' => $Ars_diff],
                'Sulfur' => ['per' => $s_per, 'required' => $s_required, 'rate' => $s_rate , 'diff' => $s_diff],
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
                          
                          //  echo $data['rate'] ; echo '<br>'; echo $data['diff'];echo '<br>';
                             $total_rate = (float)$data['rate'] +  (float)$data['diff'];
                             $calculation = ((float)$data['per'] / 100) * (float)$total_rate  ; 
                           
                            $BASIC_AMOUNT += $calculation;
                        
                        }
                    }
                      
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

                        $rate_consideration_amt  = $rate_consideration[0]->rate_consideration;

                        $finalTotal = $subtotal + $vspecial_alloy_premium + $vquantity_based_premium + $vsize_premium + $vhardness_based_premium + $vmics + $rate_consideration_amt;

                        $finalTotal = round($finalTotal ,2);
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