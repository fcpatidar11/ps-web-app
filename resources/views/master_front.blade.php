<!doctype html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <link rel="icon" href="{{asset('assets/front/assets/img/Logo.png')}}" sizes="16x16"> 
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3XK5DKVBEC"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    
    gtag('config', 'G-3XK5DKVBEC');
    </script>
    
 
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&display=swap" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick-theme.css"/>

  <link rel="stylesheet" type="text/css" href="{{asset('assets/front/assets/css/style.css')}}">
  <title>
    Patrishi Sports @yield('title')
  </title>
	  <style type="text/css">
		.fa {
		display: inline-block;
		font: normal normal normal 14px/1 FontAwesome;
		text-rendering: auto;
		-webkit-font-smoothing: antialiased;
		font-size: 19px;
		-moz-osx-font-smoothing: grayscale;
		}
		  
	  </style>
  @yield('css_js_up')
</head>
<body>
            @include('front_end.layout.header')
            
                @yield('main_content')

            @include('front_end.layout.sidebar_right')
           
        </div>

        <!-- Optional JavaScript -->
		<!-- jQuery first, then Popper.js, then Bootstrap JS -->
		<script src="{{asset('assets/libs/jquery/dist/jquery.min.js')}}"></script>
		<script src="{{asset('assets/front/assets/js/lazysizes.min.js')}}"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" ></script>
		<script src="{{asset('assets/front/assets/js/custom.js')}}"></script>
		<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

        
        @yield('css_js_down')
	<script>
		$(document).ready(function(){
		
			/*$('header .nav-item.dropdown').mouseenter(function () {
				 $('body').addClass('overflow_menu');
			});

			$('header .nav-item.dropdown').mouseleave(function () {
				$('body').removeClass('overflow_menu');
			}).mouseleave();	*/
			
		/*$("header .nav-item.dropdown").hover(
			function () {
               $('body').addClass('overflow_menu');
      			}, 

		);*/
		});
		
	</script>
    </body>
</html>
