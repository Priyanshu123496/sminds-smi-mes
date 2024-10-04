@extends('shopfloor.Shopfloorhome')
@section('section')

<style>
  .form-control{
    width:100px;
  }
 

.userflex-container2 {
  display: flex;
  flex-direction:row;
      margin:5px;
      padding:0px;
   
  }

  .userflex-container {
  display: flex;
  align-items: center;
  }

  /* On screens that are 600px or less, set the  content: center */
  @media screen and (max-width: 600px) {
    .userflex-container2 {
      justify-content: center;
  }

  }
    
  

</style>
<?php
 $melting_started = count($started_melting_data);
?>
<form method="post" action="{{url('/melting/weight')}}" name="myform" class="form-horizontal" style="min-height:1500px;" >

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<center>
<div style='width:100%;clear:both'>  
<div style='width:55%;float:left;text-align:right'>
         <font size='5px'><b>Galai Shuru</b></font>
</div>
<div style='width:45%;float:right;text-align:right'>
            <input type="submit" id="submit" name="submit" class="btn btn-primary"  value="OK" onclick="return validate_meltingwt();">

</div>
</div>        
<br><br>


<table class='table-bordered table-condensed' style='width:100%'>
        <thead>
            <tr>
                <th>Created At</th>
                <th>Batch No</th>
                <th>Composition</th>
                <th>Copper %</th>
                <th>Copper wt.1</th>
                <th>Copper wt.2</th>
                <th>Copper wt.3</th>
                <th>Copper wt.4</th>
                <th>Zinc wt.1</th>
                <th>Zinc wt.2</th>
                <th>Zinc wt.3</th>
                <th>Zinc wt.4</th>
                <th>Initial Melting Batch Wt.</th>
                <th>Status</th>
                <th>Start Reading</th>
                <th>Stop Reading</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
              <?php
              foreach($melting_batch_data as $mkey => $mvalue)
                {
                ?>
                <tr>
                  <td><?php echo $melting_batch_data[$mkey]->time_m ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->batch_no ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->copper_percentage ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->compo ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->Cu_we1 ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->Cu_we2 ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->Cu_we3 ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->Cu_we4 ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->Zn_we1 ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->Zn_we2 ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->Zn_we3 ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->Zn_we4 ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->Initial_melting_batch_wt ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->status ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->start_reading ;?></td>
                  <td><?php echo $melting_batch_data[$mkey]->stop_reading ;?></td>
                  <td>
                    <?php
                    if($melting_batch_data[$mkey]->status == 'created' && $melting_started <= 0)
                      {
                        ?>
                        <button type='submit' name='start[]' id="submit" class='btn-success btn-xs' value="<?php echo $melting_batch_data[$mkey]->melting_ba_wid ;?>" >START</button> 
                        <?php
                      }
                      if($melting_batch_data[$mkey]->status == 'created')
                      {  
                        ?>
                        <button type='submit' name='delete[]' id="submit" class='btn-danger btn-xs' value="<?php echo $melting_batch_data[$mkey]->melting_ba_wid;?>" ><i class="fa fa-trash-o"></i></button>
                      
                        <?php
                      }
                      if($melting_batch_data[$mkey]->status == 'started')
                      {
                        ?>
                        <button type='submit' name='stop[]' id="submit"  class='btn-danger btn-xs'  value="<?php echo $melting_batch_data[$mkey]->melting_ba_wid;?>" >STOP</button>
                        
                        <input type='hidden' name='idhidden[]' id='idhidden' value="<?php echo $melting_batch_data[$mkey]->melting_ba_wid;?>" />
                        <?php
                      }
                    ?>
                  </td>
                 
                </tr>
                <?php
                }
              ?>
        </tbody>

  </table>
  <hr><br>
  <div class="container-fluid">
        
        

        <!--  -->

        <!-- <hr/> -->

        <div class='userflex-container2'>
        <div style="text-align:center"><label style='font-weight: normal;font-size: 13px;'>Batch No</label>
              <select name="melting_batch_no" id="melting_batch_no" class="form-control input-sm" onchange='display_melting_details(this.value);'>
              <option value="">Select</option>
                  <?php

                      // Iterating through the  array
                      foreach($melting_data_created AS $key => $value)
                      {
                        ?>
                        <option value="<?php echo $melting_data_created[$key]->batch_no; ?>"><?php echo $melting_data_created[$key]->batch_no; ?></option>
                        <?php
                      }
                  ?>
                <option value="<?php echo $batch_no_max; ?>"><?php echo $batch_no_max; ?></option>
              </select>
        </div>  
        <div style="text-align:center;margin-left:10px"><label style='font-weight: normal;font-size: 13px;'>तांबा प.इ.न :</label>
             
               <select name='Cu_pocmb' id='Cu_pocmb'  class="form-control input-sm" onchange="check_mweight(this.value);" > <!-- required -->
              <option value="">Select</option>
              <option value="-1">Old Stock</option>
              <?php foreach($inv_Copper as $key => $value)
                    {                
                        ?>
                        <option value='<?php echo $inv_Copper[$key]->INWID;?>'><?php echo $inv_Copper[$key]->inv_no.'-'.$inv_Copper[$key]->party_name;?></option>
              <?php } ?>  
              </select>  
             
        </div>
        <div style="text-align:center;margin-left:10px"><label style='font-weight: normal;font-size: 13px;'>जस्ता/टिन प.इ.न :</label>
        
             
              <select  name='Zn_pocmb' id='Zn_pocmb'  class="form-control input-sm" onchange="check_mweight(this.value);" > <!-- required -->
              <option value="">Select</option>
              <option value="-1">Old Stock</option>
              <?php foreach($inv_Zinc as $key => $value)
                    {                
                        ?>
                        <option value='<?php echo $inv_Zinc[$key]->INWID;?>'><?php echo $inv_Zinc[$key]->inv_no.'-'.$inv_Zinc[$key]->party_name;?></option>
              <?php } ?> 
              </select>  
             
        </div>
     </div>

     <br>


      <div class='userflex-container'>
      <div>
          <label style='font-weight: normal;font-size: 13px;'>भट्टी के अंदर <br> का वजन  : &nbsp;</label> 
          <input type="number" step="any" name="rmela" id="rmela"  class="form-control input-sm rmela" style="font-weight: bold;" value="0">     
      </div>

      <div>
          <label style='font-weight: normal;font-size: 13px;'>भट्टी के अंदर के मेले <br> में तांबा की मात्रा (%) :&nbsp;</label>  
          <input type="number" step="any" name="compor" id="compor" min="1" class="form-control input-sm">    
      </div>

      <div>
          <label style='font-weight: normal;font-size: 13px;'>नया मेला: <br>(कम्पोझीशन)</label> 
          <select name="compo" id="compo"  class="form-control input-sm" onchange="fillup_CuCombo(this);"> <!-- required="" -->
                <option value="">Compo</option>
               
                <?php foreach($compositions as $composition) 
                     { 
                        ?>
                         <option value="<?php echo $composition->compo_name; ?>"><?php echo $composition->compo_name ; ?></option>

                <?php } ?>
	              <option value="99">CuSi1Mn1</option>
                <option value="95">CuSi-A</option>
              </select>      
      </div>

      <div>
          <label style='font-weight: normal;font-size: 13px;'>नए मेले में <br> तांबा की मात्रा :&nbsp;</label>  
          
          <select name="txtcompo" id="txtcompo"  class="form-control input-sm" > 
            <option value="">Select</option> 
          </select>   
      </div>

</div> 

<div class='userflex-container'>
      <div>
      <input type='button' class="btn btn-primary"  value="Calculate" onclick="Calculate_weight();"/> &nbsp;
      <input type='reset' class="btn btn-primary"  value="Reset"/>
      </div>
</div>

<br><br>

<?php //echo count($purchase_orders_data1) ;

//echo count($purchase_orders_Zinc_meltingStarted); 
//echo count($purchase_orders_Copper_meltingStarted); 
//echo count($purchase_orders_Zinc); 
//echo count($purchase_orders_Copper); 
?>





<div class='userflex-container2'>
           
      <div style="text-align:center"><label style='font-weight: normal;font-size: 13px;'> तांबा :</label>
      <input type="number" step="any" id="txtacop" name="txtacop" class="form-control input-sm" style="font-weight:bold;margin-left:20px" value="0" readOnly>
      </div>

      <div style="text-align:center"><label style='font-weight: normal;font-size: 13px;'> जस्ता/टिन :</label>
      <input type="number" step="any" id="txtazinc" name="txtazinc" class="form-control input-sm" style="font-weight: bold;margin-left:22px" value="0" readOnly>
      </div>

</div> 


<div class='userflex-container2' >
      <div ><label style='font-weight: normal;font-size: 13px;'>1) :</label>
      <input type="number" step="any" name="txtc1" id="txtc1" class="qty1 form-control input-sm" style="font-weight:bold;display:inline" value="0" onclick="weight(this)"  oninput="coptextfun()" onchange="validateCopper('txtc1');"/>
      </div>

      <div><label style='font-weight: normal;font-size: 13px;'>&nbsp;1) :</label>
      <input type="number" step="any" name="txtz1" id="txtz1" class="qty2 form-control input-sm" style="font-weight: bold;display:inline" value="0" onclick="weight(this)" oninput="zinctexfun()" onchange="validateZinc('txtz1');"/>
      </div>

</div> 

<div class='userflex-container2'>
      <div><label style='font-weight: normal;font-size: 13px;'>2) :</label>
      <input type="number" step="any" name="txtc2" id="txtc2" class="qty1 form-control input-sm" style="font-weight:bold;display:inline" value="0" onclick="weight(this)"  oninput="coptextfun()" onchange="validateCopper('txtc2');">
      </div>

      <div><label style='font-weight: normal;font-size: 13px;'>&nbsp;2) :</label>
      <input type="number" step="any" name="txtz2" id="txtz2" class="qty2 form-control input-sm" style="font-weight: bold;display:inline" value="0" onclick="weight(this)" oninput="zinctexfun()" onchange="validateZinc('txtz2');">
      </div>     

</div> 

<div class="userflex-container2">

      <div><label style='font-weight: normal;font-size: 13px;'>3) :</label>
      <input type="number" step="any" name="txtc3" id="txtc3" class="qty1 form-control input-sm" style="font-weight:bold;display:inline" value="0" onclick="weight(this)"  oninput="coptextfun()" onchange="validateCopper('txtc3');">
      </div>

      <div><label style='font-weight: normal;font-size: 13px;'>&nbsp;3) :</label>
      <input type="number" step="any" name="txtz3" id="txtz3" class="qty2 form-control input-sm" style="font-weight: bold;display:inline" value="0" onclick="weight(this)" oninput="zinctexfun()" onchange="validateZinc('txtz3');">
      </div>
</div>

<div class="userflex-container2">

      <div><label style='font-weight: normal;font-size: 13px;'>4) :</label>
      <input type="number" step="any" name="txtc4" id="txtc4" class="qty1 form-control input-sm" style="font-weight:bold;display:inline" value="0" onclick="weight(this)"  oninput="coptextfun()" onchange="validateCopper('txtc4');">
      <hr>
      </div>

      <div><label style='font-weight: normal;font-size: 13px;'>&nbsp;4) :</label>
      <input type="number" step="any" name="txtz4" id="txtz4" class="qty2 form-control input-sm" style="font-weight: bold;display:inline" value="0" onclick="weight(this)" oninput="zinctexfun()" onchange="validateZinc('txtz4');">
      <hr>
       </div>

</div>

<div class='userflex-container2'>
           
      <div style="text-align:center">
      <label style='font-weight: normal;font-size: 13px;'>तांबा कुल</label>
      <input type="number" step="any" id="txttotal" name="txttotal" class="total form-control input-sm" style="font-weight:bold;margin-left:20px" value="0" readOnly  >
      </div>

      <div style="text-align:center">
      <label style='font-weight: normal;font-size: 13px;'>जस्ता/टिन कुल </label>
      <input type="number" step="any" id="totalz" name="totalz" class="totalz form-control input-sm" style="font-weight: bold;margin-left:22px" value="0" readOnly >
      </div>

</div> 

<div class='userflex-container2'>
           
      <div style="text-align:center">
      <label style='font-weight: normal;font-size: 13px;'> तांबा बाकी</label>
      <input type="number" step="any" id="txtcr" name="txtcr" class="txtcr form-control input-sm" style="font-weight:bold;margin-left:20px" value="0" readOnly  >
      </div>

      <div style="text-align:center">
      <label style='font-weight: normal;font-size: 13px;'> जस्ता / टिन बाकी</label>
      <input type="number" step="any" id="txtzr" name="txtzr" class="txtzr form-control input-sm" style="font-weight: bold;margin-left:22px" value="0" readOnly >
      </div>

</div> 

<div class='userflex-container2'>
           
      <div style="text-align:center">
      <label style='font-weight: normal;font-size: 13px;'> कुल मेला</label>
      <input type="number" step="any" id="totalmetal" name="totalmetal" class="totalmetal form-control input-sm" style="font-weight:bold;margin-left:20px;width:100%" value="0" readOnly  >
      </div>

</div> 



</div>

@endsection  
<script language="JavaScript" type="text/javascript" src="/js/jquery-1.2.6.min.js"></script>
<script language="JavaScript" type="text/javascript" src="/js/jquery-ui-personalized-1.5.2.packed.js"></script>
<script language="JavaScript" type="text/javascript" src="/js/sprinkle.js"></script>
<script>
//=========================================================================================

function display_melting_details(batch_no)
{
    if (window.XMLHttpRequest) 
    {
      // code for IE7+, Firefox, Chrome, Opera, Safari
      xmlhttp=new XMLHttpRequest();
    }
    else
    { // code for IE6, IE5
      xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange=function()
    {
          if (this.readyState==4 && this.status==200)
           {
            //alert(this.responseText);
            var temp       = this.responseText;
            var tempobject = JSON.parse(temp);
 
            document.getElementById('Cu_pocmb').value = tempobject[0].copper_purchase_inv_id ;
            document.getElementById('Zn_pocmb').value = tempobject[0].zinc_purchase_inv_id ;
            document.getElementById('compo').value = tempobject[0].compo ;
            fillup_CuCombo(document.getElementById('compo'));
           
            document.getElementById('txtcompo').value = tempobject[0].copper_percentage;
            document.getElementById('txtc1').value = tempobject[0].Cu_we1;
            document.getElementById('txtc2').value = tempobject[0].Cu_we2;
            document.getElementById('txtc3').value = tempobject[0].Cu_we3;
            document.getElementById('txtc4').value = tempobject[0].Cu_we4;

            document.getElementById('txtz1').value = tempobject[0].Zn_we1;
            document.getElementById('txtz2').value = tempobject[0].Zn_we2;
            document.getElementById('txtz3').value = tempobject[0].Zn_we3;
            document.getElementById('txtz4').value = tempobject[0].Zn_we4;

            document.getElementById('txttotal').value = tempobject[0].txttotal;
            document.getElementById('totalz').value = tempobject[0].totalz; 
            document.getElementById('totalmetal').value = tempobject[0].total_kg;
            
            
            

           }

    }
 
   xmlhttp.open("GET","/melting/display_melting_details?q="+batch_no,true);
   xmlhttp.send();
       
}  
//========================================================================================  
function check_mweight(inw_inv_id)
{
///alert(inw_inv_id);
} 

//======================================================================================== 
function fillup_CuCombo(selTag)
{
//alert(drawid.value);
var compo_val = selTag.value;

var x = document.getElementById('txtcompo');
    // Remove old options
    while (x.options.length > 0) {
        x.remove(0);
    }

if (compo_val =="") 
{        
 return;
}

if (window.XMLHttpRequest) 
  {
          // code for IE7+, Firefox, Chrome, Opera, Safari
          xmlhttp=new XMLHttpRequest();
  }
else
  { // code for IE6, IE5
       xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
 {
          if (this.readyState==4 && this.status==200) {            
           

                                  var counter =  parseFloat(this.responseText) ;
                                  //alert(counter);
                                      
                                      // Define the limit as counter + 1, rounded to one decimal place
                                      var lowerlimit  = (counter - 1.5).toFixed(1);
                                      var lowerlimit_val = parseFloat(lowerlimit) ;
                                      var limit = (counter + 1.5).toFixed(1);
                                      var x = document.getElementById('txtcompo');

                                      // Remove old options
                                      while (x.options.length > 0) {
                                          x.remove(0);
                                      }

                                      // Add default 'Select' option
                                      var defaultOption = document.createElement('option');
                                      defaultOption.innerHTML = 'Select';
                                      defaultOption.value = '';
                                      x.appendChild(defaultOption);

                                      // Populate the dropdown with options from counter + 0.1 to counter + 0.9
                                      for (var i = 0; i <= 30; i++) {
                                          var tempValue = (lowerlimit_val + i * 0.1).toFixed(1);
                                           //alert(tempValue);                                         
                                          {
                                              var option = document.createElement('option');
                                              option.innerHTML = tempValue;
                                              option.value = tempValue;
                                              //alert('tempvaluetype' + typeof tempValue );
                                              x.appendChild(option);
                                          }
                                      }

                                      

            ///
          }
 }
   xmlhttp.open("GET","/melting/get_copper_per?q="+compo_val,true);
   xmlhttp.send();
} 

//=======================================================================================
function validate_meltingwt()
{
  ////
  vmelting_batch_no = document.getElementById("melting_batch_no").value;
  vrmela       = document.getElementById("rmela").value;
  vcompor      = document.getElementById("compor").value;
  vcompo       = document.getElementById("compo").value;
  vtxtcompo    = document.getElementById("txtcompo").value;
  vcoppertotal = document.getElementById("txttotal").value;
  vzinctotal   = document.getElementById("totalz").value;      
    
    if(vmelting_batch_no == '' || vmelting_batch_no <=0)
    {
      alert("मेल्टिंग बैच सिलेक्ट कीजिये|");
      document.getElementById("melting_batch_no").focus();
      return false;
    }
    else if(vrmela == '' || vrmela <=0)
    {
      alert("भट्टी के अंदर का वजन एंटर कीजिये|");
      document.getElementById("rmela").focus();
      return false;
    }
    else if(vcompor == '' || vcompor<=0)
    {
      alert("भट्टी के अंदर के मेले में  तांबा की मात्रा एंटर कीजिये|");
      document.getElementById("compor").focus();
      return false;
    }
    else if(vcompo  == '' || vcompo <=0)
    {
      alert("नया मेला एंटर कीजिये|");
      document.getElementById("compo").focus();
      return false;
    }
    else
    {
      return true;
    }
 //Commented by Anjali Omkar :24-07-2023 : accept zeros in individual weights
 /*
 else if(vtxtcompo < 0)
 {
  alert("वैध तांबा की मात्रा एंटर करिये");
  document.getElementById("txtcompo").focus();
  return false;
 }
 else if((vcoppertotal == '' || vcoppertotal <=0) && (vzinctotal == '' || vzinctotal <= 0) )
 {
  alert("वैध तांबा / जस्ता/टिन की मात्रा एंटर करिये");
  return false;
 }
 else
 {
         ////        
    if(document.getElementById('txtacop').value != '' &&  parseFloat(document.getElementById('txtacop').value) > 0)
          {
                coptextfun();

                if((vcoppertotal == '' || vcoppertotal <=0) )
                  {
                    alert("वैध तांबा की मात्रा एंटर करिये");                    
                    return false;
                  }
                else
                {
                  //
                  var coppersuggestion = parseFloat(document.getElementById('txtacop').value);

                      var coppertotal      = parseFloat(document.getElementById('txttotal').value); 

                      var remainder        = Math.abs(parseFloat(coppersuggestion) - parseFloat(coppertotal));


                      if(remainder > 1)
                          {
                              if(coppersuggestion - coppertotal > 1)
                              {
                              alert('तांबा सुझाव के मुताबिक  '+ remainder.toFixed(2) +'  किलोग्राम कम  है' );
                              return false;
                              }

                              if(coppertotal - coppersuggestion > 1)
                              {
                              alert('तांबा सुझाव के मुताबिक  '+ remainder.toFixed(2) +'  किलोग्राम ज्यादा है' );
                              return false;
                              }                
                                      
                          }
                  //
                }
                
          }
          
          if(document.getElementById('txtazinc').value != '' &&  parseFloat(document.getElementById('txtazinc').value) > 0)
          {
            
                zinctexfun();

                if((vzinctotal == '' || vzinctotal <= 0))
                {
                  alert("वैध जस्ता/टिन की मात्रा एंटर करिये");                 
                  return false;
                }
                else
                {
                   ///
                        var zincsuggestion = parseFloat(document.getElementById('txtazinc').value);

                        var zinctotal      = parseFloat(document.getElementById('totalz').value); 

                        var remainder       = Math.abs(parseFloat(zincsuggestion) - parseFloat(zinctotal));

                        if(remainder > 1)
                                {
                                    if(zincsuggestion - zinctotal > 1)
                                    {
                                    alert('जस्ता/टिन सुझाव के मुताबिक  '+ remainder.toFixed(2) +'  किलोग्राम कम  है' );
                                    return false;
                                    }

                                    if(zinctotal - zincsuggestion > 1)
                                    {
                                    alert('जस्ता/टिन सुझाव के मुताबिक  '+ remainder.toFixed(2) +'  किलोग्राम ज्यादा है' );
                                    return false;
                                    }                
                                            
                                }

                   ///
                }

               
          }

 }

 */
} 
//========================================================================================== 
function calc_totalmetal()
{
  var vrmela       = document.getElementById("rmela").value;
  var vtotalcopper = document.getElementById("txttotal").value;
  var vtotalzinc   = document.getElementById("totalz").value;

  if(vrmela == '')
  vrmela = 0;
 
  if(vtotalcopper == '')
  vtotalcopper = 0;

  if(vtotalzinc == '')
  vtotalzinc = 0;
  
  var total = parseFloat(vrmela) + parseFloat(vtotalcopper) + parseFloat(vtotalzinc);

  document.getElementById("totalmetal").value = total;

}  
//==============================================================================================  
function Calculate_weight()
{
  //rmela compor compo txtcompo txtacop txtazinc

  //alert('in');
 
  vrmela    = document.getElementById("rmela").value;
  vcompor   = document.getElementById("compor").value;
  vcompo    = document.getElementById("compo").value;
  vtxtcompo = document.getElementById("txtcompo").value;
 // vtxtacop  = document.getElementById("getElementById").value;
 // vtxtazinc = document.getElementById("txtazinc").value;

 if(vrmela == '' || vrmela <=0)
 {
  alert("भट्टी के अंदर का वजन एंटर करिये ");
  document.getElementById("rmela").focus();
  return false;
 }
 else if(vcompor == '' || vcompor<=0)
 {
  alert("भट्टी के अंदर  के मेले  में तांबा की मात्रा एंटर करिये");
  document.getElementById("compor").focus();
  return false;
 }
 else if(vcompo  == '' || vcompo <=0)
 {
  alert("नया मेला एंटर करिये");
  document.getElementById("compo").focus();
  return false;
 }
 else if(vtxtcompo < 0)
 {
  alert("वैध तांबा की मात्रा एंटर करिये");
  document.getElementById("txtcompo").focus();
  return false;
 }
 else
 {

    var entered_weight    =  vrmela ;
    var copper_percentage =  vcompor;
    var zinc_percentage   = parseFloat(100) - parseFloat(copper_percentage);

    //console.log(zinc_percentage);

    var copper_weight     = (copper_percentage / 100) * entered_weight;  console.log(copper_weight);
    var zinc_weight       = (zinc_percentage / 100) * entered_weight;  console.log(zinc_weight);


    //===================================================================================================

    var new_copper_per_calc   = 0;
    var new_zinc_per_calc     = 0;

    if(vtxtcompo !='' && vtxtcompo > 0 )
     {
      new_copper_per_calc = vtxtcompo ;       
     }
    else
     {
            //new_copper_per_calc = vcompo;
          console.log(vcompo)  ;
          console.log(typeof(vcompo));

          if(vcompo == "CuZn40") 
          {           
            new_copper_per_calc = 60;
          }
          if(vcompo == "CuZn37") 
          {
            new_copper_per_calc = 63;
          }
          if(vcompo == "CuZn35")
          {
            new_copper_per_calc = 65;
          }
          if(vcompo == "CuZn30")
          {
            new_copper_per_calc = 70;
          }
          if(vcompo == "CuZn25")
          {
            new_copper_per_calc = 75;
          }
          if(vcompo == "CuZn20")
          {
            new_copper_per_calc = 80;
          }
          if(vcompo == "CuZn15")
          {
            new_copper_per_calc = 85;
          }
          if(vcompo == "CuZn10")
          {
            new_copper_per_calc = 90;
          }
     }

     console.log(new_copper_per_calc);

     new_zinc_per_calc    = 100 - parseFloat(new_copper_per_calc);

     console.log(new_zinc_per_calc);

    //===================================================================================================
    console.log(parseFloat(vcompor));
    console.log(parseFloat(new_copper_per_calc));
    if(parseFloat(vcompor) > parseFloat(new_copper_per_calc)) // if zinc % is to be increased
    {
    //  alert('in1');
    //  console.log((parseFloat(copper_weight) *  parseFloat(new_zinc_per_calc)));
    //  console.log(100 - parseFloat(new_zinc_per_calc));

       var new_total_weight = (parseFloat(copper_weight) *  parseFloat(new_zinc_per_calc))/(100 - parseFloat(new_zinc_per_calc));
    //   console.log(new_total_weight);



       var final_weight =  new_total_weight - zinc_weight;
     //  console.log(final_weight);
       document.getElementById("txtazinc").value = final_weight.toFixed(2) ;//Math.round(final_weight);
       document.getElementById("txtacop").value = 0;
       document.getElementById("txtc1").readOnly = true;
       document.getElementById("txtc2").readOnly = true;
       document.getElementById("txtc3").readOnly = true;
       document.getElementById("txtc4").readOnly = true;

       document.getElementById("txtc1").value = 0;
       document.getElementById("txtc2").value = 0;
       document.getElementById("txtc3").value = 0;
       document.getElementById("txtc4").value = 0;

       document.getElementById("txtz1").readOnly = false;
       document.getElementById("txtz2").readOnly = false;
       document.getElementById("txtz3").readOnly = false;
       document.getElementById("txtz4").readOnly = false;
    }
    else // if zinc % is to be reduced
    {
     // alert('in2');
      var new_total_weight = (parseFloat(zinc_weight) * parseFloat(new_copper_per_calc))/(100 - parseFloat(new_copper_per_calc));
      console.log(new_total_weight);

       var final_weight =  new_total_weight - copper_weight;
       console.log(final_weight);
       document.getElementById("txtacop").value = final_weight.toFixed(2) ;
       document.getElementById("txtazinc").value = 0;
       document.getElementById("txtz1").readOnly = true;
       document.getElementById("txtz2").readOnly = true;
       document.getElementById("txtz3").readOnly = true;
       document.getElementById("txtz4").readOnly = true;

       document.getElementById("txtz1").value = 0;
       document.getElementById("txtz2").value = 0;
       document.getElementById("txtz3").value = 0;
       document.getElementById("txtz4").value = 0;

       document.getElementById("txtc1").readOnly = false;
       document.getElementById("txtc2").readOnly = false;
       document.getElementById("txtc3").readOnly = false;
       document.getElementById("txtc4").readOnly = false;
    }
 }

}
//==================================================================================================================
//insert_weight_entry(data , deviceid , woId , bundleNo  , pid , netWt);
function insert_weight_entry(weight , deviceid , screen_name , batch_no ,  vcompo , vempty_param )
{
	//alert(weight);
	if (window.XMLHttpRequest)
	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	} 
	else 
	{ // code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}

	xmlhttp.onreadystatechange=function() 
	{
		if (this.readyState==4 && this.status==200)
		{
			//alert(this.responseText);
			console.log('data inserted');
		}
	}
	xmlhttp.open("GET","/melting/insert_weight_entry?weight=" + weight + "&devid=" + deviceid + "&screen=" + screen_name + "&batchno=" + batch_no + "&compo=" + vcompo + "&table_name=" + 'melting_batch_wt' ,true);
	xmlhttp.send();
}

//=========================================================================================================================================

function weight(x)
{
  console.log(x);
						 $.get('weight/pytn_wht', function(data)
							{
                data = parseFloat(data);
                var batch_no = document.getElementById('melting_batch_no').value;
                var vcompo = document.getElementById('compo').value;
                //data = 71.50;
                insert_weight_entry(data , 5 , 'Galai Shuru' , batch_no  , vcompo , 0);
												 if(parseFloat(data)> parseFloat(200) && parseFloat(data) < parseFloat(250))
															 {
															 alert('Overloaded WT');
															 }
															 else if(parseFloat(data) == parseFloat(60000))
															 {
															 alert('Weighing machine is Off');
															 }
                               
															 else if(parseFloat(data) > parseFloat(655))
															 {
																	x.value = 0;
															 }
															 else
															 {
																	x.value = parseFloat(data) ;
															 }

}); 
}
//======================================================================================================================================

function coptextfun()
{
  var sum = 0;

  var copper_suggestion = document.getElementsByClassName("txtacop").value;
  const qty1collection  = document.getElementsByClassName("qty1"); 
  var qty1counter       = qty1collection.length;

  for(var i = 0 ; i < qty1counter ; i++)
     {
      var tempcolval = qty1collection[i].value;
      if(tempcolval == '')
      tempcolval = 0;
      sum += parseFloat(tempcolval);
     }
     
     //sum of entered metal slabs wt
     document.getElementById('txttotal').value = parseFloat(sum);

     //pending metal wt to be entered
     var temp = parseFloat(document.getElementById('txtacop').value) - parseFloat(document.getElementById('txttotal').value);
     document.getElementById('txtcr').value =  temp.toFixed(2); //parseFloat(document.getElementById('txtacop').value) - parseFloat(document.getElementById('txttotal').value);

     document.getElementsByClassName("qty1").readOnly = true;

     
     calc_totalmetal();

}

//============================================================================================================================

function validateCopper(id)
{
  var tempval = document.getElementById('txtcr').value;
  if(document.getElementById('txtcr').value !='' &&   parseFloat(document.getElementById('txtcr').value) < -1   ) // alert('तांबा  जस्ता/टिन के मुताबिक  '+copex.toFixed(3) +'  किलोग्राम ज्यादा है' );
        {
          alert('तांबा  जस्ता/टिन के मुताबिक  '+ Math.abs(tempval) +'  किलोग्राम ज्यादा है' );
          document.getElementById(id).value = 0;
          coptextfun();
          return false;
        }
  
}

//============================================================================================================================


function validateZinc(id)
{
  var tempval = document.getElementById('txtzr').value;
  if(document.getElementById('txtzr').value !='' &&   parseFloat(document.getElementById('txtzr').value) < -1) // alert('तांबा  जस्ता/टिन के मुताबिक  '+copex.toFixed(3) +'  किलोग्राम ज्यादा है' );
        {
          alert('जस्ता/टिन  तांबा के मुताबिक  '+ Math.abs(tempval) +'  किलोग्राम ज्यादा है' );
          document.getElementById(id).value = 0;
          zinctexfun();
          return false;
        }
}

//============================================================================================================================

function zinctexfun()
{
  var sum = 0;

  const qty2collection = document.getElementsByClassName("qty2");
  var qty2counter      = qty2collection.length;

  for(var i = 0 ; i < qty2counter ; i++)
     {
      var tempzincval = qty2collection[i].value;
      if(tempzincval == '') 
      tempzincval = 0;
      sum +=  parseFloat(tempzincval);
     }
     //sum of entered metal slabs wt
     document.getElementById('totalz').value = parseFloat(sum);   

     //pending metal wt to be entered
     var temp = parseFloat(document.getElementById('txtazinc').value) - parseFloat(sum);

     document.getElementById('txtzr').value =  temp.toFixed(2); //parseFloat(document.getElementById('txtazinc').value) - parseFloat(sum);
     calc_totalmetal();

  }




//========================================================================================================================================

</script>
 

 
