@if(isset($size_list))
    {!! Form::model($size_list,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
<?php
error_reporting(0);
?>
<!--insert and update size detail -->
<div class="modal-header">
    <h5 class="modal-title">{{isset($size_list)?'Edit':'New'}} Item</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
<font color='red'><b>* Mandatory Fields</b></font>
  <div class="form-group row">
      {!! Form::label("shape","shape",["class"=>"col-form-label col-md-3"]) !!}
       <div class="col-md-9">
        Round &nbsp;&nbsp;
        @if($size_list->shape == 'Shape')
          <input type='radio' name='radioshape' id='radioshape' value='Round'>
          Shape &nbsp;&nbsp;
          <input type='radio' name='radioshape' id='radioshape' value='Shape' required checked>
        @else
          <input type='radio' name='radioshape' id='radioshape' value='Round' required checked>
            Shape &nbsp;&nbsp;
          <input type='radio' name='radioshape' id='radioshape' value='Shape'>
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
    <div class="form-group row required">
    {!! Form::label("size_mm","Size in MM",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::text("size_mm",null,["class"=>"form-control ".($errors->has('size_mm')?" is-invalid":""),'placeholder'=>'Size In MM','id'=>'mm','required','step'=>'0.0001',"onkeypress"=>"return isNumber(event)",'placeholder'=>'ex: 3.80','min'=>0.3,'max'=>12]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        {!! Form::label("size_mmw","Size in MM",["class"=>"col-form-label col-md-3"]) !!}
            <div class="col-md-3">
                {!! Form::text("size_mmw",null,["class"=>"form-control ".($errors->has('size_mm')?" is-invalid":""),'placeholder'=>'Size In MM','id'=>'mmw','step'=>'0.0001',"onkeypress"=>"return isNumber(event)",'placeholder'=>'ex: 3.80','min'=>0.3,'max'=>12]) !!}
                <span id="error-name" class="invalid-feedback"></span>
            </div>
    </div>
    <div class="form-group row required">
        {!! Form::label("size_th","Size in TH",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::text("size_th",null,["class"=>"form-control qty2".($errors->has('size_th')?" is-invalid":""),'placeholder'=>'Size In TH','id'=>'size_th',"onkeypress"=>"return isNumber(event)",'required','step'=>'0.001','placeholder'=>'ex: 133','min'=>11,'max'=>500]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        {!! Form::label("size_thw","Size in TH",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::text("size_thw",null,["class"=>"form-control qty2".($errors->has('size_th')?" is-invalid":""),'placeholder'=>'Size In TH','id'=>'size_thw',"onkeypress"=>"return isNumber(event)",'step'=>'0.001','placeholder'=>'ex: 133','min'=>11,'max'=>500]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>



    <div class="form-group row">
        {!! Form::label("SWG","Size in Guage",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::number("SWG",null,["class"=>"form-control qty3".($errors->has('SWG')?" is-invalid":""),'placeholder'=>'Size in Guage','id'=>'swg','step'=>'0.001','min'=>0,'max'=>18.75]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        {!! Form::label("SWGw","Size in Guage",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::number("SWGw",null,["class"=>"form-control qty3".($errors->has('SWG')?" is-invalid":""),'placeholder'=>'Size in Guage','id'=>'swgw','step'=>'0.001','min'=>0,'max'=>18.75]) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>


</div>
<div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
    {!! Form::submit("Save",["class"=>"btn btn-primary","onclick"=>"consolidate()"])!!}
</div>
{!! Form::close() !!}
<script type="text/javascript">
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
</script>
<!-- this function is used when size in mm of Thickness or width changed -->
<script type="text/javascript">

	$(document).on("focusout", "#mm,#mmw", function() {

  var sizemm='';
  var sizeth='';
	var compo = document.getElementById('shape').value;
	var sizemm = this.value;
  var exsizemm = sizemm.split('/');
  var firstchar = exsizemm[0].charAt(0);
  //alert(sizemm);
  if(sizemm != '')
  {
    if(((exsizemm[0] < 0.3 || exsizemm[0] > 12)))
    {
      alert('Size Must be between 0.3MM  to 12MM');
      $('#'+this.id).val('');
      $('#'+this.id).focus();
    //break;
    }
    else
    {
      /*
      var valu0 = parseFloat(exsizemm[0]) * (39.37);
      var valu1 = (parseFloat(exsizemm[0]) + parseFloat(0.02)) * (39.37);
      //alert(valu0);
      //alert(valu1);
      $('#'+this.id).val(parseFloat(exsizemm[0])+'/'+ (parseFloat(exsizemm[0]) + parseFloat(0.02)));
      if(this.id == 'mm')
      {
        $('#size_th').val(Math.round((Math.floor(valu0*20)/20).toFixed(2))+'/'+ Math.round((Math.floor(valu1*20)/20).toFixed(2)));
      }
      else
      {
        $('#size_thw').val((Math.floor(valu0*20)/20).toFixed(2)+'/'+ (Math.floor(valu1*20)/20).toFixed(2));
      }*/

    }
  }

});
	</script>
  <!-- this function is used when size in TH of Thickness or width changed -->
  <script type="text/javascript">

  	$(document).on("change", "#size_th,#size_thw", function() {


    var compo = document.getElementById('shape').value;
    var sizeth = this.value;
    var exsizeth = sizeth.split('/');
    var firstchar = exsizeth[0].charAt(0);
    //alert(exsizeth[0]);
    //alert(exsizeth[1]);
    if(sizeth != '')
    {
      if(((exsizeth[0] < 11 || exsizeth[0] > 500)) )
      {
        alert('Size Must be between 11TH to 500TH');
        $('#'+this.id).val('');
        $('#'+this.id).focus();
        //exit();
      }
      else
      {

          /*var valu0 = parseFloat(exsizeth[0]) / (39.37);
          var valu1 = (parseFloat(exsizeth[0]) + parseFloat(1)) / (39.37);
          //alert(valu0);
          //alert(valu1);
          $('#'+this.id).val(parseFloat(exsizeth[0])+'/'+ (parseFloat(exsizeth[0]) + parseFloat(1)));
          if(this.id == 'size_th')
          {
            $("#mm").val(valu0.toFixed(2)+'/'+ valu1.toFixed(2));
          }
          if(this.id == 'size_thw')
          {
            $("#mmw").val(valu0.toFixed(2)+'/'+ valu1.toFixed(2));
          }

          */
      }
    }



  });
  	</script>
    <!-- this function is used when size in Guage of Thickness or width changed -->
    <script type="text/javascript">

    	$(document).on("change", "#swg,#swgw", function()
      {
        var swg = this.value;
        var mmid = '';
        var thid = '';
        if(this.id == 'swg')
        {
           mmid = '#mm';
           thid = '#size_th';
        }
        else
        {
          mmid = '#mmw';
          thid = '#size_thw';
        }
      if(swg == 1)
      {
        $(mmid).val(7.6200);
        $(thid).val(300);
      }
      if(swg == 1.25)
      {
        $(mmid).val(7.4676);
        $(thid).val(294);
      }
      if(swg == 1.50)
      {
        $(mmid).val(7.3152);
        $(thid).val(288);
      }
      if(swg == 1.75)
      {
        $(mmid).val(7.1628);
        $(thid).val(282);
      }
      if(swg == 2)
{
$(mmid).val(7.0104);
$(thid).val(276);
}
if(swg == 2.25)
{
$(mmid).val(6.8580);
$(thid).val(270);
}
if(swg == 2.50)
{
$(mmid).val(6.7056);
$(thid).val(264);
}
if(swg == 2.75)
{
$(mmid).val(6.5532);
$(thid).val(258);
}
if(swg == 3)
{
  $(mmid).val(6.4008);
  $(thid).val(252);
}
if(swg == 3.25)
{
  $(mmid).val(6.2738);
  $(thid).val(247);
}
if(swg == 3.50)
{
  $(mmid).val(6.1468);
  $(thid).val(242);
}
if(swg == 3.75)
{
  $(mmid).val(6.0198);
  $(thid).val(237);
}
if(swg == 4)
      {
        $(mmid).val(5.8928);
        $(thid).val(232);
      }
      if(swg == 4.25)
      {
        $(mmid).val(5.7658);
        $(thid).val(227);
      }
      if(swg == 4.50)
      {
        $(mmid).val(5.6388);
        $(thid).val(222);
      }
      if(swg == 4.75)
      {
        $(mmid).val(5.5118);
        $(thid).val(217);
      }
      if(swg == 5)
      {
        $(mmid).val(5.3848);
        $(thid).val(212);
      }
      if(swg == 5.25)
      {
        $(mmid).val(5.2578);
        $(thid).val(207);
      }
      if(swg == 5.50)
      {
        $(mmid).val(5.1308);
        $(thid).val(202);
      }
      if(swg == 5.75)
      {
        $(mmid).val(5.0038);
        $(thid).val(197);
      }
      if(swg == 6)
      {
        $(mmid).val(4.8768);
        $(thid).val(192);
      }
      if(swg == 6.25)
      {
        $(mmid).val(4.7752);
        $(thid).val(188);
      }
      if(swg == 6.50)
      {
        $(mmid).val(4.6736);
        $(thid).val(184);
      }
      if(swg == 6.75)
      {
        $(mmid).val(4.5720);
        $(thid).val(180);
      }
      if(swg == 7)
      {
        $(mmid).val(4.4704);
        $(thid).val(176);
      }
      if(swg == 7.25)
      {
        $(mmid).val(4.3688);
        $(thid).val(172);
      }
      if(swg == 7.50)
      {
        $(mmid).val(4.2672);
        $(thid).val(168);
      }
      if(swg == 7.75)
      {
        $(mmid).val(4.1656);
        $(thid).val(164);
      }
      if(swg == 8)
      {
        $(mmid).val(4.0640);
        $(thid).val(160);
      }
      if(swg == 8.25)
      {
        $(mmid).val(3.9624);
        $(thid).val(156);
      }
      if(swg == 8.50)
      {
        $(mmid).val(3.8608);
        $(thid).val(152);
      }
      if(swg == 8.75)
      {
        $(mmid).val(3.7592);
        $(thid).val(148);
      }
      if(swg == 9)
      {
        $(mmid).val(3.6576);
        $(thid).val(144);
      }
      if(swg == 9.25)
      {
        $(mmid).val(3.5560);
        $(thid).val(140);
      }
      if(swg == 9.50)
      {
        $(mmid).val(3.4544);
        $(thid).val(136);
      }
      if(swg == 9.75)
      {
        $(mmid).val(3.3528);
        $(thid).val(132);
      }
      if(swg == 10)
      {
        $(mmid).val(3.2512);
        $(thid).val(128);
      }
      if(swg == 10.25)
      {
        $(mmid).val(3.1750);
        $(thid).val(125);
      }
      if(swg == 10.50)
      {
        $(mmid).val(3.0988);
        $(thid).val(122);
      }
      if(swg == 10.75)
      {
        $(mmid).val(3.0226);
        $(thid).val(119);
      }
      if(swg == 11)
      {
        $(mmid).val(2.9464);
        $(thid).val(116);
      }
      if(swg == 11.25)
      {
        $(mmid).val(2.8702);
        $(thid).val(113);
      }
      if(swg == 11.50)
      {
        $(mmid).val(2.7940);
        $(thid).val(110);
      }
      if(swg == 11.75)
      {
        $(mmid).val(2.7178);
        $(thid).val(107);
      }
      if(swg == 12)
      {
        $(mmid).val(2.6416);
        $(thid).val(104);
      }
      if(swg == 12.25)
      {
        $(mmid).val(2.5654);
        $(thid).val(101);
      }
      if(swg == 12.50)
      {
        $(mmid).val(2.4892);
        $(thid).val(98);
      }
      if(swg == 12.75)
      {
        $(mmid).val(2.4130);
        $(thid).val(95);
      }
      if(swg == 13)
      {
        $(mmid).val(2.3368);
        $(thid).val(92);
      }
      if(swg == 13.25)
      {
        $(mmid).val(2.2606);
        $(thid).val(89);
      }
      if(swg == 13.50)
      {
        $(mmid).val(2.1844);
        $(thid).val(86);
      }
      if(swg == 13.75)
      {
        $(mmid).val(2.1082);
        $(thid).val(83);
      }
      if(swg == 14)
      {
        $(mmid).val(2.0320);
        $(thid).val(80);
      }
      if(swg == 14.25)
      {
        $(mmid).val(1.9812);
        $(thid).val(78);
      }
      if(swg == 14.50)
      {
        $(mmid).val(1.9304);
        $(thid).val(76);
      }
      if(swg == 14.75)
      {
        $(mmid).val(1.8796);
        $(thid).val(74);
      }
      if(swg == 15)
      {
        $(mmid).val(1.8288);
        $(thid).val(72);
      }
      if(swg == 15.25)
      {
        $(mmid).val(1.7780);
        $(thid).val(70);
      }
      if(swg == 15.50)
      {
        $(mmid).val(1.7272);
        $(thid).val(68);
      }
      if(swg == 15.75)
      {
        $(mmid).val(1.6764);
        $(thid).val(66);
      }
      if(swg == 16)
      {
        $(mmid).val(1.6256);
        $(thid).val(64);
      }
      if(swg == 16.25)
      {
        $(mmid).val(1.5748);
        $(thid).val(62);
      }
      if(swg == 16.50)
      {
        $(mmid).val(1.5240);
        $(thid).val(60);
      }
      if(swg == 16.75)
      {
        $(mmid).val(1.4732);
        $(thid).val(58);
      }
      if(swg == 17)
      {
        $(mmid).val(1.4224);
        $(thid).val(56);
      }
      if(swg == 17.25)
      {
        $(mmid).val(1.3716);
        $(thid).val(54);
      }
      if(swg == 17.50)
      {
        $(mmid).val(1.3208);
        $(thid).val(52);
      }
      if(swg == 17.75)
      {
        $(mmid).val(1.2700);
        $(thid).val(50);
      }
      if(swg == 18)
      {
        $(mmid).val(1.2192);
        $(thid).val(48);
      }
      if(swg == 18.25)
      {
        $(mmid).val(1.1684);
        $(thid).val(46);
      }
      if(swg == 18.50)
      {
        $(mmid).val(1.1176);
        $(thid).val(44);
      }
      if(swg == 18.75)
      {
        $(mmid).val(1.0668);
        $(thid).val(42);
      }
      if(swg == 18)
      {
        $(mmid).val(1.2192);
        $(thid).val(48);
      }
      if(swg == 18.25)
      {
        $(mmid).val(1.1684);
        $(thid).val(46);
      }
      if(swg == 18.50)
      {
        $(mmid).val(1.1176);
        $(thid).val(44);
      }
      if(swg == 18.75)
      {
        $(mmid).val(1.0668);
        $(thid).val(42);
      }
      if(swg == 18)
      {
        $(mmid).val(1.2192);
        $(thid).val(48);
      }
      if(swg == 18.25)
      {
        $(mmid).val(1.1684);
        $(thid).val(46);
      }
      if(swg == 18.50)
      {
        $(mmid).val(1.1176);
        $(thid).val(44);
      }
      if(swg == 18.75)
      {
        $(mmid).val(1.0668);
        $(thid).val(42);
      }
      if(swg == 18)
      {
        $(mmid).val(1.2192);
        $(thid).val(48);
      }
      if(swg == 18.25)
      {
        $(mmid).val(1.1684);
        $(thid).val(46);
      }
      if(swg == 18.50)
      {
        $(mmid).val(1.1176);
        $(thid).val(44);
      }
      if(swg == 18.75)
      {
        $(mmid).val(1.0668);
        $(thid).val(42);
      }
      if((swg > 18.75 || swg < 1) && swg != 0)
      {
        alert('Guage Value Must be between 1 to 18.75');
        $('#swg').val('');
        $('#swg').focus();
      }

    });
    	</script>
      <script type="text/javascript">

    function consolidate()
    {
        var shape_val = document.getElementById('radioshape').value;
        var size_mmwval = document.getElementById('mmw').value;
        var size_thwval = document.getElementById('size_thw').value;
        var mmid ="#mmw";
        var thid = "#size_thw";
        if(shape_val != 'Round')
        {
          if(size_mmwval == '')
          {
            alert('Please Enter Size in MM for Width');
            $(mmid).focus();

          }
          else if(size_thwval == "")
          {
            alert('Please Enter Size in Th for Width');
            $(thid).focus();
          }
        }

    }
</script>
