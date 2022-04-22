@if(isset($party_package))
    {!! Form::model($party_package,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
<div class="modal-header">
    <h5 class="modal-title">{{isset($party_package)?'Edit':'New'}} Party details</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">

    <div class="form-group row required">
        {!! Form::label("party_name","Party Name",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("party_name",null,["class"=>"form-control".($errors->has('party_name')?" is-invalid":""),'placeholder'=>'Company name','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>




    <div class="form-group row">
        {!! Form::label("package","package",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("package",['no'=>'Select package',
                                      'Basic'=>'Basic',
                                      'Advance'=>'Advance',
                                      'Super Advance'=>'Super Advance'
                                      ],null,["class"=>"form-control"]) !!}
        </div>
    </div>
    
</div>
<div class="modal-footer">
    
    {!! Form::submit("Save",["class"=>"btn btn-primary qty1"])!!}
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
</div>
{!! Form::close() !!}
