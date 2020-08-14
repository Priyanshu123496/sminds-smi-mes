@extends('layouts.header')
<script src="C:\xampp\htdocs\laraSMI_APP\public\js\pdfobject.js"></script>
@section('content')
<div id="my-container"></div>
@endsection
@section('js')
<!-- insert just before the closing body tag </body> -->
<script>
//document.getElementById("my-container").innerText = "you have no products in your shopping basket.";
PDFObject.embed("C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice.pdf", "#my-container");
</script>
@endsection
