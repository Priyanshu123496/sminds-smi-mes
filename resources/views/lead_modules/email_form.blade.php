@if(isset($lead_module))
    {!! Form::model($lead_module,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif

<div class="modal-header">
    <h5 class="modal-title">Compose Email</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">


  <div class="form-group row required">
      {!! Form::label("from_email","From",["class"=>"col-form-label col-md-3"]) !!}
      <div class="col-md-9">
          {!! Form::text("from_email",'info@supermetalind.com',["class"=>"form-control".($errors->has('email_id')?" is-invalid":""),'placeholder'=>'Email']) !!}
          <span id="error-email" class="invalid-feedback"></span>
      </div>
  </div>

  <div class="form-group row required">
      {!! Form::label("to_email","To",["class"=>"col-form-label col-md-3 col-lg-2"]) !!}
      <div class="col-md-8">
          {!! Form::text("to_email",null,["class"=>"form-control".($errors->has('to_email')?" is-invalid":""),"autofocus",'placeholder'=>'Email']) !!}
          {!! $errors->first('to_email','<span class="invalid-feedback">:message</span>') !!}
      </div>
  </div>
  <div class="form-group row required">
      {!! Form::label("subject","Subject",["class"=>"col-form-label col-md-3 col-lg-2"]) !!}
      <div class="col-md-8">
          {!! Form::text("subject",null,["class"=>"form-control".($errors->has('subject')?" is-invalid":""),'placeholder'=>'Subject']) !!}
          {!! $errors->first('subject','<span class="invalid-feedback">:message</span>') !!}
      </div>
  </div>
  <div class="form-group row required">
      {!! Form::label("message","Message",["class"=>"col-form-label col-md-3 col-lg-2"]) !!}
      <div class="col-md-8">
          {!! Form::textarea("message",null,["class"=>"form-control".($errors->has('message')?" is-invalid":""),'placeholder'=>'Message']) !!}
          {!! $errors->first('message','<span class="invalid-feedback">:message</span>') !!}
      </div>
  </div>
  <div class="form-group row">
      <div class="col-md-3 col-lg-2"></div>
      <div class="col-md-4">
          {!! Form::button("Send",["type" => "submit","class"=>"btn btn-primary"])!!}
      </div>
  </div>
{!! Form::close() !!}
