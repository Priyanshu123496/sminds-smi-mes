@extends('layouts.plane')

@section('body')

<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.11/jquery-ui.min.js"></script>
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

<script src="https://code.jquery.com/jquery-3.3.1.js"></script>

<script src='https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js'></script>
<script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>
   
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>

<script src="https://cdn.datatables.net/buttons/3.1.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/select/2.0.4/js/dataTables.select.js"></script>
<script src="https://cdn.datatables.net/select/2.0.4/js/select.dataTables.js"></script>
<script src='https://cdn.datatables.net/2.1.3/css/dataTables.dataTables.css'></script>

<script src='https://cdn.datatables.net/buttons/3.1.1/js/buttons.print.min.js'></script>
<script src='https://cdn.datatables.net/select/2.0.4/js/dataTables.select.js'></script>
<script src='https://cdn.datatables.net/select/2.0.4/js/select.dataTables.js'></script>




<!-- <script src="/js/datatables_scripts.js"></script> -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="/css/styles.css" />
<link href="/css/bootstrap.min.css" rel="stylesheet"> 

<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.dataTables.min.css">
<link rel='stylesheet' href='https://cdn.datatables.net/2.1.3/css/dataTables.dataTables.css'>
<link rel='stylesheet' href='https://cdn.datatables.net/buttons/3.1.1/css/buttons.dataTables.css'>

<style>
  a.btn{
    font-size:14px;
  }

  .modal{
    z-index:2002;
  }
</style>

<script>
  document.getElementById("ring-hooter-btn").addEventListener("click", function() {
  //  alert('in');
  var xhr = new XMLHttpRequest();
  xhr.open("POST", "/ring-hooter", true);
  xhr.setRequestHeader("Content-Type", "application/json");
  xhr.setRequestHeader("X-CSRF-TOKEN", document.querySelector('meta[name="csrf-token"]').content);
  xhr.send();
  xhr.onload = function() {
    if (xhr.status === 200) {
      console.log(JSON.parse(xhr.responseText));
    }
  };
});
</script>


<?php //echo
 //$pending_mso = 0;
 error_reporting(0);
 ?>

<nav class="navbar navbar-expand-lg navbar-light bg-light" style='z-index:2001'>
  <div class="container-fluid">
    <!-- <a class="navbar-brand" href="{{ url ('/sales_order/main') }}"><img src="../../../images/finallogo.png" alt="SMINDS"  style='padding-left:0px;margin-left:0px;width:90px;'></a> -->
    <a class="navbar-brand" href="{{ url ('/sales_order/main') }}"><img src="{{ asset('images/finallogo.png') }}" alt="SMINDS"  style='padding-left:0px;margin-left:0px;width:90px;'></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav">

        @if(Auth::user()->type =='MES' || Auth::user()->type == 'Admin' || Auth::user()->type == 'admin' || Auth::user()->type == 'Analyst' || Auth::user()->type == 'analyst')
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle"  id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Master Records
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <li><a class="dropdown-item" href="{{ url ('/lead_module') }}">Lead Module</a></li>
            <li><a class="dropdown-item" href="{{ url ('/sundry_debtor') }}">Contact </a></li>
            <li><a class="dropdown-item" href="{{ url ('/companyconf') }}">Company-Configuration</a></li>   
            <li><a class="dropdown-item" href="{{ url ('/transporter') }}">Transporter</a></li>
            <li><a class="dropdown-item" href="{{ url ('/MasterRecord') }}">UTS</a></li>

            <li><a class="dropdown-item" href="{{ url ('/item_ledger') }}">Item ledger</a></li>
            <li><a class="dropdown-item" href="{{ url ('/size_list') }}">Size List</a></li>
            <li><a class="dropdown-item" href="{{ url ('/composition') }}">Composition List</a></li>
            <li><a class="dropdown-item" href="{{ url ('/employee') }}">Employee List</a></li>
            <li><a class="dropdown-item" href="{{ url ('/annealing_master') }}">Annealing Type</a></li>
            <li><a class="dropdown-item" href="{{ url ('/annealing_profileset_master') }}">Annealing Profile Set</a></li>
            <li><a class="dropdown-item" href="{{ url ('/rate_calculation/master_index') }}">Rate Master</a></li>


          </ul>
        </li>
        @endif

        @if(Auth::user()->type =='MES' || Auth::user()->type == 'Admin' || Auth::user()->type == 'admin' || Auth::user()->type == 'User' || Auth::user()->type == 'user' || Auth::user()->type == 'Analyst' || Auth::user()->type == 'analyst')
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Sales
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <li><a class="dropdown-item"  href="{{ url ('/sales_order/main') }}">Main Sales Order</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/sales_order') }}"> Sales Order </a></li>
            <li><a class="dropdown-item" href="{{ url ('/work_order') }}">Work Order </a></li>
            <li><a class="dropdown-item" href="{{ url ('/Quotation') }}">Quotation  </a></li>
            <li><a class="dropdown-item" href="{{ url ('/Proforma') }}">Proforma </a></li>
            <li><a class="dropdown-item" href="{{ url ('/sales_order/status') }}">Client Order History </a></li>
            <li><a class="dropdown-item" href="{{ url ('/work_order/status') }}">Wo Status </a></li>
            <li><a class="dropdown-item" href="{{ url ('/Quotation/list') }}"> Quotation List </a></li>
            <li><a class="dropdown-item" href="{{ url ('/Proforma/list') }}">  Proforma List </a></li>
            <li><a class="dropdown-item" href="{{ url ('/payment') }}">  Payment Overdue</a></li>
            <li><a class="dropdown-item" href="{{ url ('/stock') }}"> Stock</a></li>
           <!--  <li><a class="dropdown-item" href="{{ url ('/payment/list') }}">  Payment Overdue List</a></li> -->

          </ul>
        </li>
        @endif

        <!-- 06-05-2023 : Anjali Omkar :  allow shopfloor user quality menu -->
        @if(Auth::user()->type !='ShopFloor')
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Quality
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <li><a class="dropdown-item" href="{{ url ('/net_weight') }}">Net Weight</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/gross_weight') }}">Gross Weight</a></li>
            <li><a class="dropdown-item" href="{{ url ('/work_order/bun_trans') }}"> Bundle Transfer</a></li>
            <li><a class="dropdown-item" href="{{ url ('/uts') }}">  Uts Testing Entry</a></li>
            @if(Auth::user()->type == 'Admin' || Auth::user()->type == 'admin')
            <li><a class="dropdown-item" href="{{ url ('/MasterRecord') }}">  Uts Master Record</a></li>
            @endif
            <li><a class="dropdown-item" href="{{ url ('/Spectro') }}"> Spectro</a></li>

            <li><a class="dropdown-item" href="{{ url ('/weight_entry') }}"> Weight Entry</a></li>
    
    
          </ul>
        </li>
        @endif


        @if(Auth::user()->type =='MES' || Auth::user()->type == 'Admin' || Auth::user()->type == 'admin' || Auth::user()->type == 'User' || Auth::user()->type == 'user' || Auth::user()->type == 'Analyst' || Auth::user()->type == 'analyst')
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Dispatch
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <li><a class="dropdown-item"  href="{{ url ('/Mail/PreMail') }}">Pre_Dispatch</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Mail/PostMail') }}"> Post_Dispatch</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/work_order/bun_trans') }}">Bundle Transfer</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/invoice') }}"> Invoice Generating </a></li>
            @if(Auth::user()->type == 'Admin' || Auth::user()->type == 'admin')
            <li><a class="dropdown-item"  href="{{ url ('/MasterRecord') }}">MasterRecord</a></li>
            @endif
            <li><a class="dropdown-item"  href="{{ url ('/ewaybill') }}"> EwayBill Generate </a></li>
            <li><a class="dropdown-item"  href="{{ url ('/invoice/list') }}">EwayBill No.Update</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/invoice/list') }}">Cancel EwayBill</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/invoice/update_lrno') }}"> Change/Update LR No. </a></li>
          </ul>
        </li>
        @endif

        @if(Auth::user()->type =='MES' || Auth::user()->type == 'Admin' || Auth::user()->type == 'admin'  || Auth::user()->type == 'Analyst' || Auth::user()->type == 'analyst')
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Purchase
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
          <li><a class="dropdown-item" href="{{ url ('/Inward/main_purchase_orders_list') }}"> Main Purchase Order List</a></li>
            <li><a class="dropdown-item" href="{{ url ('/Inward/purchase_orders_list') }}"> Purchase Order List</a></li>

            <li><a class="dropdown-item" href="{{ url ('/Inward') }}"> Purchase Invoice Entry</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Inward/entry') }}">Purchase Material Entry (Gross Wt.)</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Inward/inward_net_wt') }}">Purchase Material Entry (Net Wt.)</a></li>
           <!--   <li><a class="dropdown-item" href="{{ url ('/cctv_footages') }}">Upload Purchase CCTV Footage</a></li> -->
            
          </ul>
        </li>
        @endif


        @if(Auth::user()->type =='MES' || Auth::user()->type == 'Admin' || Auth::user()->type == 'admin' || Auth::user()->type == 'User' || Auth::user()->type == 'user' || Auth::user()->type == 'Analyst' || Auth::user()->type == 'analyst')
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Reports
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <li><a class="dropdown-item" href="{{ url ('/melting/record') }}">Casting Record</a></li>
           <!--  <li><a class="dropdown-item" href="{{ url ('/melting/gasrecord') }}"> Melting Gas Record</a></li> -->
            <li><a class="dropdown-item" href="{{ url ('/Annealing/record') }}"> Annealing Record</a></li>
             <li><a class="dropdown-item"  href="{{ url ('/Draw/record') }}"> Draw Record</a></li>

            <li><a class="dropdown-item"  href="{{ url ('/uts/Testing') }}">  Uts Testing List</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Quotation/list') }}">Quotation</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Proforma/list') }}"> Proforma </a></li>
            <li><a class="dropdown-item"  href="{{ url ('/invoice/list') }}">Invoice List</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/invoice/c_invoice_data') }}">Sales Data</a></li>

            <li><a class="dropdown-item"  href="{{ url ('/Mail/PreList') }}">Pre Mail List</a></li>
            <li><a class="dropdown-item"   href="{{ url ('/Mail/PostList') }}"> Dispatch Mail List</a></li>

            <li><a class="dropdown-item"   href="{{ url ('/work_order/status') }}">Wo Status</a></li>
            <li><a class="dropdown-item"   href="{{ url ('/Spectro/list') }}">Spectro Details</a></li>
            <li><a class="dropdown-item"   href="{{ url ('/sales_order/status') }}">Client Order History</a></li>
            <li><a class="dropdown-item"   href="{{ url ('/menergy') }}">Melting Energy</a></li>
            <li><a class="dropdown-item"   href="{{ url ('/servo_programs/servo_load_report') }}">Servo Load List</a></li>
            <li><a class="dropdown-item"   href="{{ url ('/weight_calibration/weight_calibration_report') }}">Weight Calibration List</a></li>
            <li><a class="dropdown-item"   href="{{ url ('/Inward/inwardlist') }}">Purchase List</a> </li>
            <li><a class="dropdown-item" href="{{ url ('/cctv_footages/display_footages') }}"> Purchase CCTV Footage List</a></li>
            <li><a class="dropdown-item" href="{{ url ('/transporter/paidlist') }}"> Transport Paid List</a></li>
            <li><a class="dropdown-item" href="{{ url ('/stock/list') }}">Stock Entry List</a></li>
            <li><a class="dropdown-item" href="{{ url ('/weight_entry/list') }}">Weight Entry List</a></li>
          </ul>
        </li>
        @endif

        @if(Auth::user()->type == 'Analyst' || Auth::user()->type == 'analyst' || Auth::user()->type =='MES' || Auth::user()->type == 'Admin' || Auth::user()->type == 'admin')
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           MES
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
         <!--  <li><a class="dropdown-item"   href="{{ url ('/melting/svpv_alarm_setack') }}"> Melting Alarm Ackowledgment </a></li> -->
          <li><a class="dropdown-item"   href="{{ url ('/melting/melting_sv_set_tlist') }}">Melting SV Update List</a> </li>
          <li><a class="dropdown-item"  href="{{ url ('/Annealing/tgraph') }}"> Annealing temperature graph</a></li>
          <li><a class="dropdown-item"  href="{{ url ('/Annealing/cannealing') }}">Current annealing record graph</a></li>
                   
          <li><a class="dropdown-item"   href="{{ url ('/melting/melting_sv_set') }}"> Melting SV Set</a></li>
          <li><a class="dropdown-item"   href="{{ url ('/melting/melting_m_index_list') }}">Continuous Melting Weight List</a> </li>
          <li><a class="dropdown-item"   href="{{ url ('/rate_calculation') }}"> Update Raw material Rate</a></li>
          <li><a class="dropdown-item"   href="{{ url ('/rate_calculation/rate_diff_master') }}"> Update Raw material Rate diff.</a></li>
          <li><a class="dropdown-item"   href="{{ url ('/rate_calculation/compo_rate_calculation') }}"> Rate Calculation </a></li>
        </ul>
        </li>
        @endif

        @if(Auth::user()->type !='ShopFloor')
         <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Shop Floor
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <li><a class="dropdown-item"  href="{{ url ('/wo_galai') }}">Wo V/S Galai</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Annealing') }}"> Annealing</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Annealing/profile_load') }}"> Annealing Profile Load</a></li>

            <li><a class="dropdown-item"  href="{{ url ('/Draw') }}"> Draw Entry</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Draw/planning') }}"> Draw Planning</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Draw/Rolling') }}"> Rolling Record</a></li>
            <li><a class="dropdown-item" href="{{ url ('/casted_weight') }}">Casted Weight </a>
            <li><a class="dropdown-item" href="{{ url ('/melting') }}">Casting </a> <!--Anjali Omkar : 18-06-2022 : SMI-148 :  casting page to add meubar  -->

           <!--  <li><a class="dropdown-item"  href="{{ url ('/Annealing/profile') }}"> Annealing Profile</a></li> -->
            <li><a class="dropdown-item"  href="{{ url ('/melting/m_index') }}"> Galai Vajan/khatam</a></li>
            <li><a class="dropdown-item"   href="{{ url ('/melting/weight') }}"> Galai Shuru </a></li>
            <!-- //Anjali omkar 2-05-22:SMI-130 : Route for weight calibration Screen -->
            <li><a class="dropdown-item"   href="{{ url ('/weight_calibration') }}"> Weight Calibrate</a></li>
              <!-- //Anjali omkar : 08-06-22 :SMI-143 : Route for servo load screen       -->
              <li><a class="dropdown-item"   href="{{ url ('/servo_programs/servo_load') }}"> Servo Load</a></li>
		
              
              <li><a class="dropdown-item"   href="{{ url ('/melting/melting_sv_set_t') }}"> Melting SV Change</a></li>
             <!--  <li><a class="dropdown-item" href="{{ url ('/process_alarms') }}">Process Alarms Ackowledgment </a></li> -->
            
          </ul>
        </li>
        @endif

        @if(Auth::user()->type =='MES' || Auth::user()->type == 'Admin' || Auth::user()->type == 'admin' || Auth::user()->type == 'Analyst' || Auth::user()->type == 'analyst')
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Inventory
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <li><a class="dropdown-item" href="{{ url ('/die/history') }}">Die History</a></li>

            <li><a class="dropdown-item" href="{{ url ('/page') }}"> Page</a></li>
            <li><a class="dropdown-item" href="{{ url ('/party_package') }}">Party Package </a></li>
            <li><a class="dropdown-item"  href="{{ url ('/die') }}">Die Entry</a></li>
           
          </ul>
        </li>
        @endif

        @if(Auth::user()->type == 'Analyst' || Auth::user()->type == 'analyst')
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Analytics
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            
              <!-- Anjali Omkar :21-04-2022 : SMI-128 : changed position of sub menu for screen Annealing Profileset -->
             <!-- <li><a class="dropdown-item"  href="{{ url ('/Annealing/Profileset') }}"> Annealing Profileset</a></li> -->
             <!-- Anjali Omkar :21-04-2022 : SMI-128 : changed position of sub menu for screen Annealing map -->
             <li><a class="dropdown-item"  href="{{ url ('/Annealing/mapping') }}"> Annealing map</a></li>

             <li><a class="dropdown-item"   href="{{ url ('/Annealing/overall_process') }}"> Overall Production Data </a></li>
             <li><a class="dropdown-item"   href="{{ url ('/Annealing/melting_data_process') }}"> Melting Production Data </a></li>

             <!-- <li><a class="dropdown-item"   href="{{ url ('/Annealing/annealing_data_process') }}"> Annealing Production Data </a></li> -->
             <!-- Anjali Omkar :21-04-2022 : SMI-128 : Added sub menu for new screen Servo Programs -->
              <li><a class="dropdown-item"   href="{{ url ('/servo_programs') }}"> Servo Programs </a></li>
              <li><a class="dropdown-item"   href="{{ url ('/melting/melting_m_data_analysis') }}"> Melting Data Analysis </a></li>
              <li><a class="dropdown-item"   href="{{ url ('/melting/batch_melting_data_analysis') }}"> Melting Data Graph </a></li>
             <!--  <li><a class="dropdown-item" href="{{ url ('/process_alarms/process_alarms_m') }}">Process Alarms</a></li> -->

		 <li><a class="dropdown-item"   href="{{ url ('/servo_programs/servo_running') }}"> Servo Running</a></li>
		
            </ul>
        </li>
        @endif

        @if(Auth::user()->type =='MES' || Auth::user()->type == 'Admin' || Auth::user()->type == 'admin' || Auth::user()->type == 'Analyst' || Auth::user()->type == 'analyst')
        <li class="nav-item">
          <a class="nav-link"  href="{{ url ('/user') }}">Users</a>
         </li>
        @endif

        @if(Auth::user()->type =='ShopFloor')

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          क्वालिटी
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <li><a class="dropdown-item" href="{{ url ('/net_weight') }}">नेट वेट (Net Weight)</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/gross_weight') }}">ग्रॉस वेट (Gross Weight)</a></li>
            <li><a class="dropdown-item" href="{{ url ('/work_order/bun_trans') }}">बंडल ट्रान्सफर (Bundle Transfer)</a></li>
            <li><a class="dropdown-item" href="{{ url ('/uts') }}">  यूटीएस टेस्टिंग एंट्री (Uts Testing Entry)</a></li>
           
            <li><a class="dropdown-item" href="{{ url ('/Spectro') }}"> स्पेक्ट्रो (Spectro) </a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          शॉपफ्लोअर 
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <li><a class="dropdown-item"  href="{{ url ('/wo_galai') }}">वर्क आर्डर - गलाय (Wo V/S Galai)</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Annealing') }}"> तपाई (Annealing)</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Annealing/profile_load') }}"> तपाई प्रोफाइल लोड (Annealing Profile Load)</a></li>

            <li><a class="dropdown-item"  href="{{ url ('/Draw') }}"> ड्रॉ एन्ट्री  (Draw Entry)</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Draw/planning') }}">  ड्रॉ प्लानिंग (Draw Planning)</a></li>
            <li><a class="dropdown-item"  href="{{ url ('/Draw/Rolling') }}"> रोलिंग रेकॉर्ड (Rolling Record)</a></li>
            <li><a class="dropdown-item" href="{{ url ('/casted_weight') }}">भट्टी वजन (Casted Weight) </a>
            <li><a class="dropdown-item" href="{{ url ('/melting') }}">ढलाई  (Casting)</a> <!--Anjali Omkar : 18-06-2022 : SMI-148 :  casting page to add meubar  -->

           <!--  <li><a class="dropdown-item"  href="{{ url ('/Annealing/profile') }}"> Annealing Profile</a></li> -->
            <li><a class="dropdown-item"  href="{{ url ('/melting/m_index') }}">गलाइ वजन/ख़तम  (Galai Vajan/Khatam)</a></li>
            <li><a class="dropdown-item"   href="{{ url ('/melting/weight') }}">गलाइ शुरु  (Galai Shuru) </a></li>
            <!-- //Anjali omkar 2-05-22:SMI-130 : Route for weight calibration Screen -->
            <li><a class="dropdown-item"   href="{{ url ('/weight_calibration') }}"> वजनकाटा कॅलिब्रेशन (Weight Calibrate)</a></li>
              <!-- //Anjali omkar : 08-06-22 :SMI-143 : Route for servo load screen       -->
              <li><a class="dropdown-item"   href="{{ url ('/servo_programs/servo_load') }}"> सर्वो लोड  (Servo Load)</a></li>

              <li><a class="dropdown-item"   href="{{ url ('/melting/melting_sv_set_t') }}"> गलाइ एस व्ही <br> बदलाव  (Melting SV Change)</a></li>
             <!--  <li><a class="dropdown-item" href="{{ url ('/process_alarms') }}">अलार्म जानकारी (Process Alarms Ackowledgment) </a></li>
             -->
          </ul>
        </li>

        @endif

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          {{ Auth::user()->name }}
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">

           <li class="nav-item"><a class="nav-link"  href="{{ route('logout') }}" onclick="change_db('lara_database');event.preventDefault();document.getElementById('logout-form').submit();">
           <b> {{ __('Logout') }} </b></a></li>
           <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
             @csrf
            </form>
          </ul>
        </li>

            @if(($pending_mso > 0))
            <li class="nav-item"><a  class="nav-link"  href="{{ url ('/sales_order/main') }}"><font color='red'><b>New order</b></Font></a></li>
            @endif

            @if(Auth::user()->type !='ShopFloor')
            <li class="nav-item" ><form action="{{action('ringhooterbtnController@index')}}" ><button class="nav-link btn btn-primary" onclick="this.disabled=true; this.form.submit();"
            type='submit' id="ring-hooter-btn" >Ring Hooter</button></li></form>
            @endif

            @if(Auth::user()->type  !='ShopFloor' )
            <li class="nav-item" style='margin-left:5px'>
            <select id="db-selector" name="db-selector" onchange='change_db(this.value);' style='width:100px' class='form-control input-sm'>
            <option value="">Select</option>
          
            </select>
            </li>
            @endif

          </ul>
    </div>
  </div>
</nav>
<script>
//================================================================================================================    
 window.onload = function() {
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                //alert(this.responseText);
                var databaseNames = JSON.parse(this.responseText);
                var select = document.getElementById('db-selector');
                databaseNames.forEach(function(value) {
                    var option = document.createElement('option');
                    option.value = value;
                    option.text = value;
                    select.appendChild(option);
                });
            }
        };
        xmlhttp.open("GET", "/sales_order/getDatabaseNames", true);
        xmlhttp.send();
    };

//================================================================================================================  
function change_db(dbname)
{

        if (dbname =="" ) 
            {              
                return;
            }

        if (window.XMLHttpRequest) 
            {        
            xmlhttp=new XMLHttpRequest();
            }
        else { 
            xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
            }
        xmlhttp.onreadystatechange=function()
            {
                if (this.readyState==4 && this.status==200) 
                {
                    //alert(this.responseText);
                    document.getElementById('db-selector').value = dbname;
                    location.reload();
                   
                    // document.getElementById('table_div').innerHTML = this.responseText;     
                }
            }
        xmlhttp.open("GET","/sales_order/change_db?q="+dbname,true);
        xmlhttp.send();

}
//===================================================================================================================
</script>

        <div  class="container-fluid">

			<!--  <div class="row">
                <div class="col-lg-24">
                    <h1 class="page-header">@yield('page_heading')</h1>
                </div>

           </div>-->
				@yield('section')

            <!-- /#page-wrapper -->
        </div>
    </div>
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script text="javascript">
	setInterval(function(){
		$(".blinker").fadeOut(500).fadeIn(500)
	}, 1000);

//=================================================================================================================  

//====================================================================================================================
</script>

@endsection
