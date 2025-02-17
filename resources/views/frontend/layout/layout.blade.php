

<!DOCTYPE html>

<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!-->
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">
<!--<![endif]-->


<!-- Mirrored from themesflat.co/html/modave/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 12 Feb 2025 13:46:40 GMT -->
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>

    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="Themesflat Modave, Multipurpose eCommerce Template">

  @include('frontend.includes.head')
  @yield('custom-css')

</head>

<body class="preload-wrapper popup-loader">

    {{-- <!-- RTL -->
    <a href="javascript:void(0);" id="toggle-rtl" class="btn-style-2 radius-3"><span>RTL</span></a>
    <!-- /RTL  --> --}}

    <!-- Scroll Top -->
    @include('frontend.includes.scroll')

    <!-- preload -->
    @include('frontend.includes.loader')
    <!-- /preload -->

    <div id="wrapper">
        <!-- Top Bar-->
        @include('frontend.includes.header')
        <!-- /Header -->
        <!-- Slider -->
        @yield('body')
        <!-- /Iconbox -->
        <!-- Footer -->
       @include('frontend.includes.footer')
        <!-- /Footer -->



    </div>

    <!-- auto popup  -->
    @include('frontend.includes.modal')
    <!-- /quickAdd -->

    <!-- Javascript -->
    @include('frontend.includes.script')
    @yield('custom-js')
</body>


<!-- Mirrored from themesflat.co/html/modave/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 12 Feb 2025 13:49:07 GMT -->
</html>
