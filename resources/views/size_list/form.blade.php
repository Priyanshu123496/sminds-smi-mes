<!-- // Design and code by anjali Omkar:24/02/2022 :jira SMI96   -->

{!! Form::open(['id'=>'frm']) !!}


<?php // error_reporting(0);?>
<!--insert and update size detail -->
<div class="modal-header">
    <h5 class="modal-title">{{'New'}} Item</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<div class="modal-body">

<font color='red'><b>* Mandatory Fields</b></font>
  <div class="form-group row">
      {!! Form::label("shape","shape",["class"=>"col-form-label col-md-3"]) !!}
       <div class="col-md-9">
        Round &nbsp;&nbsp;&nbsp;&nbsp;
       
          <input type='radio' name='radioshape' id='radioshape1' value='Round' required checked  onclick='checkboxchgfun();'>
          &nbsp;&nbsp;&nbsp;&nbsp;Shape 
          <input type='radio' name='radioshape' id='radioshape2' value='Shape'  onclick='checkboxchgfun();'>
       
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
  {!! Form::label("sizetypelabel","Size Units",["class"=>"col-form-label col-md-3"]) !!}
 
  <div class="col-md-9">      
  {!! Form::select("sizetype",[''=>'Select Size Type',
                                      'TH'=>'TH',
                                      'MM'=>'MM',
                                      'Guage'=>'Guage'
                                      ],null,["class"=>"form-control", "id"=>"sizetype" , 'oninput'=>'hideshowcontrols(this);']) !!}
  </div>     
  
  
  </div>

  <div class="form-group row ">
  
  {!! Form::label("size","Size MM/TH",["class"=>"col-form-label col-md-3"]) !!}
  <div class="col-md-3">    
  {!! Form::text("size",null,["class"=>"form-control ".($errors->has('size')?" is-invalid":""),'placeholder'=>'Enter Size','id'=>'size', 'step'=>'0.0001',"onkeypress"=>"return isNumber(event)" , "autocomplete" =>"off"]) !!}
   <span id="error-name" class="invalid-feedback"></span>
  </div>

  {!! Form::label("size_thw","Size MM/TH",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::text("sizew",null,["class"=>"form-control".($errors->has('sizew')?" is-invalid":""),'placeholder'=>'Enter Size','id'=>'sizew',"onkeypress"=>"return isNumber(event)",'step'=>'0.001', "autocomplete" =>"off"]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
  </div>
 

  <div class="form-group row">
        {!! Form::label("Guaze size","Size Guage",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">  
                    <input onfocus="this.select();" onfocusout='checksizeconversion(this.value , "sizeguage1");' class="form-control" list="sizeguage" name="sizeguage" id="sizeguage1" , autocomplete ="off" placeholder='Size in Guage'>
			              <datalist id="sizeguage" name="sizeguage">

                  
                    <?php
                    foreach ($size_conversions as $key => $value)
                    {
                      echo "<option value='".$size_conversions[$key]->id."' >".$size_conversions[$key]->MInGuage."</option>";
                    }
                    ?>
                    </datalist>
        </div>   
        
        {!! Form::label("SWGw","Size in Guage",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
        <input onfocus="this.select();" onfocusout='checksizeconversion(this.value , "sizeguage1");' class="form-control" list="sizeguagew" name="sizeguagew" id="sizeguage2" , autocomplete ="off" placeholder='Size in Guage'>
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
 
function checkboxchgfun()
{
var sizetype = document.getElementById('sizetype').value;
//alert(sizetype);
if(document.getElementById('radioshape2').checked) // if shape is shape
      {
        if(sizetype == '' || sizetype =='Guage')  
        document.getElementById('sizeguage2').disabled = false;
        if(sizetype !='Guage')
        document.getElementById('sizew').disabled = false;
      }
      else
      {
      document.getElementById('sizeguage2').disabled = true; 
      document.getElementById('sizew').disabled = true;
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
