@if(isset($composition))
    {!! Form::model($composition,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
  <!-- For Insert and Update composition data -->
<div class="modal-header">
    <h5 class="modal-title">{{isset($composition)?'Edit':'New'}} Composition</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>

</div>
<div class="modal-body">


      <div class="col-md-12">

  </div>
    <div class="form-group row required">
    {!! Form::label("compo_name","Composition Name",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("compo_name",null,["class"=>"form-control qty1".($errors->has('compo_name')?" is-invalid":""),'placeholder'=>'Composition Name','id'=>'compo','required']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row">
    {!! Form::label("cu","Copper(Cu)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("cu",null,["class"=>"form-control qty1".($errors->has('cu')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("cumin",null,["class"=>"form-control qty1".($errors->has('cu')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'cu']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("cumax",null,["class"=>"form-control qty1".($errors->has('cu')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'cumax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("zn","Zinc(Zn)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("zn",null,["class"=>"form-control qty1".($errors->has('zn')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("znmin",null,["class"=>"form-control qty1".($errors->has('zn')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'znmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("znmax",null,["class"=>"form-control qty1".($errors->has('zn')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'znmax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("sn","Tin(Sn)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("sn",null,["class"=>"form-control qty1".($errors->has('sn')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("snmin",null,["class"=>"form-control qty1".($errors->has('sn')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'snmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("snmax",null,["class"=>"form-control qty1".($errors->has('sn')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'snmax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("pb","Led(Pb)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("pb",null,["class"=>"form-control qty1".($errors->has('pb')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("pbmin",null,["class"=>"form-control qty1".($errors->has('pb')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'pbmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("pbmax",null,["class"=>"form-control qty1".($errors->has('pb')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'pbmax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("ni","Nickle(Ni)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("ni",null,["class"=>"form-control qty1".($errors->has('ni')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("nimin",null,["class"=>"form-control qty1".($errors->has('ni')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'nimin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("nimax",null,["class"=>"form-control qty1".($errors->has('ni')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'nimax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("fe","Iron(Fe)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("fe",null,["class"=>"form-control qty1".($errors->has('fe')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("femin",null,["class"=>"form-control qty1".($errors->has('fe')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'femin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("femax",null,["class"=>"form-control qty1".($errors->has('fe')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'femax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("p","P Copper(p)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("p",null,["class"=>"form-control qty1".($errors->has('p')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("pmin",null,["class"=>"form-control qty1".($errors->has('p')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'pmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("pmax",null,["class"=>"form-control qty1".($errors->has('p')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'pmax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("al","Aluminum(al)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("al",null,["class"=>"form-control qty1".($errors->has('al')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("almin",null,["class"=>"form-control qty1".($errors->has('al')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'almin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("almax",null,["class"=>"form-control qty1".($errors->has('al')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'almax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("mn","Manganese(Mn)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("mn",null,["class"=>"form-control qty1".($errors->has('mn')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("mnmin",null,["class"=>"form-control qty1".($errors->has('mn')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'mnmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("mnmax",null,["class"=>"form-control qty1".($errors->has('mn')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'mnmax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("bi","Bismuth(Bi)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("bi",null,["class"=>"form-control qty1".($errors->has('bi')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("bimin",null,["class"=>"form-control qty1".($errors->has('bi')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'bimin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("bimax",null,["class"=>"form-control qty1".($errors->has('bi')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'bimax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("si","Silicon(Si)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("si",null,["class"=>"form-control qty1".($errors->has('si')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("simin",null,["class"=>"form-control qty1".($errors->has('si')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'simin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("simax",null,["class"=>"form-control qty1".($errors->has('si')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'simax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("as","Arsenic(As)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("as",null,["class"=>"form-control qty1".($errors->has('as')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("Arsmin",null,["class"=>"form-control qty1".($errors->has('as')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'asmin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("Arsmax",null,["class"=>"form-control qty1".($errors->has('as')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'cumax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>
    <div class="form-group row">
    {!! Form::label("s","Sulfur(S)",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("s",null,["class"=>"form-control qty1".($errors->has('s')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("smin",null,["class"=>"form-control qty1".($errors->has('s')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'smin']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("smax",null,["class"=>"form-control qty1".($errors->has('s')?" is-invalid":""),'placeholder'=>'Max Value','id'=>'smax']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
    {!! Form::label("density","Density",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-3">
            {!! Form::checkbox("d",null,["class"=>"form-control qty1".($errors->has('d')?" is-invalid":""),'placeholder'=>'range','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
        <div class="col-md-3">
            {!! Form::text("density",null,["class"=>"form-control qty1".($errors->has('density')?" is-invalid":""),'placeholder'=>'Min Value','id'=>'density']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>

    </div>


</div>
<div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
    {!! Form::submit("submit",["class"=>"btn btn-primary"])!!}
</div>
{!! Form::close() !!}
