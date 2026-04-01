<!DOCTYPE html>
<html lang="zxx">
<head>
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
	<meta name="description" content="{{ $seo->meta_description ?? 'Default description here' }}">
    <meta name="keywords" content="{{ $seo->meta_keywords ?? 'Website, Company' }}">
	<meta name="author" content="Awaiken">
	<!-- Page Title -->
    <title>{{ $seo->meta_title ?? config('app.name', 'Thadathil Digital') }}</title>
    <link rel="canonical" href="{{ $seo->canonical_url ?? url()->current() }}" />
	<!-- Favicon Icon -->
	<link rel="shortcut icon" type="image/x-icon" href="{{asset('web/assets/images/logo/LogoRotate.png')}}">
	<!-- Google Fonts Css-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
	<!-- Bootstrap Css -->
	<link href="{{asset('web/assets/css/bootstrap.min.css')}}" rel="stylesheet" media="screen">
	<!-- SlickNav Css -->
	<link href="{{asset('web/assets/css/slicknav.min.css')}}" rel="stylesheet">
	<!-- Swiper Css -->
	<link rel="stylesheet" href="{{asset('web/assets/css/swiper-bundle.min.css')}}">
	<!-- Font Awesome Icon Css-->
	<link href="{{asset('web/assets/css/all.min.css')}}" rel="stylesheet" media="screen">
	<!-- Animated Css -->
	<link href="{{asset('web/assets/css/animate.css')}}" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
	<link rel="stylesheet" href="{{asset('web/assets/css/magnific-popup.css')}}">
	<!-- Mouse Cursor Css File -->
	<link rel="stylesheet" href="{{asset('web/assets/css/mousecursor.css')}}">
	<!-- Main Custom Css -->
	<link href="{{asset('web/assets/css/custom.css')}}" rel="stylesheet" media="screen">
    @if(!empty($seo->schema_json))
    <script type="application/ld+json">
    {!! $seo->schema_json !!}
    </script>
    @endif
    @stack('styles')
    <style>
    .floating-whatsapp {
        position: fixed;
        width: 60px;
        height: 60px;
        bottom: 40px;
        right: 40px;
        background-color: #25d366;
        color: #FFF;
        border-radius: 50px;
        text-align: center;
        font-size: 30px;
        box-shadow: 2px 2px 3px #999;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    .floating-whatsapp:hover {
        background-color: #128C7E;
        color: #FFF;
        transform: scale(1.1);
    }
    </style>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-NVKWZ7VM');</script>
    <!-- End Google Tag Manager -->
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NVKWZ7VM"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
	<div class="preloader">
		<div class="loading-container">
			<div class="loading"></div>
			<div id="loading-icon"><img src="{{asset('web/assets/images/logo/LogoRotate.png')}}" alt=""></div>
		</div>
	</div>
    @include('layouts.webpartials.topbar')
    @include('layouts.webpartials.header')
    {{ $slot }}
    <a href="https://wa.me/919947699837" class="floating-whatsapp" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    @include('layouts.webpartials.footer')
    <!-- Jquery Library File -->
    <script src="{{asset('web/assets/js/jquery-3.7.1.min.js')}}"></script>
    <!-- Bootstrap js file -->
    <script src="{{asset('web/assets/js/bootstrap.min.js')}}"></script>
    <!-- Validator js file -->
    <script src="{{asset('web/assets/js/validator.min.js')}}"></script>
    <!-- SlickNav js file -->
    <script src="{{asset('web/assets/js/jquery.slicknav.js')}}"></script>
    <!-- Swiper js file -->
    <script src="{{asset('web/assets/js/swiper-bundle.min.js')}}"></script>
    <!-- Counter js file -->
    <script src="{{asset('web/assets/js/jquery.waypoints.min.js')}}"></script>
    <script src="{{asset('web/assets/js/jquery.counterup.min.js')}}"></script>
    <!-- Magnific js file -->
    <script src="{{asset('web/assets/js/jquery.magnific-popup.min.js')}}"></script>
    <!-- SmoothScroll -->
    <script src="{{asset('web/assets/js/SmoothScroll.js')}}"></script>
    <!-- Parallax js -->
    <script src="{{asset('web/assets/js/parallaxie.js')}}"></script>
    <!-- MagicCursor js file -->
    <script src="{{asset('web/assets/js/gsap.min.js')}}"></script>
    <script src="{{asset('web/assets/js/magiccursor.js')}}"></script>
    <!-- Text Effect js file -->
    <script src="{{asset('web/assets/js/SplitText.js')}}"></script>
    <script src="{{asset('web/assets/js/ScrollTrigger.min.js')}}"></script>
    <!-- YTPlayer js File -->
    <script src="{{asset('web/assets/js/jquery.mb.YTPlayer.min.js')}}"></script>
    <!-- Wow js file -->
    <script src="{{asset('web/assets/js/wow.min.js')}}"></script>
    <!-- Main Custom js file -->
    <script src="{{asset('web/assets/js/function.js')}}"></script>
    @stack('scripts')
</body>
</html>