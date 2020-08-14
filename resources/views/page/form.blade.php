@if(isset($page))
    {!! Form::model($page,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
<div class="modal-header">
    <h5 class="modal-title">{{isset($page)?'Edit':'New'}} Pages details</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">

    <div class="form-group row required">
        {!! Form::label("page_name","Page Name",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("page_name",null,["class"=>"form-control".($errors->has('page_name')?" is-invalid":""),'placeholder'=>'Page name','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row required">
        {!! Form::label("URL","URL",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("URL",null,["class"=>"form-control".($errors->has('URL')?" is-invalid":""),'placeholder'=>'URL','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("sub_type","Sub Type",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("sub_type",[''=>'Select Sub Type',
                                      'MASTER RECORD'=>'MASTER RECORD',
                                      'SALES'=>'SALES',
                                      'QUALITY'=>'QUALITY',
                                      'DISPATCH' => 'DISPATCH',
                                      'REPORTS' =>'REPORTS',
                                      'SHOP FLOOR'=> 'SHOP FLOOR',
                                      'INVENTORY'=>'INVENTORY',
                                      'ANALYTICS' => 'ANALYTICS'],null,["class"=>"form-control"]) !!}
        </div>
      </div>
    <div class="form-group row">
        {!! Form::label("Basic","Basic",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("Basic",['no'=>'no',
                                      'yes'=>'yes'],null,["class"=>"form-control"]) !!}
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("Advance","Advance",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("Advance",['no'=>'no',
                                      'yes'=>'yes'],null,["class"=>"form-control"]) !!}
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("Super_Advance","Super Advance",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("Super_Advance",['no'=>'no',
                                      'yes'=>'yes'],null,["class"=>"form-control"]) !!}
        </div>
    </div>

</div>
<div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
    {!! Form::submit("Save",["class"=>"btn btn-primary qty1"])!!}
</div>
{!! Form::close() !!}
