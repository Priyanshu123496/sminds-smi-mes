@if(isset($item_ledger))
    {!! Form::model($item_ledger,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
<?php
error_reporting(0);

//echo $item_ledger->SWG;
?>
<div class="modal-header">
    <h5 class="modal-title">{{isset($item_ledger)?'Edit':'New'}} Item</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
<font color='red'><b>* Mandatory Fields</b></font>
  <div class="form-group row">
      {!! Form::label("composition","Composition",["class"=>"col-form-label col-md-3"]) !!}
      <div class="col-md-9">
        <input list='composition' name='composition' id='compo' class="form-control" value='{{$item_ledger->composition}}' required>
        <datalist name="composition" id='composition'>
          @foreach ($compo as $value)
              <option value="{{ $value->compo_name }}" >{{$value->compo_name}}</option>
           @endforeach
         </datalist>
       </div>
  </div>
    <div class="form-group row required">
    {!! Form::label("size_mm","Size in MM",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("size_mm",null,["class"=>"form-control sizethclass".($errors->has('size_mm')?" is-invalid":""),'placeholder'=>'Size In MM','id'=>'mm','required','step'=>'0.0001',"onkeypress"=>"return isNumber(event)",'placeholder'=>'ex: 3.80/3.81']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row required">
        {!! Form::label("size_th","Size in TH",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("size_th",null,["class"=>"form-control qty2".($errors->has('size_th')?" is-invalid":""),'placeholder'=>'Size In TH','id'=>'size_th',"onkeypress"=>"return isNumber(event)",'required','step'=>'0.001','placeholder'=>'ex: 133/34']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

    <?php //echo $item_ledger->SWG;?>

    <div class="form-group row">
        {!! Form::label("SWG","Size in Guage",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
          <input type='number' name='SWG' value='<?php echo $item_ledger->SWG;?>'  class='form-control qty3' placeholder='Size in Guage' id='swg' required step='any'/>
          <!--   {!! Form::number("SWG",0,["class"=>"form-control qty3".($errors->has('SWG')?" is-invalid":""),'placeholder'=>'Size in Guage','id'=>'swg','required','step'=>'0.001']) !!}
            <span id="error-name" class="invalid-feedback"></span> -->
        </div>
    </div>


</div>
<div class="modal-footer">
    {!! Form::submit("Save",["class"=>"btn btn-primary"])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>

{!! Form::close() !!}
<!-- number validation -->
<script type="text/javascript">
function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 46 || charCode > 57)) {
        return false;
    }
    return true;
}
</script>
<!-- mm to th conversion -->
<script type="text/javascript">

	$(document).on("focusout", "#mm", function() {

  var sizemm='';
  var sizeth='';
	var compo = document.getElementById('composition').value;
	var sizemm = document.getElementById('mm').value;
  var exsizemm = sizemm.split('/');
  var firstchar = exsizemm[0].charAt(0);
  if(((exsizemm[0] < 0.3 || exsizemm[0] > 12) && exsizemm[0] != null) || ((exsizemm[1] < 0.3 || exsizemm[1] > 12) && exsizemm[1] != null) )
  {
    alert('Size Must be between 0.3MM  to 12MM');
    $('#size_mm').val('');
    $('#size_mm').focus();
    exit();
  }
  else
  {
    var valu0 = exsizemm[0] * (39.37);
    var valu1 = (exsizemm[1]) * (39.37);
    //alert(firstchar);
    //alert(exsizemm[1]);
    if(exsizemm[1] == undefined)
    {
      $(".qty2").val(valu0.toFixed(2));
    }
    else
    {
      $(".qty2").val(valu0.toFixed(2)+'/'+ valu1.toFixed(2));
    }

  }
});
	</script>
  <!-- th to mm conversion -->
  <script type="text/javascript">

  	$(document).on("change", ".qty2", function() {


  	var compo = document.getElementById('composition').value;
    var sizeth = document.getElementById('size_th').value;
    var exsizeth = sizeth.split('/');
    var firstchar = exsizeth[0].charAt(0);
    //alert(exsizeth[0]);
    //alert(exsizeth[1]);
    if(((exsizeth[0] < 11 || exsizeth[0] > 500) && exsizeth[0] != null) || (((firstchar + exsizeth[1]) < 11 || (firstchar + exsizeth[1]) > 500) && (firstchar + exsizeth[1]) != null) )
    {
      alert('Size Must be between 11TH to 500TH');
      $('#size_th').val('');
      $('#size_th').focus();
      exit();
    }
    else
    {
      if(exsizeth[0] >= 100)
      {
        var valu0 = exsizeth[0] / (39.37);
        var valu1 = (firstchar + exsizeth[1]) / (39.37);
        //alert(valu0);
        //alert(firstchar + exsizeth[1]);
        if(exsizeth[1] == undefined)
        {
            $(".sizethclass").val(valu0.toFixed(2));
        }
        else
        {
            $(".sizethclass").val(valu0.toFixed(2)+'/'+ valu1.toFixed(2));
        }

      }
      else
      {
        var valu0 = exsizeth[0] / (39.37);
        var valu1 = (exsizeth[1]) / (39.37);
        //alert(valu0);
        //alert(valu1);
        if(exsizeth[1] == undefined)
        {
            $(".sizethclass").val(valu0.toFixed(2));
        }
        else
        {
            $(".sizethclass").val(valu0.toFixed(2)+'/'+ valu1.toFixed(2));
        }

      }

    }


  });
  	</script>
    <!-- Guage to mm and th conversion -->
    <script type="text/javascript">

    	$(document).on("change", ".qty3", function() {



      var swg = document.getElementById('swg').value;
      if(swg == 1)
      {
        $(".sizethclass").val(7.6200);
        $(".qty2").val(300);
      }
      if(swg == 1.25)
      {
        $(".sizethclass").val(7.4676);
        $(".qty2").val(294);
      }
      if(swg == 1.50)
      {
        $(".sizethclass").val(7.3152);
        $(".qty2").val(288);
      }
      if(swg == 1.75)
      {
        $(".sizethclass").val(7.1628);
        $(".qty2").val(282);
      }
      if(swg == 2)
{
$(".sizethclass").val(7.0104);
$(".qty2").val(276);
}
if(swg == 2.25)
{
$(".sizethclass").val(6.8580);
$(".qty2").val(270);
}
if(swg == 2.50)
{
$(".sizethclass").val(6.7056);
$(".qty2").val(264);
}
if(swg == 2.75)
{
$(".sizethclass").val(6.5532);
$(".qty2").val(258);
}
if(swg == 3)
{
  $(".sizethclass").val(6.4008);
  $(".qty2").val(252);
}
if(swg == 3.25)
{
  $(".sizethclass").val(6.2738);
  $(".qty2").val(247);
}
if(swg == 3.50)
{
  $(".sizethclass").val(6.1468);
  $(".qty2").val(242);
}
if(swg == 3.75)
{
  $(".sizethclass").val(6.0198);
  $(".qty2").val(237);
}
if(swg == 4)
      {
        $(".sizethclass").val(5.8928);
        $(".qty2").val(232);
      }
      if(swg == 4.25)
      {
        $(".sizethclass").val(5.7658);
        $(".qty2").val(227);
      }
      if(swg == 4.50)
      {
        $(".sizethclass").val(5.6388);
        $(".qty2").val(222);
      }
      if(swg == 4.75)
      {
        $(".sizethclass").val(5.5118);
        $(".qty2").val(217);
      }
      if(swg == 5)
      {
        $(".sizethclass").val(5.3848);
        $(".qty2").val(212);
      }
      if(swg == 5.25)
      {
        $(".sizethclass").val(5.2578);
        $(".qty2").val(207);
      }
      if(swg == 5.50)
      {
        $(".sizethclass").val(5.1308);
        $(".qty2").val(202);
      }
      if(swg == 5.75)
      {
        $(".sizethclass").val(5.0038);
        $(".qty2").val(197);
      }
      if(swg == 6)
      {
        $(".sizethclass").val(4.8768);
        $(".qty2").val(192);
      }
      if(swg == 6.25)
      {
        $(".sizethclass").val(4.7752);
        $(".qty2").val(188);
      }
      if(swg == 6.50)
      {
        $(".sizethclass").val(4.6736);
        $(".qty2").val(184);
      }
      if(swg == 6.75)
      {
        $(".sizethclass").val(4.5720);
        $(".qty2").val(180);
      }
      if(swg == 7)
      {
        $(".sizethclass").val(4.4704);
        $(".qty2").val(176);
      }
      if(swg == 7.25)
      {
        $(".sizethclass").val(4.3688);
        $(".qty2").val(172);
      }
      if(swg == 7.50)
      {
        $(".sizethclass").val(4.2672);
        $(".qty2").val(168);
      }
      if(swg == 7.75)
      {
        $(".sizethclass").val(4.1656);
        $(".qty2").val(164);
      }
      if(swg == 8)
      {
        $(".sizethclass").val(4.0640);
        $(".qty2").val(160);
      }
      if(swg == 8.25)
      {
        $(".sizethclass").val(3.9624);
        $(".qty2").val(156);
      }
      if(swg == 8.50)
      {
        $(".sizethclass").val(3.8608);
        $(".qty2").val(152);
      }
      if(swg == 8.75)
      {
        $(".sizethclass").val(3.7592);
        $(".qty2").val(148);
      }
      if(swg == 9)
      {
        $(".sizethclass").val(3.6576);
        $(".qty2").val(144);
      }
      if(swg == 9.25)
      {
        $(".sizethclass").val(3.5560);
        $(".qty2").val(140);
      }
      if(swg == 9.50)
      {
        $(".sizethclass").val(3.4544);
        $(".qty2").val(136);
      }
      if(swg == 9.75)
      {
        $(".sizethclass").val(3.3528);
        $(".qty2").val(132);
      }
      if(swg == 10)
      {
        $(".sizethclass").val(3.2512);
        $(".qty2").val(128);
      }
      if(swg == 10.25)
      {
        $(".sizethclass").val(3.1750);
        $(".qty2").val(125);
      }
      if(swg == 10.50)
      {
        $(".sizethclass").val(3.0988);
        $(".qty2").val(122);
      }
      if(swg == 10.75)
      {
        $(".sizethclass").val(3.0226);
        $(".qty2").val(119);
      }
      if(swg == 11)
      {
        $(".sizethclass").val(2.9464);
        $(".qty2").val(116);
      }
      if(swg == 11.25)
      {
        $(".sizethclass").val(2.8702);
        $(".qty2").val(113);
      }
      if(swg == 11.50)
      {
        $(".sizethclass").val(2.7940);
        $(".qty2").val(110);
      }
      if(swg == 11.75)
      {
        $(".sizethclass").val(2.7178);
        $(".qty2").val(107);
      }
      if(swg == 12)
      {
        $(".sizethclass").val(2.6416);
        $(".qty2").val(104);
      }
      if(swg == 12.25)
      {
        $(".sizethclass").val(2.5654);
        $(".qty2").val(101);
      }
      if(swg == 12.50)
      {
        $(".sizethclass").val(2.4892);
        $(".qty2").val(98);
      }
      if(swg == 12.75)
      {
        $(".sizethclass").val(2.4130);
        $(".qty2").val(95);
      }
      if(swg == 13)
      {
        $(".sizethclass").val(2.3368);
        $(".qty2").val(92);
      }
      if(swg == 13.25)
      {
        $(".sizethclass").val(2.2606);
        $(".qty2").val(89);
      }
      if(swg == 13.50)
      {
        $(".sizethclass").val(2.1844);
        $(".qty2").val(86);
      }
      if(swg == 13.75)
      {
        $(".sizethclass").val(2.1082);
        $(".qty2").val(83);
      }
      if(swg == 14)
      {
        $(".sizethclass").val(2.0320);
        $(".qty2").val(80);
      }
      if(swg == 14.25)
      {
        $(".sizethclass").val(1.9812);
        $(".qty2").val(78);
      }
      if(swg == 14.50)
      {
        $(".sizethclass").val(1.9304);
        $(".qty2").val(76);
      }
      if(swg == 14.75)
      {
        $(".sizethclass").val(1.8796);
        $(".qty2").val(74);
      }
      if(swg == 15)
      {
        $(".sizethclass").val(1.8288);
        $(".qty2").val(72);
      }
      if(swg == 15.25)
      {
        $(".sizethclass").val(1.7780);
        $(".qty2").val(70);
      }
      if(swg == 15.50)
      {
        $(".sizethclass").val(1.7272);
        $(".qty2").val(68);
      }
      if(swg == 15.75)
      {
        $(".sizethclass").val(1.6764);
        $(".qty2").val(66);
      }
      if(swg == 16)
      {
        $(".sizethclass").val(1.6256);
        $(".qty2").val(64);
      }
      if(swg == 16.25)
      {
        $(".sizethclass").val(1.5748);
        $(".qty2").val(62);
      }
      if(swg == 16.50)
      {
        $(".sizethclass").val(1.5240);
        $(".qty2").val(60);
      }
      if(swg == 16.75)
      {
        $(".sizethclass").val(1.4732);
        $(".qty2").val(58);
      }
      if(swg == 17)
      {
        $(".sizethclass").val(1.4224);
        $(".qty2").val(56);
      }
      if(swg == 17.25)
      {
        $(".sizethclass").val(1.3716);
        $(".qty2").val(54);
      }
      if(swg == 17.50)
      {
        $(".sizethclass").val(1.3208);
        $(".qty2").val(52);
      }
      if(swg == 17.75)
      {
        $(".sizethclass").val(1.2700);
        $(".qty2").val(50);
      }
      if(swg == 18)
      {
        $(".sizethclass").val(1.2192);
        $(".qty2").val(48);
      }
      if(swg == 18.25)
      {
        $(".sizethclass").val(1.1684);
        $(".qty2").val(46);
      }
      if(swg == 18.50)
      {
        $(".sizethclass").val(1.1176);
        $(".qty2").val(44);
      }
      if(swg == 18.75)
      {
        $(".sizethclass").val(1.0668);
        $(".qty2").val(42);
      }
      if(swg == 18)
      {
        $(".sizethclass").val(1.2192);
        $(".qty2").val(48);
      }
      if(swg == 18.25)
      {
        $(".sizethclass").val(1.1684);
        $(".qty2").val(46);
      }
      if(swg == 18.50)
      {
        $(".sizethclass").val(1.1176);
        $(".qty2").val(44);
      }
      if(swg == 18.75)
      {
        $(".sizethclass").val(1.0668);
        $(".qty2").val(42);
      }
      if(swg == 18)
      {
        $(".sizethclass").val(1.2192);
        $(".qty2").val(48);
      }
      if(swg == 18.25)
      {
        $(".sizethclass").val(1.1684);
        $(".qty2").val(46);
      }
      if(swg == 18.50)
      {
        $(".sizethclass").val(1.1176);
        $(".qty2").val(44);
      }
      if(swg == 18.75)
      {
        $(".sizethclass").val(1.0668);
        $(".qty2").val(42);
      }
      if(swg == 18)
      {
        $(".sizethclass").val(1.2192);
        $(".qty2").val(48);
      }
      if(swg == 18.25)
      {
        $(".sizethclass").val(1.1684);
        $(".qty2").val(46);
      }
      if(swg == 18.50)
      {
        $(".sizethclass").val(1.1176);
        $(".qty2").val(44);
      }
      if(swg == 18.75)
      {
        $(".sizethclass").val(1.0668);
        $(".qty2").val(42);
      }
      if((swg > 18.75 || swg < 1) && swg != 0)
      {
        alert('Guage Value Must be between 1 to 18.75');
        $('#swg').val('');
        $('#swg').focus();
      }

    });
    	</script>
