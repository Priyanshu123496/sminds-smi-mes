@extends('layouts.header')
@section('content')
    <!-- Modal -->
    <div class="modal fade" id="modalForm" tabindex="-1" role="dialog" data-backdrop="static" >
        <div class="modal-dialog" role="document">
            <div class="modal-content" id="modal_content" style='width:220px'></div>
        </div>
    </div>

      
    
    <div id="content">
        @include('inward.entry')
    </div>

    

@endsection
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script src="https://use.fontawesome.com/2c7a93b259.js"></script>
@endsection
