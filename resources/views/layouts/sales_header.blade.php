
@extends('layouts.header')
@section('css')
    <style>
        .loading {
            background: lightgrey;
            padding: 15px;
            position: fixed;
            border-radius: 4px;
            left: 50%;
            top: 50%;
            text-align: center;
            margin: -40px 0 0 -50px;
            z-index: 2000;
            display: none;
        }

        a, a:hover {
            color: white;
        }

        .form-group.required label:after {
            content: " *";
            color: red;
            font-weight: bold;
        }
        u {
    text-decoration: underline;
	text-decoration-style: double;
}
    </style>
@endsection
@section('content')
<div class="modal fade" id="modalForm" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content" id="modal_content"></div>
    </div>
</div>
<form method="post" action="{{action('SalesController@index')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="main">
<div class="container">
  <div class="float-left">
      <a onclick="printDiv();"
         class="btn btn-primary" style="color: white">Print</a>
  </div>
  <div class="float-left">
    &nbsp;&nbsp;&nbsp;
      <a href="#modalForm" data-toggle="modal" data-href="{{url('sales_order/create')}}"
         class="btn btn-primary">New Sales Order</a>
  </div>
  <div class="float-left">
    &nbsp;&nbsp;&nbsp;
    <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Clear Selection'>

  </div>
  <div class="float-right">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Display'>

  </div>
  <div class="float-right">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='Combined List'>

  </div>
  <div class="float-right">
      <button type="submit" id="login-button" class="btn btn-primary" style="color: white">Submit</button>
  </div>
    <center><h2>sales Order details</h2></center>

    <hr/>

      </div>
    <table class="table table-responsive" id='demo'>

        <thead class="bg-dark responsive" style="color: white">
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=id&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                    सेल्स आर्डर न.
                </a>
                {{request()->session()->get('field')=='id'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=so_date&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  तारीख़
                </a>
                {{request()->session()->get('field')=='so_date'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=name&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  पार्टी नाम
                </a>
                {{request()->session()->get('field')=='name'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=booking&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  बुकिंग
                </a>
                {{request()->session()->get('field')=='booking'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=composition&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  रेश्यो
                </a>
                {{request()->session()->get('field')=='composition'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=rate&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                रेट
                </a>
                {{request()->session()->get('field')=='rate'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=size&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  फाइनल साइज
                </a>
                {{request()->session()->get('field')=='size'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=hardness&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  सेमि फाइनल साइज
                </a>
                {{request()->session()->get('field')=='hardness'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=quantity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  टोटल आर्डर(Kg)
                </a>
                {{request()->session()->get('field')=='quantity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=Total_dispatched&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  टोटल डिस्पैच
                </a>
                {{request()->session()->get('field')=='Total_dispatched'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=Pending_order&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  पेंडिंग आर्डर
                </a>
                {{request()->session()->get('field')=='Pending_order'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=work_order_qauntity&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                वर्क आर्डर आपेल
                </a>
                {{request()->session()->get('field')=='work_order_qauntity'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=work_order_pending_to_dispatch&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                  वर्क आर्डर बाकी
                </a>
                {{request()->session()->get('field')=='work_order_pending_to_dispatch'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=booking&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                न्यू वर्क आर्डर
                </a>
                {{request()->session()->get('field')=='booking'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th style="vertical-align: middle">
                <a href="javascript:ajaxLoad('{{url('sales_order?field=note&sort='.(request()->session()->get('sort')=='asc'?'desc':'asc'))}}')">
                नोट
                </a>
                {{request()->session()->get('field')=='note'?(request()->session()->get('sort')=='asc'?'&#9652;':'&#9662;'):''}}
            </th>
            <th width="130px" style="vertical-align: middle">डिस्पैच</th>
            <th width="130px" style="vertical-align: middle">डिलीट</th>

        </tr>
        </thead>
          </nav>
