@extends('shopfloor.Shopfloorhome')
@section('section')
<style>
 .flex-container {
  display: flex;
  justify-content: space-around;;
}

.flex-container > div {
  width:150px;
  margin:2px;
  text-align: center;
  font-size:13px;
  font-weight:bold
}

.endflex-container{
 
  display:flex;
  justify-content: end;
  
}

.endflex-container > div {  
  width: 300px;
  margin: 2px;
  text-align: center;
  font-size: 13px;
  font-weight:bold
}


.form-control{
  padding-right:0px;
}
</style>
<?php 
   
?>

<form id="form" method="post" action="{{action('meltingController@m_index')}}"  class="form"> <!-- onsubmit="return submit_check()" -->

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
  <div class="table-responsive">
  <body>
  <center>
    <font size='5px'><b>Galai Vajan/khatam</b></font><br>
    <?php 

   

    //Anjali Omkar :06-05-2023 : If melting is started then only button should be visible to user else hide
    if(strtoupper($melting_status) == 'STARTED') { ?>
    <!-- <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Stop' onclick="return confirm('Are you sure?');"> -->
    
  </center>
  <hr/>
  <div  class='table-responsive' style='width:98%;margin:1%;overflow-x:auto;overflow-y:auto;border:1px solid #ddd;max-height:35em;padding:0px'>
  <table class='table-bordered table-condensed' style='width:100%;border:1px solid #ddd;line-height:12px' cellpadding='0' cellspacing='0' style='text-align:right;overflow:auto;padding:0px;margin:0px'>
  <tr>
     <!--  <th>ID</th>           -->
      <th>Batch No.</th>

      <th>Composition</th>
      <th>Copper %</th>

      <th>Brass Wt</th>
      <th>Brass Compo</th>
      
      <th>Zinc Wt</th>
      <th>Copper Wt</th>

      <th>Total Weight</th>
  </tr>


  <?php
  foreach($last_5entries_data as $lkey => $ldata )
    {
      $lmelting_batch_no  = $last_5entries_data[$lkey]->melting_batch_no;
      $lmelting_compo     = $last_5entries_data[$lkey]->melting_compo;
      $lcopper_percentage = $last_5entries_data[$lkey]->copper_percentage;
      $lbrass_wt          = $last_5entries_data[$lkey]->brass_wt;

      $lbrass_compo       = $last_5entries_data[$lkey]->brass_compo;
      $lzinc_wt           = $last_5entries_data[$lkey]->zinc_wt;
      $lcopper_wt         = $last_5entries_data[$lkey]->copper_wt;

      $lcopper_purchase_inv_id = $last_5entries_data[$lkey]->copper_purchase_inv_id;
      $lzinc_purchase_inv_id   = $last_5entries_data[$lkey]->zinc_purchase_inv_id;
      $lbrass_purchase_inv_id  = $last_5entries_data[$lkey]->brass_purchase_inv_id;

  ?>
  <tr>
     <!--  <td><?php //echo $last_5entries_data[$lkey]->ID ;?></td> -->
      <td><?php echo $lmelting_batch_no; ;?></td>

      <td><?php echo $lmelting_compo; ;?></td>
      <td><?php echo $lcopper_percentage ;?></td>

      <td><?php echo $lbrass_wt ;?></td>
      <td><?php echo $lbrass_compo ;?></td>

      <td><?php echo $lzinc_wt ;?></td>
      <td><?php echo $lcopper_wt ;?></td>
      <td><?php $total_weight =  $lbrass_wt + $lzinc_wt + $lcopper_wt ; echo $total_weight;?></td>

  </tr>
  

  <?php

    }
  ?>
</table>
</div>


  <?php 
  
  ?>
    <center>
  		<br><br>

     

      <?php 
       $com = 0; 
      if($melting_status == 'started' || $melting_status == 'Started' ) {   ?>    

        <input type='hidden' name='GradeHidden' id='GradeHidden' value='<?php echo $Grade; ?>' />
        
        <?php
         foreach($compositions as $composition) 
         {
            if($composition->compo_name == $Grade)
            {
              preg_match('/\d+/', $composition->compo_name, $matches);
              $number = isset($matches[0]) ? (int)$matches[0] : 0;
              
              // Calculate the copper percentage
              $com = 100 - $number;
            }
         }

         ?>
        <div class="container" ><!--container starts here  -->

        <div class="flex-container" >
              <div>
              <label style='font-weight: normal;font-size: 13px;'>तांबा प.इ.न :</label>
              <select name='Cu_pocmb' id='Cu_pocmb'  class="form-control input-sm" >
               <option value="">Select</option> 
              
              <?php
              if($melting_status =='started')
              {
                if(count($max_melting_wt_data) > 0)
                  {
                      if($max_melting_wt_data[0]->copper_purchase_inv_id == -1)
                          {
                            ?>
                            <option value="-1" selected >Old Stock</option>
                            <?php
                          }
                          foreach($inv_Copper as $key => $value)
                          {                
                              ?>
                              <option value='<?php echo $inv_Copper[$key]->INWID;?>' <?php if($max_melting_wt_data[0]->copper_purchase_inv_id == $inv_Copper[$key]->INWID ) { ?> selected <?php } ?>  ><?php echo $inv_Copper[$key]->inv_no.'-'.$inv_Copper[$key]->party_name;?></option>
                    <?php }    
                          
                     

                        
                  }
                else
                  {
                      if($melting->copper_purchase_inv_id == -1)
                          {
                            ?>
                            <option value="-1" selected >Old Stock</option>
                            <?php
                          }
                          foreach($inv_Copper as $key => $value)
                          {                
                              ?>
                              <option value='<?php echo $inv_Copper[$key]->INWID;?>' <?php if($melting->copper_purchase_inv_id == $inv_Copper[$key]->INWID ) { ?> selected <?php } ?>  ><?php echo $inv_Copper[$key]->inv_no.'-'.$inv_Copper[$key]->party_name;?></option>
                              <?php
                          }       
                  }  
              }
              
             ?>  
              </select>  

              </div>


              <div>
              <label style='font-weight: normal;font-size: 13px;'>जस्ता/टिन प.इ.न :</label>    
              <select  name='Zn_pocmb' id='Zn_pocmb'  class="form-control input-sm" >
              <option value="">Select</option> 
              <?php 
              if($melting_status =='started')
              {
                if(count($max_melting_wt_data) > 0)
                  {
                      if($max_melting_wt_data[0]->zinc_purchase_inv_id == -1)
                          {
                            ?>
                            <option value="-1" selected >Old Stock</option>
                            <?php
                          }
                          foreach($inv_Zinc as $key => $value)
                          {                
                              ?>
                              <option value='<?php echo $inv_Zinc[$key]->INWID;?>' <?php if($max_melting_wt_data[0]->zinc_purchase_inv_id == $inv_Zinc[$key]->INWID ) { ?> selected <?php } ?>  ><?php echo $inv_Zinc[$key]->inv_no.'-'.$inv_Zinc[$key]->party_name;?></option>
                              <?php 
                          }   
                  }
                else
                  {
                      if($melting->zinc_purchase_inv_id  == -1)
                          {
                            ?>
                            <option value="-1" selected >Old Stock</option>
                            <?php
                          }
                          foreach($inv_Zinc as $key => $value)
                          {                
                              ?>
                              <option value='<?php echo $inv_Zinc[$key]->INWID;?>' <?php if($melting->zinc_purchase_inv_id  == $inv_Zinc[$key]->INWID ) { ?> selected <?php } ?>  ><?php echo $inv_Zinc[$key]->inv_no.'-'.$inv_Zinc[$key]->party_name;?></option>
                              <?php
                          }       
                  }  
              }


               ?>  
              </select>    
              </div>
              
             
              <div>
              <label style='font-weight: normal;font-size: 13px;'>पीतल प.इ.न :</label>    
              <select  name='brass_pocmb' id='brass_pocmb'  class="form-control input-sm" > 
              <option value="">Select</option>     
              <?php
              if($melting_status =='started')
                {
                  ?>
                  <option value="-1" <?php if($max_melting_wt_data[0]->brass_purchase_inv_id == -1) { ?> selected <?php } ?> >Old Stock</option>
                  <?php
                }
              foreach($inv_Brass as $key => $value)
                        {                
                            ?>
                             <option value='<?php echo $inv_Brass[$key]->INWID;?>' <?php if($max_melting_wt_data[0]->brass_purchase_inv_id == $inv_Brass[$key]->INWID ) { ?> selected <?php } ?>  ><?php echo $inv_Brass[$key]->inv_no.'-'.$inv_Brass[$key]->party_name;?></option>
                            <?php
                        }
                  
              
             
              
                    
                    ?>  
              </select>      

              </div>
              &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
              &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
              &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
              &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
              &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
              &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
        </div>  

        <br><br><br>
        <div class="flex-container">
          <!--  <div><font style="text-align:left">भट्ठी न.(Furnace No.)</font></div> -->
           <div><font style="text-align:left">गलाइ न.(Galai No.)</font></div>
           <div><font style="text-align:left">गलाइ रेश्यो(Melting Compo)</font></div>
           <div><font style="text-align:left">मेले में तांबा की मात्रा (Melting Compo)</font></div>
           <div><font style="text-align:left">टोटल वजन(Total QTY) </font></div>

        </div>

        <div class="flex-container">              
                <div>
                  <input class="form-control input-sm" name="galai_no" value="<?php echo $Batch_No;?>" id="galai_no" autocomplete="off" readOnly  required></div>
                <div>
                  <input type="text" readOnly  class="form-control input-sm"  name="melting_compo" id="melting_compo" value="<?php echo $com;?>" /> 
                </div> 
                <!--14-09-2023 : Anjali Omkar : added onchange function to refresh weight suggestions -->
                <div>
			<select class="form-control input-sm" name="compo" id="compo" required onchange="comtextfun()">
        		<option value="" disabled selected>"Select"</option>
        			@for($i = 0.1; $i <= 1; $i += 0.1)
            				<option value="{{ $com + $i }}">{{ $com + $i }}</option>
        			@endfor
    				</select>
                </div>  
                <div>
                                           <?php
                                            if($Total_Kg_Melted == 0)
                                              {
                                            ?>
                                            <td><input  class="form-control input-sm" type="number" step="0.01" name="total_qty" value="<?php echo $total_mela;?>" id="total_qty"  autocomplete="off"; readonly></td>
                                            <?php
                                              }
                                              else
                                              {
                                            ?>
                                            <td><input  class="form-control input-sm" type="number" step="0.01" name="total_qty" value="<?php echo $Total_Kg_Melted;?>" id="total_qty"  autocomplete="off"; readonly></td>
                                            <?php
                                              }

  				                                  ?> 
              
                </div> 
        </div>
             
        </div>  				
  		
      <br>
      <br>

      <div class="endflex-container">
              <div style="width:255px">जस्ता बाकी <input class="form-control input-sm txtzr" type="number" step='any' name="txtzr" id="txtzr"  value=0 style="background-color:black; color:lime;font-weight: bold;" readonly></div>
              <div style="width:255px">तांबा बाकी <input class="form-control input-sm txtcr" type="number" step='any' name="txtcr" id="txtcr" value=0 style="background-color:black; color:lime;font-weight: bold;" readonly></div>
      </div>

      <div class="endflex-container">
              <div>Tick</div>
              <div>पीतल वजन</div>
              <div>पीतल में  तांब %</div>
              <div>जस्ता वजन</div>
              <div> तांबा वजन</div>             
      </div>

      <div class="endflex-container">
              <div>
                <input type="radio" name="group1" id="radiobr" value="Brass" checked="checked" onclick="check(this)" />
              </div>
              <div>
                <input class="form-control input-sm qty3" type="number" step='any'name="txtb1" id="txtb1"   value=0 onclick="weight(this)">
              </div>
              <div>
                <input class="form-control input-sm comp2"  type="number" step='any'name="txtcomp2" id="txtcomp2"  value=0 onchange ="comtextfun()">
              </div>
              <div>
                <input class="form-control input-sm qty2" type="number" step='any'name="txtz1" id="txtz1"   value=0 onclick="weight(this)" onfocusout ="comtextfun()">
              </div>
              <div>
                <input class="form-control input-sm qty1" type="number" step='any' name="txtc1" id="txtc1"  value=0 onclick="weight(this)" onfocusout ="comtextfun()" >
              </div>
      </div>

      <div class="endflex-container">
              <div></div>
              <div></div>
              <div></div>
              <div>जस्ता</div>
              <div> तांबा</div>             
      </div>


      <div class="endflex-container">
            <div>
            <input type="radio" name="group1" id="radiocu"  value="Copper" onclick="check(this)" />
            </div>

            <div></div>
            <div></div>

            <div><input class="form-control input-sm qty2" type="number" step='any'name="txtz2" id="txtz2"  style ="background-color:Black" value=0 onclick="weight(this)" onfocusout ="comtextfun()"></div>
            <div><input class="form-control input-sm qty1" type="number" step='any' name="txtc2" id="txtc2" value='0'  style =" background-color: Black" value=0 onclick="weight(this)" onfocusout ="comtextfun()"></div>

      </div>


      <div class="endflex-container">
              <div></div>
              <div></div>
              <div></div>
              <div>जस्ता</div>
              <div> तांबा</div>             
      </div>


      <div class="endflex-container">
            <div>
            <input type="radio" name="group1" id="radio_all"  value="Copper" onclick="check(this)" />
            </div>

            <div></div>
            <div></div>

            <div><input class="form-control input-sm qty2" type="number" step='any'name="ZnAll" id="ZnAll"  style ="background-color:Black" value=0 onclick="weight(this)" onfocusout ="comtextfun()"></div>
            <div><input class="form-control input-sm qty1" type="number" step='any' name="CuAll" id="CuAll" value='0'  style =" background-color: Black" value=0 onclick="weight(this)" onfocusout ="comtextfun()"></div>

      </div>

      <div class="container my-5">
        <input type="submit" id="submit" name='submit' class="btn btn-primary" value='Add' onclick="return submit_check();";>
       
      </div>


      </div>
      </center>
      <?php 
     
      }
      else
      {?>
        <center><div class='alert alert-danger' role='alert' style='font-size:16px'>पहले गलाई मेले में एंट्री करिये ! </div></center>  
      <?php

      }
      ?>
        <input type="hidden" name="hidden_copper_percentage" id="hidden_copper_percentage" value="<?php echo $com;?>"/>
  		</center>
      <?php }
         else {
                   ?>
                         <div class="alert alert-warning">
                            <strong>पहले गलाइ शुरु कीजिये !</strong> 
                          </div>
                   <?php
         }
      ?> 

  	</form>
    @endsection
</div>
<script>
//Added By Anjali Omkar
window.onload = function() { fillup_CuCombo();};
  
//========================================================================
function fillup_CuCombo()
{
  var compo_val =  document.getElementById('GradeHidden').value; 
  var vhidden_copper_percentage = document.getElementById('hidden_copper_percentage').value; 
 
  var x = document.getElementById('compo');
      // Remove old options
      while (x.options.length > 0) {
          x.remove(0);
      }

  if(compo_val =="") 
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
                                      var x = document.getElementById('compo');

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
                                              x.appendChild(option);
                                          }

                                         
                                          if (parseFloat(vhidden_copper_percentage) === parseFloat(tempValue)) 
                                          {
                                              option.selected = true;
                                          }
                                      }

                                      

            ///
          }
 }
   xmlhttp.open("GET","/melting/get_copper_per?q="+compo_val,true);
   xmlhttp.send();
}

//Added By Anjali Omkar fill up copper percentage in compo dropdown $Grade
// function fillup_CuCombo()
// {
//   var vhidden_copper_percentage = document.getElementById('hidden_copper_percentage').value; 

//   //alert(vhidden_copper_percentage);
  
//   if(parseFloat(vhidden_copper_percentage) <= parseFloat(0))
//   {
//     vhidden_copper_percentage = document.getElementById('melting_compo').value;
//   }
//   //alert(vhidden_copper_percentage);

//   var init_counter = document.getElementById('melting_compo').value; 
     
//   var counter      = document.getElementById('melting_compo').value; 

//  // alert(vhidden_copper_percentage);

//   var limit   = parseFloat(counter) + 1;
//   limit       = limit.toFixed(1);
//   var x = document.getElementById('compo');

// while(x.length != 0) // remove old
// {
//  x.remove(x.length-1);
// }

// var tempoption   = document.createElement('option');
//                  tempoption.innerHTML = 'Select';
//                  tempoption.value     = '';
//                  x.appendChild(tempoption);
                 
// var temp = 0;

// var option = document.createElement('option');
//                   option.innerHTML = parseFloat(init_counter) ;
//                   option.value =  parseFloat(init_counter) ;
// 									x.appendChild(option);
                  
//                   if(parseFloat(vhidden_copper_percentage) == parseFloat(init_counter))
//                   {
//                     document.getElementById('compo').value = parseFloat(init_counter);
//                   }

// for(var ancounter = 0 ; ancounter < 9 ; ancounter++)
// 	{ 
//                   var temp  =  parseFloat(counter) + parseFloat(0.1);
//                   temp      = temp.toFixed(1);
//                   var option = document.createElement('option');
//                   option.innerHTML = parseFloat(temp) ;
//                   option.value = parseFloat(temp) ;
// 									x.appendChild(option);
                 

//                   if(parseFloat(vhidden_copper_percentage) == parseFloat(temp))
//                   {
//                     document.getElementById('compo').value = parseFloat(temp);
//                   }

//                   counter = parseFloat(temp);
//   }           

//   var option = document.createElement('option');
//                   option.innerHTML = parseFloat(limit) ;
//                   option.value =  parseFloat(limit) ;
// 									x.appendChild(option);
//                  // counter = parseFloat(temp);

//                   //alert(vhidden_copper_percentage );
//                   //alert(limit);
//                   if(parseFloat(vhidden_copper_percentage) == parseFloat(limit))
//                   {
//                     document.getElementById('compo').value = parseFloat(limit);
//                   }

// } 


//========================================================================
	function admSelectCheck(nameSelect)
{
    console.log(nameSelect);
    if(nameSelect){
        admOptionValue = document.getElementById("compo").value;
        if(admOptionValue == 'CuSn2' || admOptionValue == 'CuSn5' || admOptionValue == 'CuSn7') {
            //document.getElementById("txtp2").style.display = "block";
			      document.getElementById("txtp1").style.display = "block";
        }
        else{
            //document.getElementById("txtp2").style.display = "none";
			      document.getElementById("txtp1").style.display = "none";
        }
    }
    else{
       //document.getElementById("txtp2").style.display = "none";
			document.getElementById("txtp1").style.display = "none";
    }
}
</script>
<script>
function check(radsel) {
  if(radsel.id == 'radiocu')
  {
    document.getElementById('txtcomp2').disabled = true;
    document.getElementById('txtcomp2').value = 0;
    document.getElementById('txtcomp2').style.backgroundColor = "black";
    document.getElementById('txtb1').disabled = true;
    document.getElementById('txtb1').value = 0;
    document.getElementById('txtb1').style.backgroundColor = "black";
    document.getElementById('txtc1').disabled = true;
    document.getElementById('txtc1').value = 0;
    document.getElementById('txtc1').style.backgroundColor = "black";
    document.getElementById('txtz1').disabled = true;
    document.getElementById('txtz1').value = 0;
    document.getElementById('txtz1').style.backgroundColor = "black";

    document.getElementById('txtc2').disabled = false;
    document.getElementById("txtc2").readOnly = false;
    document.getElementById('txtc2').style.backgroundColor = "white";
    document.getElementById('txtz2').disabled = false;
    document.getElementById("txtz2").readOnly = false;
    document.getElementById('txtz2').style.backgroundColor = "white";
    document.getElementById('txtzr').value = 0;
    document.getElementById('txtcr').value = 0; 

    document.getElementById('CuAll').disabled = true;
    document.getElementById("CuAll").readOnly = true;
    document.getElementById('CuAll').style.backgroundColor = "black";
    document.getElementById('CuAll').value = 0; 

    document.getElementById('ZnAll').disabled = true;
    document.getElementById("ZnAll").readOnly = true;
    document.getElementById('ZnAll').style.backgroundColor = "black";
    document.getElementById('ZnAll').value = 0;
    
    //04-05-2023 : Anjali Omkar : Make brass optional if second  radio button is selected
      document.getElementById("brass_pocmb").value = '-1';

  }
  else if(radsel.id == 'radiobr')
  {
    document.getElementById('txtcomp2').disabled = false;
    document.getElementById('txtcomp2').value = 0;
    document.getElementById('txtcomp2').style.backgroundColor = "white";
    document.getElementById('txtb1').disabled = false;
    document.getElementById('txtb1').value = 0;
    document.getElementById('txtb1').style.backgroundColor = "white";
    document.getElementById('txtc1').disabled = false;
    document.getElementById('txtc1').value = 0;
    document.getElementById('txtc1').style.backgroundColor = "white";
    document.getElementById("txtc1").readOnly = false;
    document.getElementById('txtz1').disabled = false;
    document.getElementById('txtz1').value = 0;
    document.getElementById('txtz1').style.backgroundColor = "white";
    document.getElementById("txtz1").readOnly = false;

    document.getElementById('txtc2').disabled = true;
    document.getElementById('txtc2').value = 0;
    document.getElementById('txtc2').style.backgroundColor = "black";
    document.getElementById('txtz2').disabled = true;
    document.getElementById('txtz2').value = 0;
    document.getElementById('txtz2').style.backgroundColor = "black";
    document.getElementById('txtzr').value = 0;
    document.getElementById('txtcr').value = 0;

    document.getElementById('CuAll').disabled = true;
    document.getElementById("CuAll").readOnly = true;
    document.getElementById('CuAll').style.backgroundColor = "black";
    document.getElementById('CuAll').value = 0; 

    document.getElementById('ZnAll').disabled = true;
    document.getElementById("ZnAll").readOnly = true;
    document.getElementById('ZnAll').style.backgroundColor = "black";
    document.getElementById('ZnAll').value = 0;
  }

  else if( radsel.id == 'radio_all')
  {
    document.getElementById('txtc2').disabled = true;
    document.getElementById('txtc2').value = 0;
    document.getElementById('txtc2').style.backgroundColor = "black";
    document.getElementById('txtz2').disabled = true;
    document.getElementById('txtz2').value = 0;
    document.getElementById('txtz2').style.backgroundColor = "black";
    document.getElementById('txtzr').value = 0;
    document.getElementById('txtcr').value = 0;

    document.getElementById('txtcomp2').disabled = true;
    document.getElementById('txtcomp2').value = 0;
    document.getElementById('txtcomp2').style.backgroundColor = "black";
    document.getElementById('txtb1').disabled = true;
    document.getElementById('txtb1').value = 0;
    document.getElementById('txtb1').style.backgroundColor = "black";
    document.getElementById('txtc1').disabled = true;
    document.getElementById('txtc1').value = 0;
    document.getElementById('txtc1').style.backgroundColor = "black";
    document.getElementById('txtz1').disabled = true;
    document.getElementById('txtz1').value = 0;
    document.getElementById('txtz1').style.backgroundColor = "black";

    document.getElementById('CuAll').disabled = false;
    document.getElementById("CuAll").readOnly = false;
    document.getElementById('CuAll').style.backgroundColor = "white";
    document.getElementById('CuAll').value = 0; 

    document.getElementById('ZnAll').disabled = false;
    document.getElementById("ZnAll").readOnly = false;
    document.getElementById('ZnAll').style.backgroundColor = "white";
    document.getElementById('ZnAll').value = 0;    

  }
}

function comtextfun()
{
  //alert('in');
  //var sum = 0;
  // 10-03-2020 Priyanshu : Expected copper Readonly Parameter
  var accepc = parseFloat(document.getElementById('txtcr').value);
  //10-03-2020 Priyanshu : Expexted Zinc Readonly parameter
  var accepz = parseFloat(document.getElementById('txtzr').value);
  //10-03-2020 Priyanshu : Crucible No.
  //var crucible_no = document.getElementById("crucible_no").value;
  //10-03-2020 Priyanshu : Batch No.
  var batch = document.getElementById("galai_no").value;
  //10-03-2020 Priyanshu : Basic composition from the list
  var compo = parseFloat(document.getElementById("compo").value) ; //+0.5;  // 12-01-2023 :Commented by Anjali Omkar
  // 12-01-2023 :Commented by Anjali Omkar
  /* if (compo == 60.5)
  {
    compo = 61.5;
  }
  else if (compo == 63.5)
  {
    compo = 63;
  } */
  //10-03-2020 Priyanshu : Brass scrap composition in Cu percentage
  var brcompo = parseFloat(document.getElementById("txtcomp2").value);
  //10-03-2020 Priyanshu : Brass scrap weight
  var brscr_wt = parseFloat(document.getElementById("txtb1").value);

  //10-03-2020 Priyanshu : Zinc scrap weight
  var zinc_wt = parseFloat(document.getElementById("txtz1").value);
  //10-03-2020 Priyanshu : Copper scrap weight
  var cu_wt = parseFloat(document.getElementById("txtc1").value);
  //10-03-2020 Priyanshu : Zinc scrap weight
  var zinc_wt2 = parseFloat(document.getElementById("txtz2").value);
  //10-03-2020 Priyanshu : Copper scrap weight
  var cu_wt2 = parseFloat(document.getElementById("txtc2").value);

  /* if(crucible_no == 0)
    {
      crucible_no = 0;
      alert("...क्रूसिबल नंबर दर्ज करें...");
      return;
    } */
    if(batch == 0)
    {
      batch = 0;
      alert("...बैच संख्या दर्ज करें...");
      return;
    }

    if(compo == "null")
    {
      compo =null;
      alert("...Composition दर्ज करें ...");
      return;
    }
    // 10-03-2020 Priyanshu : Checking if any one of brass scrap / brass compo is not entered
    if (document.getElementById('radiobr').checked)
    {

      if(brscr_wt == 0 || brscr_wt == null)
      {
        if(brcompo != 0 || brcompo != null)
        {
          alert("... पीतल का वजन दर्ज कर...");
          //document.getElementById("txtb1").focus();
          return;
          //location. reload(true);
        }
      }
      else {
        if(brcompo == 0 || brcompo == null)
        {
          alert("... पीतल का मेला दर्ज कर...");
          //document.getElementById("txtcomp2").focus();
          return;
        }
      }
    // 10-03-2020 Priyanshu : if Both Brass scrap and compostion  entered calculate

    if( brcompo != 0 || brcompo != null && brscr_wt != 0 || brscr_wt != null)
    {
      // 02-05-2021 Priyanshu : settin brcompo to brass actual composition


       //14-09-2023 : Code commmented by Anjali Omkar : smi-203:Remove hardcoded values 
       /*  if(brcompo == 61 || brcompo == 60)
        {
          brcompo = 61.5;
        }
        else if (brcompo == 63)
        {
          brcompo = 63;
        } */
        var cu_in_br = brscr_wt*brcompo/100;
        var zn_in_br = brscr_wt - cu_in_br;
        // 10-03-2020 Priyanshu : if entering the loop first time
        if(brcompo != compo && zinc_wt == 0 && cu_wt == 0)
        {
          if (brcompo > compo)
          {
            //10-03-2020 Nagashree :zinc to be added since the percentage of copper in the scrap is greater than the percentage
            //copper required
            var tot_zn_req = cu_in_br*(100-compo)/compo;
            accepz = parseFloat(tot_zn_req - zn_in_br).toFixed(1);
            accepc = 0;
            $(".txtzr").val(accepz);
            $(".txtcr").val(accepc);
            document.getElementById("txtc1").setAttribute("readonly", true);
            document.getElementById("txtz1").readOnly = false;
          }
          else if (compo > brcompo)
          {
            //10-03-2020 Priyanshu : copper to be added since the percentage of zinc in scrap is greater than the percentage of
            // zinc required
            var tot_cu_req = zn_in_br*(compo)/(100-compo);
            accepz = 0;
            accepc = parseFloat(tot_cu_req - cu_in_br).toFixed(1);
            $(".txtzr").val(accepz);
            $(".txtcr").val(accepc);
            document.getElementById("txtz1").setAttribute("readonly", true);
            document.getElementById("txtc1").readOnly = false;
          }
          else {
            //10-03-2020 Priyanshu : same percentage nothing to be added
            accepz = 0;
            accepc = 0;
            $(".txtzr").val(accepz);
            $(".txtcr").val(accepc);
            document.getElementById("txtz1").setAttribute("readonly", true);
            document.getElementById("txtc1").setAttribute("readonly", true);
          }
        }
        else {
          //12-03-2020 Priyanshu : entering the loop second time
          //  10-03-2020 Priyanshu : if brass scrap is not to be added following code will execute
          if (zinc_wt != 0 && cu_wt == 0 && accepz != 0 && accepc == 0)
          {
            //10-03-2020 Priyanshu : zinc entered now compare the values

            var test_diff = Math.abs(parseFloat(accepz-zinc_wt).toFixed(1));
            //alert("In suggestion loop zinc diff-");
            if(test_diff > 0.2)
            {
               if (zinc_wt > accepz)
               {
                 //10-03-2020 Priyanshu : zinc wt entered is less than zinc expected
                  alert("जस्ता " + test_diff + "kgs अधिक है");
                  //document.getElementById("txtz1").focus();
                  return false;;
                }
                else
                { //10-03-2020 Priyanshu : zinc wt entered is less than zinc expected
                    alert("जस्ता  " + test_diff + "kgs कम है");
                   // document.getElementById("txtz1").focus();
                    return false;
                }
              }
          }
          else if(cu_wt != 0 && zinc_wt == 0 && accepz == 0 && accepc != 0)
          {

            var test_diff = Math.abs(parseFloat(accepc-cu_wt).toFixed(1));
            //alert("In suggestion loop zinc diff-");
            //alert(test_diff);
            if(test_diff > 0.2 && accepc < cu_wt)
            { //10-03-2020 Priyanshu : zinc wt entered is less than zinc expected
                alert("तांबा " + test_diff + " अधिक है");
               // document.getElementById("txtc1").focus();
                return false;
            }
            if(test_diff > 0.2 && accepc > cu_wt)
            { //10-03-2020 Priyanshu : zinc wt entered is less than zinc expected
                alert("तांबाा  " + test_diff + " कम है");
               // document.getElementById("txtc1").focus();
                return false;
            }
          }
        }
      }
    }
    else
    {
      //  10-03-2020 Priyanshu : if brass scrap is not to be added following code will execute
      //alert("in text box");
      if (zinc_wt2 != 0 && cu_wt2 == 0)
      {
        //10-03-2020 Priyanshu : if zinc entered and copper wt not entered
        accepc = parseFloat(zinc_wt2*compo/(100-compo)).toFixed(1);
        accepz = 0;
        //alert(accepc);
        $(".txtzr").val(accepz);
        $(".txtcr").val(accepc);
        document.getElementById("txtz2").setAttribute("readonly", true);
        //document.getElementById("txtc2").focus();
        return false;
      }
      else if(cu_wt2 != 0 && zinc_wt2 == 0)
      {
        //10-03-2020 Priyanshu : if copper entered and zinc wt not entered
        accepz = parseFloat(cu_wt2*(100-compo)/compo).toFixed(1);
        accepc = 0;
        //alert(accepz);
        $(".txtzr").val(accepz);
        $(".txtcr").val(accepc);
        document.getElementById("txtc2").setAttribute("readonly", true);
        //document.getElementById("txtz2").focus();
        return false;
      }
      else if(zinc_wt2 !=0 && cu_wt2 !=0)
      {
        //10-03-2020 P&&riyanshu : if zinc wt and copper wt are entered
        if(accepz > 0 && accepc == 0)
        {
          var test_diff = Math.abs(parseFloat(accepz-zinc_wt2).toFixed(1));
          if(test_diff > 0.2)
          { //10-03-2020 Priyanshu : if zinc wt entered and zinc wt expected do not match
            if(accepz > zinc_wt)
            {
              alert("उम्मीद के मुताबिक जस्ता " + test_diff + " kgs कम है");
              //document.getElementById("txtz2").focus();
              return false;
            }
            else {
              alert("उम्मीद के मुताबिक जस्ता " + test_diff + " kgs ज़्यादा है");
              //document.getElementById("txtz2").focus();
              return false;
            }
          }
        }
        else
        {//10-03-2020 Priyanshu : if copper wt entered and copper wt expected do not match
          var test_diff = Math.abs(parseFloat(accepc-cu_wt2).toFixed(1));
          if(test_diff > 0.2)
          { //10-03-2020 Priyanshu : if copper wt entered and copper wt expected do not match
            if(accepc > cu_wt2)
            {
              alert("उम्मीद के मुताबिक तांबा " + test_diff + " kgs कम है");
              //document.getElementById("txtc2").focus();
              return false;
            }
            else {
              alert("उम्मीद के मुताबिक तांबा " + test_diff + " kgs ज़्यादा है");
              //document.getElementById("txtc2").focus();
              return false;
            }
          }
        }
      }
    }

}

</script>
<script>
last_entry_arr = JSON.parse('<?php echo json_encode($last_entry_data); ?>'); 
 
 var last_melting_batch_no   = last_entry_arr[0].melting_batch_no;
 var last_melting_compo      = last_entry_arr[0].melting_compo;
 var last_copper_percentage  = last_entry_arr[0].copper_percentage;
 var last_brass_wt           = last_entry_arr[0].brass_wt;
 var last_brass_compo        = last_entry_arr[0].brass_compo;
 var last_zinc_wt            = last_entry_arr[0].zinc_wt;
 var last_copper_wt          = last_entry_arr[0].copper_wt;

 

 
 
 
function submit_check()
{
  

// 10-03-2020 Priyanshu : Expected copper Readonly Parameter
  var accepc = parseFloat(document.getElementById('txtcr').value);
  //10-03-2020 Priyanshu : Expexted Zinc Readonly parameter
  var accepz = parseFloat(document.getElementById('txtzr').value);
  //10-03-2020 Priyanshu : Crucible No.
  //var crucible_no = document.getElementById("crucible_no").value;
  //10-03-2020 Priyanshu : Batch No.
  var batch = document.getElementById("galai_no").value;
  //10-03-2020 Priyanshu : Basic composition from the list
  var compo = parseFloat(document.getElementById("compo").value);
  //10-03-2020 Priyanshu : Brass scrap composition in Cu percentage
  var brcompo = parseFloat(document.getElementById("txtcomp2").value);
  //10-03-2020 Priyanshu : Brass scrap weight
  var brscr_wt = parseFloat(document.getElementById("txtb1").value);
  //10-03-2020 Priyanshu : Zinc scrap weight
  var zinc_wt = parseFloat(document.getElementById("txtz1").value);
  //10-03-2020 Priyanshu : Copper scrap weight
  var cu_wt = parseFloat(document.getElementById("txtc1").value);
  //10-03-2020 Priyanshu : Zinc scrap weight
  var zinc_wt2 = parseFloat(document.getElementById("txtz2").value);
  //10-03-2020 Priyanshu : Copper scrap weight
  var cu_wt2 = parseFloat(document.getElementById("txtc2").value);

  var ZnAll  = parseFloat(document.getElementById("ZnAll").value);//
  var CuAll  = parseFloat(document.getElementById("CuAll").value);
  return_value = true;

  
  
    if (document.getElementById('radiocu').checked)
      {
        if(zinc_wt2 >= 1 && cu_wt2 == 0)
        {
          alert("enter copper weight");
          //return_value = false;
          return false;
        }
        else if(cu_wt2 >=1 && zinc_wt2 == 0)
        {
          alert("enter zinc weight");
          //return_value = false;
          return false;
        }
      }
      else if(document.getElementById('radiobr').checked)
      {
          if(accepz >= 1 && zinc_wt == 0)
          {
            alert("enter zinc weight");
            //return_value = false;
            return false;
          }
          if(accepc >=1 && cu_wt == 0)
          {
            alert("enter copper weight");
            //return_value = false;
            return false;
          }
      }
      else if(document.getElementById('radio_all').checked) //05-09-2023 Anjali : optional entry of copper and zinc
      {
          var copper_val =  document.getElementById('CuAll').value;
          var zinc_val   =  document.getElementById('ZnAll').value;  
          
          if((copper_val == '' || copper_val <=0 ) && (zinc_val == '' || zinc_val <=0) )
            {
              alert('enter copper or zinc');
              return false;
            }


      }
  //return return_value;


      if(parseInt(last_melting_batch_no) == parseInt(batch)) //05-09-2023 Anjali :stop duplicate entry
      {
            if(document.getElementById('radiobr').checked)
              {
                  if(parseFloat(brscr_wt) == parseFloat(last_brass_wt)  &&  parseFloat(brcompo) == parseFloat(last_brass_compo)  &&  parseFloat(zinc_wt) == parseFloat(last_zinc_wt)  )
                    {
                      alert('This combination is already present in last entry ! ');
                      return false;
                    }

              }
            if(document.getElementById('radiocu').checked)
              {
                  if(parseFloat(zinc_wt2) == parseFloat(last_zinc_wt) &&  parseFloat(cu_wt2) == parseFloat(last_copper_wt))
                    {
                      alert('This combination is already present in last entry ! ');
                      return false;
                    }
              }
            if(document.getElementById('radio_all').checked)
              {
                  if(parseFloat(ZnAll) == parseFloat(last_zinc_wt) &&  parseFloat(CuAll) == parseFloat(last_copper_wt))
                    {
                      alert('This combination is already present in last entry ! ');
                      return false;
                    }
              }  

      }
 
      
}

</script>

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
<script type="text/javascript">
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
	xmlhttp.open("GET","/melting/insert_weight_entry?weight=" + weight + "&devid=" + deviceid + "&screen=" + screen_name + "&batchno=" + batch_no + "&compo=" + vcompo + "&table_name=" + 'melting_wt_data'  ,true);
	xmlhttp.send();
}  

function weight(x)
{
						$.get('m_index/pytn_wht', function(data)
							{
                data = parseFloat(data);  
                //data = 36.5;
                var batch_no = document.getElementById('galai_no').value;
                var vcompo = document.getElementById('compo').value;

                //alert(x.id);
                var metal_name;

                if(x.id == 'txtb1')
                {
                  metal_name = 'Brass';
                }
                if(x.id == 'txtz1' || x.id == 'txtz2' ||  x.id =='ZnAll' )
                {
                  metal_name = 'Zinc';
                }
                if(x.id == 'txtc1' ||  x.id == 'txtc2' || x.id =='CuAll')
                {
                  metal_name = 'Copper';
                }  
                
                insert_weight_entry(data , 5 , 'Galai Vajan' , batch_no  , metal_name , 0);

                              if(parseFloat(data)>200 && parseFloat(data)<250)
															 {
															 alert('Overloaded WT');
															 }
															 else if(parseFloat(data) == 6000)
															 {
															 alert('Weighing machine is Off');
															 }
                               <!--  // Date:14-10-2020 Shradhanjali sahu :: changed data == 655.35  to data > 655 to solve 0 -->
															 else if(parseFloat(data) > 655)
															 {
																	x.value = 0;
															 }
															 else
															 {
																	x.value = data ;
															 }



});
  //comtextfun();
}
</script>
