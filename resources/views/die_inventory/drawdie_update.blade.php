@guest

@else
@extends('layouts.dashboard')
@section('section')
<!-- 21/10/2020 Priyanshu Goradia: created this page to add die update
     functionality by shopfloor workers-->

	<form method="post" action="{{action('dieController@update')}}" class="form">

	<input type="hidden"  name="_token" value="{{ csrf_token() }}">

  <div class="modal-header">
      <h5 class="modal-title">{{isset($die_inventory)?'Edit':'New'}} Die Entry</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
      </button>
  </div>
  <div class="modal-body">

    <div class="form-group row">
        {!! Form::label("shape","Die Shape",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("shape",['no'=>'Select Shape',
                                      'Round'=>'Round',
                                      'Rectangle'=>'Rectangle',
                                      'Square'=>'Square'],null,["class"=>"form-control"]) !!}
        </div>
    </div>

    <div class="form-group row">
        {!! Form::label("die_type","Die Type",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("die_type",['no'=>'Select Die Type',
                                      'TC_draw'=>'TC Draw',
                                      'D_draw'=>'Daimond Draw',
                                      'TC_shaving'=>'TC Shaving',
                                      'D_shaving'=>'Daimond Shaving'],null,["class"=>"form-control"]) !!}
        </div>
    </div>


      <div class="form-group row ">
          {!! Form::label("outer_size","Outer Diameter",["class"=>"col-form-label col-md-3"]) !!}
          <div class="col-md-9">
              {!! Form::number("outer_size",null,["class"=>"form-control ".($errors->has('outer_size')?" is-invalid":""),'placeholder'=>'outer_size','id'=>'outer_size','step'=>'0.001']) !!}
              <span id="error-outer_size" class="invalid-feedback"></span>
          </div>
      </div>
      <div class="form-group row ">
          {!! Form::label("diameter","Diameter or Length ",["class"=>"col-form-label col-md-3"]) !!}
          <div class="col-md-9">
              {!! Form::number("diameter",null,["class"=>"form-control ".($errors->has('diameter')?" is-invalid":""),'placeholder'=>'diameter','id'=>'diameter','step'=>'0.001']) !!}
              <span id="error-name" class="invalid-feedback"></span>
          </div>
      </div>
      <div class="form-group row">
          {!! Form::label("breadth","breadth(If rectangle)",["class"=>"col-form-label col-md-3"]) !!}
          <div class="col-md-9">
              {!! Form::text("breadth",null,["class"=>"form-control".($errors->has('breadth')?" is-invalid":""),'placeholder'=>'breadth','id'=>'breadth','step'=>'0.001']) !!}
              <span id="error-name" class="invalid-feedback"></span>
          </div>
      </div>

      <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
          {!! Form::submit("Save",["class"=>"btn btn-primary"])!!}
      </div>
      @endguest
      @stop
