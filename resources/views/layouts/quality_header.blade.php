@extends('layouts.plane')

@section('body')



            <!-- /.navbar-header -->

          

        <div  class="container">
			 <div class="row">
                <div class="col-lg-24">
                    <h1 class="page-header">@yield('page_heading')</h1>
                </div>
                <!-- /.col-lg-12 -->
           </div>

				@yield('section')

            <!-- /#page-wrapper -->
        </div>
    </div>
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
@endsection
