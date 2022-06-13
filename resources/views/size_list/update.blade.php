<!-- //file created by anjali Omkar:24/02/2022 :jira SMI96   -->

@if(isset($size_lists))
    {!! Form::model($size_lists,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif

<?php 
 //$size_lists;
 error_reporting(0);
 //print_r($size_lists); echo '<br>';
 
  $temp        = $size_lists->sizetype;
 $SIZEMM      = $size_lists->size_mm; 
 $SIZEMMW     = $size_lists->size_mmw;  
 $SIZETH      = $size_lists->size_th;  
 $SIZETHW     = $size_lists->size_thw;  
 $sizeguagew  = $size_lists->SWGw;
 $sizeguage   = $size_lists->SWG;

 if($size_lists->sizetype == 'TH')
 {
  $size   = $SIZETH ;
  $sizew  = $SIZETHW ;
 }
 else if($size_lists->sizetype == 'MM')
 {
  $size  = $SIZEMM ;
  $sizew = $SIZEMMW;
 }
 else
 {
    $size  = '';
    $sizew = '';
 }
 //===========================================================================
 if($size_lists->sizetype != "Guage")
 {
    $sizeguage  = '';
    $sizeguagew = '';
 }
?>

<?php
//echo '$sizeguagew'.$sizeguagew; //$size_conversions[$sizeguagew]->MInGuage;

?>

<div class="modal-header">
    <h5 class="modal-title">Edit: Item</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<div class="modal-body">

            <font color='red'><b>* Mandatory Fields <?php  echo "$temp ".$temp ;?> </b></font>
            <div class="form-group row">
                        {!! Form::label("shape","shape",["class"=>"col-form-label col-md-3"]) !!}
                            <div class="col-md-9">
                                Round &nbsp;&nbsp;&nbsp;&nbsp;
                                @if($size_lists->shape == 'Shape')
                                <input type='radio' name='radioshape' id='radioshape1' value='Round' onclick='checkboxchgfun();'>
                                &nbsp;&nbsp;&nbsp;&nbsp;Shape 
                                <input type='radio' name='radioshape' id='radioshape2' value='Shape' required checked  onclick='checkboxchgfun();'>
                                @else
                                <input type='radio' name='radioshape' id='radioshape1' value='Round' required checked  onclick='checkboxchgfun();'>
                                &nbsp;&nbsp;&nbsp;&nbsp;Shape 
                                <input type='radio' name='radioshape' id='radioshape2' value='Shape'  onclick='checkboxchgfun();'>
                                @endif
                            </div>

            </div>
            
            <div class="form-group row">
            <div class="col-md-6">
            <center><label>Thickness/Diameter</label></center>
            </div>
            <div class="col-md-6">
            <center><label>Width</label></center>
            </div>
            </div>

            
            <div class="form-group row">  
           
            <label class='col-form-label col-md-3'>Size Units</label>
                <div class="col-md-9">      
                    <select name="sizetype" id="sizetype" oninput="hideshowcontrols(this);" class="form-control">
                        <option value="TH" <?php if( $temp == "TH") {  ?> selected = "selected" <?php } ?> >TH</option>    
                        <option value="MM" <?php if( $temp == "MM") {  ?> selected = "selected" <?php } ?> >MM</option>    
                        <option value="Guage" <?php if($temp == "Guage") {  ?> selected = "selected" <?php } ?> >Guage</option>    
                    </select>
               
                </div>     
            
            
            </div>
            
   

            <div class="form-group row">
            
                  <label class='col-form-label col-md-3'>Size MM/TH</label>
                  <div class="col-md-3">
                  <input type="text" id="size" name="size" class="form-control" value="<?php echo $size ;?>" />
                  </div>

                  <label class='col-form-label col-md-3'>Size MM/TH</label>
                  <div class="col-md-3">
                  <input type="text" id="sizew" name="sizew" class="form-control" value="<?php echo $sizew ;?>"/>
                  </div>
                                                    
            </div>    


            <div class="form-group row">
            <label class='col-form-label col-md-3'>Guaze size</label>
                  <div class="col-md-3">
                        <input type="hidden" name="guazesizehidden" id="guazesizehidden" value="<?php  echo $size_lists->SWG;?>" >
                        <input onfocus="this.select();" onfocusout='checksizeconversion(this.value , "sizeguage1");' value="<?php  if($temp == "Guage" && $sizeguage !='') echo $size_conversions[$sizeguage]->MInGuage; ?>" class="form-control" list="sizeguage" name="sizeguage" id="sizeguage1"  autocomplete ="off" placeholder='Size in Guage' onchange="document.getElementById('guazesizehidden').value = this.value;">
                                <datalist id="sizeguage" name="sizeguage">

                        
                            <?php
                            foreach ($size_conversions as $key => $value)
                            {
                            echo "<option value='".$size_conversions[$key]->id."' >".$size_conversions[$key]->MInGuage."</option>";
                            }
                            ?>
                            </datalist>
                  </div>

            <label class='col-form-label col-md-3'>Size MM/TH</label>
                  <div class="col-md-3">
                        <input type="hidden" name="guazesizewhidden" id="guazesizewhidden" value="<?php  echo $size_lists->SWGw;?>" >
                        <input onfocus="this.select();" value="<?php if($temp == "Guage" && $sizeguagew !='') echo $size_conversions[$sizeguagew]->MInGuage; ?>" onfocusout='checksizeconversion(this.value , "sizeguage2");' class="form-control" list="sizeguagew" name="sizeguagew" id="sizeguage2"  autocomplete ="off" placeholder='Size in Guage' onchange="document.getElementById('guazesizewhidden').value = this.value;">
                                <datalist id="sizeguagew" name="sizeguagew">

                        
                            <?php
                            foreach ($size_conversions as $key => $value)
                            {
                            echo "<option value='".$size_conversions[$key]->id."' >".$size_conversions[$key]->MInGuage."</option>";
                            }
                            ?>
                            </datalist>                  
                  </div>
            </div> 

</div>


<div class="modal-footer">
    
    {!! Form::submit("Save",["class"=>"btn btn-primary","onclick"=>"return consolidate();"])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>
{!! Form::close() !!}



<script type="text/javascript">
$(document).ready(function(){
  checkboxchgfun();
 });   
 
function checkboxchgfun()
{
var sizetype = document.getElementById('sizetype').value;

if(sizetype =='Guage') 
{
    document.getElementById('sizeguage1').disabled = false; 
    document.getElementById('size').disabled = true;
    document.getElementById('sizew').disabled = true;
    if(document.getElementById('radioshape2').checked) // if shape is shape
    {
    document.getElementById('sizeguage2').disabled = false;
    }
    else
    {
        document.getElementById('sizeguage2').disabled = true;
    }
}
if(sizetype =='TH')  
{
    document.getElementById('size').disabled = false;
    document.getElementById('sizeguage1').disabled = true;
    document.getElementById('sizeguage2').disabled = true;
    if(document.getElementById('radioshape2').checked) // if shape is shape
    {
        document.getElementById('sizew').disabled = false
    }
    else
    {
        document.getElementById('sizew').disabled = true;
    }    
}

if(sizetype =='MM')  
{
    document.getElementById('size').disabled = false;
    document.getElementById('sizeguage1').disabled = true;
    document.getElementById('sizeguage2').disabled = true;
    if(document.getElementById('radioshape2').checked) // if shape is shape
    {
        document.getElementById('sizew').disabled = false
    }
    else
    {
        document.getElementById('sizew').disabled = true;
    }    
}



}

function hideshowcontrols(str)
{
 
 if(str.value == 'Guage')
    {
      document.getElementById('size').disabled = true;        
      document.getElementById('sizew').disabled = true;     
      document.getElementById('sizeguage1').focus();
      document.getElementById('sizeguage1').value = '';
      document.getElementById('size').value = '';
      document.getElementById('sizew').value = '';
      document.getElementById('sizeguage1').disabled = false; 
      if(document.getElementById('radioshape2').checked) // if shape is shape
      {
      document.getElementById('sizeguage2').disabled = false;
      }
      else
      {
      document.getElementById('sizeguage2').disabled = true; 
      }
    }
 else
    {
      document.getElementById('size').disabled = false;
      if(document.getElementById('radioshape2').checked)
      {
        document.getElementById('sizew').disabled = false;
      }
      else
      {
        document.getElementById('sizew').disabled = true;
      }
    
      document.getElementById('size').focus();
      document.getElementById('sizeguage1').value = '';
      document.getElementById('size').value = '';
      document.getElementById('sizew').value = '';
      document.getElementById('sizeguage1').disabled = true;
      document.getElementById('sizeguage2').disabled = true;
    }   
}


function checksizeconversion(sizeconval , controlid)
{
  //alert(sizeconval);
  var size_conversions = <?php echo $size_conversions;?>;
  var flag_item_wrong = 0;
  for(i = 0; i < size_conversions.length; i++)
    {
     
      var array_item_value = size_conversions[i].id;

      if (sizeconval == array_item_value )
      {
        flag_item_wrong  = 1;
        break;
      }
      else
      {
        flag_item_wrong = 0    
      }
    }
   // alert(flag_item_wrong );
    if(flag_item_wrong == 0 && sizeconval !='' )
     {
      alert('Please select guage from the list');
      document.getElementById(controlid).value = '';
      document.getElementById(controlid).focus();
      return false;
     } 
} 


function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if(charCode == 9)
    {
      alert('Tab Key is not allow');
      return false;
    }
    if (charCode > 31 && (charCode < 46 || charCode > 57)) {
        return false;
    }
    return true;
}
</script>
<!-- not allow tab key -->
<script>
$(document).keydown(function(objEvent) {
    if (objEvent.keyCode == 9) {  //tab pressed
        objEvent.preventDefault(); // stops its action
        alert('Tab Key is Not allow..');
    }
})


function consolidate()
    {
      //alert('hi');
      var str = document.getElementById('sizetype').value ;

      if(str =='')
       {
           alert('Please select size type');
           document.getElementById('sizetype').focus();
           return false;
       }
      else 
       {
         if(document.getElementById('radioshape2').checked)// shape is shape
           {
            if(str == 'Guage' && (document.getElementById('sizeguage1').value == '' || document.getElementById('sizeguage2').value == ''))
                    {       
                          alert('Select size in guage');
                          if(document.getElementById('sizeguage1').value == '')
                          document.getElementById('sizeguage1').focus();
                          else
                          document.getElementById('sizeguage2').focus();
                          return false;           
                    }
                    else if((str == 'TH' || str == 'MM') && (document.getElementById('size').value == '' || document.getElementById('sizew').value == ''))   
                      {                   
                          alert('Enter size in TH/MM');
                          if(document.getElementById('size').value == '')
                          document.getElementById('size').focus();
                          else
                          document.getElementById('sizew').focus();
                          return false;           
                      }
                    else
                      {
                        return true;
                      }  
           }
         else // shape is round
           {
                    if(str == 'Guage' &&  document.getElementById('sizeguage1').value == '')
                      {
                        alert('Select size in guage');
                        document.getElementById('sizeguage1').focus();
                        return false;  
                      }
                    else if((str == 'TH' || str == 'MM') && (document.getElementById('size').value == '' ))
                      {
                        alert('Enter size in TH/MM');
                        document.getElementById('size').focus();
                        return false;  
                      }  
                    else
                      {
                        return true;
                      }     
           }   
       } 


      
 
    }
</script>
