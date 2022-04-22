@if(isset($sales_order))
    {!! Form::model($sales_order,['method'=>'put','id'=>'frm']) !!}
@else
    {!! Form::open(['id'=>'frm']) !!}
@endif
<!-- This file is not used instead of this using newso.blade.php-->
<style>
 label{
font-size:14px;   
 }  
 
 
.col-form-label
{
  font-size:14px;
  vertical-align:top;
}

</style>

<?php
error_reporting(0);
?>
<div class="modal-header">
    <h5 class="modal-title">{{isset($sales_order)?'Edit':'New'}} Sales Order details</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">

    <div class="form-group row ">
        {!! Form::label("id","SO_ID",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("id",null,["class"=>"form-control".($errors->has('id')?" is-invalid":""),'readonly','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>



    <div class="form-group row required">
        {!! Form::label("so_date","Date",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("so_date",null,["class"=>"form-control qty3".($errors->has('so_date')?" is-invalid":""),'readonly','id'=>'email']) !!}
            <span id="error-email" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("party_name","party_name",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">

          <select name="party_name" id='party_name' class="form-control " disabled>
  @if(isset($sales_order))
  <?php
              echo"<option value='$sales_order->name'>$sales_order->name</option>";
  ?>
  @else
  <option value='no'>Select Party Name</option>
  @endif
            @foreach ($p_name as $value)
                <option value="{{ $value->party_name }}" >{{$value->party_name}}</option>
             @endforeach
            </select>

        </div>
    </div>
  <!--  <div class="form-group row required">
        {!! Form::label("booking","Booking",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("booking",null,["class"=>"form-control qty2".($errors->has('booking')?" is-invalid":""),'placeholder'=>'booking','id'=>'booking']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>-->
    <div class="form-group row">
        {!! Form::label("composition","Composition",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("composition",['CuZn40'=>'CuZn40',
                                        'CuZn37'=>'CuZn37',
                                        'CuZn35'=>'CuZn35',
                                        'CuZn30'=>'CuZn30',
                                        'CuZn20'=>'CuZn20',
                                        'Copper'=>'Copper',
                                        'CuSn2'=>'CuSn2',
                                        'CuSn5'=>'CuSn5',
                                        'Si1'=>'Si1'],
                                        null,["class"=>"form-control"]) !!}
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("rate","Rate",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("rate",null,["class"=>"form-control".($errors->has('rate')?" is-invalid":""),'placeholder'=>'Rate','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>

    <div class="form-group row">
        {!! Form::label("size","Size",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("size",null,["class"=>"form-control".($errors->has('size')?" is-invalid":""),'placeholder'=>'Size','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("hardness","Semi Final Size",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("hardness",null,["class"=>"form-control".($errors->has('hardness')?" is-invalid":""),'placeholder'=>'Sem Final','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("quantity","Quantity",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::number("quantity",null,["class"=>"form-control".($errors->has('quantity')?" is-invalid":""),'placeholder'=>'quantity','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <!--<div class="form-group row">
        {!! Form::label("po_number","PO Number",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("po_number",0,["class"=>"form-control".($errors->has('po_number')?" is-invalid":""),'placeholder'=>'Po Number','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("po_date","PO Date",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::date("po_date",null,["class"=>"form-control".($errors->has('po_date')?" is-invalid":""),'placeholder'=>'Po Date','id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("paid","Paid",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::select("paid",['no'=>'no',
                                    'yes'=>'yes'],
                                        "no",["class"=>"form-control"]) !!}
        </div>
    </div>
    <div class="form-group row">
        {!! Form::label("note","Note",["class"=>"col-form-label col-md-3"]) !!}
        <div class="col-md-9">
            {!! Form::text("note","Note",["class"=>"form-control".($errors->has('note')?" is-invalid":""),'id'=>'focus']) !!}
            <span id="error-name" class="invalid-feedback"></span>
        </div>
    </div>-->
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal"> Close</button>
    {!! Form::submit("Save",["class"=>"btn btn-primary"])!!}
</div>
{!! Form::close() !!}
