@if(isset($sundry_debtor))
    {!! Form::model($sundry_debtor,['method'=>'put','enctype'=>'multipart/form-data','id'=>'frm']) !!}
@else
      {!! Form::open(['id'=>'frm','files'=>true]) !!}
@endif
<!-- create and edit party detail -->
<div class="modal-header">
    <h5 class="modal-title">{{isset($sundry_debtor)?'Edit':'New'}} Party details</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php error_reporting(0);?>
<input type="hidden" id='partyarray' name='partyarray' value='{{ $exi_data }}'>
<div class="modal-body">
<font color='red'>* Mandatory Fields</font>
    <div class="form-group row">
        {!! Form::label("party_name","Party Name *",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("party_name",null,["onfocus"=>"this.select();","class"=>"form-control".($errors->has('party_name')?" is-invalid":""),'placeholder'=>'Company name','id'=>'party_name','required']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>



    <div class="form-group row">
        {!! Form::label("email_id","Email ",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::email("email_id",null,["onfocus"=>"this.select();","class"=>"form-control qty3".($errors->has('email_id')?" is-invalid":""),'placeholder'=>'Email','id'=>'email','required']) !!}
            <span id="error-email" class="invalid-feedback"></span>
    </div>
  </div>
    <div class="form-group row ">
        {!! Form::label("Mobile","Mobile Number*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
          {!! Form::number("Mobile",null,["onfocus"=>"this.select();","onkeypress"=>"return isNumber(event)","class"=>"form-control".($errors->has('Mobile')?" is-invalid":""),'placeholder'=>'ex:xxxxx xxxxx','id'=>'Mobile','required']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>


    <div class="form-group row">
        {!! Form::label("Address","Address*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::textarea("Address",null,["onfocus"=>"this.select();","style"=>"height:50px","class"=>"form-control".($errors->has('Address')?" is-invalid":""),'placeholder'=>'Address','required']) !!}
            <span id="error-email" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row">
        {!! Form::label("city","City*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("city",null,["onfocus"=>"this.select();","class"=>"form-control".($errors->has('city')?" is-invalid":""),'placeholder'=>'City','id'=>'focus','required']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row">
        {!! Form::label("state","State*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("state",[''=>'Select State',
                                      'Andaman and Nicobar Islands'=>'Andaman and Nicobar Islands',
                                      'Andhra Pradesh'=>'Andhra Pradesh',
                                      'Arunachal Pradesh'=>'Arunachal Pradesh',
                                      'Assam'=>'Assam',
                                      'Bihar'=>'Bihar',
                                      'Chandigarh'=>'Chandigarh',
                                      'Chhattisgarh'=>'Chhattisgarh',
                                      'Dadra and Nagar Haveli'=>'Dadra and Nagar Haveli',
                                      'Daman and Diu'=>'Daman and Diu',
                                      'Delhi'=>'Delhi',
                                      'Goa'=>'Goa',
                                      'Gujarat'=>'Gujarat',
                                      'Haryana'=>'Haryana',
                                      'Himachal Pradesh'=>'Himachal Pradesh',
                                      'Jammu and Kashmir'=>'Jammu and Kashmir',
                                      'Jharkhand'=>'Jharkhand',
                                      'Karnataka'=>'Karnataka',
                                      'Kerala'=>'Kerala',
                                      'Lakshadweep'=>'Lakshadweep',
                                      'Madhya Pradesh'=>'Madhya Pradesh',
                                      'Maharashtra'=>'Maharashtra',
                                      'Manipur'=>'Manipur',
                                      'Meghalaya'=>'Meghalaya',
                                      'Mizoram'=>'Mizoram',
                                      'Nagaland'=>'Nagaland',
                                      'Odisha'=>'Odisha',
                                      'Puducherry'=>'Puducherry',
                                      'Punjab'=>'Punjab',
                                      'Rajasthan'=>'Rajasthan',
                                      'Sikkim'=>'Sikkim',
                                      'Tamil Nadu'=>'Tamil Nadu',
                                      'Telangana'=>'Telangana',
                                      'Tripura'=>'Tripura',
                                      'Uttar Pradesh'=>'Uttar Pradesh',
                                      'Uttarakhand'=>'Uttarakhand',
                                      'West Bengal'=>'West Bengal'],null,["class"=>"form-control",'required']) !!}
        </div>
    </div>
    <div class="form-group row">
      {!! Form::label("country","Country Name*",["class"=>"col-form-label col-md-3"]) !!}
      <div class="col-md-9">
          {!! Form::select("country",[''=>'Select Country',
                            "Afghanistan"=>Afghanistan,
                            "Albania"=>Albania,
                            "Algeria"=>Algeria,
                            "Andorra"=>Andorra,
                            "AntiguaandBarbuda"=>AntiguaandBarbuda,
                            "Argentina"=>Argentina,
                            "Armenia"=>Armenia,
                            "Australia"=>Australia,
                            "Austria"=>Austria,
                            "Azerbaijan"=>Azerbaijan,
                            "Bahamas"=>Bahamas,
                            "Bahrain"=>Bahrain,
                            "Bangladesh"=>Bangladesh,
                            "Barbados"=>Barbados,
                            "Belarus"=>Belarus,
                            "Belgium"=>Belgium,
                            "Belize"=>Belize,
                            "Benin"=>Benin,
                            "Bhutan"=>Bhutan,
                            "Bolivia"=>Bolivia,
                            "Bosnia and Herzegovina"=>Bosnia and Herzegovina,
                            "Botswana"=>Botswana,
                            "Brazil"=>Brazil,
                            "Brunei"=>Brunei,
                            "Bulgaria"=>Bulgaria,
                            "BurkinaFaso"=>BurkinaFaso,
                            "Burundi"=>Burundi,
                            "Cambodia"=>Cambodia,
                            "Cameroon"=>Cameroon,
                            "Canada"=>Canada,
                            "CapeVerde"=>CapeVerde,
                            "CentralAfricanRepublic"=>CentralAfricanRepublic,
                            "Chad"=>Chad,
                            "Chile"=>Chile,
                            "China"=>China,
                            "Colombia"=>Colombia,
                            "Comoros"=>Comoros,
                            "Congo"=>Congo,
                            "CostaRica"=>CostaRica,
                            "CotedIvoire"=>CotedIvoire,
                            "Croatia"=>Croatia,
                            "Cuba"=>Cuba,
                            "Cyprus"=>Cyprus,
                            "CzechRepublic"=>CzechRepublic,
                            "Denmark"=>Denmark,
                            "Djibouti"=>Djibouti,
                            "Dominica"=>Dominica,
                            "DominicanRepublic"=>DominicanRepublic,
                            "EastTimor"=>EastTimor,
                            "Ecuador"=>Ecuador,
                            "Egypt"=>Egypt,
                            "ElSalvador"=>ElSalvador,
                            "EquatorialGuinea"=>EquatorialGuinea,
                            "Eritrea"=>Eritrea,
                            "Estonia"=>Estonia,
                            "Ethiopia"=>Ethiopia,
                            "Fiji"=>Fiji,
                            "Finland"=>Finland,
                            "France"=>France,
                            "Gabon"=>Gabon,
                            "Gambia"=>Gambia,
                            "Georgia"=>Georgia,
                            "Germany"=>Germany,
                            "Ghana"=>Ghana,
                            "Greece"=>Greece,
                            "Grenada"=>Grenada,
                            "Guatemala"=>Guatemala,
                            "Guinea"=>Guinea,
                            "GuineaBissau"=>GuineaBissau,
                            "Guyana"=>Guyana,
                            "Haiti"=>Haiti,
                            "Honduras"=>Honduras,
                            "HongKong"=>HongKong,
                            "Hungary"=>Hungary,
                            "Iceland"=>Iceland,
                            "India"=>India,
                            "Indonesia"=>Indonesia,
                            "Iran"=>Iran,
                            "Iraq"=>Iraq,
                            "Ireland"=>Ireland,
                            "Israel"=>Israel,
                            "Italy"=>Italy,
                            "Jamaica"=>Jamaica,
                            "Japan"=>Japan,
                            "Jordan"=>Jordan,
                            "Kazakhstan"=>Kazakhstan,
                            "Kenya"=>Kenya,
                            "Kiribati"=>Kiribati,
                            "NorthKorea"=>NorthKorea,
                            "SouthKorea"=>SouthKorea,
                            "Kuwait"=>Kuwait,
                            "Kyrgyzstan"=>Kyrgyzstan,
                            "Laos">Laos,
                            "Latvia"=>Latvia,
                            "Lebanon"=>Lebanon,
                            "Lesotho"=>Lesotho,
                            "Liberia"=>Liberia,
                            "Libya"=>Libya,
                            "Liechtenstein"=>Liechtenstein,
                            "Lithuania"=>Lithuania,
                            "Luxembourg"=>Luxembourg,
                            "Macedonia"=>Macedonia,
                            "Madagascar"=>Madagascar,
                            "Malawi"=>Malawi,
                            "Malaysia"=>Malaysia,
                            "Maldives"=>Maldives,
                            "Mali"=>Mali,
                            "Malta"=>Malta,
                            "MarshallIslands"=>MarshallIslands,
                            "Mauritania"=>Mauritania,
                            "Mauritius"=>Mauritius,
                            "Mexico"=>Mexico,
                            "Micronesia">Micronesia,
                            "Moldova"=>Moldova,
                            "Monaco"=>Monaco,
                            "Mongolia"=>Mongolia,
                            "Montenegro"=>Montenegro,
                            "Morocco"=>Morocco,
                            "Mozambique"=>Mozambique,
                            "Myanmar"=>Myanmar,
                            "Namibia"=>Namibia,
                            "Nauru"=>Nauru,
                            "Nepal"=>Nepal,
                            "Netherlands"=>Netherlands,
                            "NewZealand"=>NewZealand,
                            "Nicaragua"=>Nicaragua,
                            "Niger"=>Niger,
                            "Nigeria"=>Nigeria,
                            "Norway"=>Norway,
                            "Oman"=>Oman,
                            "Pakistan"=>Pakistan,
                            "Palau"=>Palau,
                            "Panama"=>Panama,
                            "PapuaNewGuinea"=>PapuaNewGuinea,
                            "Paraguay"=>Paraguay,
                            "Peru"=>Peru,
                            "Philippines"=>Philippines,
                            "Poland"=>Poland,
                            "Portugal"=>Portugal,
                            "PuertoRico"=>PuertoRico,
                            "Qatar"=>Qatar,
                            "Romania"=>Romania,
                            "Russia"=>Russia,
                            "Rwanda"=>Rwanda,
                            "SaintKittsandNevis"=>SaintKittsandNevis,
                            "SaintLucia"=>SaintLucia,
                            "SaintVincentandtheGrenadines"=>SaintVincentandtheGrenadines,
                            "Samoa"=>Samoa,
                            "SanMarino"=>SanMarino,
                            "SaoTomeandPrincipe"=>SaoTomeandPrincipe,
                            "SaudiArabia"=>SaudiArabia,
                            "Senegal"=>Senegal,
                            "SerbiaandMontenegro"=>SerbiaandMontenegro,
                            "Seychelles"=>Seychelles,
                            "SierraLeone"=>SierraLeone,
                            "Singapore"=>Singapore,
                            "Slovakia"=>Slovakia,
                            "Slovenia"=>Slovenia,
                            "SolomonIslands"=>SolomonIslands,
                            "Somalia"=>Somalia,
                            "SouthAfrica"=>SouthAfrica,
                            "Spain"=>Spain,
                            "SriLanka"=>SriLanka,
                            "Sudan"=>Sudan,
                            "Suriname"=>Suriname,
                            "Swaziland"=>Swaziland,
                            "Sweden"=>Sweden,
                            "Switzerland"=>Switzerland,
                            "Syria"=>Syria,
                            "Taiwan"=>Taiwan,
                            "Tajikistan"=>Tajikistan,
                            "Tanzania"=>Tanzania,
                            "Thailand"=>Thailand,
                            "Togo"=>Togo,
                            "Tonga"=>Tonga,
                            "TrinidadandTobago"=>TrinidadandTobago,
                            "Tunisia"=>Tunisia,
                            "Turkey"=>Turkey,
                            "Turkmenistan"=>Turkmenistan,
                            "Tuvalu"=>Tuvalu,
                            "Uganda"=>Uganda,
                            "Ukraine"=>Ukraine,
                            "UnitedArabEmirates"=>UnitedArabEmirates,
                            "UnitedKingdom"=>UnitedKingdom,
                            "UnitedStates"=>UnitedStates,
                            "Uruguay"=>Uruguay,
                            "Uzbekistan"=>Uzbekistan,
                            "Vanuatu"=>Vanuatu,
                            "VaticanCity"=>VaticanCity,
                            "Venezuela"=>Venezuela,
                            "Vietnam"=>Vietnam,
                            "Yemen"=>Yemen,
                            "Zambia"=>Zambia,
                            "Zimbabwe"=>Zimbabwe],null,["class"=>"form-control",'required','id'=>'country']) !!}
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("pincode","Zip/Pin Code*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("pincode",null,["onfocus"=>"this.select();","onkeypress"=>"return isNumber(event)", 'maxlength'=>"6","class"=>"form-control".($errors->has('pincode')?" is-invalid":""),'placeholder'=>'Zip/Pin Code','id'=>'pincode','required']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("GST","GST/EXIM*",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("GST",null,["onfocus"=>"this.select();","class"=>"form-control gst".($errors->has('GST')?" is-invalid":""),'placeholder'=>'GST Number','id'=>'GST','required']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row">
        {!! Form::label("distance","Distance",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("distance",null,["onfocus"=>"this.select();","class"=>"form-control".($errors->has('distance')?" is-invalid":""),'placeholder'=>'Distance','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row">
        {!! Form::label("tencrclub","TenCrClub",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("tencrclub",['no'=>'no',
                                        'yes'=>'yes'],
                                          null,["class"=>"form-control","onchange"=>"admSelectCheck(this);","id"=>'tencrclub']) !!}
        </div>
    </div>

    <div class='form-group row'>
          {!! Form::label("NoOfPaymentDays","Payment Days Limit",["class"=>"col-form-label col-md-3"]) !!}
              <div class="col-md-9">
              {!! Form::number("NoOfPaymentDays",null,["onfocus"=>"this.select();" ,"onkeypress"=>"return isNumber(event)",  "min"=>"1", "class"=>"form-control".($errors->has('NoOfPaymentDays')?" is-invalid":""),'placeholder'=>'Payment Days','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
              </div>

    </div>

    <div class="form-group row">
        {!! Form::label("rate_consideration","Rate Consideration",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("rate_consideration",null,["onfocus"=>"this.select();", "min" => "-9999999" , "step"=>"any" , "class"=>"form-control".($errors->has('distance')?" is-invalid":""),'placeholder'=>'rate consideration','id'=>'rate_consideration']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

</div>
<div class="modal-footer">

@if(isset($sundry_debtor))
    <input type='submit' id='submit' name='submit' value='Save' class='btn btn-primary'>
@else
    <input type='submit' id='submit' name='submit' value='Save' class='btn btn-primary qty1'>
@endif

<button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>
{!! Form::close() !!}
<script>
$(document).on("focusout", "#country", function()
{
  var ph_no = document.getElementById('Mobile').value;
  var reggst1 = /^([0-9]){10}?$/;
  var country = document.getElementById('country').value.toUpperCase();
  if(country == 'INDIA')
  {
    if(!reggst1.test(ph_no) && ph_no!='')
    {
          alert('Mobile no is invalid');
              $('#Mobile').val('');
          $('#Mobile').focus();
          //window.reload(true);

    }
    if(ph_no == '')
    {
      alert('Enter Mobile Number');
      $('#Mobile').focus();
    }
  }
  else
  {
    if(ph_no == '')
    {
      alert('Enter Mobile Number');
      $('#Mobile').focus();
    }
  }
});
</script>
<script>
$(document).on("focusout", "#pincode", function()
{
  var pincode = document.getElementById('pincode').value;
  var pin_length = pincode.length;
  var country = document.getElementById('country').value.toUpperCase();
  if(pin_length != 6 && country == 'INDIA' && pincode != '')
  {
    alert('Please Enter 6 Digit Pincode');
    $('#pincode').val('');
    $('#pincode').focus();
  }
});
</script>
<script type="text/javascript">

  $(document).on("click", ".qty1", function() {


  //  var file = document.getElementById('fileToUpload').value;
    var pname = document.getElementById('party_name').value;
    var email = document.getElementById('email').value;

    var ex_flag = 0;
    //alert(pin_length);
    //alert(email)

    if(pname == '')
    {
      alert('Please Enter Party Name');
      $('#party_name').focus();
    }
    var partyarray = <?php echo $exi_data;?>

    for(var i = 0; i < partyarray.length; i++)
    {
      if(partyarray[i].email_id == email)
      {
        for(var j = 0; j < partyarray.length; j++)
        {
            if(partyarray[j].party_name == pname)
            {
              ex_flag = 1;

            }
        }
      }
    }



  if(ex_flag == 1)
  {
    alert('Party Name And Email Id Already Exists');
    $('#party_name').val('');
    $('#party_name').focus();
  return false;
  }

  });
</script>
<script type="text/javascript">
function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}
</script>

<script type="text/javascript">

  $(document).on("focusout", ".gst", function() {

    var gst = document.getElementById('GST').value;
    var country = document.getElementById('country').value.toUpperCase();
    if(gst == '')
    {
      gst = '11AAAAA1111Z1A1';
      $('#GST').val(gst);
    }
    if(country == '')
    {
      alert('please Enter the Country Name');
      $('#country').focus();
    }
    else
    {
      if(country == 'INDIA')
      {
        var reggst = /^([0-9]){2}([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}([0-9]){1}([a-zA-Z]){1}([a-zA-Z0-9]){1}?$/;
         if(!reggst.test(gst) && gst!='')
          {
                alert('GST Identification Number is not valid. It should be in this "11AAAAA1111Z1A1" format');
                $('#GST').val('');
                $('#GST').focus();
            return false;
          }

      }
      else
      {

        if(gst == '')
        {
          alert('Enter PAN Number');
          $('#GST').val('');
          //$('#GST').focus();
          return false;
        }
      }
    }
});
</script>
<script type="text/javascript">

  $(document).on("focusout", ".qty3", function() {

    var email = document.getElementById('email').value;
    var reggst = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
	   if(!reggst.test(email) && email!='')
    	{
            alert('Invalid email format');
            $('#email').val('');
            $('#email').focus();
    		return false;
    	}
});
</script>
