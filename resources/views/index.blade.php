@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Item ledger CRUD</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('item_ledger.create') }}"> Create New Member</a>
            </div>
        </div>
    </div>
    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif
    <table class="table table-bordered">
        <tr>
            <th>Item Id</th>
            <th>Composition</th>
            <th>Size_MM</th>
            <th>Size_TH</th>
            <th>semi_final_size</th>
            <th width="280px">Operation</th>
        </tr>
    @foreach (item_ledgers as $item_ledger1)
    <tr>
        <td>{{ $item_ledger1->item_id }}</td>
        <td>{{ $item_ledger1->compostion}}</td>
        <td>{{ $item_ledger1->size_mm}}</td>
        <td>{{ $item_ledger1->size_th}}</td>
        <td>{{ $item_ledger1->semi_final_size}}</td>
        <td>
            <a class="btn btn-info" href="{{ route('item_ledger_show',$item_ledger->item_id) }}">Show</a>
            <a class="btn btn-primary" href="{{ route('item_ledger_edit',$item_ledger->item_id) }}">Edit</a>
            {!! Form::open(['method' => 'DELETE','route' => ['item_ledger_destroy', $item_ledger->item_id],'style'=>'display:inline']) !!}
            {!! Form::submit('Delete', ['class' => 'btn btn-danger']) !!}
            {!! Form::close() !!}
        </td>
    </tr>
    @endforeach
    </table>
    {!! $item_ledger1->render() !!}
@endsection
