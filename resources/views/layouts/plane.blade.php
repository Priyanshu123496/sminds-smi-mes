<style>
/* Style the buttons */
/* .btn {
    border: none;
    outline: none;
    padding: 10px 16px;
    background-color: #f1f1f1;
    cursor: pointer;
    font-size: 18px;
}

/* Style the active class, and buttons on mouse-over 
.active, .btn:hover {
    background-color: lightgray;
    color: white;
} */
</style>
<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en" class="no-js">
<!--<![endif]-->
<head>
	<meta charset="utf-8"/>
	<title>SMIND</title>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
	<!-- <meta content="" name="description"/>
	<meta content="" name="author"/> -->

	<!--<link rel="stylesheet" href="{{ asset("assets/stylesheets/styles.css") }}" />
  <link href="{{ asset('css/validation.css') }}" rel="stylesheet">-->  
  
  <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
</head>

<body>

	@yield('body')
  <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.11/jquery-ui.min.js"></script>
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
	<script src="{{ asset("assets/scripts/frontend.js") }}" type="text/javascript"></script>
   <script src="/js/bootstrap.bundle.min.js"></script>
  <!-- <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script> -->


</body>
</html>
